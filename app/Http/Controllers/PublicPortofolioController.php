<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use Illuminate\Http\Request;

class PublicPortofolioController extends Controller
{
    // Halaman semua portofolio
    public function index()
    {
        $portofolios = Portofolio::with('images')->latest()->get();
        return view('portofolio.portofolio', compact('portofolios'));
    }

    // Halaman detail portofolio
    public function show($id)
    {
        $portofolio = Portofolio::with('images')->findOrFail($id);
        return view('portofolio.portofolio-detail', compact('portofolio'));
    }
}
