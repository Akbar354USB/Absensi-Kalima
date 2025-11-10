<?php

namespace App\Http\Controllers;

use App\Models\Clas;
use App\Models\Major;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $major = Major::all();
        $query = Clas::query();
        $class = $query->orderBy('id', 'desc')->paginate(10);

        return view('class.index', compact('class','major'));
    }

    public function store(Request $request)
    {
        // validasi input
        // $request->validate([
        //     'class_code' => 'required|unique:majors,major_code|max:10',
        //     'class_name' => 'required|string|max:100',
        // ]);

        // simpan data ke database
        // Clas::create([
        //     'class_code' => $request->class_code,
        //     'class_name' => $request->class_name,
        // ]);

        Clas::create($request->all());

        return redirect()->back()->with('success', 'Data Kelas berhasil ditambahkan!');
    }
}
