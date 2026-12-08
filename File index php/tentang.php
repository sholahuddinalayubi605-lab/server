<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami - KreasiWeb</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="navbar">
    <div class="container nav-inner">
      <a href="index.php" class="brand">Kreasi<span>Web</span></a>
      <ul class="nav-links">
        <li><a href="index.php">Beranda</a></li>
        <li><a href="tentang.php" class="active">Tentang</a></li>
        <li><a href="kontak.php">Kontak</a></li>
      </ul>
    </div>
  </header>

  <main>
    <section class="page-header">
      <div class="container">
        <h1>Tentang Kami</h1>
        <p>Kami membantu UMKM, kreator, dan tim kecil menghadirkan website yang fungsional tanpa kerumitan teknis.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="grid-2" style="margin-bottom: 24px;">
          <div class="card">
            <h3>Visi Kami</h3>
            <p>Menjadikan pembuatan halaman web yang profesional terasa sederhana, cepat, dan terjangkau bagi siapa saja.</p>
          </div>
          <div class="card">
            <h3>Misi Kami</h3>
            <p>Menyediakan desain antarmuka yang bersih, mudah dipahami pengunjung, serta fokus pada pesan utama bisnis Anda.</p>
          </div>
        </div>

        <div class="grid-3">
          <div class="card">
            <div class="stat-number">120+</div>
            <h3>Proyek Selesai</h3>
            <p>Berbagai landing page dan website profil telah kami bantu luncurkan.</p>
          </div>
          <div class="card">
            <div class="stat-number">99%</div>
            <h3>Klien Puas</h3>
            <p>Komunikasi jelas dan hasil akhir sesuai kebutuhan pengguna.</p>
          </div>
          <div class="card">
            <div class="stat-number">24/7</div>
            <h3>Dukungan</h3>
            <p>Siap membantu pembaruan konten dan pemeliharaan ringan kapan saja.</p>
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
