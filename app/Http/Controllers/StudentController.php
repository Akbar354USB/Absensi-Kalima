<?php

namespace App\Http\Controllers;

use App\Models\Clas;
use App\Models\student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Milon\Barcode\DNS1D;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    public function index()
    {

        $class = Clas::all();
        $query = student::query();
        $student = $query->orderBy('id', 'desc')->paginate(10);

        return view('student.index', compact('class','student'));
        // return view('student.index');
    }

    public function store(Request $request)
{
    // Validasi dasar
    $validated = $request->validate([
        'nis' => 'required',
        'name' => 'required|string|max:255',
        'gender' => 'required',
        'class_id' => 'required',
        'address' => 'nullable|string|max:255',
    ]);

    // Simpan data siswa baru
    $student = Student::create($validated);

    // Pastikan folder barcodes ada
    $barcodeDir = public_path('barcodes');
    if (!file_exists($barcodeDir)) {
        mkdir($barcodeDir, 0777, true);
    }

    // Format NIS untuk kode unik barcode
    $namaSiswa = str_replace(' ', '_', strtoupper(trim($student->name))); // ubah spasi jadi underscore
    $kodeUnik = strtoupper(trim($student->nis));

    $barcodeFilename = $namaSiswa . '_' . $kodeUnik . '.png';
    $barcodePath = 'barcodes/' . $barcodeFilename;

    // Buat barcode
    try {
        $dns1d = new DNS1D();
        $barcodePng = $dns1d->getBarcodePNG($kodeUnik, 'C39', 3, 100);
        file_put_contents(public_path($barcodePath), base64_decode($barcodePng));

        // Update path barcode ke database
        $student->update(['barcode' => $barcodePath]);
    } catch (\Exception $e) {
        // Jika gagal, hapus data siswa agar tidak ada data tanpa barcode
        $student->delete();

        return redirect()->back()->with('error', 'Gagal membuat barcode: ' . $e->getMessage());
    }

    return redirect()->back()->with('success', 'Data Siswa berhasil ditambahkan!');
}


    public function destroy($id)
    {
        // 1️⃣ Ambil data siswa berdasarkan ID
        $student = Student::findOrFail($id);

        $pattern = public_path('barcodes/*_' . $student->nis . '.*');

        // 3️⃣ Hapus semua file yang cocok dengan pola tersebut
        array_map('unlink', glob($pattern));

        // // 5️⃣ Hapus data siswa dari database
        $student->delete();

        // 6️⃣ Redirect kembali dengan pesan sukses
        return redirect()
            ->route('student-index')
            ->with('success', 'Data siswa dan file barcode berhasil dihapus!');
    }

    public function download($id)
    {
        $student = Student::findOrFail($id);

        // 🔹 Bentuk pola nama file (berdasarkan NIS)
        $pattern = public_path('barcodes/*_' . $student->nis . '.*');
        $files = glob($pattern);

        if (!empty($files)) {
            $filePath = $files[0]; // ambil file pertama yang cocok

            // 🔹 Kirim file ke browser untuk diunduh
            return response()->download($filePath);
        }

        return redirect()
            ->route('student-index')
            ->with('error', 'File barcode tidak ditemukan untuk siswa ini.');
    }
}