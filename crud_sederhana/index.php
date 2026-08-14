<?php
// ========== SESSION LOGIN ==========
session_start();

// ========== KONEKSI DATABASE ==========
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'crud_sederhana';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ========== LOGIN PROSES ==========
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Credential sederhana (bisa diubah sesuai kebutuhan)
    $valid_username = 'admin';
    $valid_password = '123456';
    
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $error_login = "Username atau password salah!";
    }
}

// ========== LOGOUT ==========
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ========== CEK LOGIN ==========
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Tampilkan halaman login
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - CRUD Sederhana</title>
    </head>
    <body>
        <h1>Halaman Login</h1>
        
        <?php if (isset($error_login)): ?>
            <div style="color: red;">
                <?= htmlspecialchars($error_login) ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div>
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div>
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <div>
                <button type="submit" name="login">Login</button>
            </div>
        </form>
        
        <!-- Teks "Username: admin | Password: 123456" sudah dihapus -->
        
    </body>
    </html>
    <?php
    exit;
}

// ========== CREATE ==========
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    
    $query = "INSERT INTO siswa (nama, kelas, jurusan) VALUES ('$nama', '$kelas', '$jurusan')";
    mysqli_query($conn, $query);
    header("Location: " . $_SERVER['PHP_SELF'] . "?pesan=Data berhasil ditambahkan");
    exit;
}

// ========== UPDATE ==========
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    
    $query = "UPDATE siswa SET nama='$nama', kelas='$kelas', jurusan='$jurusan' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: " . $_SERVER['PHP_SELF'] . "?pesan=Data berhasil diupdate");
    exit;
}

// ========== DELETE SATU DATA ==========
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $query = "DELETE FROM siswa WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: " . $_SERVER['PHP_SELF'] . "?pesan=Data berhasil dihapus");
    exit;
}

// ========== HAPUS SEMUA DATA ==========
if (isset($_GET['hapus_semua'])) {
    $query = "TRUNCATE TABLE siswa";
    mysqli_query($conn, $query);
    header("Location: " . $_SERVER['PHP_SELF'] . "?pesan=Semua data berhasil dihapus");
    exit;
}

// ========== READ ==========
$query = "SELECT * FROM siswa ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Ambil data untuk edit
$data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $query_edit = "SELECT * FROM siswa WHERE id=$id_edit";
    $result_edit = mysqli_query($conn, $query_edit);
    $data_edit = mysqli_fetch_assoc($result_edit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD + Hapus Database</title>
</head>
<body>

    <h1>Data Siswa</h1>
    
    <!-- Logout -->
    <div>
        <span>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
        <a href="?logout" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </div>
    
    <!-- Pesan -->
    <?php if (isset($_GET['pesan'])): ?>
        <div class="pesan">
            <?= htmlspecialchars($_GET['pesan']) ?>
        </div>
    <?php endif; ?>
    
    <!-- Header -->
    <div>
        <div>
            <span>Total Data: <?= mysqli_num_rows($result) ?></span>
        </div>
        <div>
            <a href="?tambah">Tambah Data</a>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <a href="?konfirmasi_hapus=true">Hapus Semua Data</a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Tabel Data -->
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['kelas']) ?></td>
                    <td><?= htmlspecialchars($row['jurusan']) ?></td>
                    <td>
                        <a href="?edit=<?= $row['id'] ?>">Edit</a>
                        <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Belum ada data. Klik "Tambah Data" untuk menambahkan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- ========== MODAL TAMBAH ========== -->
    <?php if (isset($_GET['tambah'])): ?>
    <div>
        <h2>Tambah Data</h2>
        <form method="POST">
            <div>
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama" required>
            </div>
            <div>
                <label>Kelas</label>
                <input type="text" name="kelas" placeholder="Contoh: XI RPL 1" required>
            </div>
            <div>
                <label>Jurusan</label>
                <input type="text" name="jurusan" placeholder="Contoh: RPL" required>
            </div>
            <div>
                <button type="submit" name="tambah">Simpan</button>
                <a href="?">Batal</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- ========== MODAL EDIT ========== -->
    <?php if (isset($_GET['edit']) && $data_edit): ?>
    <div>
        <h2>Edit Data</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $data_edit['id'] ?>">
            <div>
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($data_edit['nama']) ?>" required>
            </div>
            <div>
                <label>Kelas</label>
                <input type="text" name="kelas" value="<?= htmlspecialchars($data_edit['kelas']) ?>" required>
            </div>
            <div>
                <label>Jurusan</label>
                <input type="text" name="jurusan" value="<?= htmlspecialchars($data_edit['jurusan']) ?>" required>
            </div>
            <div>
                <button type="submit" name="edit">Update</button>
                <a href="?">Batal</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- ========== MODAL KONFIRMASI HAPUS SEMUA ========== -->
    <?php if (isset($_GET['konfirmasi_hapus'])): ?>
    <div>
        <h2 style="color: red;">Peringatan!</h2>
        <p>
            Anda akan menghapus SEMUA DATA siswa secara permanen!
        </p>
        <p>
            Data yang dihapus tidak dapat dikembalikan.
        </p>
        <div>
            <a href="?hapus_semua" onclick="return confirm('Apakah Anda benar-benar yakin ingin menghapus SEMUA data?')">
                Ya, Hapus Semua
            </a>
            <a href="?">Batal</a>
        </div>
    </div>
    <?php endif; ?>

    <script>
    // Hilangkan pesan setelah 3 detik
    setTimeout(() => {
        const pesan = document.querySelector('.pesan');
        if (pesan) {
            pesan.style.display = 'none';
        }
    }, 3000);
    </script>

</body>
</html>