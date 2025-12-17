<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index()
{
    $lowongans = Lowongan::all();
    return view('lowongan.index', compact('lowongans'));
}

    public function create()
{
    return view('lowongan.create');
}

    public function store(Request $request)
{
    $request->validate([
        'posisi' => 'required|string',
        'perusahaan' => 'required|string',
        'lokasi_kerja' => 'required|string',
        'deskripsi' => 'nullable|string',
        'gaji' => 'nullable|integer',
    ]);

    Lowongan::create($request->all());

    return redirect()->route('lowongan.index')
                     ->with('success', 'Lowongan berhasil ditambahkan');
}

    protected $fillable = [
    'posisi',
    'perusahaan',
    'lokasi_kerja',
    'deskripsi',
    'gaji'
];

    public function edit($id)
{
    $lowongan = Lowongan::findOrFail($id);
    return view('lowongan.edit', compact('lowongan'));
}

    public function update(Request $request, $id)
{
    $request->validate([
        'posisi' => 'required|string',
        'perusahaan' => 'required|string',
        'lokasi_kerja' => 'required|string',
        'deskripsi' => 'nullable|string',
        'gaji' => 'nullable|integer',
    ]);

    $lowongan = Lowongan::findOrFail($id);
    $lowongan->update($request->all());

    return redirect()->route('lowongan.index')
                     ->with('success', 'Lowongan berhasil diperbarui');
}
}

