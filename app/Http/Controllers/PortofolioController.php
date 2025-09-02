<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use App\Models\PortofolioImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    public function index()
    {
        $portofolios = Portofolio::with('images')->latest()->paginate(10);
        return view('dashboard.portofolio.index', compact('portofolios'));
    }

    public function create()
    {
        return view('dashboard.portofolio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'images.*'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if (!Storage::disk('public')->exists('Portofolios')) {
            Storage::disk('public')->makeDirectory('Portofolios');
        }

        // Buat nama file SEO untuk cover image
        $coverFileName = Str::slug(pathinfo($request->file('cover_image')->getClientOriginalName(), PATHINFO_FILENAME))
            . '-' . time() . '.' . $request->file('cover_image')->getClientOriginalExtension();

        $coverImagePath = $request->file('cover_image')->storeAs(
            'Portofolios',
            $coverFileName,
            'public'
        );

        $portofolio = Portofolio::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'description' => $request->description,
            'cover_image' => $coverImagePath
        ]);

        // Gambar tambahan
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imageFileName = Str::slug(pathinfo($img->getClientOriginalName(), PATHINFO_FILENAME))
                    . '-' . time() . '.' . $img->getClientOriginalExtension();

                $imagePath = $img->storeAs(
                    'Portofolios',
                    $imageFileName,
                    'public'
                );

                PortofolioImage::create([
                    'portofolio_id' => $portofolio->id,
                    'image_path'    => $imagePath
                ]);
            }
        }

        return redirect()
            ->route('portofolios.index')
            ->with('success', 'Portofolio berhasil dibuat.');
    }

    public function show(Portofolio $portofolio)
    {
        $portofolio->load('images');
        return view('dashboard.portofolio.show', compact('portofolio'));
    }

    public function edit(Portofolio $portofolio)
    {
        $portofolio->load('images');
        return view('dashboard.portofolio.edit', compact('portofolio'));
    }

    public function update(Request $request, Portofolio $portofolio)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'images.*'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $portofolio->title = $request->title;
        $portofolio->slug = Str::slug($request->title);
        $portofolio->description = $request->description;

        // Hapus cover lama jika ganti
        if ($request->hasFile('cover_image')) {
            if (Storage::disk('public')->exists($portofolio->cover_image)) {
                Storage::disk('public')->delete($portofolio->cover_image);
            }

            $portofolio->cover_image = $request->file('cover_image')->storeAs(
                'Portofolios',
                Str::uuid() . '.' . $request->file('cover_image')->getClientOriginalExtension(),
                'public'
            );
        }

        $portofolio->save();

        // Tambah gambar tambahan baru
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $imagePath = $img->storeAs(
                    'Portofolios',
                    Str::uuid() . '.' . $img->getClientOriginalExtension(),
                    'public'
                );

                PortofolioImage::create([
                    'portofolio_id' => $portofolio->id,
                    'image_path'    => $imagePath
                ]);
            }
        }

        return redirect()
            ->route('portofolios.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portofolio $portofolio)
    {
        // Hapus cover image
        if (Storage::disk('public')->exists($portofolio->cover_image)) {
            Storage::disk('public')->delete($portofolio->cover_image);
        }

        // Hapus semua gambar tambahan
        foreach ($portofolio->images as $image) {
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
            $image->delete();
        }

        // Hapus data portofolio
        $portofolio->delete();

        return redirect()
            ->route('portofolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}

