<?php
include 'koneksi.php';

if (isset($_GET['nim'])) {
    $nim = mysqli_real_escape_string($conn, $_GET['nim']);
    $delete = "DELETE FROM tabel_mahasiswa WHERE nim='$nim'";
    
    if (mysqli_query($conn, $delete)) {
        header("Location: DaftarMahasiswa.php");
        exit;
    }
}
header("Location: DaftarMahasiswa.php");
?>