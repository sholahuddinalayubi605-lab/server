<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda - KreasiWeb</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="navbar">
    <div class="container nav-inner">
      <a href="index.php" class="brand">Kreasi<span>Web</span></a>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Beranda</a></li>
        <li><a href="tentang.php">Tentang</a></li>
        <li><a href="kontak.php">Kontak</a></li>
      </ul>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container">
        <span class="badge">Solusi Digital Sederhana</span>
        <h1>Bangun Kehadiran Online Anda dengan Cepat dan Rapi</h1>
        <p>Tampilan landing page yang bersih, responsif, dan mudah disesuaikan untuk kebutuhan bisnis, portofolio, maupun proyek Anda.</p>
        <div class="actions">
          <a href="kontak.php" class="btn btn-primary">Mulai Sekarang</a>
          <a href="tentang.php" class="btn btn-outline">Pelajari Lebih Lanjut</a>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-title">
          <h2>Keunggulan Utama</h2>
          <p>Dirancang agar ringan, modern, dan nyaman dilihat di semua perangkat.</p>
        </div>
        <div class="grid-3">
          <div class="card">
            <div class="icon-box">01</div>
            <h3>Cepat &amp; Ringan</h3>
            <p>Tanpa library berat sehingga halaman dimuat dengan sangat cepat di browser.</p>
          </div>
          <div class="card">
            <div class="icon-box">02</div>
            <h3>Desain Responsif</h3>
            <p>Tata letak otomatis menyesuaikan ukuran layar desktop, tablet, hingga ponsel.</p>
          </div>
          <div class="card">
            <div class="icon-box">03</div>
            <h3>Mudah Dikembangkan</h3>
            <p>Struktur kode PHP dan CSS terpisah dengan rapi agar gampang dimodifikasi.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      &copy; <?php echo date('Y'); ?> KreasiWeb. Dibuat dengan sederhana dan rapi.
    </div>
  </footer>
</body>
</html>
