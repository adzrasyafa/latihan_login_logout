<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beranda | Terracotta Garden</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #faf7f2;
    background-image: radial-gradient(circle at top left, rgba(184,105,66,0.12), transparent 40%), 
                      radial-gradient(circle at bottom right, rgba(184,105,66,0.1), transparent 50%);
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

  /* === Hero Section === */
  h1 {
    color: #7c3f24;
    font-weight: 600;
    margin-bottom: 20px;
  }

  .lead {
    color: #856e5a;
    font-size: 1.1rem;
  }

  img {
    filter: drop-shadow(0 6px 10px rgba(0,0,0,0.15));
    transition: transform 0.3s ease;
  }
  img:hover {
    transform: scale(1.05);
  }

  /* === Tombol === */
  .btn-terracotta {
    background-color: #b86942;
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 500;
    transition: background-color 0.3s ease;
  }
  .btn-terracotta:hover {
    background-color: #8a4c2f;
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
    <a class="navbar-brand" href="{{ route('beranda') }}">Terracotta Garden</a>
    <div class="d-flex">
      <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
    </div>
  </div>
</nav>

<!-- Konten -->
<div class="container text-center mt-5">
  <h1>Selamat Datang di Terracotta Garden</h1>
  <p class="lead">Temukan pot unik, media tanam, dan bibit tanaman langka untuk memperindah rumahmu 🌿</p>
  <img src="https://cdn-icons-png.flaticon.com/512/619/619034.png" width="220" alt="Terracotta Pot Icon">
  <div class="mt-4">
    <a href="{{ route('login') }}" class="btn btn-terracotta px-4 py-2">Mulai Belanja</a>
  </div>
</div>

<footer>
  <p>&copy; 2025 Terracotta Garden. Semua Hak Dilindungi.</p>
</footer>
</body>
</html>
