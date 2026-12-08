<?php
$terkirim = false;
$nama = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pesan = trim($_POST['pesan'] ?? '');

  if ($nama !== '' && $email !== '' && $pesan !== '') {
    $terkirim = true;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak - KreasiWeb</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="navbar">
    <div class="container nav-inner">
      <a href="index.php" class="brand">Kreasi<span>Web</span></a>
      <ul class="nav-links">
        <li><a href="index.php">Beranda</a></li>
        <li><a href="tentang.php">Tentang</a></li>
        <li><a href="kontak.php" class="active">Kontak</a></li>
      </ul>
    </div>
  </header>

  <main>
    <section class="page-header">
      <div class="container">
        <h1>Hubungi Kami</h1>
        <p>Punya pertanyaan atau ingin berdiskusi tentang proyek Anda? Kirimkan pesan melalui formulir di bawah ini.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="grid-2">
          <div class="card">
            <?php if ($terkirim): ?>
              <div class="alert-success">
                Terima kasih, <strong><?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?></strong>! Pesan Anda telah kami terima.
              </div>
            <?php endif; ?>

            <form method="post" action="kontak.php">
              <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="nama@email.com" required>
              </div>
              <div class="form-group">
                <label for="pesan">Pesan</label>
                <textarea id="pesan" name="pesan" rows="4" placeholder="Tulis pesan Anda di sini..." required></textarea>
              </div>
              <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </form>
          </div>

          <div class="card">
            <h3>Informasi Kontak</h3>
            <p>Anda juga dapat menghubungi kami langsung melalui saluran berikut:</p>
            <ul class="info-list">
              <li>
                <strong>Email</strong>
                <span>halo@kreasiweb.id</span>
              </li>
              <li>
                <strong>Telepon / WhatsApp</strong>
                <span>+62 812-3456-7890</span>
              </li>
              <li>
                <strong>Alamat</strong>
                <span>Jl. Merdeka No. 10, Jakarta</span>
              </li>
            </ul>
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
