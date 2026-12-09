<?php

include "cek_admin.php";
include "koneksi.php";

// Ambil semua data barang
$query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Barang | JESIKA MOTOR</title>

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
            left: 0;
            top: 0;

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

        .page-title {
            margin-bottom: 25px;
        }

        .page-label {
            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: 1.5px;

            color: #1f6feb;

            font-weight: bold;

            margin-bottom: 7px;
        }

        .page-title h2 {
            font-size: 25px;

            color: #172033;

            font-weight: 600;

            margin-bottom: 6px;
        }

        .page-title p {
            font-size: 13px;

            color: #778292;
        }


        /* =====================================
           ACTION AREA
        ====================================== */

        .action-area {
            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 16px;
        }

        .data-info {
            font-size: 12px;

            color: #7b8491;
        }

        .action-buttons {
            display: flex;

            gap: 9px;
        }

        .btn {
            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            min-height: 38px;

            padding: 0 14px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 12px;

            font-weight: bold;

            transition: .2s;
        }

        .btn-primary {
            background: #1f6feb;

            color: white;
        }

        .btn-primary:hover {
            background: #1558bd;
        }

        .btn-secondary {
            background: white;

            color: #344054;

            border: 1px solid #d9dee5;
        }

        .btn-secondary:hover {
            border-color: #1f6feb;

            color: #1f6feb;
        }


        /* =====================================
           TABLE
        ====================================== */

        .table-box {
            background: white;

            border: 1px solid #e2e6eb;

            border-radius: 11px;

            overflow: hidden;

            box-shadow:
                0 6px 20px rgba(15, 23, 42, .04);
        }

        .table-header {
            padding: 17px 20px;

            border-bottom: 1px solid #e8ebef;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }

        .table-header h3 {
            font-size: 14px;

            font-weight: 600;

            color: #202938;
        }

        .table-header span {
            font-size: 11px;

            color: #8a94a2;
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;

            border-collapse: collapse;

            min-width: 760px;
        }

        th {
            background: #f8fafc;

            color: #667085;

            padding: 13px 14px;

            text-align: center;

            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: .5px;

            font-weight: bold;

            border-bottom: 1px solid #e4e8ed;
        }

        td {
            padding: 14px;

            text-align: center;

            font-size: 12px;

            color: #475467;

            border-bottom: 1px solid #edf0f3;

            vertical-align: middle;
        }

        tbody tr {
            transition: .15s;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .id {
            color: #8993a0;

            font-size: 11px;
        }

        .nama {
            text-align: left;

            color: #202938;

            font-weight: 600;

            min-width: 180px;
        }


        /* =====================================
           IMAGE
        ====================================== */

        .gambar {
            width: 70px;
            height: 55px;

            object-fit: contain;

            background: #f6f8fa;

            border: 1px solid #e7ebef;

            border-radius: 7px;

            padding: 4px;
        }

        .no-image {
            width: 70px;
            height: 55px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            border-radius: 7px;

            background: #f5f7f9;

            color: #98a2b3;

            font-size: 10px;

            border: 1px solid #e7ebef;
        }


        /* =====================================
           PRICE
        ====================================== */

        .harga {
            color: #1f6feb;

            font-weight: bold;

            white-space: nowrap;
        }


        /* =====================================
           STOCK
        ====================================== */

        .stok-badge {
            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-width: 58px;

            padding: 5px 9px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: bold;
        }

        .stok-ada {
            color: #16834b;

            background: #eaf8f0;
        }

        .stok-habis {
            color: #c73636;

            background: #fff0f0;
        }


        /* =====================================
           EMPTY DATA
        ====================================== */

        .empty-data {
            padding: 50px 20px;

            text-align: center;

            color: #8a94a2;
        }

        .empty-icon {
            width: 45px;
            height: 45px;

            margin: 0 auto 12px;

            border-radius: 9px;

            background: #f2f4f7;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #98a2b3;

            font-size: 18px;
        }

        .empty-data p {
            font-size: 12px;
        }


        /* =====================================
           FOOTER
        ====================================== */

        .footer {
            margin-top: 30px;

            padding-top: 18px;

            border-top: 1px solid #e1e5e9;

            color: #9aa3ae;

            font-size: 10px;
        }


        /* =====================================
           RESPONSIVE
        ====================================== */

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

            .profile-text {
                display: none;
            }

        }


        @media (max-width: 560px) {

            .content {
                padding: 22px 15px;
            }

            .topbar {
                height: 65px;
            }

            .topbar-left h1 {
                font-size: 17px;
            }

            .topbar-left p {
                display: none;
            }

            .page-title h2 {
                font-size: 21px;
            }

            .action-area {
                align-items: stretch;

                flex-direction: column;

                gap: 10px;
            }

            .action-buttons {
                width: 100%;
            }

            .btn {
                flex: 1;
            }

            .table-header {
                padding: 15px;
            }

            .table-header span {
                display: none;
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

        <a href="admin.php">

            <span class="menu-icon">▦</span>

            <span>Dashboard</span>

        </a>


        <a href="admin_barang.php" class="active">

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

            <h1>Data Barang</h1>

            <p>Kelola inventaris JESIKA MOTOR</p>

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


        <!-- PAGE TITLE -->

        <div class="page-title">

            <div class="page-label">
                Inventory Management
            </div>

            <h2>
                Data Barang
            </h2>

            <p>
                Kelola dan pantau seluruh barang yang tersedia
                di JESIKA MOTOR.
            </p>

        </div>



        <!-- ACTION -->

        <div class="action-area">

            <div class="data-info">

                Daftar inventaris barang

            </div>


            <div class="action-buttons">

                <a
                    href="tambah_barang.php"
                    class="btn btn-primary"
                >
                    + Tambah Barang
                </a>


                <a
                    href="tambah_stok.php"
                    class="btn btn-secondary"
                >
                    Tambah Stok
                </a>

            </div>

        </div>



        <!-- TABLE -->

        <div class="table-box">


            <div class="table-header">

                <h3>
                    Daftar Barang
                </h3>

                <span>
                    Data terbaru ditampilkan terlebih dahulu
                </span>

            </div>


            <div class="table-scroll">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>ID</th>

                            <th>Gambar</th>

                            <th>Nama Barang</th>

                            <th>Harga</th>

                            <th>Stok</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    $no = 1;

                    if (mysqli_num_rows($query) > 0) {

                        while ($row = mysqli_fetch_assoc($query)) {

                    ?>

                        <tr>


                            <!-- NOMOR -->

                            <td>

                                <?php
                                echo $no++;
                                ?>

                            </td>


                            <!-- ID -->

                            <td class="id">

                                #<?php
                                echo $row['id'];
                                ?>

                            </td>


                            <!-- GAMBAR -->

                            <td>

                                <?php

                                $gambar = $row['gambar'];

                                if (!empty($gambar)) {

                                ?>

                                    <img
                                        src="images/<?php echo htmlspecialchars($gambar); ?>"
                                        class="gambar"
                                        alt="Gambar Barang"
                                    >

                                <?php

                                } else {

                                ?>

                                    <div class="no-image">
                                        No Image
                                    </div>

                                <?php

                                }

                                ?>

                            </td>


                            <!-- NAMA -->

                            <td class="nama">

                                <?php

                                echo htmlspecialchars(
                                    $row['nama']
                                );

                                ?>

                            </td>


                            <!-- HARGA -->

                            <td class="harga">

                                Rp
                                <?php

                                echo number_format(
                                    $row['harga'],
                                    0,
                                    ',',
                                    '.'
                                );

                                ?>

                            </td>


                            <!-- STOK -->

                            <td>

                                <?php

                                if ($row['stok'] > 0) {

                                ?>

                                    <span class="stok-badge stok-ada">

                                        <?php
                                        echo $row['stok'];
                                        ?>

                                        unit

                                    </span>

                                <?php

                                } else {

                                ?>

                                    <span class="stok-badge stok-habis">

                                        Habis

                                    </span>

                                <?php

                                }

                                ?>

                            </td>


                        </tr>


                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td colspan="6">

                                <div class="empty-data">

                                    <div class="empty-icon">
                                        ▤
                                    </div>

                                    <p>
                                        Belum ada data barang.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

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