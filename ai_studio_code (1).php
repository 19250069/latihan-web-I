<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran - Elite Edition</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #fff0f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 900px; 
            background-color: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(255, 182, 193, 0.5);
            border: 5px solid #ffb6c1;
        }
        header {
            background-color: #ffb6c1;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }
        .main-content { display: flex; min-height: 400px; }
        nav {
            width: 25%;
            background-color: #fff5f8;
            padding: 30px 20px;
            border-right: 3px dashed #ffb6c1;
        }
        nav ul { list-style: none; padding: 0; }
        nav ul li a { text-decoration: none; color: #ff69b4; font-weight: bold; }
        
        article { width: 75%; padding: 40px; color: #555; }
        h2 { color: #ff69b4; border-bottom: 3px solid #ffe4e1; padding-bottom: 5px; }

        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="tel"], input[type="date"], input[type="number"], textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #ffe4e1;
            border-radius: 10px;
            box-sizing: border-box;
        }
        .radio-group { margin-top: 5px; }
        .btn-container { margin-top: 20px; }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-kirim { background-color: #ffb6c1; color: white; }
        .btn-kirim:hover { background-color: #ff8da1; }
        .btn-reset { background-color: #f0f0f0; color: #777; margin-left: 10px; text-align: center; }

        .hasil-box {
            background-color: #fff5f8;
            padding: 20px;
            border-radius: 15px;
            border: 2px solid #ffb6c1;
            margin-top: 20px;
        }

        footer { background-color: #ffb6c1; color: white; text-align: center; padding: 15px; font-size: 0.9em; }

        @media (max-width: 600px) {
            .main-content { flex-direction: column; }
            nav, article { width: 100%; border-right: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Orang Beriman ✨</h1>
    </header>

    <div class="main-content">
        <nav>
            <ul>
                <li><a href="<?php echo $_SERVER['PHP_SELF']; ?>">🔄 REGISTRATION</a></li>
            </ul>
        </nav>

        <article>
            <?php if ($_SERVER["REQUEST_METHOD"] <> "POST") : ?>
                <h2>Lengkapi Data Berimanmu?</h2>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap:</label>
                        <input type="text" id="nama" name="nama" placeholder="Contoh: Rafli Ganteng" required>
                    </div>

                    <div class="form-group">
                        <label for="no_hp">Nomor HP:</label>
                        <input type="tel" id="no_hp" name="no_hp" placeholder="0812xxxx" required>
                    </div>

                    <div class="form-group">
                        <label for="ttl">Tanggal Lahir:</label>
                        <input type="date" id="ttl" name="ttl" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin:</label>
                        <div class="radio-group">
                            <input type="radio" id="laki" name="jk" value="Laki-laki" required> Laki-laki
                            <input type="radio" id="perempuan" name="jk" value="Perempuan" style="margin-left:15px;"> Perempuan
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat:</label>
                        <textarea id="alamat" name="alamat" rows="2" placeholder="Alamat lengkap..." required></textarea>
                    </div>

                    <h2 style="margin-top: 30px;">Input Nilai Tugas</h2>
                    
                    <div class="form-group">
                        <label for="n1">Nilai Tugas 1:</label>
                        <input type="number" id="n1" name="nilai_tugas_1" min="0" max="100" required>
                    </div>

                    <div class="form-group">
                        <label for="n2">Nilai Tugas 2:</label>
                        <input type="number" id="n2" name="nilai_tugas_2" min="0" max="100" required>
                    </div>

                    <div class="btn-container">
                        <button type="submit" name="proses" class="btn btn-kirim">Simpan Data ✔️</button>
                        <button type="reset" class="btn btn-reset">Reset</button>
                    </div>
                </form>

            <?php else : ?>
                <?php
                // Menangkap data POST
                $nama   = isset($_POST['nama']) ? $_POST['nama'] : '';
                $no_hp  = isset($_POST['no_hp']) ? $_POST['no_hp'] : '';
                $ttl    = isset($_POST['ttl']) ? $_POST['ttl'] : '';
                $jk     = isset($_POST['jk']) ? $_POST['jk'] : '';
                $alamat = isset($_POST['alamat']) ? $_POST['alamat'] : '';
                $nilai1 = isset($_POST['nilai_tugas_1']) ? (float)$_POST['nilai_tugas_1'] : 0;
                $nilai2 = isset($_POST['nilai_tugas_2']) ? (float)$_POST['nilai_tugas_2'] : 0;
                $total  = $nilai1 + $nilai2;
                ?>

                <h2>Hasil Pendaftaran</h2>
                <div class="hasil-box">
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($nama); ?></p>
                    <p><strong>No HP:</strong> <?php echo htmlspecialchars($no_hp); ?></p>
                    <p><strong>Tanggal Lahir:</strong> <?php echo htmlspecialchars($ttl); ?></p>
                    <p><strong>Jenis Kelamin:</strong> <?php echo htmlspecialchars($jk); ?></p>
                    <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($alamat)); ?></p>
                    <hr style="border: 1px dashed #ffb6c1;">
                    <p>Nilai Tugas 1: <?php echo $nilai1; ?></p>
                    <p>Nilai Tugas 2: <?php echo $nilai2; ?></p>
                    <p style="font-size: 1.2em; color: #ff69b4;"><strong>Total Nilai: <?php echo $total; ?></strong></p>
                </div>

                <div class="btn-container">
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-reset"> Kembali ke Form</a>
                </div>
            <?php endif; ?>

        </article>
    </div>

    <footer>
        <p>© 2026 - GANTENGG Management System</p>
    </footer>
</div>

</body>
</html>