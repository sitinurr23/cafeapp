<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Menu Café</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fdf6f0;
      font-family: "Poppins", sans-serif;
    }
    h2 {
      color: #5c4033;
      font-weight: 600;
      text-align: center;
    }
    .card {
      background: #fffaf5;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      padding: 25px;
      max-width: 600px;
      margin: 40px auto;
    }
    label {
      color: #4e342e;
      font-weight: 500;
    }
    .btn-primary {
      background-color: #8b5e34;
      border: none;
    }
    .btn-primary:hover {
      background-color: #a47148;
    }
    .btn-secondary {
      background-color: #d3b89e;
      border: none;
    }
  </style>
</head>
<body>
  <div class="container py-4">
    <h2 class="mb-4">Tambah Menu Café</h2>

    <div class="card">
      <form action="{{ route('makanans.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
          <label>Nama Makanan / Minuman</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Kategori</label>
          <input type="text" name="kategori" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Harga</label>
          <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="3" placeholder="contoh: minuman rasa matcha yang menyegarkan..."></textarea>
        </div>
        <div class="mb-3">
          <label>Upload Gambar (opsional)</label>
          <input type="file" name="gambar" class="form-control">
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary px-4">💾 Simpan</button>
          <a href="{{ route('makanans.index') }}" class="btn btn-secondary px-4">Kembali</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
