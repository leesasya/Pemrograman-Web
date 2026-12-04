<?php

require dirname(__DIR__) . '/app/functions.php';
$id = id_from($_GET['id'] ?? null);
$query = db()->prepare('SELECT foto, foto_mime FROM pendaftar WHERE id = ?');
$query->execute([$id]);
$photo = $query->fetch();

if (!$photo || $photo['foto'] === null) {
    fail(404, 'Pas foto tidak tersedia.');
}

header('Content-Type: ' . $photo['foto_mime']);
header('Content-Length: ' . strlen($photo['foto']));
echo $photo['foto'];
