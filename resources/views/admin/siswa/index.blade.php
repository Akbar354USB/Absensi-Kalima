<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <title>Data Siswa</title>
  </head>
  <body>
    <div class="container mt-5">
      <h3 class="mb-3">Daftar Data Siswa</h3>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">+ Tambah Siswa</a>

      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Alamat</th>
            <th>Barcode</th>
            <th width="150px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($siswas as $index => $siswa)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $siswa->nis }}</td>
            <td>{{ $siswa->nama }}</td>
            <td>{{ $siswa->kelas }}</td>
            <td>{{ $siswa->alamat }}</td>
            <td>
                    {!! DNS1D::getBarcodeHTML($siswa->barcode, 'C39') !!}
                    <div>{{ $siswa->barcode }}</div>
            </td>
            <td>
              <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-sm btn-warning">Edit</a>

              <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" style="display:inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
              </form>

               {{-- @if($siswa->barcode) --}}
                    <a href="{{ route('siswa.downloadBarcode', $siswa->id) }}" class="btn btn-success btn-sm">
                        Download Barcode
                    </a>
                {{-- @endif --}}
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center">Belum ada data siswa</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
  </body>
</html>
