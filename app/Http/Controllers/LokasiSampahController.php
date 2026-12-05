<?php

namespace App\Http\Controllers;

use App\Models\LokasiSampah;
use App\Models\Wilayah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class LokasiSampahController extends Controller
{
    public function index()
    {
        $lokasi_sampah = LokasiSampah::with(['wilayah', 'jenisSampah'])
            ->latest()
            ->paginate(10);

        return view('lokasi_sampah.index', compact('lokasi_sampah'));
    }

    public function create()
    {
        $wilayah = Wilayah::all();
        $jenis_sampah = JenisSampah::all();

        return view('lokasi_sampah.create', compact('wilayah', 'jenis_sampah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'volume_sampah' => 'required|numeric|min:0',
            'tanggal_pengamatan' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        LokasiSampah::create($request->all());

        return redirect()->route('lokasi_sampah.index')
            ->with('success', 'Data lokasi sampah berhasil ditambahkan.');
    }

    public function edit(LokasiSampah $lokasi_sampah)
    {
        $wilayah = Wilayah::all();
        $jenis_sampah = JenisSampah::all();

        return view('lokasi_sampah.edit', compact(
            'lokasi_sampah',
            'wilayah',
            'jenis_sampah'
        ));
    }

    public function update(Request $request, LokasiSampah $lokasi_sampah)
    {
        $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'volume_sampah' => 'required|numeric|min:0',
            'tanggal_pengamatan' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $lokasi_sampah->update($request->all());

        return redirect()->route('lokasi_sampah.index')
            ->with('success', 'Data lokasi sampah berhasil diperbarui.');
    }

    public function destroy(LokasiSampah $lokasi_sampah)
    {
        $lokasi_sampah->delete();

        return redirect()->route('lokasi_sampah.index')
            ->with('success', 'Data lokasi sampah berhasil dihapus.');
    }
}