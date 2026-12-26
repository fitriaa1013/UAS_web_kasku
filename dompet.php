<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_dompet'];
    $jenis = $_POST['jenis'];
    $saldo = (int)$_POST['saldo'];
    mysqli_query($conn, "INSERT INTO dompet (nama_dompet, jenis, saldo) VALUES ('$nama', '$jenis', $saldo)");
    header("Location: dompet.php");
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM dompet WHERE id_dompet = $id");
    header("Location: dompet.php");
}

$rows = mysqli_query($conn, "SELECT * FROM dompet ORDER BY id_dompet DESC");
?>