<!DOCTYPE html>  
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Terracotta Garden</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #fffaf5 0%, #f7eee8 100%), url('{{ asset("images/pohon.jpg") }}');
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    color: #4b3a2f;
  }

  .login-card {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    padding: 50px 40px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
    max-width: 420px;
    width: 100%;
    text-align: center;
    backdrop-filter: blur(6px);
    animation: fadeIn 1.2s ease;
  }

  .logo {
    font-size: 45px;
    margin-bottom: 10px;
  }

  h4 {
    font-weight: 600;
    color: #7c3f24;
    margin-bottom: 30px;
  }

  label {
    font-weight: 500;
    color: #7c3f24;
    text-align: left;
    display: block;
  }

  .form-control {
    border-radius: 10px;
    border: 1px solid #d7b8a5;
  }

  .form-control:focus {
    border-color: #b86942;
    box-shadow: 0 0 0 0.15rem rgba(184,105,66,0.25);
  }

  .btn-terracotta {
    background-color: #b86942;
    border: none;
    color: white;
    font-weight: 500;
    border-radius: 10px;
    transition: all 0.3s ease;
  }

  .btn-terracotta:hover {
    background-color: #8a4c2f;
    transform: translateY(-2px);
  }

  small b {
    color: #a3563a;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>

<body>

<div class="login-card">
  <div class="logo">˚‧｡⋆🌻⋆｡‧˚</div>
  <h4>Login ke <span style="color:#b86942;">Terracotta Garden</span></h4>

  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <form action="{{ route('login.process') }}" method="POST">
    @csrf
    <div class="mb-3 text-start">
      <label>Username</label>
      <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
    </div>
    <div class="mb-3 text-start">
      <label>Password</label>
      <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
    </div>
    <div class="d-grid mb-3">
      <button type="submit" class="btn btn-terracotta">🌸 Login</button>
    </div>
  </form>

  <small>Gunakan username: <b>admin</b> dan password: <b>12345</b></small>
</div>

</body>
</html>
