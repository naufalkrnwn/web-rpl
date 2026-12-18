<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Galeri;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::with('detailGaleri')
            ->latest()
            ->paginate(12);

        return view('frontend.galeri.index', compact('galeri'));
    }

    public function show($slug)
    {
        $galeri = Galeri::with('detailGaleri')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.galeri.show', compact('galeri'));
    }
}