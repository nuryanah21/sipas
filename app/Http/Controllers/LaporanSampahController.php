<?php

namespace App\Http\Controllers;

use App\Models\LaporanSampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanSampahController extends Controller
{
    // Menampilkan seluruh laporan
    public function index()
    {
        $laporan = LaporanSampah::latest()->paginate(10);

        return view('laporan_sampah.index', compact('laporan'));
    }

    // Menampilkan laporan masuk untuk petugas
    public function laporanMasuk()
    {
        $laporan = LaporanSampah::latest()->paginate(10);

        return view('petugas.laporan_masuk.index', compact('laporan'));
    }

    // Verifikasi laporan
    public function verifikasi(LaporanSampah $laporan_sampah)
    {
        if ($laporan_sampah->status !== 'Menunggu') {
            return redirect()->back()
                ->with('error', 'Laporan ini sudah diverifikasi atau sedang diproses.');
        }

        $laporan_sampah->status = 'Diverifikasi';
        $laporan_sampah->save();

        return redirect()->back()
            ->with('success', 'Laporan berhasil diverifikasi.');
    }

    // Menampilkan laporan yang sedang ditangani
    public function penanganan()
    {
        $laporan = LaporanSampah::whereIn(
            'status',
            ['Diverifikasi', 'Ditangani']
        )->latest()->paginate(10);

        return view('petugas.penanganan.index', compact('laporan'));
    }

    // Memperbarui status penanganan
    public function updatePenanganan(
        Request $request,
        LaporanSampah $laporan_sampah
    ) {
        $request->validate([
            'status' => 'required|in:Ditangani,Selesai',
        ]);

        if (!in_array($laporan_sampah->status, ['Diverifikasi', 'Ditangani'])) {
            return redirect()->back()
                ->with('error', 'Laporan belum dapat diproses.');
        }

        if (
            ($laporan_sampah->status === 'Diverifikasi' &&
                $request->status !== 'Ditangani') ||
            ($laporan_sampah->status === 'Ditangani' &&
                $request->status !== 'Selesai')
        ) {
            return redirect()->back()
                ->with('error', 'Perubahan status tidak sesuai urutan penanganan.');
        }

        $laporan_sampah->status = $request->status;
        $laporan_sampah->save();

        return redirect()->back()
            ->with('success', 'Status penanganan laporan berhasil diperbarui.');
    }

    // Riwayat laporan selesai
    public function riwayatSelesai()
    {
        $laporan = LaporanSampah::where('status', 'Selesai')
            ->latest()
            ->paginate(10);

        return view('petugas.riwayat_selesai.index', compact('laporan'));
    }

    // Menampilkan laporan milik masyarakat
    public function laporanSaya()
    {
        $laporan = LaporanSampah::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('laporan_sampah.saya', compact('laporan'));
    }

    // Form tambah laporan
    public function create()
    {
        return view('laporan_sampah.create');
    }

    // Menyimpan laporan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'tanggal_laporan' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $nama_foto = null;

        if ($request->hasFile('foto')) {
            $nama_foto = $request->file('foto')
                ->store('foto_sampah', 'public');
        }

        LaporanSampah::create([
            'user_id' => auth()->id(),
            'nama_pelapor' => $validated['nama_pelapor'],
            'nama_lokasi' => $validated['nama_lokasi'],
            'alamat' => $validated['alamat'],
            'deskripsi' => $validated['deskripsi'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'foto' => $nama_foto,
            'tanggal_laporan' => $validated['tanggal_laporan'],
            'status' => 'Menunggu',
        ]);

        return redirect()->route('laporan_sampah.saya')
            ->with('success', 'Laporan sampah berhasil ditambahkan.');
    }

    // Detail laporan
    public function show(LaporanSampah $laporan_sampah)
    {
        if (
            auth()->user()->role === 'masyarakat' &&
            $laporan_sampah->user_id !== auth()->id()
        ) {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }

        return view('laporan_sampah.show', compact('laporan_sampah'));
    }

    // Form edit laporan
    public function edit(LaporanSampah $laporan_sampah)
    {
        return view('laporan_sampah.edit', compact('laporan_sampah'));
    }

    // Memperbarui laporan
    public function update(
        Request $request,
        LaporanSampah $laporan_sampah
    ) {
        $validated = $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'tanggal_laporan' => 'required|date',
            'status' => 'required|in:Menunggu,Diverifikasi,Ditangani,Selesai',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Jika ada foto baru
        if ($request->hasFile('foto')) {

            // Hapus foto lama jika tersedia
            if ($laporan_sampah->foto) {
                Storage::disk('public')->delete($laporan_sampah->foto);
            }

            // Simpan foto baru
            $nama_foto = $request->file('foto')
                ->store('foto_sampah', 'public');

            $laporan_sampah->foto = $nama_foto;
        }

        // Update data laporan
        $laporan_sampah->nama_pelapor = $validated['nama_pelapor'];
        $laporan_sampah->nama_lokasi = $validated['nama_lokasi'];
        $laporan_sampah->alamat = $validated['alamat'];
        $laporan_sampah->deskripsi = $validated['deskripsi'];
        $laporan_sampah->latitude = $validated['latitude'];
        $laporan_sampah->longitude = $validated['longitude'];
        $laporan_sampah->tanggal_laporan = $validated['tanggal_laporan'];
        $laporan_sampah->status = $validated['status'];

        $laporan_sampah->save();

        return redirect()->route('laporan_sampah.index')
            ->with('success', 'Laporan sampah berhasil diperbarui.');
    }

    // Menghapus laporan
    public function destroy(LaporanSampah $laporan_sampah)
    {
        $laporan_sampah->delete();

        return redirect()->route('laporan_sampah.index')
            ->with('success', 'Laporan sampah berhasil dihapus.');
    }
}
