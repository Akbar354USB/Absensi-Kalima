@extends('backend.master')

@section('title-header')
    <h1>Data Jurusan</h1>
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
            <div class="section-title mt-0">Tambah Data Jurusan</div>

            <!-- arahkan action ke route penyimpanan -->
            <form action="{{ route('major-store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Kode Jurusan</label>
                    <input type="text" class="form-control" name="major_code" value="{{ old('major_code') }}">
                    @error('major_code')
                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Jurusan</label>
                    <input type="text" class="form-control" name="major_name" value="{{ old('major_name') }}">
                    @error('major_name')
                        <span class="text-danger"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>

        <div class="col-12 col-md-7 col-lg-7">
    <div class="card">
        <div class="card-body">
            <div class="section-title mt-0">Data Jurusan

                {{-- <form class="form-inline float-right mb-2" method="GET" action="{{ route('majors.index') }}">
                    <div class="search-element">
                        <input 
                            class="form-control" 
                            type="search" 
                            placeholder="Cari jurusan..." 
                            aria-label="Search" 
                            data-width="250" 
                            value="{{ request('q') }}" 
                            name="q"
                        >
                        <button class="btn" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form> --}}

            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Kode Jurusan</th>
                        <th scope="col">Nama Jurusan</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($majors as $index => $major)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $major->major_code }}</td>
                            <td>{{ $major->major_name }}</td>
                            <td>
                                <form action="{{ route('major-delete', $major->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Yakin hapus jurusan ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada data jurusan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            {{-- <div class="mt-2 float-right">
                {{ $majors->links('vendor.pagination.bootstrap-4') }}
            </div> --}}
        </div>
    </div>
</div>

    </div>
</div>
@endsection