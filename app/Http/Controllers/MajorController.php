<?php

namespace App\Http\Controllers;

use App\Models\Major;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    public function index(Request $request)
{
    $query = Major::query();

    // // jika ada pencarian
    // if ($request->has('q') && $request->q != '') {
    //     $query->where('major_name', 'like', '%' . $request->q . '%')
    //           ->orWhere('major_code', 'like', '%' . $request->q . '%');
    // }

    // urutkan dari terbaru dan paginasi
    $majors = $query->orderBy('id', 'desc')->paginate(10);

    return view('major.index', compact('majors'));
}

    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'major_code' => 'required|unique:majors,major_code|max:10',
            'major_name' => 'required|string|max:100',
        ]);

        // simpan data ke database
        Major::create([
            'major_code' => $request->major_code,
            'major_name' => $request->major_name,
        ]);

        return redirect()->back()->with('success', 'Data jurusan berhasil ditambahkan!');
    }

    // Hapus data jurusan
    public function destroy($id)
    {
        $major = Major::findOrFail($id);
        $major->delete();

        return redirect()->route('major-index')->with('success', 'Data jurusan berhasil dihapus!');
    }
}

