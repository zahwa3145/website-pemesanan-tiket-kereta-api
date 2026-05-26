<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php';
$id = (int)$_GET['id'];
$stmt = $conn->prepare("DELETE FROM tabel_pemesanan WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();
$conn->close();
header("Location: dashboard.php");
exit;
?>