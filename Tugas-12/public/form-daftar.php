<?php

require dirname(__DIR__) . '/app/functions.php';
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
page_header('Form Pendaftaran Mahasiswa');
?>
<p>Isi biodata berikut. Pas foto boleh dikosongkan.</p>
<form action="simpan.php" method="post" enctype="multipart/form-data" class="data-form">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
    <div class="field">
        <label for="nama">Nama lengkap *</label>
        <input id="nama" name="nama" maxlength="100" value="<?= e($old['nama'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label for="email">Alamat email *</label>
        <input id="email" name="email" type="email" maxlength="150" value="<?= e($old['email'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label for="telepon">Nomor telepon / WA *</label>
        <input id="telepon" name="telepon" type="tel" maxlength="20" value="<?= e($old['telepon'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label for="tanggal_lahir">Tanggal lahir *</label>
        <input id="tanggal_lahir" name="tanggal_lahir" type="date" max="<?= date('Y-m-d') ?>" value="<?= e($old['tanggal_lahir'] ?? '') ?>" required>
    </div>
    <div class="field">
        <label for="jenis_kelamin">Jenis kelamin *</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="">Pilih jenis kelamin</option>
            <?php foreach (['Laki-laki', 'Perempuan'] as $gender): ?>
                <option value="<?= e($gender) ?>" <?= ($old['jenis_kelamin'] ?? '') === $gender ? 'selected' : '' ?>><?= e($gender) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="foto">Upload pas foto (JPG/PNG)</label>
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,.jpg,.jpeg,.png">
        <small>Opsional. Maksimal 2 MB dan 4096 x 4096 piksel.</small>
    </div>
    <div class="field field-wide">
        <label for="alamat">Alamat lengkap *</label>
        <textarea id="alamat" name="alamat" rows="4" maxlength="500" required><?= e($old['alamat'] ?? '') ?></textarea>
    </div>
    <div class="form-actions field-wide">
        <a href="index.php">Kembali ke dashboard</a>
        <button type="submit">Simpan pendaftaran</button>
    </div>
</form>
<?php page_footer(); ?>
