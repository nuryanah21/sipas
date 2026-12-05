<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        $jenis_sampah = JenisSampah::latest()->paginate(10);

        return view('jenis_sampah.index', compact('jenis_sampah'));
    }

    public function create()
    {
        return view('jenis_sampah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        JenisSampah::create([
            'nama_jenis' => $request->nama_jenis,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('jenis_sampah.index')
            ->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    public function edit(JenisSampah $jenis_sampah)
    {
        return view('jenis_sampah.edit', compact('jenis_sampah'));
    }

    public function update(Request $request, JenisSampah $jenis_sampah)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $jenis_sampah->update([
            'nama_jenis' => $request->nama_jenis,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('jenis_sampah.index')
            ->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    public function destroy(JenisSampah $jenis_sampah)
    {
        $jenis_sampah->delete();

        return redirect()->route('jenis_sampah.index')
            ->with('success', 'Jenis sampah berhasil dihapus.');
    }
}