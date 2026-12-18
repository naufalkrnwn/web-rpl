<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PpdbInformation;

class PpdbController extends Controller
{
    public function show()
    {
        $ppdb = PpdbInformation::where('is_published', true)
            ->latest('updated_at')
            ->latest('id')
            ->first();

        return view('frontend.ppdb', compact('ppdb'));
    }
}
