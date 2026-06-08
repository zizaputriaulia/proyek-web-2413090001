<?php
include 'koneksi.php';

if(!isset($_GET['nim'])) { header("Location: DaftarMahasiswa.php"); exit; }
$nim = mysqli_real_escape_string($conn, $_GET['nim']);

$get_mhs = mysqli_query($conn, "SELECT * FROM tabel_mahasiswa WHERE nim='$nim'");
$mhs = mysqli_fetch_assoc($get_mhs);

if (isset($_POST['update'])) {
    $nama          = mysqli_real_escape_string($conn, $_POST['nama']);
    $tempat_lahir  = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $id_jurusan    = $_POST['id_jurusan'];
    $ipk           = $_POST['ipk'];

    $update = "UPDATE tabel_mahasiswa SET nama='$nama', tempat_lahir='$tempat_lahir', tanggal_lahir='$tanggal_lahir', id_jurusan='$id_jurusan', ipk='$ipk' WHERE nim='$nim'";
    if (mysqli_query($conn, $update)) {
        header("Location: DaftarMahasiswa.php");
        exit;
    }
}

$jurusan_list = mysqli_query($conn, "SELECT id_jurusan, nama_jurusan FROM tabel_jurusan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Data Mahasiswa</title>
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
    <h3>Edit Mahasiswa</h3>
    <form method="POST" action="">
        <div class="row-input"><label>NIM (Kunci)</label><input type="text" value="<?= $mhs['nim']; ?>" disabled></div>
        <div class="row-input"><label>Nama</label><input type="text" name="nama" value="<?= htmlspecialchars($mhs['nama']); ?>" required></div>
        <div class="row-input"><label>Tempat Lahir</label><input type="text" name="tempat_lahir" value="<?= htmlspecialchars($mhs['tempat_lahir']); ?>"></div>
        <div class="row-input"><label>Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="<?= $mhs['tanggal_lahir']; ?>" required></div>
        <div class="row-input">
            <label>Jurusan</label>
            <select name="id_jurusan" required>
                <?php while($j = mysqli_fetch_assoc($jurusan_list)): ?>
                    <option value="<?= $j['id_jurusan']; ?>" <?= $j['id_jurusan'] == $mhs['id_jurusan'] ? 'selected' : ''; ?>><?= $j['nama_jurusan']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="row-input"><label>IPK</label><input type="number" step="0.01" name="ipk" value="<?= $mhs['ipk']; ?>"></div>
        <button type="submit" name="update" style="padding: 7px; background: #ffc107; color: black; border: none; border-radius: 3px; cursor: pointer; font-weight: bold;">Update</button>
        <a href="DaftarMahasiswa.php" style="margin-left: 10px; color: #555; text-decoration: none; font-size: 14px;">Batal</a>
    </form>
</div>

</body>
</html>