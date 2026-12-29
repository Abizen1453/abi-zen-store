<?php
function koneksi()
{
    $conn = mysqli_connect('localhost', 'root', '', 'abi_zen_store');
    if (!$conn) {
        die('Koneksi database gagal: ' . mysqli_connect_error());
    }
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

function query($query)
{
    $conn = koneksi();
    $result = mysqli_query($conn, $query);
    if (!$result) {
        return [];
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function upload()
{
    if (!isset($_FILES['gambar'])) {
        return 'nophoto.jpg';
    }

    $nama_file   = $_FILES['gambar']['name'];
    $tipe_file   = $_FILES['gambar']['type'];
    $ukuran_file = $_FILES['gambar']['size'];
    $error       = $_FILES['gambar']['error'];
    $tmp_file    = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        return 'nophoto.jpg';
    }

    if ($error !== 0) {
        echo "<script>alert('Terjadi kesalahan saat mengunggah gambar!');</script>";
        return false;
    }

    $daftar_gambar = ['jpg', 'jpeg', 'png'];
    $ekstensi_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    if (!in_array($ekstensi_file, $daftar_gambar, true)) {
        echo "<script>alert('Yang Anda pilih bukan gambar (hanya JPG, JPEG, PNG)!');</script>";
        return false;
    }

    $allowed_mime = ['image/jpeg', 'image/pjpeg', 'image/png'];
    $mime_detected = $tipe_file;
    if (function_exists('finfo_open') && is_file($tmp_file)) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $detected = finfo_file($finfo, $tmp_file);
            if ($detected) {
                $mime_detected = $detected;
            }
            finfo_close($finfo);
        }
    }

    if (!in_array($mime_detected, $allowed_mime, true)) {
        echo "<script>alert('Tipe file gambar tidak valid (harus JPEG atau PNG)!');</script>";
        return false;
    }

    if ($ukuran_file > 5000000) {
        echo "<script>alert('Ukuran gambar terlalu besar. Maksimal 5MB!');</script>";
        return false;
    }

    $folder_img = __DIR__ . '/img/';
    if (!is_dir($folder_img)) {
        mkdir($folder_img, 0777, true);
    }

    $nama_file_baru = uniqid('', true) . '.' . $ekstensi_file;
    if (!move_uploaded_file($tmp_file, $folder_img . $nama_file_baru)) {
        echo "<script>alert('Gagal memindahkan file gambar ke folder img/!');</script>";
        return false;
    }

    return $nama_file_baru;
}

function tambah($data)
{
    $conn = koneksi();
    $kode_produk = trim($data['kode_produk'] ?? '');
    $nama_produk = trim($data['nama_produk'] ?? '');
    $kategori    = trim($data['kategori'] ?? '');
    $harga       = (int) ($data['harga'] ?? 0);
    $stok        = (int) ($data['stok'] ?? 0);
    $deskripsi   = trim($data['deskripsi'] ?? '');

    $gambar = upload();
    if ($gambar === false) {
        return -1;
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok, deskripsi, gambar)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        return 0;
    }

    mysqli_stmt_bind_param($stmt, "sssiiss", $kode_produk, $nama_produk, $kategori, $harga, $stok, $deskripsi, $gambar);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}

function ubah($data)
{
    $conn = koneksi();
    $id          = (int) ($data['id'] ?? 0);
    $kode_produk = trim($data['kode_produk'] ?? '');
    $nama_produk = trim($data['nama_produk'] ?? '');
    $kategori    = trim($data['kategori'] ?? '');
    $harga       = (int) ($data['harga'] ?? 0);
    $stok        = (int) ($data['stok'] ?? 0);
    $deskripsi   = trim($data['deskripsi'] ?? '');
    $gambar_lama = basename($data['gambar_lama'] ?? 'nophoto.jpg');

    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === 4) {
        $gambar = $gambar_lama !== '' ? $gambar_lama : 'nophoto.jpg';
    } else {
        $gambar = upload();
        if ($gambar === false) {
            return -1;
        }
    }

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE produk
         SET kode_produk = ?, nama_produk = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ?
         WHERE id = ?"
    );
    if (!$stmt) {
        return -1;
    }

    mysqli_stmt_bind_param($stmt, "sssiissi", $kode_produk, $nama_produk, $kategori, $harga, $stok, $deskripsi, $gambar, $id);
    mysqli_stmt_execute($stmt);
    $errno = mysqli_stmt_errno($stmt);
    mysqli_stmt_close($stmt);
    return $errno === 0 ? 1 : -1;
}

function hapus($id)
{
    $conn = koneksi();
    $id = (int) $id;

    $stmt_select = mysqli_prepare($conn, "SELECT gambar FROM produk WHERE id = ?");
    $gambar_hapus = null;
    if ($stmt_select) {
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $res = mysqli_stmt_get_result($stmt_select);
        if ($row = mysqli_fetch_assoc($res)) {
            $gambar_hapus = basename($row['gambar']);
        }
        mysqli_stmt_close($stmt_select);
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM produk WHERE id = ?");
    if (!$stmt) {
        return 0;
    }
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($affected > 0 && $gambar_hapus && $gambar_hapus !== 'nophoto.jpg') {
        $path = __DIR__ . '/img/' . $gambar_hapus;
        if (is_file($path)) {
            @unlink($path);
        }
    }

    return $affected;
}

function cari($keyword)
{
    $conn = koneksi();
    $like = '%' . $keyword . '%';
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM produk
         WHERE nama_produk LIKE ? OR kode_produk LIKE ? OR kategori LIKE ?
         ORDER BY id DESC"
    );
    if (!$stmt) {
        return [];
    }

    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

function registrasi($data)
{
    $conn = koneksi();
    $username  = strtolower(trim($data['username'] ?? ''));
    $password1 = $data['password1'] ?? '';
    $password2 = $data['password2'] ?? '';

    if ($username === '' || $password1 === '' || $password2 === '') {
        echo "<script>alert('Username dan password tidak boleh kosong!');</script>";
        return 0;
    }

    $cek = mysqli_prepare($conn, "SELECT id FROM user WHERE username = ?");
    if ($cek) {
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);
        if (mysqli_stmt_num_rows($cek) > 0) {
            mysqli_stmt_close($cek);
            echo "<script>alert('Username sudah terdaftar!');</script>";
            return 0;
        }
        mysqli_stmt_close($cek);
    }

    if ($password1 !== $password2) {
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        return 0;
    }

    if (strlen($password1) < 4) {
        echo "<script>alert('Password minimal 4 karakter!');</script>";
        return 0;
    }

    $password_hash = password_hash($password1, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO user (username, password) VALUES (?, ?)");
    if (!$stmt) {
        return 0;
    }
    mysqli_stmt_bind_param($stmt, "ss", $username, $password_hash);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}

function login($data)
{
    $conn = koneksi();
    $username = strtolower(trim($data['username'] ?? ''));
    $password = $data['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM user WHERE username = ?");
    if (!$stmt) {
        return ['error' => true, 'pesan' => 'Kesalahan sistem autentikasi!'];
    }
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user']  = $user['username'];
        header('Location: index.php');
        exit;
    }

    return [
        'error' => true,
        'pesan' => 'Username / Password salah!'
    ];
}
