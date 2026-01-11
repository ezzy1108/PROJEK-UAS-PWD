<?php
session_start();
require_once 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'tambah') {
        $nama_pengunjung = trim($_POST['nama_pengunjung'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $tujuan = trim($_POST['tujuan'] ?? '');
        $keperluan = trim($_POST['keperluan'] ?? '');
        
        // Validasi input
        $errors = [];
        if (empty($nama_pengunjung)) $errors[] = "Nama pengunjung tidak boleh kosong";
        if (empty($alamat)) $errors[] = "Alamat tidak boleh kosong";
        if (empty($no_hp)) $errors[] = "Nomor HP tidak boleh kosong";
        if (empty($tujuan)) $errors[] = "Tujuan tidak boleh kosong";
        if (empty($keperluan)) $errors[] = "Keperluan tidak boleh kosong";
        
        // Validasi nomor HP
        if (!empty($no_hp) && !preg_match('/^[0-9+\-\s()]{10,15}$/', $no_hp)) {
            $errors[] = "Format nomor HP tidak valid";
        }
        
        if (empty($errors)) {
            try {
                $pdo = getConnection();
                $stmt = $pdo->prepare("INSERT INTO tamu (nama_pengunjung, alamat, no_hp, tujuan, keperluan, user_id) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nama_pengunjung, $alamat, $no_hp, $tujuan, $keperluan, $_SESSION['user_id']]);
                $_SESSION['success'] = "Data pengunjung berhasil ditambahkan!";
            } catch (PDOException $e) {
                $_SESSION['errors'] = ["Gagal menyimpan data: " . $e->getMessage()];
            }
        } else {
            $_SESSION['errors'] = $errors;
        }
        
        header('Location: index.php');
        exit;
    }
    
    if ($action === 'edit') {
        $id = (int)$_POST['id'];
        $nama_pengunjung = trim($_POST['nama_pengunjung'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $tujuan = trim($_POST['tujuan'] ?? '');
        $keperluan = trim($_POST['keperluan'] ?? '');
        
        // Validasi input
        $errors = [];
        if (empty($nama_pengunjung)) $errors[] = "Nama pengunjung tidak boleh kosong";
        if (empty($alamat)) $errors[] = "Alamat tidak boleh kosong";
        if (empty($no_hp)) $errors[] = "Nomor HP tidak boleh kosong";
        if (empty($tujuan)) $errors[] = "Tujuan tidak boleh kosong";
        if (empty($keperluan)) $errors[] = "Keperluan tidak boleh kosong";
        
        // Validasi nomor HP
        if (!empty($no_hp) && !preg_match('/^[0-9+\-\s()]{10,15}$/', $no_hp)) {
            $errors[] = "Format nomor HP tidak valid";
        }
        
        if (empty($errors)) {
            try {
                $pdo = getConnection();
                $stmt = $pdo->prepare("UPDATE tamu SET nama_pengunjung = ?, alamat = ?, no_hp = ?, tujuan = ?, keperluan = ? WHERE id = ?");
                $stmt->execute([$nama_pengunjung, $alamat, $no_hp, $tujuan, $keperluan, $id]);
                $_SESSION['success'] = "Data pengunjung berhasil diubah!";
            } catch (PDOException $e) {
                $_SESSION['errors'] = ["Gagal mengubah data: " . $e->getMessage()];
            }
        } else {
            $_SESSION['errors'] = $errors;
        }
        
        header('Location: index.php');
        exit;
    }
    
    if ($action === 'hapus') {
        $id = (int)$_POST['id'];
        try {
            $pdo = getConnection();
            $stmt = $pdo->prepare("DELETE FROM tamu WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['success'] = "Data pengunjung berhasil dihapus!";
        } catch (PDOException $e) {
            $_SESSION['errors'] = ["Gagal menghapus data: " . $e->getMessage()];
        }
        
        header('Location: index.php');
        exit;
    }
}

// Ambil data untuk pencarian
$search = $_GET['search'] ?? '';
$data_tamu = [];

try {
    $pdo = getConnection();
    
    if (!empty($search)) {
        $stmt = $pdo->prepare("SELECT t.*, u.nama_lengkap as petugas FROM tamu t LEFT JOIN users u ON t.user_id = u.id WHERE t.nama_pengunjung LIKE ? OR t.alamat LIKE ? OR t.no_hp LIKE ? ORDER BY t.tanggal_kunjungan DESC");
        $searchTerm = "%$search%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    } else {
        $stmt = $pdo->prepare("SELECT t.*, u.nama_lengkap as petugas FROM tamu t LEFT JOIN users u ON t.user_id = u.id ORDER BY t.tanggal_kunjungan DESC");
        $stmt->execute();
    }
    
    $data_tamu = $stmt->fetchAll();
} catch (PDOException $e) {
    $_SESSION['errors'] = ["Gagal mengambil data: " . $e->getMessage()];
}

// Ambil pesan notifikasi
$success = $_SESSION['success'] ?? '';
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['success'], $_SESSION['errors']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital - Kantor Desa Balapulang Kulon</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <div class="header-text">
                    <h1>Buku Tamu Digital</h1>
                    <h2>Kantor Desa Balapulang Kulon</h2>
                </div>
                <div class="user-info">
                    <span>Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
        </header>

        <!-- Notifikasi -->
        <?php if ($success): ?>
            <div class="notification success" id="notification">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="notification error" id="notification">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Form Input -->
        <section class="form-section">
            <h3>📝 Form Identitas Pengunjung</h3>
            <form id="tamuForm" method="POST" action="">
                <input type="hidden" name="action" value="tambah">
                <input type="hidden" name="id" id="editId">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama_pengunjung">Nama Pengunjung:</label>
                        <input type="text" id="nama_pengunjung" name="nama_pengunjung" required 
                               placeholder="Masukkan nama lengkap pengunjung">
                    </div>
                    
                    <div class="form-group">
                        <label for="no_hp">Nomor HP:</label>
                        <input type="tel" id="no_hp" name="no_hp" required 
                               placeholder="Contoh: 081234567890">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat Lengkap:</label>
                    <textarea id="alamat" name="alamat" rows="3" required 
                              placeholder="Masukkan alamat lengkap pengunjung"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="tujuan">Tujuan/Bagian yang Dituju:</label>
                    <select id="tujuan" name="tujuan" required>
                        <option value="">-- Pilih Tujuan --</option>
                        <option value="Bagian Administrasi">Bagian Administrasi</option>
                        <option value="Bagian Keuangan">Bagian Keuangan</option>
                        <option value="Bagian Sosial">Bagian Sosial</option>
                        <option value="Bagian Umum">Bagian Umum</option>
                        <option value="Kepala Desa">Kepala Desa</option>
                        <option value="Sekretaris Desa">Sekretaris Desa</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="keperluan">Keperluan/Urusan:</label>
                    <textarea id="keperluan" name="keperluan" rows="4" required 
                              placeholder="Jelaskan keperluan atau urusan yang ingin disampaikan"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" id="submitBtn">Tambah Data Pengunjung</button>
                    <button type="button" id="cancelBtn" onclick="cancelEdit()" style="display: none;">Batal Edit</button>
                </div>
            </form>
        </section>

        <!-- Pencarian -->
        <section class="search-section">
            <h3>🔍 Pencarian Data Pengunjung</h3>
            <form method="GET" action="">
                <div class="search-group">
                    <input type="text" name="search" placeholder="Cari berdasarkan nama, alamat, atau nomor HP..." 
                           value="<?= htmlspecialchars($search) ?>">
                    <button type="submit">Cari</button>
                    <?php if ($search): ?>
                        <a href="index.php" class="btn-reset">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <!-- Tabel Data -->
        <section class="table-section">
            <h3>📋 Daftar Buku Tamu</h3>
            <?php if (empty($data_tamu)): ?>
                <p class="no-data">Belum ada data pengunjung yang tercatat.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pengunjung</th>
                                <th>Alamat</th>
                                <th>No. HP</th>
                                <th>Tujuan</th>
                                <th>Keperluan</th>
                                <th>Tanggal Kunjungan</th>
                                <th>Dicatat oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($data_tamu as $tamu): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($tamu['nama_pengunjung']) ?></td>
                                    <td><?= htmlspecialchars($tamu['alamat']) ?></td>
                                    <td><?= htmlspecialchars($tamu['no_hp']) ?></td>
                                    <td><?= htmlspecialchars($tamu['tujuan']) ?></td>
                                    <td><?= htmlspecialchars($tamu['keperluan']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($tamu['tanggal_kunjungan'])) ?></td>
                                    <td><?= htmlspecialchars($tamu['petugas'] ?? 'Tidak diketahui') ?></td>
                                    <td class="action-buttons">
                                        <button onclick="editData(<?= $tamu['id'] ?>, '<?= addslashes($tamu['nama_pengunjung']) ?>', '<?= addslashes($tamu['alamat']) ?>', '<?= addslashes($tamu['no_hp']) ?>', '<?= addslashes($tamu['tujuan']) ?>', '<?= addslashes($tamu['keperluan']) ?>')" class="btn-edit">Edit</button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus data pengunjung <?= addslashes($tamu['nama_pengunjung']) ?>?')">
                                            <input type="hidden" name="action" value="hapus">
                                            <input type="hidden" name="id" value="<?= $tamu['id'] ?>">
                                            <button type="submit" class="btn-delete">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <footer>
            <p>&copy; 2026 Kantor Desa Balapulang Kulon. Sistem Buku Tamu Digital.</p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>