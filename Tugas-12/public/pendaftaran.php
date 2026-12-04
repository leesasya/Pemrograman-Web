<?php

// Kompatibilitas tautan detail dari versi sebelumnya.
require dirname(__DIR__) . '/app/functions.php';
$student = find_student(id_from($_GET['id'] ?? null));
redirect('cetak-bukti.php?id=' . $student['id']);
