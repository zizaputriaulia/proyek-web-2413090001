<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nim           = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama          = mysqli_real_escape_string($conn, $_POST['nama']);
    $tempat_lahir  = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $id_jurusan    = $_POST['id_jurusan'];
    $ipk           = $_POST['ipk'];

    $insert = "INSERT INTO tabel_mahasiswa (nim, nama, tempat_lahir, tanggal_lahir, id_jurusan, ipk) 
               VALUES ('$nim', '$nama', '$tempat_lahir', '$tanggal_lahir', '$id_jurusan', '$ipk')";
    
    if (mysqli_query($conn, $insert)) {
        header("Location: DaftarMahasiswa.php");
        exit;
    }
}

$jurusan_list = mysqli_query($conn, "SELECT id_jurusan, nama_jurusan FROM tabel_jurusan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-container { width: 350px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        .row-input { margin-bottom: 12px; display: flex; flex-direction: column; }
        label { font-size: 14px; margin-bottom: 4px; font-weight: bold;}
        input, select { padding: 6px; border: 1px solid #aaa; border-radius: 3px; }
    </style>
</head>
<body>

<div class="form-container">
    <h3>Tambah Mahasiswa</h3>
    <form method="POST" action="">
        <div class="row-input"><label>NIM</label><input type="text" name="nim" required></div>
        <div class="row-input"><label>Nama</label><input type="text" name="nama" required></div>
        <div class="row-input"><label>Tempat Lahir</label><input type="text" name="tempat_lahir"></div>
        <div class="row-input"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" required></div>
        <div class="row-input">
            <label>Jurusan</label>
            <select name="id_jurusan" required>
                <option value="">-- Pilih --</option>
                <?php while($j = mysqli_fetch_assoc($jurusan_list)): ?>
                    <option value="<?= $j['id_jurusan']; ?>"><?= $j['nama_jurusan']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="row-input"><label>IPK</label><input type="number" step="0.01" name="ipk" min="0" max="4"></div>
        <button type="submit" name="simpan" style="padding: 7px; background: #28a745; color: white; border: none; border-radius: 3px; cursor: pointer;">Simpan</button>
        <a href="DaftarMahasiswa.php" style="margin-left: 10px; color: #555; text-decoration: none; font-size: 14px;">Kembali</a>
    </form>
</div>

</body>
</html>