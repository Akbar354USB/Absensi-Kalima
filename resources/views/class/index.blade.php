@extends('backend.master')

@section('title-header')
    <h1>Data Kelas</h1>
@endsection

@section('content')
<div class="row">
<div class="col-12 col-md-5 col-lg-5">
    @if(session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif
    <div class="card">
        <div class="card-body">
            <div class="section-title mt-0">Tambah Data Kelas</div>

            <!-- arahkan action ke route penyimpanan -->
            <form action="{{ route('class-store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Kode Kelas</label>
                    <input type="text" class="form-control" name="class_code" value="{{ old('class_code') }}">
                    @error('class_code')
                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Kelas</label>
                    <input type="text" class="form-control" name="class_name" value="{{ old('class_name') }}">
                    @error('class_name')
                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Pilih Jurusan</label>
                        <select class="form-control form-control-sm" name="major_id">
                            @foreach ($major as $item)
                            <option value="{{ $item->id }}">{{ $item->major_name }}</option>
                            @endforeach
                        </select>
                            @error('major_id')
                            <span class="text-danger">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>


        <div class="col-12 col-md-7 col-lg-7">
        <div class="card">
            <div class="card-body">
                <div class="section-title mt-0">Data Kelas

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
                                <th scope="col">Kode Kelas</th>
                                <th scope="col">Kelas</th>
                                <th scope="col">Jurusan</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($class as $key => $item)
                            <tr>
                                <th scope="row">{{ $key+1 }}</th>
                                <td>{{ $item->class_code }}</td>
                                <td>{{ $item->class_name }}</td>
                                <td>{{ $item->major->major_name }}</td>
                                <td>
                                    {{-- <a href="#" class="btn btn-icon btn-info"><i class="fas fa-times"></i></a> --}}
                                    <form action="" method="post" style="display: inline" class="form-check-inline">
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