<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <title>Tambah Data Siswa</title>
  </head>
  <body>
    <div class="container mt-5">
      <h3 class="mb-4">Tambah Data Siswa</h3>

      <!-- FORM MULAI -->
      <form action="{{ route('siswas.store') }}" method="POST">
        @csrf

        <div class="form-group">
          <label>NIS</label>
          <input type="text" name="nis" class="form-control" placeholder="Masukan NIS" value="{{ old('nis') }}">
          @error('nis')
          <span class="text-danger"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" placeholder="Masukan Nama" value="{{ old('nama') }}">
          @error('nama')
          <span class="text-danger"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        <div class="form-group">
          <label>Kelas</label>
          <input type="text" name="kelas" class="form-control" placeholder="Masukan Kelas" value="{{ old('kelas') }}">
          @error('kelas')
          <span class="text-danger"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        <div class="form-group">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" placeholder="Masukan Alamat">{{ old('alamat') }}</textarea>
          @error('alamat')
          <span class="text-danger"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
      </form>
      <!-- FORM SELESAI -->
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
  </body>
</html>
