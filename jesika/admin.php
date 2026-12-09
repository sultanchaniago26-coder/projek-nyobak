<?php
include "cek_admin.php";
include "koneksi.php";

/* ==============================
   DATA DASHBOARD
================================ */

// jumlah barang
$query_barang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang");
$data_barang = mysqli_fetch_assoc($query_barang);
$total_barang = $data_barang['total'] ?? 0;

// total stok
$query_stok = mysqli_query($conn, "SELECT SUM(stok) AS total FROM barang");
$data_stok = mysqli_fetch_assoc($query_stok);
$total_stok = $data_stok['total'] ?? 0;

// jumlah transaksi
$query_transaksi = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penjualan");
$data_transaksi = mysqli_fetch_assoc($query_transaksi);
$total_transaksi = $data_transaksi['total'] ?? 0;

// total penjualan
$query_penjualan = mysqli_query($conn, "SELECT SUM(total) AS total FROM penjualan");
$data_penjualan = mysqli_fetch_assoc($query_penjualan);
$total_penjualan = $data_penjualan['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | JESIKA MOTOR</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #172033;
        }

        /* =====================================
           SIDEBAR
        ====================================== */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;

            width: 245px;
            height: 100vh;

            background: #101820;
            color: white;

            padding: 24px 17px;

            z-index: 100;
        }

        .brand {
            padding: 5px 12px 25px;

            border-bottom: 1px solid #26313c;

            margin-bottom: 26px;
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;

            border-radius: 9px;

            background: #1f6feb;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 12px;
            font-weight: bold;
        }

        .brand h2 {
            font-size: 16px;
            letter-spacing: .8px;
        }

        .brand p {
            font-size: 10px;
            color: #8e9aa8;

            margin-top: 4px;
        }

        .menu-title {
            font-size: 10px;

            color: #7f8a97;

            text-transform: uppercase;

            letter-spacing: 1.4px;

            padding: 0 12px;

            margin-bottom: 10px;
        }

        .menu a {
            display: flex;
            align-items: center;

            gap: 11px;

            color: #aeb8c4;

            text-decoration: none;

            padding: 11px 12px;

            margin-bottom: 4px;

            border-radius: 8px;

            font-size: 13px;

            transition: .2s;
        }

        .menu a:hover {
            color: white;
            background: #1c2732;
        }

        .menu a.active {
            color: white;
            background: #1f6feb;
        }

        .menu-icon {
            width: 20px;

            display: flex;
            justify-content: center;

            font-size: 14px;
        }

        .logout {
            position: absolute;

            left: 17px;
            right: 17px;
            bottom: 22px;
        }

        .logout a {
            display: block;

            text-align: center;

            padding: 10px;

            border: 1px solid #39434e;

            border-radius: 7px;

            color: #aeb8c4;

            text-decoration: none;

            font-size: 12px;

            transition: .2s;
        }

        .logout a:hover {
            color: white;
            background: #252f39;
            border-color: #53606e;
        }


        /* =====================================
           MAIN
        ====================================== */

        .main {
            margin-left: 245px;

            min-height: 100vh;
        }


        /* =====================================
           TOPBAR
        ====================================== */

        .topbar {
            height: 72px;

            background: white;

            border-bottom: 1px solid #e5e8ec;

            padding: 0 35px;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }

        .topbar-left h1 {
            font-size: 19px;

            color: #172033;

            font-weight: 600;
        }

        .topbar-left p {
            margin-top: 4px;

            font-size: 11px;

            color: #7b8491;
        }

        .admin-profile {
            display: flex;

            align-items: center;

            gap: 10px;
        }

        .profile-icon {
            width: 37px;
            height: 37px;

            border-radius: 9px;

            background: #edf3ff;

            color: #1f6feb;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 13px;

            font-weight: bold;
        }

        .profile-text strong {
            display: block;

            font-size: 12px;

            color: #263142;
        }

        .profile-text span {
            display: block;

            margin-top: 3px;

            font-size: 10px;

            color: #8993a0;
        }


        /* =====================================
           CONTENT
        ====================================== */

        .content {
            padding: 34px 35px;
        }

        .welcome {
            margin-bottom: 26px;
        }

        .welcome-label {
            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: 1.5px;

            color: #1f6feb;

            font-weight: bold;

            margin-bottom: 7px;
        }

        .welcome h2 {
            font-size: 25px;

            color: #172033;

            font-weight: 600;

            margin-bottom: 6px;
        }

        .welcome p {
            color: #778292;

            font-size: 13px;
        }


        /* =====================================
           STATISTICS
        ====================================== */

        .stats {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 16px;

            margin-bottom: 32px;
        }

        .stat-card {
            position: relative;

            background: white;

            border: 1px solid #e3e7ec;

            border-radius: 11px;

            padding: 21px;

            min-height: 125px;

            transition: .2s;
        }

        .stat-card:hover {
            border-color: #cbd5e1;

            transform: translateY(-2px);

            box-shadow: 0 7px 20px rgba(15, 23, 42, .05);
        }

        .stat-label {
            color: #7a8492;

            font-size: 11px;

            margin-bottom: 11px;
        }

        .stat-number {
            font-size: 23px;

            font-weight: 600;

            color: #172033;

            padding-right: 40px;
        }

        .stat-icon {
            position: absolute;

            top: 19px;
            right: 19px;

            width: 35px;
            height: 35px;

            border-radius: 8px;

            background: #f2f5f8;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #596575;

            font-size: 13px;

            font-weight: bold;
        }


        /* =====================================
           SECTION TITLE
        ====================================== */

        .section-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 14px;
        }

        .section-header h3 {
            font-size: 16px;

            font-weight: 600;

            color: #202938;
        }

        .section-header span {
            font-size: 11px;

            color: #8a94a2;
        }


        /* =====================================
           ADMIN MENU
        ====================================== */

        .admin-menu {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 15px;
        }

        .admin-card {
            display: flex;

            align-items: center;

            gap: 15px;

            padding: 21px;

            background: white;

            border: 1px solid #e3e7ec;

            border-radius: 11px;

            color: #172033;

            text-decoration: none;

            transition: .2s;
        }

        .admin-card:hover {
            border-color: #1f6feb;

            box-shadow: 0 8px 22px rgba(15, 23, 42, .06);

            transform: translateY(-2px);
        }

        .card-icon {
            flex-shrink: 0;

            width: 45px;
            height: 45px;

            border-radius: 9px;

            background: #f1f5f9;

            color: #4d5a69;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 18px;
        }

        .card-content {
            min-width: 0;
        }

        .card-content h4 {
            font-size: 14px;

            font-weight: 600;

            margin-bottom: 5px;

            color: #202938;
        }

        .card-content p {
            font-size: 11px;

            color: #858f9d;

            line-height: 1.5;
        }

        .arrow {
            margin-left: auto;

            color: #a1aab5;

            font-size: 20px;

            transition: .2s;
        }

        .admin-card:hover .arrow {
            color: #1f6feb;

            transform: translateX(3px);
        }


        /* =====================================
           FOOTER
        ====================================== */

        .footer {
            margin-top: 32px;

            padding-top: 18px;

            border-top: 1px solid #e1e5e9;

            color: #9aa3ae;

            font-size: 10px;
        }


        /* =====================================
           RESPONSIVE
        ====================================== */

        @media (max-width: 1100px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

        }


        @media (max-width: 800px) {

            .sidebar {
                width: 70px;

                padding: 20px 10px;
            }

            .brand {
                padding-left: 5px;
                padding-right: 5px;

                border-bottom: none;
            }

            .brand-top {
                justify-content: center;
            }

            .brand h2,
            .brand p,
            .menu-title,
            .menu a span,
            .logout a {
                display: none;
            }

            .menu a {
                justify-content: center;

                padding: 12px 5px;
            }

            .menu-icon {
                width: auto;

                font-size: 16px;
            }

            .logout {
                left: 10px;
                right: 10px;
            }

            .main {
                margin-left: 70px;
            }

            .topbar {
                padding: 0 22px;
            }

            .content {
                padding: 25px 22px;
            }

            .admin-menu {
                grid-template-columns: 1fr;
            }

            .profile-text {
                display: none;
            }

        }


        @media (max-width: 520px) {

            .topbar {
                height: 65px;
            }

            .topbar-left h1 {
                font-size: 17px;
            }

            .topbar-left p {
                display: none;
            }

            .content {
                padding: 22px 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .section-header span {
                display: none;
            }

            .admin-card {
                padding: 17px;
            }

        }

    </style>

</head>


<body>


<!-- =====================================
     SIDEBAR
====================================== -->

<aside class="sidebar">

    <div class="brand">

        <div class="brand-top">

            <div class="brand-icon">
                JM
            </div>

            <div>

                <h2>JESIKA MOTOR</h2>

                <p>Management System</p>

            </div>

        </div>

    </div>


    <div class="menu-title">
        Menu Utama
    </div>


    <nav class="menu">

        <a href="admin.php" class="active">

            <span class="menu-icon">▦</span>

            <span>Dashboard</span>

        </a>


        <a href="admin_barang.php">

            <span class="menu-icon">▤</span>

            <span>Data Barang</span>

        </a>


        <a href="tambah_barang.php">

            <span class="menu-icon">＋</span>

            <span>Tambah Barang</span>

        </a>


        <a href="tambah_stok.php">

            <span class="menu-icon">↗</span>

            <span>Tambah Stok</span>

        </a>


        <a href="riwayat.php">

            <span class="menu-icon">≡</span>

            <span>Riwayat Penjualan</span>

        </a>

    </nav>


    <div class="logout">

        <a href="logout.php">
            Keluar
        </a>

    </div>

</aside>



<!-- =====================================
     MAIN
====================================== -->

<main class="main">


    <!-- TOPBAR -->

    <header class="topbar">

        <div class="topbar-left">

            <h1>Dashboard</h1>

            <p>Panel administrasi JESIKA MOTOR</p>

        </div>


        <div class="admin-profile">

            <div class="profile-icon">

                <?php
                echo strtoupper(
                    substr(
                        $_SESSION['nama'] ?? 'J',
                        0,
                        1
                    )
                );
                ?>

            </div>


            <div class="profile-text">

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $_SESSION['nama'] ?? 'Jesika'
                    );
                    ?>
                </strong>

                <span>
                    Administrator
                </span>

            </div>

        </div>

    </header>



    <!-- CONTENT -->

    <section class="content">


        <!-- WELCOME -->

        <div class="welcome">

            <div class="welcome-label">
                Admin Panel
            </div>

            <h2>
                Selamat datang,
                <?php
                echo htmlspecialchars(
                    $_SESSION['nama'] ?? 'Admin'
                );
                ?>
            </h2>

            <p>
                Kelola data barang, stok, dan transaksi penjualan
                JESIKA MOTOR melalui dashboard ini.
            </p>

        </div>



        <!-- STATISTICS -->

        <div class="stats">


            <!-- TOTAL BARANG -->

            <div class="stat-card">

                <div class="stat-label">
                    Total Barang
                </div>

                <div class="stat-number">
                    <?php echo $total_barang; ?>
                </div>

                <div class="stat-icon">
                    ▤
                </div>

            </div>



            <!-- TOTAL STOK -->

            <div class="stat-card">

                <div class="stat-label">
                    Total Stok
                </div>

                <div class="stat-number">
                    <?php echo $total_stok; ?>
                </div>

                <div class="stat-icon">
                    ▦
                </div>

            </div>



            <!-- TRANSAKSI -->

            <div class="stat-card">

                <div class="stat-label">
                    Total Transaksi
                </div>

                <div class="stat-number">
                    <?php echo $total_transaksi; ?>
                </div>

                <div class="stat-icon">
                    ≡
                </div>

            </div>



            <!-- PENJUALAN -->

            <div class="stat-card">

                <div class="stat-label">
                    Total Penjualan
                </div>

                <div class="stat-number">

                    Rp
                    <?php
                    echo number_format(
                        $total_penjualan,
                        0,
                        ',',
                        '.'
                    );
                    ?>

                </div>

                <div class="stat-icon">
                    Rp
                </div>

            </div>


        </div>



        <!-- MENU PENGELOLAAN -->

        <div class="section-header">

            <h3>
                Pengelolaan Toko
            </h3>

            <span>
                Pilih menu untuk melanjutkan
            </span>

        </div>



        <div class="admin-menu">


            <!-- DATA BARANG -->

            <a
                href="admin_barang.php"
                class="admin-card"
            >

                <div class="card-icon">
                    ▤
                </div>

                <div class="card-content">

                    <h4>
                        Data Barang
                    </h4>

                    <p>
                        Melihat dan mengelola seluruh data barang
                        yang tersedia di toko.
                    </p>

                </div>

                <div class="arrow">
                    ›
                </div>

            </a>



            <!-- TAMBAH BARANG -->

            <a
                href="tambah_barang.php"
                class="admin-card"
            >

                <div class="card-icon">
                    ＋
                </div>

                <div class="card-content">

                    <h4>
                        Tambah Barang
                    </h4>

                    <p>
                        Menambahkan produk baru ke dalam katalog
                        JESIKA MOTOR.
                    </p>

                </div>

                <div class="arrow">
                    ›
                </div>

            </a>



            <!-- TAMBAH STOK -->

            <a
                href="tambah_stok.php"
                class="admin-card"
            >

                <div class="card-icon">
                    ↗
                </div>

                <div class="card-content">

                    <h4>
                        Tambah Stok
                    </h4>

                    <p>
                        Mengatur dan memperbarui jumlah stok
                        barang yang tersedia.
                    </p>

                </div>

                <div class="arrow">
                    ›
                </div>

            </a>



            <!-- RIWAYAT -->

            <a
                href="riwayat.php"
                class="admin-card"
            >

                <div class="card-icon">
                    ≡
                </div>

                <div class="card-content">

                    <h4>
                        Riwayat Penjualan
                    </h4>

                    <p>
                        Melihat data dan riwayat transaksi
                        penjualan toko.
                    </p>

                </div>

                <div class="arrow">
                    ›
                </div>

            </a>


        </div>



        <!-- FOOTER -->

        <div class="footer">

            JESIKA MOTOR &copy;
            <?php echo date('Y'); ?>

            — Admin Management System

        </div>


    </section>

</main>


</body>

</html>