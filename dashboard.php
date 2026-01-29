<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mabim</title>
    <link rel="icon" href="asset/img/himasi.webp">
    <link rel="stylesheet" href="asset/css/dashboard.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <img src="asset/img/himasi.webp">
        <h3>Fakultas Ilmu Komputer</h3>
    </div>
    <ul>
        <li class="active">🏠 Dashboard</li>
        <li>👤 Data Peserta</li>
        <li>📊 Statistik</li>
        <li>📢 Informasi</li>
        <li>⚙️ Pengaturan</li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <h2>Dashboard</h2>
        <span> <b><?= htmlspecialchars($username) ?></b></span>
    </div>

    <!-- CARD STATISTIK -->
    <div class="cards">
        <div class="card blue">
            <h1>2</h1>
            <p>Total Pendaftar</p>
        </div>
        <div class="card green">
            <h1>2</h1>
            <p>Diterima</p>
        </div>
        <div class="card yellow">
            <h1>0</h1>
            <p>Ditolak</p>
        </div>
        <div class="card pink">
            <h1>1</h1>
            <p>Admin</p>
        </div>
    </div>

    <!-- TABLE SECTION -->
    <div class="content-grid">
        <div class="box">
            <h3>📋 Statistik Jalur Pendaftar</h3>
            <table>
                <tr><th>Jalur</th><th>Jumlah</th></tr>
                <tr><td>Afirmasi</td><td>1</td></tr>
                <tr><td>Prestasi</td><td>1</td></tr>
                <tr><td>Zonasi</td><td>0</td></tr>
            </table>
        </div>

        <div class="box">
            <h3>📌 Info Kuota</h3>
            <table>
                <tr><th>Jurusan</th><th>Peminat</th><th>Sisa</th></tr>
                <tr><td>Informatika</td><td>2</td><td>98</td></tr>
                <tr><td>Sistem Informasi</td><td>0</td><td>100</td></tr>
            </table>
        </div>
    </div>
</div>

<script src="asset/js/dashboard.js"></script>
</body>
</html>
