<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk Penjualan | Terracotta Garden</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #faf7f2;
      color: #4b3a2f;
    }
    .navbar {
      background-color: #b86942 !important;
    }
    .navbar-brand {
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    h2 {
      color: #a3563a;
      font-weight: 600;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    .card {
      border: none;
      border-radius: 16px;
      background-color: #fffaf5;
      transition: all 0.3s ease;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .card-img-top {
      border-bottom: 3px solid #e4b7a0;
      border-radius: 16px 16px 0 0;
    }
    .card-title {
      color: #7c3f24;
      font-weight: 600;
      font-size: 1.1rem;
    }
    .card-text {
      color: #856e5a;
    }
    .btn-terracotta {
      background-color: #b86942;
      color: white;
      border: none;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }
    .btn-terracotta:hover {
      background-color: #8a4c2f;
    }
    footer {
      background-color: #b86942;
      color: white;
      text-align: center;
      padding: 12px 0;
      margin-top: 60px;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('beranda') }}">Terracotta Garden</a>
      <div class="d-flex">
        <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <h2 class="text-center">Daftar Produk Tanaman & Perlengkapan</h2>
    <div class="row justify-content-center">

      {{-- Looping Produk --}}
      @foreach($produk as $item)
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card shadow-sm h-100">
          <img src="{{ $item['foto'] }}" class="card-img-top" alt="{{ $item['nama'] }}" style="height:200px; object-fit:cover;">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title">{{ $item['nama'] }}</h5>
              <p class="card-text text-muted mb-2">{{ $item['harga'] }}</p>
            </div>
            <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-terracotta mt-auto">Lihat Detail</a>
          </div>
        </div>
      </div>
      @endforeach

    </div>
  </div>

  <footer>
    <p>&copy; 2025 Terracotta Garden. Semua Hak Dilindungi.</p>
  </footer>
</body>
</html>
