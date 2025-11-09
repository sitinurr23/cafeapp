<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Menu Café</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #fdf6f0;
      font-family: "Poppins", sans-serif;
    }

    h2 {
      color: #5c4033;
      font-weight: 600;
      margin-bottom: 1.5rem;
    }

    .table {
      background-color: #fffaf5;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    .table thead {
      background-color: #8b5e34;
      color: white;
    }

    .btn-primary {
      background-color: #8b5e34;
      border: none;
    }

    .btn-primary:hover {
      background-color: #a47148;
    }

    .btn-warning {
      background-color: #ffca2c;
      border: none;
      color: #4e2a00;
    }

    .btn-danger {
      background-color: #d9534f;
      border: none;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }

    img {
      border-radius: 8px;
    }

    .header-bar {
      background-color: #f4e1d2;
      border-radius: 12px;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    .header-title {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .header-title img {
      width: 40px;
    }

  </style>
</head>
<body>

<div class="container py-5">

  <div class="header-bar mb-4">
    <div class="header-title">
      <img src="https://cdn-icons-png.flaticon.com/512/924/924514.png" alt="logo">
      <h3 class="m-0">Daftar Menu Café</h3>
    </div>
    <a href="{{ route('makanans.create') }}" class="btn btn-primary">+ Tambah Menu</a>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card">
    <table class="table table-bordered text-center align-middle mb-0">
      <thead>
        <tr>
          <th>No</th>
          <th>Gambar</th>
          <th>Nama</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Deskripsi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($makanans as $makanan)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              @if($makanan->gambar)
                <img src="{{ asset('images/' . $makanan->gambar) }}" width="80">
              @else
                <small>Tidak ada</small>
              @endif
            </td>
            <td class="fw-semibold">{{ $makanan->nama }}</td>
            <td>{{ $makanan->kategori }}</td>
            <td>Rp {{ number_format($makanan->harga, 0, ',', '.') }}</td>
            <td>{{ $makanan->deskripsi }}</td>
            <td>
              <a href="{{ route('makanans.edit', $makanan->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('makanans.destroy', $makanan->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Yakin hapus menu ini?')" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7">Belum ada menu.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>
</body>
</html>
