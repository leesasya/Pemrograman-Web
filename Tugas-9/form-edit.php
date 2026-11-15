<?php
require __DIR__ . '/functions.php';
$siswa = find_siswa(siswa_id($_GET['id'] ?? null));
page_header('Edit Data Siswa');
render_form($siswa, true);
page_footer();
