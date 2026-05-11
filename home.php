<?php $ukuleles = $ukuleles ?? []; $testimonials = $testimonials ?? []; ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">✦ Toko Ukulele Premium Indonesia</div>
    <h1>Temukan Suara<br><em>Jiwamu</em></h1>
    <p>Koleksi ukulele pilihan dari kayu terbaik dunia. Cocok untuk pemula hingga musisi profesional.</p>
    <div class="hero-buttons">
      <a href="#produk" class="btn btn-primary">Lihat Koleksi</a>
      <a href="#pesan" class="btn btn-secondary">Konsultasi Gratis</a>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="about" id="tentang">
  <div class="about-text">
    <div class="section-eyebrow">Tentang Kami</div>
    <h2>Passion untuk <span>Musik Hawaii</span></h2>
    <p>Sejak 2010, kami telah mendedikasikan diri untuk menghadirkan ukulele berkualitas tinggi ke tangan para pecinta musik Indonesia. Setiap instrumen yang kami jual dipilih dengan cermat dari pengrajin terpercaya.</p>
    <p>Kami percaya bahwa ukulele bukan sekadar alat musik — ia adalah jembatan antara budaya, emosi, dan kebahagiaan yang sederhana namun mendalam.</p>
    <div class="about-stats">
      <div class="stat-box">
        <div class="number">500+</div>
        <div class="label">Ukulele Terjual</div>
      </div>
      <div class="stat-box">
        <div class="number">98%</div>
        <div class="label">Pelanggan Puas</div>
      </div>
      <div class="stat-box">
        <div class="number">15</div>
        <div class="label">Brand Koleksi</div>
      </div>
      <div class="stat-box">
        <div class="number">14</div>
        <div class="label">Tahun Pengalaman</div>
      </div>
    </div>
  </div>
  <div class="about-visual">
    <img src="assets/css/images/ukuleleshop.png" alt="Koleksi Ukulele">
    <div class="about-badge">
      <div class="year">2010</div>
      <div class="since">Since</div>
    </div>
  </div>
</section>

<!-- PRODUCTS -->
<section class="products" id="produk">
  <div class="section-header">
    <div class="section-eyebrow">✦ Koleksi Kami</div>
    <h2>Temukan Ukulele<br>yang Sempurna</h2>
    <p>Dari soprano yang ceria hingga baritone yang dalam — setiap nada punya ceritanya sendiri.</p>
  </div>

  <div class="grid">
    <?php foreach ($ukuleles as $uk): ?>
    <div class="card">
      <div class="card-badge"><?= htmlspecialchars($uk['badge']) ?></div>
      <div class="card-img">
        <img src="assets/css/images/<?= htmlspecialchars($uk['gambar']) ?>" alt="<?= htmlspecialchars($uk['nama']) ?>">
      </div>
      <div class="card-body">
        <div class="card-category"><?= htmlspecialchars($uk['kategori']) ?></div>
        <h3><?= htmlspecialchars($uk['nama']) ?></h3>
        <p class="desc"><?= htmlspecialchars($uk['deskripsi']) ?></p>
        <div class="card-footer">
          <div class="price"><?= htmlspecialchars($uk['harga']) ?></div>
          <a href="#pesan" class="btn-card">Pesan</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- BOOKING -->
<section class="booking" id="pesan">
  <div class="booking-container">
    <div class="section-eyebrow" style="color:#d4a843">✦ Pemesanan</div>
    <h2>Pesan Sekarang</h2>
    <p>Isi formulir di bawah dan tim kami akan menghubungi Anda dalam 1×24 jam untuk konfirmasi dan konsultasi gratis.</p>

    <form class="booking-form" action="#" method="POST">
      <div class="form-row">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="tel" name="telepon" placeholder="Nomor WhatsApp" required>
      </div>
      <input type="email" name="email" placeholder="Alamat Email" required>
      <select name="produk" required>
        <option value="" disabled selected>— Pilih Produk —</option>
        <?php foreach ($ukuleles as $uk): ?>
        <option value="<?= htmlspecialchars($uk['nama']) ?>"><?= htmlspecialchars($uk['nama']) ?> — <?= htmlspecialchars($uk['harga']) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="text" name="kota" placeholder="Kota Pengiriman">
      <button type="submit"><i class="fas fa-music" style="margin-right:8px"></i>Kirim Pesanan</button>
    </form>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials" id="ulasan">
  <div class="section-header">
    <div class="section-eyebrow">✦ Ulasan Pelanggan</div>
    <h2>Kata Mereka</h2>
    <p>Ratusan musisi telah mempercayakan pilihan ukulele mereka kepada kami.</p>
  </div>

  <div class="testi-grid">
    <?php foreach ($testimonials as $t): ?>
    <div class="testi-card">
      <div class="stars"><?= str_repeat('★', $t['bintang']) ?></div>
      <p>"<?= htmlspecialchars($t['ulasan']) ?>"</p>
      <div class="testi-author">
        <div class="author-avatar"><?= htmlspecialchars($t['inisial']) ?></div>
        <div class="author-info">
          <div class="name"><?= htmlspecialchars($t['nama']) ?></div>
          <div class="role"><?= htmlspecialchars($t['peran']) ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
