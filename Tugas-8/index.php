<?php
require __DIR__ . '/functions.php';
page_header('Pendaftaran Siswa Baru');
?>
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-copy">
        <span class="tag">PENERIMAAN SISWA BARU</span>
        <h1 id="hero-title">Langkah awal.<br><span>Masa depan</span><br>penuh peluang.</h1>
        <p>Temukan potensi, tumbuhkan keterampilan, dan bangun masa depanmu bersama SMK Nusantara.</p>
        <div class="hero-actions"><a class="button button-yellow" href="../Tugas-9/form-daftar.php">Daftar Baru <span aria-hidden="true">↗</span></a><a class="hero-secondary" href="#tentang">Kenali sekolah kami <span aria-hidden="true">↓</span></a></div>
        <div class="hero-footnote"><span class="mini-line"></span>Pendaftaran online. Mudah dari mana saja.</div>
    </div>
    <div class="hero-visual"><img src="assets/campus.svg" width="720" height="530" alt="Ilustrasi sekolah SMK Nusantara dengan taman dan gedung berwarna biru">
        <div class="visual-caption"><span class="caption-icon" aria-hidden="true">↗</span><div>Tempat bertumbuh.<small>Siap untuk langkah selanjutnya.</small></div></div>
    </div>
</section>
<div class="service-strip" aria-label="Kemudahan pendaftaran">
    <div><span class="service-icon" aria-hidden="true">01</span><p>Daftar dari mana saja<small>Semua dalam satu formulir online</small></p></div>
    <div><span class="service-icon" aria-hidden="true">02</span><p>Biodata mudah dikelola<small>Periksa dan perbarui data siswa</small></p></div>
    <a href="../Tugas-9/list-siswa.php"><span class="service-icon" aria-hidden="true">↗</span><p>Lihat pendaftar<small>Temukan data yang sudah tersimpan</small></p><span class="strip-arrow" aria-hidden="true">→</span></a>
</div>
<section id="tentang" class="about-section">
    <div class="section-intro"><span class="eyebrow">KENALI SMK NUSANTARA</span><h2>Belajar hari ini.<br>Siap untuk esok hari.</h2></div>
    <div class="about-copy"><p>Setiap siswa punya potensi untuk berkembang. Di SMK Nusantara, perjalanan itu dimulai dengan semangat belajar, keterampilan, dan keberanian mencoba hal baru.</p>
    <p class="muted">Melalui PPDB Online, langkah pertamamu jadi lebih mudah. Lengkapi biodata, simpan pendaftaran, dan periksa kembali datamu dalam satu tempat.</p></div>
</section>
<section id="panduan" class="guide-section" aria-labelledby="guide-title">
    <div class="guide-heading"><span class="eyebrow">MUDAH, DARI AWAL</span><h2 id="guide-title">Tiga langkah untuk memulai.</h2><p>Siapkan biodatamu. Kami bantu sisanya.</p></div>
    <ol class="guide-steps">
        <li><span class="step-number">01</span><div><h3>Isi biodata diri</h3><p>Lengkapi nama, alamat, jenis kelamin, agama, dan sekolah asal.</p></div></li>
        <li><span class="step-number">02</span><div><h3>Periksa &amp; kirim</h3><p>Pastikan isianmu benar, lalu klik Daftar untuk menyimpan data.</p></div></li>
        <li><span class="step-number">03</span><div><h3>Lihat pendaftaranmu</h3><p>Buka halaman pendaftar untuk melihat dan memperbarui biodata.</p></div></li>
    </ol>
</section>
<section class="bottom-cta"><div><span class="eyebrow">GILIRANMU SEKARANG</span><h2>Siap membuka lembaran baru?</h2><p>Mulai perjalananmu bersama SMK Nusantara.</p></div><a class="button button-yellow" href="../Tugas-9/form-daftar.php">Mulai pendaftaran <span aria-hidden="true">↗</span></a></section>
<?php page_footer(); ?>
