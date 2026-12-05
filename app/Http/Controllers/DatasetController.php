<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use Illuminate\Http\Request;
use App\Models\Wilayah;
use App\Models\JenisSampah;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DatasetController extends Controller
{
    public function index()
{
    $dataset = Dataset::latest()->paginate(10);

    return view('dataset.index', compact('dataset'));
}

    public function create()
{
    $wilayah = Wilayah::all();
    $jenis_sampah = JenisSampah::all();

    return view('dataset.create', compact('wilayah', 'jenis_sampah'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required',
            'wilayah' => 'required',
            'jenis_sampah' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'volume_sampah' => 'required|numeric|min:0',
            'tanggal_pengamatan' => 'required|date',
        ]);

        Dataset::create($request->all());

        return redirect()->route('dataset.index')
            ->with('success', 'Dataset berhasil ditambahkan.');
    }

    public function show(Dataset $dataset)
    {
        return view('dataset.show', compact('dataset'));
    }

    public function edit(Dataset $dataset)
{
    $wilayah = Wilayah::all();
    $jenis_sampah = JenisSampah::all();

    return view('dataset.edit', compact('dataset', 'wilayah', 'jenis_sampah'));
}

    public function update(Request $request, Dataset $dataset)
    {
        $request->validate([
            'nama_lokasi' => 'required',
            'wilayah' => 'required',
            'jenis_sampah' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'volume_sampah' => 'required|numeric|min:0',
            'tanggal_pengamatan' => 'required|date',
        ]);

        $dataset->update($request->all());

        return redirect()->route('dataset.index')
            ->with('success', 'Dataset berhasil diperbarui.');
    }

    public function destroy(Dataset $dataset)
    {
        $dataset->delete();

        return redirect()->route('dataset.index')
            ->with('success', 'Dataset berhasil dihapus.');
    }

    public function import()
{
    return view('dataset.import');
}

public function importStore(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:csv,txt|max:5120',
    ], [
        'file.required' => 'File CSV wajib dipilih.',
        'file.mimes' => 'File harus berformat CSV.',
        'file.max' => 'Ukuran file maksimal 5 MB.',
    ]);

    $file = $request->file('file');
    $handle = fopen($file->getRealPath(), 'r');

    if (!$handle) {
        return back()->with('error', 'File CSV tidak dapat dibaca.');
    }

    // Mencari baris header yang tidak kosong
    $firstLine = false;

    while (($line = fgets($handle)) !== false) {
        if (trim($line) !== '') {
            $firstLine = $line;
            break;
        }
    }

    if ($firstLine === false) {
        fclose($handle);
        return back()->with('error', 'File CSV kosong.');
    }

    // Deteksi pemisah CSV
    $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',')
        ? ';'
        : ',';

    // Membaca header
    $header = str_getcsv($firstLine, $delimiter);

    $header = array_map(function ($kolom) {
        return trim(preg_replace('/^\xEF\xBB\xBF/', '', $kolom));
    }, $header);

    $requiredHeader = [
        'nama_lokasi',
        'wilayah',
        'jenis_sampah',
        'latitude',
        'longitude',
        'volume_sampah',
        'tanggal_pengamatan',
    ];

    if (
        count($header) !== count($requiredHeader) ||
        array_map('strtolower', $header) !== $requiredHeader
    ) {
        fclose($handle);

        return back()->with(
            'error',
            'Format kolom CSV tidak sesuai template.'
        );
    }

    // Mengambil data master
    $daftarWilayah = Wilayah::pluck('nama_wilayah')->toArray();
    $daftarJenis = JenisSampah::pluck('nama_jenis')->toArray();

    $dataImport = [];
    $errors = [];
    $baris = 1;

    // Memeriksa seluruh data CSV
    while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {

        $baris++;

        // Lewati baris kosong
        if ($row === [null] || $row === []) {
            continue;
        }

        if (count($row) !== count($header)) {
            $errors[] = 'Format data tidak sesuai pada baris ' . $baris . '.';
            continue;
        }

        $data = array_combine($header, $row);

        $validator = Validator::make($data, [
            'nama_lokasi' => 'required|string|max:255',
            'wilayah' => 'required|string|max:255',
            'jenis_sampah' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'volume_sampah' => 'required|numeric|min:0',
            'tanggal_pengamatan' => 'required|date',
        ]);

        if ($validator->fails()) {
            $errors[] = 'Baris ' . $baris . ': ' .
                implode(', ', $validator->errors()->all());
            continue;
        }

        // Validasi Wilayah
        if (!in_array($data['wilayah'], $daftarWilayah)) {
            $errors[] = 'Baris ' . $baris .
                ': Wilayah "' . $data['wilayah'] .
                '" belum terdaftar.';
        }

        // Validasi Jenis Sampah
        if (!in_array($data['jenis_sampah'], $daftarJenis)) {
            $errors[] = 'Baris ' . $baris .
                ': Jenis sampah "' . $data['jenis_sampah'] .
                '" belum terdaftar.';
        }

        $dataImport[] = [
            'nama_lokasi' => $data['nama_lokasi'],
            'wilayah' => $data['wilayah'],
            'jenis_sampah' => $data['jenis_sampah'],
            'latitude' => $data['latitude'] !== '' ? $data['latitude'] : null,
            'longitude' => $data['longitude'] !== '' ? $data['longitude'] : null,
            'volume_sampah' => $data['volume_sampah'],
            'tanggal_pengamatan' => $data['tanggal_pengamatan'],
        ];
    }

    fclose($handle);

    // Jika ada kesalahan, batalkan seluruh import
    if (!empty($errors)) {
        return back()->with(
            'error',
            implode(' | ', $errors)
        );
    }

    if (empty($dataImport)) {
        return back()->with('error', 'Tidak ada data untuk diimport.');
    }

    // Menyimpan seluruh data dalam transaksi
    DB::transaction(function () use ($dataImport) {
        foreach ($dataImport as $data) {
            Dataset::create($data);
        }
    });

    return redirect()->route('dataset.index')
        ->with('success', count($dataImport) . ' data dataset berhasil diimport.');
}
}