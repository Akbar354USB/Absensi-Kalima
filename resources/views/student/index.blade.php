@extends('backend.master')

@section('title-header')
    <h1>Data Siswa</h1>
@endsection

@section('content')
<div class="row">
<div class="col-12 col-md-4 col-lg-4">
    @if(session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif
    <div class="card">
        <div class="card-body">
            <div class="section-title mt-0">Tambah Data Siswa</div>

            <!-- arahkan action ke route penyimpanan -->
            <form action="{{ route('student-store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nis</label>
                    <input type="text" class="form-control" name="nis" value="{{ old('nis') }}">
                    @error('nis')
                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name') }}">
                    @error('name')
                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                      <label>Jenis Kelamin</label>
                      <select class="form-control form-control-lg" name="gender">
                        <option value="Laki-Laki">Laki-Laki</option>
                        <option value="Perempuan">Perempuan</option>
                      </select>
                    </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Kelas</label>
                            <select class="form-control form-control-sm" name="class_id">
                                @foreach ($class as $item)
                                <option value="{{ $item->id }}">{{ $item->class_name }}</option>
                                @endforeach
                            </select>
                            @error('class_id')
                            <span class="text-danger">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror 
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" class="form-control" name="address" value="{{ old('address') }}">
                    @error('address')
                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>


        <div class="col-12 col-md-8 col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="section-title mt-0">Data Siswa

                    <form class="form-inline float-right mb-2">
                        <div class="search-element">
                          <input class="form-control" type="search" placeholder="Search" aria-label="Search" data-width="250" value="" name="nama">
                          <button class="btn" type="submit"><i class="fas fa-search"></i></button>
                          <div class="search-backdrop"></div>
                        </div>
                      </form>

                </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">NO</th>
                                <th scope="col">Nis</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Jenis Kelamin</th>
                                <th scope="col">Kelas</th>
                                <th scope="col">Barkode</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($student as $key => $item)
                            <tr>
                                <th scope="row">{{ $key+1 }}</th>
                                <td>{{ $item->nis }}</td>
                                <td>{{ $item->name }}</td>  
                                <td>{{ $item->gender }}</td>
                                <td>{{ $item->class->class_name }}</td>
                                <td>
                                    @php
                                        // Bentuk nama file barcode sesuai pola penyimpananmu
                                        $pattern = public_path('barcodes/*_' . $item->nis . '.*');
                                        $files = glob($pattern);
                                        $barcodeUrl = count($files) > 0 ? asset('barcodes/' . basename($files[0])) : null;
                                    @endphp

                                    @if ($barcodeUrl)
                                        <img src="{{ $barcodeUrl }}" alt="Barcode {{ $item->name }}" width="100">
                                    @else
                                        <span class="text-danger">Tidak ada barcode</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- Tombol Download -->
                                    <a href="{{ route('student-download', $item->id) }}" class="btn btn-icon btn-success">
                                        <i class="fa fa-download"></i>
                                    </a>
                                    <form action="{{ route('student-delete', $item->id) }}" method="post" style="display: inline" class="form-check-inline">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-icon btn-danger" type="submit"><i class="fa fa-lg fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                            {{-- tag menambahkan pagination --}}
                <div class="mt-2 float-right">
                    {{-- {{ $siswa->links('vendor.pagination.bootstrap-4') }} --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection