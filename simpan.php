<?php
require 'koneksi.php';

$nama     = $_POST['nama'];
$tanggal  = $_POST['tanggal'];
$asal     = $_POST['asal'];
$tujuan   = $_POST['tujuan'];
$kelas    = $_POST['kelas'];
$jumlah   = (int)$_POST['jumlah'];

$harga = [
    'Ekonomi'  => 100000,
    'Bisnis'   => 200000,
    'Eksekutif'=> 350000
][$kelas];

$total = $harga * $jumlah;

$stmt = $conn->prepare("INSERT INTO tabel_pemesanan (nama_penumpang, tanggal_pemesanan, kota_asal, kota_tujuan, kelas_tiket, jumlah_tiket, harga, total_harga) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssiii", $nama, $tanggal, $asal, $tujuan, $kelas, $jumlah, $harga, $total);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: index.php?sukses=1");
exit;
?>