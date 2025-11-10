<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
// use Milon\Barcode\DNS1D;
use Milon\Barcode\Facades\DNS1DFacade as DNS1D;
use Milon\Barcode\Facades\DNS2DFacade as DNS2D;
// use Milon\Barcode\DNS1D;

class SiswaController extends Controller
{
        public function create()
    {
        return view('admin.siswa.create');
    }

    // Simpan data baru
//     public function store(Request $request)
// {
//     $request->validate([
//         'nis' => 'required|unique:siswas,nis',
//         'nama' => 'required',
//         'kelas' => 'required',
//         'alamat' => 'required',
//     ]);

//     // 1️⃣ Simpan data siswa
//     $siswa = Siswa::create([
//         'nis' => $request->nis,
//         'nama' => $request->nama,
//         'kelas' => $request->kelas,
//         'alamat' => $request->alamat,
//     ]);

//     // 2️⃣ Buat kode unik untuk barcode
//     $barcodeData = 'SISWA-' . str_pad($siswa->id, 6, '0', STR_PAD_LEFT);

//     // 3️⃣ Generate gambar barcode (format PNG)
//     $barcodePng = DNS1D::getBarcodePNG($barcodeData, 'C39');
//     $barcodePath = 'barcodes/' . $barcodeData . '.png';

//     // 4️⃣ Simpan file ke folder public/barcodes
//     if (!file_exists(public_path('barcodes'))) {
//         mkdir(public_path('barcodes'), 0777, true);
//     }
//     file_put_contents(public_path($barcodePath), base64_decode($barcodePng));

//     // 5️⃣ Simpan nama file barcode ke database
//     $siswa->update(['barcode' => $barcodePath]);

//     return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan dengan barcode!');
// }

// public function store(Request $request)
// {
//     // ✅ 1. Validasi input
//     $request->validate([
//         'nis' => 'required|unique:siswas,nis',
//         'nama' => 'required',
//         'kelas' => 'required',
//         'alamat' => 'required',
//     ]);

//     // ✅ 2. Simpan data siswa baru
//     $siswa = Siswa::create([
//         'nis' => $request->nis,
//         'nama' => $request->nama,
//         'kelas' => $request->kelas,
//         'alamat' => $request->alamat,
//     ]);

//     // ✅ 3. Buat kode unik untuk barcode
//     $barcodeData = 'SISWA-' . str_pad($siswa->id, 6, '0', STR_PAD_LEFT);

//     // ✅ 4. Generate barcode dalam format PNG (base64)
//     // $barcodePng = DNS1D::getBarcodePNG($barcodeData, 'C39');

//     // ✅ 5. Tentukan lokasi penyimpanan
//     // $barcodeDir = public_path('barcodes');
//     $barcodePath = 'barcodes/' . $barcodeData . '.png';

//     // Buat folder jika belum ada
//     // if (!file_exists($barcodeDir)) {
//     //     mkdir($barcodeDir, 0777, true);
//     // }

//     // ✅ 6. Simpan barcode PNG ke public/barcodes/
//     // file_put_contents(public_path($barcodePath), base64_decode($barcodePng));

//     // ✅ 7. Update kolom barcode di tabel siswas
//     $siswa->update(['barcode' => $barcodePath]);

//     // ✅ 8. Redirect ke halaman index
//     return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan dengan barcode!');
// }

public function store(Request $request)
{
    $request->validate([
        'nis' => 'required|unique:siswas,nis',
        'nama' => 'required',
        'kelas' => 'required',
        'alamat' => 'required',
    ]);

    $siswa = Siswa::create([
        'nis' => $request->nis,
        'nama' => $request->nama,
        'kelas' => $request->kelas,
        'alamat' => $request->alamat,
    ]);

    // Gunakan NIS, pastikan format valid untuk Code39
    $kodeUnik = strtoupper(trim($siswa->nis));

    $barcodeDir = public_path('barcodes');
    if (!file_exists($barcodeDir)) {
        mkdir($barcodeDir, 0777, true);
    }

    $barcodePath = 'barcodes/' . $kodeUnik . '.png';

    // Tambahkan skala agar barcode jelas (width = 3, height = 100)
    $barcodePng = DNS1D::getBarcodePNG($kodeUnik, 'C39', 3, 100);
    file_put_contents(public_path($barcodePath), base64_decode($barcodePng));

    $siswa->update([
        'barcode' => $barcodePath,
    ]);

    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan dengan barcode yang dapat dipindai!');
}



public function downloadBarcode($id)
{
    $siswa = Siswa::findOrFail($id);

    // ✅ Pastikan ada path barcode
    if (empty($siswa->barcode)) {
        return redirect()->back()->with('error', 'File barcode tidak ditemukan di database!');
    }

    // ✅ Normalisasi path
    $relativePath = ltrim(str_replace('\\', '/', $siswa->barcode), '/');

    // Jika path sudah dimulai dengan 'barcodes/', tambahkan public_path()
    $filePath = public_path($relativePath);

    // ✅ Cek keberadaan file fisik
    if (!file_exists($filePath)) {
        return redirect()->back()->with('error', "File barcode tidak ditemukan di server: {$relativePath}");
    }

    dd($siswa);

    // // ✅ Nama file download
    // $safeName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $siswa->nama);
    // $fileName = "barcode_{$safeName}.png";

    // // ✅ Download file
    // return response()->download($filePath, $fileName, [
    //     'Content-Type' => 'image/png',
    //     'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
    // ]);
    
}

    public function index()
    {
        $siswas = Siswa::latest()->get(); // urutkan terbaru di atas
        return view('admin.siswa.index', compact('siswas'));
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('admin.siswa.edit', compact('siswa'));
    }

    /**
     * Update data siswa
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:50',
            'alamat' => 'required|string|max:255',
        ]);

        $siswa->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Hapus data siswa
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }


}
