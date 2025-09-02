<?php

namespace App\Http\Controllers;

use App\Models\Conveyor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicConveyorController extends Controller
{
    public function index(Request $request)
    {
        $filter = strtolower($request->query('filter'));
        $search = strtolower($request->query('search'));

        // Ambil query builder awal
        $query = Conveyor::query();

        // Filter berdasarkan pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(location) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"]);
            });
        }

        // Ambil semua hasil yang sudah difilter oleh search
        $conveyors = $query->get();

        // Kelompokkan berdasarkan kategori lokasi dari hasil search
        $grouped = [
            'bandara' => $conveyors->filter(fn($c) => Str::contains(strtolower($c->location), ['bandara', 'airport'])),
            'pabrik' => $conveyors->filter(fn($c) => Str::contains(strtolower($c->location), ['pabrik', 'factory', 'semen', 'freeport', 'tambang'])),
            'pelabuhan' => $conveyors->filter(fn($c) => Str::contains(strtolower($c->location), ['pelabuhan', 'port', 'tanjung'])),
            'mall' => $conveyors->filter(fn($c) => Str::contains(strtolower($c->location), ['mall', 'taman anggrek', 'grand indonesia'])),
            'warehouse' => $conveyors->filter(fn($c) => Str::contains(strtolower($c->location), ['warehouse', 'gudang', 'logistik'])),
        ];

        // Jika filter kategori dipilih, ambil hanya yang cocok dari hasil search
        if ($filter && isset($grouped[$filter])) {
            $conveyors = $grouped[$filter];
        }

        return view('conveyor.conveyor', compact('grouped', 'conveyors', 'filter', 'search'));
    }

    public function detail($slug)
    {
        $conveyor = Conveyor::where('slug', $slug)->firstOrFail();
        return view('conveyor.conveyor-detail', compact('conveyor'));
    }


}
