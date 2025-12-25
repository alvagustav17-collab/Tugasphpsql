<?php
session_start(); // Tambahkan ini di awal
include 'includes/config.php'; // Juga include config

$page_title = "Inventaris Warung - Sistem Manajemen Gudang";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">Inventaris<span>Warung</span></a>

            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>

            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link active">Beranda</a></li>
                <li><a href="#features" class="nav-link">Fitur</a></li>
                <li><a href="#about" class="nav-link">Tentang</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Jika sudah login -->
                    <li class="nav-user">
                        <div class="user-dropdown">
                            <button class="user-btn">
                                <i class="fas fa-user-circle"></i>
                                <?php echo htmlspecialchars($_SESSION['username']); ?>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="user-dropdown-content">
                                <div class="user-info-dropdown">
                                    <p><strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                                    <small class="role-badge <?php echo $_SESSION['role']; ?>">
                                        <?php echo ucfirst($_SESSION['role']); ?>
                                    </small>
                                </div>
                                <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="dropdown-item">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                                <a href="logout.php" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </div>
                        </div>
                    </li>
                <?php else: ?>
                    <!-- Jika belum login -->
                    <li><a href="login.php" class="nav-link btn-login">Masuk</a></li>
                    <li><a href="register.php" class="nav-link btn-register">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-container">
            <div class="hero-text">
                <h1>Kelola Inventaris Warung Anda Dengan Mudah</h1>
                <p>Sistem inventaris gudang yang lengkap untuk mengelola stok barang, transaksi, dan laporan warung Anda secara real-time.</p>
                <div class="hero-buttons">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="btn-primary">
                            <i class="fas fa-tachometer-alt"></i> Ke Dashboard
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn-primary">Mulai Sekarang</a>
                    <?php endif; ?>
                    <a href="#features" class="btn-secondary">Pelajari Lebih Lanjut</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Inventaris Gudang">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <h2 class="section-title">Fitur Unggulan</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3>Manajemen Stok</h3>
                    <p>Pantau dan kelola stok barang dengan mudah. Dapatkan notifikasi saat stok hampir habis.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Dashboard Lengkap</h3>
                    <p>Akses dashboard admin dan user dengan fitur yang disesuaikan dengan kebutuhan masing-masing.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Responsif</h3>
                    <p>Akses sistem dari perangkat mobile maupun desktop dengan tampilan yang optimal.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Keamanan Data</h3>
                    <p>Sistem keamanan terjamin dengan login terenkripsi dan hak akses yang terpisah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">Tentang Sistem Ini</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>Sistem Inventaris Gudang Warung adalah solusi digital untuk membantu pemilik warung mengelola stok barang dengan lebih efisien dan terorganisir.</p>
                    <p>Dengan sistem ini, Anda dapat:</p>
                    <ul>
                        <li>Memantau stok barang secara real-time</li>
                        <li>Mencatat transaksi masuk dan keluar</li>
                        <li>Mengelola data barang dan supplier</li>
                        <li>Mendapatkan laporan stok harian/bulanan</li>
                        <li>Mengatur hak akses admin dan user</li>
                    </ul>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="cta-mini">
                            <h3>Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
                            <p>Kembali ke dashboard untuk melanjutkan pekerjaan Anda.</p>
                            <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="btn-primary">
                                <i class="fas fa-arrow-right"></i> Lanjutkan
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Manajemen Gudang">
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Siap Mengelola Inventaris Warung Anda?</h2>
            <p>Daftar sekarang dan rasakan kemudahan dalam mengelola gudang warung Anda.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="btn-primary">
                    <i class="fas fa-rocket"></i> Lanjutkan ke Dashboard
                </a>
            <?php else: ?>
                <a href="register.php" class="btn-primary">Daftar Gratis</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <a href="index.php" class="logo">Inventaris<span>Warung</span></a>
                    <p>Sistem manajemen inventaris gudang untuk warung modern.</p>
                </div>
                <div class="footer-links">
                    <h3>Menu</h3>
                    <ul>
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#about">Tentang</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>">Dashboard</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="login.php">Masuk</a></li>
                            <li><a href="register.php">Daftar</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3>Kontak</h3>
                    <p><i class="fas fa-envelope"></i> support@inventariswarung.com</p>
                    <p><i class="fas fa-phone"></i> (021) 1234-5678</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Inventaris Warung. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>

</html>