<?php
// File untuk setup database dan user default
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventaris_warung";

// Buat koneksi
$conn = new mysqli($servername, $username, $password);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database berhasil dibuat<br>";
} else {
    echo "Error membuat database: " . $conn->error . "<br>";
}

// Pilih database
$conn->select_db($dbname);

// Buat tabel users
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Tabel users berhasil dibuat<br>";
} else {
    echo "Error membuat tabel users: " . $conn->error . "<br>";
}

// Buat tabel barang
$sql = "CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20) UNIQUE NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    stok INT DEFAULT 0,
    harga_beli DECIMAL(10,2),
    harga_jual DECIMAL(10,2),
    satuan VARCHAR(20),
    supplier VARCHAR(100),
    tanggal_masuk DATE,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Tabel barang berhasil dibuat<br>";
} else {
    echo "Error membuat tabel barang: " . $conn->error . "<br>";
}

// Hash password untuk admin dan user
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$user_password = password_hash('user123', PASSWORD_DEFAULT);

// Insert user admin default (gunakan INSERT IGNORE untuk menghindari duplikat)
$sql = "INSERT IGNORE INTO users (username, password, email, role) VALUES 
        ('admin', '$admin_password', 'admin@warung.com', 'admin'),
        ('user', '$user_password', 'user@warung.com', 'user')";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "User default berhasil ditambahkan<br>";
        echo "<br>Login dengan:<br>";
        echo "- Admin: username = admin, password = admin123<br>";
        echo "- User: username = user, password = user123<br>";
    } else {
        echo "User default sudah ada<br>";
        echo "<br>Login dengan:<br>";
        echo "- Admin: username = admin, password = admin123<br>";
        echo "- User: username = user, password = user123<br>";
    }
} else {
    echo "Error menambahkan user: " . $conn->error . "<br>";
}

// Insert contoh data barang
$sql = "INSERT IGNORE INTO barang (kode_barang, nama_barang, kategori, stok, harga_beli, harga_jual, satuan, supplier, tanggal_masuk) VALUES
        ('BRG001', 'Indomie Goreng', 'Makanan', 50, 2500, 3000, 'Pcs', 'PT Indofood', CURDATE()),
        ('BRG002', 'Aqua Botol 600ml', 'Minuman', 100, 2000, 2500, 'Pcs', 'PT Aqua', CURDATE()),
        ('BRG003', 'Chitato', 'Snack', 30, 8000, 10000, 'Pcs', 'PT Indofood', CURDATE()),
        ('BRG004', 'Beras Ramos 5kg', 'Bahan Pokok', 20, 60000, 65000, 'Pack', 'PT Beras Indonesia', CURDATE()),
        ('BRG005', 'Pulpen Standard', 'ATK', 200, 1500, 2000, 'Pcs', 'PT Standard', CURDATE())";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "Contoh data barang berhasil ditambahkan<br>";
    } else {
        echo "Data barang sudah ada<br>";
    }
} else {
    echo "Error menambahkan barang: " . $conn->error . "<br>";
}

$conn->close();

echo "<br><br><a href='index.php'>Kembali ke Halaman Utama</a> | <a href='login.php'>Login Sekarang</a>";
?>