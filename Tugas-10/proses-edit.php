<?php
require __DIR__ . '/functions.php';
require_post();
$id = siswa_id($_POST['id'] ?? null);
find_siswa($id);
save_siswa($id);
