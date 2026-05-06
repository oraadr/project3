<!DOCTYPE html>
<html>
<head>
    <title>Desa Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hero {
            background: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef') no-repeat center;
            background-size: cover;
            height: 400px;
            color: white;
            display: flex;
            align-items: center;
        }

        .hero-overlay {
            background: rgba(0,0,0,0.5);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .card:hover {
            transform: scale(1.05);
            transition: 0.3s;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Desa Digital</a>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
  <div class="hero-overlay">
    <div class="container text-center">
      <h1 class="display-4">Selamat Datang di Desa Kami</h1>
      <p>Sistem Informasi Desa Cimanggis</p>
      <!-- <a href="/surat" class="btn btn-primary">Buat Surat</a> -->
    </div>
  </div>
</div>

<!-- FITUR -->
<div class="container mt-5">
  <div class="row text-center">

    <div class="col-md-4">
      <div class="card shadow p-3">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="80" class="mx-auto">
        <h4 class="mt-3">Layanan Surat</h4>
        <p>Pembuatan surat otomatis</p>
        <a href="/surat" class="btn btn-outline-primary">Akses</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow p-3">
        <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" width="80" class="mx-auto">
        <h4 class="mt-3">Profil Desa</h4>
        <p>Informasi lengkap desa</p>
        <a href="/profil" class="btn btn-outline-success">Lihat</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow p-3">
        <img src="https://cdn-icons-png.flaticon.com/512/747/747310.png" width="80" class="mx-auto">
        <h4 class="mt-3">Event Desa</h4>
        <p>Kegiatan dan agenda desa</p>
        <a href=s"/event" class="btn btn-outline-warning">Lihat</a>
      </div>
    </div>

  </div>
</div>

<!-- GALERI -->
<div class="container mt-5">
  <h3 class="text-center mb-4">Galeri Desa</h3>

  <div class="row">
    <div class="col-md-4">
      <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-4">
      <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-4">
      <img src="https://images.unsplash.com/photo-1494526585095-c41746248156" class="img-fluid rounded shadow">
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-5">
  © 2026 Desa Digital
</footer>

</body>
</html>