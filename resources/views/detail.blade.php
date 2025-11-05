<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Produk | Terracotta Garden</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #faf7f2;
    color: #4b3a2f;
  }

  /* === Navbar === */
  .navbar {
    background-color: #b86942 !important;
  }
  .navbar-brand {
    font-weight: 600;
    letter-spacing: 0.5px;
  }

  /* === Judul Produk === */
  h2 {
    color: #7c3f24;
    font-weight: 600;
  }

  h4 {
    color: #a3563a;
    font-weight: 500;
  }

  /* === Gambar Produk === */
  .img-fluid {
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    background-color: #fffaf5;
  }

  /* === Tombol === */
  .btn-terracotta {
    background-color: #b86942;
    border: none;
    color: white;
    font-weight: 500;
    border-radius: 10px;
    transition: background-color 0.3s ease;
  }
  .btn-terracotta:hover {
    background-color: #8a4c2f;
  }

  .btn-outline-terracotta {
    border: 1px solid #b86942;
    color: #b86942;
    font-weight: 500;
    border-radius: 10px;
    transition: all 0.3s ease;
  }
  .btn-outline-terracotta:hover {
    background-color: #b86942;
    color: white;
  }

  /* === Footer === */
  footer {
    background-color: #b86942;
    color: white;
    text-align: center;
    padding: 10px 0;
    margin-top: 60px;
    font-size: 14px;
  }
</style>
</head>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('produk') }}">Terracotta Garden</a>
    <div class="d-flex">
      <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<!-- Konten Detail Produk -->
<div class="container mt-5">
  <div class="row align-items-start">
    <div class="col-md-5 mb-4">
        <img src="{{ asset($detail['foto']) }}" 
        alt="{{ $detail['nama'] }}" 
        class="img-fluid rounded shadow">
    </div>
    <div class="col-md-7">

      <h2>{{ $detail['nama'] }}</h2>
      <h4 class="text-success">{{ $detail['harga'] }}</h4>
      <p class="mt-3">{{ $detail['deskripsi'] }}</p>

      <div class="mt-4">
        <a href="https://wa.me/62895366522070?text=Halo,%20saya%20ingin%20bertanya%20tentang%20produk%20{{ urlencode($detail['nama']) }}" target="_blank" class="btn btn-outline-terracotta me-2">💬 Tanya Penjual</a>
        <button class="btn btn-terracotta me-2">🛒 Beli Sekarang</button>
        <a href="{{ route('produk') }}" class="btn btn-outline-secondary">⬅ Kembali ke Produk</a>
      </div>
    </div>
  </div>
</div>

<footer>
  <p>&copy; 2025 Terracotta Garden. Semua Hak Dilindungi.</p>
</footer>
</body>
</html>
