<?php
$halamanPublik = true;
require_once __DIR__ . '/../src/bootstrap.php';

Auth::keluar();
setPesan('success', 'Kamu sudah keluar');
header('Location: login.php');
exit;
