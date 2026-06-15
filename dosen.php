<?php
/*
    File: dosen.php
    Deskripsi: Website Simple Makanan (Tugas Kelompok Data Dosen - Modifikasi Kuliner)
    Dibuat oleh: Kelompok Informatika Universitas Trilogi
*/

// Simulasi Data Dosen & Makanan Favorit (Integrasi sesuai instruksi tugas)
$daftar_dosen = [
    [
        "nidn" => "0412088901",
        "nama" => "Hendyansyah Putra, M.T.",
        "matkul" => "Teknososiopreneurship / Pemrograman",
        "makanan_fav" => "Gudeg Pawon",
        "deskripsi_makanan" => "Gudeg basah tradisional Yogyakarta dengan rasa manis gurih yang otentik dan legendaris.",
        "gambar" => "https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=400"
    ],
    [
        "nidn" => "0415058502",
        "nama" => "Dr. Ir. Anggoro Setiawan",
        "matkul" => "Arsitektur & Jaringan Komputer",
        "makanan_fav" => "Kopi Joss & Sego Kucing",
        "deskripsi_makanan" => "Kopi hitam lokal yang dicelupkan arang membara, memberikan aroma karamelisasi yang unik khas angkringan.",
        "gambar" => "https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400"
    ],
    [
        "nidn" => "0422119103",
        "nama" => "Riana Amanda, M.Kom.",
        "matkul" => "Analisis Sistem & UI/UX Design",
        "makanan_fav" => "Bakpia Pathok",
        "deskripsi_makanan" => "Kue bakpia legendaris dengan isian kacang hijau lembut dan kulit yang rapuh berlapis.",
        "gambar" => "https://images.unsplash.com/photo-1582298538104-fe2e74c27f59?w=400"
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dosen & Kuliner Favorit</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #fcfaf7;
            color: #333;
            line-height: 1.6;
        }
        header {
            background: linear-gradient(135deg, #8B4513, #D2691E);
            color: white;
            text-align: center;
            padding: 40px 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        header p {
            font-size: 14px;
            opacity: 0.9;
        }
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .grid {
            display: block;
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            overflow: hidden;
            border: 1px solid #eee;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-2px);
        }
        .card-flex {
            display: table;
            width: 100%;
        }
        .card-img {
            display: table-cell;
            width: 30%;
            vertical-align: top;
            background-color: #eaeaea;
        }
        .card-img img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }
        .card-content {
            display: table-cell;
            width: 70%;
            padding: 20px;
            vertical-align: top;
        }
        .badge {
            background-color: #e67e22;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .dosen-name {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .dosen-meta {
            font-size: 12px;
            color: #7f8c8d;
            margin-bottom: 15px;
            border-bottom: 1px dashed #ddd;
            padding-bottom: 10px;
        }
        .food-title {
            font-size: 15px;
            color: #d35400;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .food-desc {
            font-size: 13px;
            color: #555;
        }
        footer {
            text-align: center;
            padding: 20px;
            color: #7f8c8d;
            font-size: 12px;
            margin-top: 5px;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>

    <header>
        <h1>Sistem Informasi Data Dosen & Kuliner Favorit</h1>
        <p>Branch: <strong>Dosen</strong> | Penugasan Kolaborasi Git & PHP Kelompok</p>
    </header>

    <div class="container">
        <div class="grid">
            <?php foreach ($daftar_dosen as $dosen): ?>
                <div class="card">
                    <div class="card-flex">
                        <div class="card-img">
                            <img src="<?php echo $dosen['gambar']; ?>" alt="<?php echo $dosen['makanan_fav']; ?>">
                        </div>
                        <div class="card-content">
                            <span class="badge">NIDN: <?php echo $dosen['nidn']; ?></span>
                            <h2 class="dosen-name"><?php echo $dosen['nama']; ?></h2>
                            <p class="dosen-meta">Mata Kuliah: <?php echo $dosen['matkul']; ?></p>
                            
                            <h3 class="food-title">🍲 Makanan Favorit Rekomendasi:</h3>
                            <p class="food-desc"><strong><?php echo $dosen['makanan_fav']; ?></strong> - <?php echo $dosen['deskripsi_makanan']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Tugas Kelompok Informatika. Di-push melalui Branch Dosen.</p>
    </footer>

</body>
</html>
