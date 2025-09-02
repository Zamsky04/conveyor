<?php

namespace App\Http\Controllers;

use App\Models\Conveyor;
use App\Http\Requests\ConveyorRequest;
use App\Helpers\ConveyorHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ConveyorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Conveyor::query();

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan tipe
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan lokasi
        if ($request->has('location') && $request->location) {
            $query->byLocation($request->location);
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $conveyors = $query->orderBy('created_at', 'desc')->paginate(10);

        // Data untuk filter dropdown
        $conveyorTypes = Conveyor::getConveyorTypes();
        $locations = Conveyor::getCommonLocations();

        return view('dashboard.conveyor.index', compact('conveyors', 'conveyorTypes', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $conveyorTypes = Conveyor::getConveyorTypes();
        $locations = Conveyor::getCommonLocations();

        return view('dashboard.conveyor.create', compact('conveyorTypes', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \App\Http\Requests\ConveyorRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ConveyorRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = ConveyorHelper::uploadImage($request->file('image'));
            }

            Conveyor::create($data);

            DB::commit();
            return redirect()->route('conveyors.index')->with('success', 'Conveyor berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan conveyor: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Conveyor $conveyor)
    {
        return view('dashboard.conveyor.show', compact('conveyor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conveyor $conveyor)
    {
        $conveyorTypes = Conveyor::getConveyorTypes();
        $locations = Conveyor::getCommonLocations();

        return view('dashboard.conveyor.edit', compact('conveyor', 'conveyorTypes', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \App\Http\Requests\ConveyorRequest $request
     * @param \App\Models\Conveyor $conveyor
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ConveyorRequest $request, Conveyor $conveyor)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            // Jika user upload gambar baru
            if ($request->hasFile('image')) {
                // Hapus gambar lama
                ConveyorHelper::deleteImage($conveyor->image);

                // Upload gambar baru
                $data['image'] = ConveyorHelper::uploadImage($request->file('image'));
            }

            $conveyor->update($data);

            DB::commit();
            return redirect()->route('conveyors.index')->with('success', 'Conveyor berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui conveyor: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conveyor $conveyor)
    {
        try {
            DB::beginTransaction();

            // Delete image file
            if ($conveyor->image) {
                Storage::disk('public')->delete($conveyor->image);
            }

            $conveyor->delete();

            DB::commit();

            return redirect()->route('conveyors.index')
                           ->with('success', 'Conveyor berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('error', 'Gagal menghapus conveyor: ' . $e->getMessage());
        }
    }

    /**
     * Get conveyor data for API
     */
    public function api(Request $request)
    {
        $query = Conveyor::query();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('location')) {
            $query->byLocation($request->location);
        }

        $conveyors = $query->active()->get();

        return response()->json([
            'status' => 'success',
            'data' => $conveyors->map(function($conveyor) {
                return [
                    'id' => $conveyor->id,
                    'name' => $conveyor->name,
                    'type' => $conveyor->type,
                    'location' => $conveyor->location,
                    'image_url' => $conveyor->image_url,
                    'capacity' => $conveyor->formatted_capacity,
                    'dimension' => $conveyor->dimension,
                    'status' => $conveyor->status
                ];
            })
        ]);
    }

    /**
     * Bulk update status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:conveyors,id',
            'status' => 'required|in:active,inactive,maintenance'
        ]);

        try {
            Conveyor::whereIn('id', $request->ids)
                   ->update(['status' => $request->status]);

            return response()->json([
                'status' => 'success',
                'message' => 'Status conveyor berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui status conveyor.'
            ], 500);
        }
    }
}
