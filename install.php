<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalasi Database - Buku Tamu Digital</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e8f5e8 0%, #f0f8f0 100%);
            color: #2d5a2d;
            line-height: 1.6;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(46, 125, 50, 0.3);
        }
        h1 {
            color: #2e7d32;
            text-align: center;
            margin-bottom: 30px;
        }
        .step {
            background: #f9f9f9;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            border-left: 5px solid #4caf50;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }
        .code {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
            overflow-x: auto;
        }
        .btn {
            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }
        .btn:hover {
            background: linear-gradient(135deg, #45a049 0%, #3d8b40 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗄️ Instalasi Database Buku Tamu Digital</h1>
        
        <?php
        require_once 'config.php';
        
        $step = $_GET['step'] ?? '1';
        
        if ($step == '1') {
            echo '<div class="step">';
            echo '<h3>Langkah 1: Persiapan Database</h3>';
            echo '<p>Sebelum menggunakan aplikasi, Anda perlu membuat database terlebih dahulu.</p>';
            echo '<p><strong>Pilihan instalasi:</strong></p>';
            echo '<ol>';
            echo '<li><strong>Manual via phpMyAdmin</strong> - Import file database.sql</li>';
            echo '<li><strong>Otomatis</strong> - Jalankan instalasi otomatis</li>';
            echo '</ol>';
            echo '<a href="?step=2" class="btn">Instalasi Otomatis</a>';
            echo '<a href="?step=manual" class="btn" style="background: #2196f3;">Panduan Manual</a>';
            echo '</div>';
        }
        
        elseif ($step == 'manual') {
            echo '<div class="step">';
            echo '<h3>📋 Panduan Instalasi Manual</h3>';
            echo '<p>Ikuti langkah-langkah berikut untuk instalasi manual:</p>';
            echo '<ol>';
            echo '<li>Buka <strong>phpMyAdmin</strong> di browser (biasanya http://localhost/phpmyadmin)</li>';
            echo '<li>Klik tab <strong>"SQL"</strong> di menu atas</li>';
            echo '<li>Copy dan paste kode SQL berikut:</li>';
            echo '</ol>';
            
            echo '<div class="code">';
            echo htmlspecialchars(file_get_contents('database.sql'));
            echo '</div>';
            
            echo '<ol start="4">';
            echo '<li>Klik tombol <strong>"Go"</strong> untuk menjalankan SQL</li>';
            echo '<li>Database dan tabel akan dibuat otomatis</li>';
            echo '<li>Setelah selesai, <a href="index.php">klik di sini untuk membuka aplikasi</a></li>';
            echo '</ol>';
            echo '<a href="?step=1" class="btn">Kembali</a>';
            echo '</div>';
        }
        
        elseif ($step == '2') {
            echo '<div class="step">';
            echo '<h3>Langkah 2: Instalasi Otomatis</h3>';
            echo '<p>Sistem akan mencoba membuat database dan tabel secara otomatis...</p>';
            echo '</div>';
            
            try {
                // Coba koneksi ke MySQL tanpa database spesifik
                $pdo = new PDO(
                    "mysql:host=" . DB_HOST . ";charset=utf8mb4",
                    DB_USER,
                    DB_PASS,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
                
                // Buat database
                $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
                $pdo->exec("USE " . DB_NAME);
                
                // Buat tabel
                $sql = "CREATE TABLE IF NOT EXISTS tamu (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nama VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL,
                    pesan TEXT NOT NULL,
                    tanggal_kunjungan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                )";
                $pdo->exec($sql);
                
                // Insert data contoh
                $stmt = $pdo->prepare("INSERT IGNORE INTO tamu (id, nama, email, pesan) VALUES (?, ?, ?, ?)");
                $stmt->execute([1, 'Ahmad Wijaya', 'ahmad.wijaya@email.com', 'Mengurus surat keterangan domisili']);
                $stmt->execute([2, 'Siti Nurhaliza', 'siti.nurhaliza@email.com', 'Konsultasi tentang program bantuan sosial']);
                $stmt->execute([3, 'Budi Santoso', 'budi.santoso@email.com', 'Mengajukan permohonan surat pengantar']);
                
                echo '<div class="step success">';
                echo '<h3>✅ Instalasi Berhasil!</h3>';
                echo '<p>Database <strong>' . DB_NAME . '</strong> dan tabel <strong>tamu</strong> berhasil dibuat.</p>';
                echo '<p>Data contoh juga telah ditambahkan.</p>';
                echo '<a href="index.php" class="btn">Buka Aplikasi</a>';
                echo '</div>';
                
            } catch (PDOException $e) {
                echo '<div class="step error">';
                echo '<h3>❌ Instalasi Gagal</h3>';
                echo '<p><strong>Error:</strong> ' . $e->getMessage() . '</p>';
                echo '<p><strong>Kemungkinan penyebab:</strong></p>';
                echo '<ul>';
                echo '<li>MySQL/MariaDB belum berjalan</li>';
                echo '<li>Username atau password database salah</li>';
                echo '<li>Tidak ada permission untuk membuat database</li>';
                echo '</ul>';
                echo '<p><strong>Solusi:</strong></p>';
                echo '<ol>';
                echo '<li>Pastikan XAMPP/WAMP sudah berjalan</li>';
                echo '<li>Periksa konfigurasi di file <code>config.php</code></li>';
                echo '<li>Atau gunakan <a href="?step=manual">instalasi manual</a></li>';
                echo '</ol>';
                echo '<a href="?step=1" class="btn">Coba Lagi</a>';
                echo '</div>';
            }
        }
        ?>
        
        <div class="step">
            <h3>ℹ️ Informasi Konfigurasi</h3>
            <p><strong>Host Database:</strong> <?= DB_HOST ?></p>
            <p><strong>Username:</strong> <?= DB_USER ?></p>
            <p><strong>Nama Database:</strong> <?= DB_NAME ?></p>
            <p>Jika konfigurasi di atas tidak sesuai dengan setup Anda, edit file <code>config.php</code></p>
        </div>
        
        <div class="step">
            <h3>🔧 Troubleshooting</h3>
            <p><strong>Jika mengalami masalah:</strong></p>
            <ul>
                <li>Pastikan XAMPP/WAMP/MAMP sudah berjalan</li>
                <li>Pastikan MySQL service aktif</li>
                <li>Periksa username dan password di config.php</li>
                <li>Pastikan port MySQL (3306) tidak diblokir</li>
            </ul>
        </div>
    </div>
</body>
</html>