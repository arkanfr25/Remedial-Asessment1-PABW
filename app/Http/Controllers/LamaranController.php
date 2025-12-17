<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lamaran;
use Illuminate\Support\Facades\Storage;

class LamaranController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'deskripsi_lamaran' => 'required|string',
            'cv_file' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        // UPLOAD FILE (INI SAJA TEMPATNYA)
        $filePath = $request->file('cv_file')->store('cv', 'public');

        Lamaran::create([
            'user_id' => auth(),
            'lowongan_id' => $request->lowongan_id,
            'deskripsi_lamaran' => $request->deskripsi_lamaran,
            'cv_file' => $filePath,
        ]);

        return redirect()->back()->with('success', 'Lamaran berhasil dikirim');
    }
}
