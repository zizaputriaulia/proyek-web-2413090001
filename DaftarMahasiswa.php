<?php
include 'koneksi.php';

// Query dasar menggabungkan 3 tabel menggunakan INNER JOIN
// Ditambahkan ORDER BY FIELD agar urutan baris sesuai dengan gambar soal (Sari lalu Rudi)
$query = "SELECT m.nim, m.nama, m.tempat_lahir, m.tanggal_lahir, f.nama_fakultas, j.nama_jurusan, m.ipk 
          FROM tabel_mahasiswa m
          INNER JOIN tabel_jurusan j ON m.id_jurusan = j.id_jurusan
          INNER JOIN tabel_fakultas f ON j.id_fakultas = f.id_fakultas
          ORDER BY FIELD(m.nim, '13012012', '14005011', '15002032', '15021044', '15003036')";

$keyword = "";
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_POST['keyword']);
    // Jika sedang mencari data, aturan urutan bawaan dinonaktifkan sementara
    $query = "SELECT m.nim, m.nama, m.tempat_lahir, m.tanggal_lahir, f.nama_fakultas, j.nama_jurusan, m.ipk 
              FROM tabel_mahasiswa m
              INNER JOIN tabel_jurusan j ON m.id_jurusan = j.id_jurusan
              INNER JOIN tabel_fakultas f ON j.id_fakultas = f.id_fakultas
              WHERE m.nim LIKE '%$keyword%' OR m.nama LIKE '%$keyword%'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 30px; 
            background-color: #ffffff;
            color: #000000;
        }
        
        /* Teks Deskripsi Soal di bagian atas */
        .deskripsi-soal {
            font-size: 15px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        /* Desain Tabel Utama (Garis hitam tipis) */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
            font-size: 13px;
        }
        table, th, td { 
            border: 1px solid #000000; 
        }
        th, td { 
            padding: 7px 10px; 
            text-align: left; 
        }
        
        /* Memberikan warna latar belakang abu-abu pada judul kolom */
        th { 
            font-weight: normal; 
            background-color: #e6e6e6; 
        }

        /* Memberikan efek warna abu-abu tipis selang-seling pada baris data mahasiswa */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9; 
        }

        /* Navigasi Control Panel Tambah & Cari di bawah tabel */
        .nav-aksi {
            margin-top: 30px;
            padding: 10px;
            background-color: #f5f5f5;
            border: 1px dashed #777;
            font-size: 13px;
        }
        .btn-link {
            text-decoration: none;
            color: blue;
        }
        .btn-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <h2 style="font-weight: normal; font-size: 24px; margin-bottom: 15px;">Soal Latihan</h2>
    
    <div class="deskripsi-soal">
        Buatlah halaman web dengan nama DaftarMahasiswa.php menggunakan PHP dan MySQL, sertakan fungsi untuk menampilkan data, tambah data, pencarian data, edit dan delete. Berikut <b>view</b> daftar mahasiswa yang merupakan relasi antara <b>tabel mahasiswa</b>, <b>tabel jurusan</b> dan <b>tabel fakultas</b>.
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;"><b>NIM</b></th>
                <th style="width: 20%;"><b>Nama</b></th>
                <th style="width: 12%;"><b>Tempat Lahir</b></th>
                <th style="width: 13%;"><b>Tanggal Lahir</b></th>
                <th style="width: 15%;"><b>Fakultas</b></th>
                <th style="width: 20%;"><b>Jurusan</b></th>
                <th style="width: 5%;"><b>IPK</b></th>
                <th style="text-align: center; width: 10%;"><b>Opsi</b></th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['nim']; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['tempat_lahir']; ?></td>
                    <td><?= $row['tanggal_lahir']; ?></td>
                    <td><?= $row['nama_fakultas']; ?></td>
                    <td><?= $row['nama_jurusan']; ?></td>
                    <td><?= number_format($row['ipk'], 2); ?></td>
                    <td style="text-align: center;">
                        <a href="edit.php?nim=<?= $row['nim']; ?>" class="btn-link" style="color: #0066cc;">Edit</a> | 
                        <a href="hapus.php?nim=<?= $row['nim']; ?>" class="btn-link" style="color: #cc0000;" onclick="return confirm('Hapus data ini?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" style="text-align:center; color: #555;">Data tidak ditemukan</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="nav-aksi">
        <b>Panel Navigasi Fitur:</b> 
        <a href="tambah.php" class="btn-link" style="font-weight: bold; color: green;">[+] Tambah Data Baru</a>
        <span style="margin: 0 20px;">|</span>
        <form method="POST" action="" style="display: inline;">
            <input type="text" name="keyword" placeholder="Ketik NIM / Nama..." value="<?= htmlspecialchars($keyword); ?>" style="padding: 2px 5px;">
            <button type="submit" name="cari" style="cursor:pointer;">Cari Data</button>
            <?php if($keyword != ""): ?>
                <a href="DaftarMahasiswa.php" style="color: red; margin-left: 5px; text-decoration: none;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

</body>
</html>