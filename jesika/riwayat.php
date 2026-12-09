<?php
include "cek_admin.php";
include "koneksi.php";

// Ambil data transaksi
$query = "
    SELECT 
        p.id,
        p.nama_pembeli,
        p.no_telepon,
        p.alamat,
        p.jumlah,
        p.total,
        p.tanggal
    FROM penjualan p
    ORDER BY p.id DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Penjualan - JESIKA MOTOR</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fa;
            color: #1f2937;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 245px;
            height: 100vh;
            background: #172033;
            color: white;
            padding: 24px 16px;
            z-index: 100;
        }

        .brand {
            padding: 4px 12px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            margin-bottom: 20px;
        }

        .brand h2 {
            margin: 0;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .brand p {
            margin: 7px 0 0;
            color: #9ca8bb;
            font-size: 12px;
        }

        .menu-title {
            color: #7f8ba0;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 9px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 13px;
            border-radius: 8px;
            color: #c9d1dd;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu a:hover {
            background: #222d42;
            color: white;
        }

        .menu a.active {
            background: #1f6feb;
            color: white;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 14px;
        }

        .logout {
            position: absolute;
            left: 16px;
            right: 16px;
            bottom: 20px;
        }

        .logout a {
            display: block;
            text-align: center;
            padding: 11px;
            border-radius: 8px;
            background: #222d42;
            color: #d8dee8;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .logout a:hover {
            background: #2d394f;
            color: white;
        }

        /* ================= MAIN ================= */

        .main {
            margin-left: 245px;
            min-height: 100vh;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .topbar-left h1 {
            margin: 0;
            font-size: 21px;
            color: #172033;
        }

        .topbar-left p {
            margin: 5px 0 0;
            color: #7b8494;
            font-size: 12px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #4b5563;
            font-size: 13px;
        }

        .admin-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e8f1ff;
            color: #1f6feb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* ================= CONTENT ================= */

        .content {
            padding: 30px 32px 40px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 24px;
        }

        .page-heading h2 {
            margin: 0;
            font-size: 25px;
            color: #172033;
        }

        .page-heading p {
            margin: 7px 0 0;
            color: #7b8494;
            font-size: 13px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: white;
            color: #374151;
            border: 1px solid #dfe3e8;
            border-radius: 8px;
            padding: 10px 15px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .back-btn:hover {
            border-color: #1f6feb;
            color: #1f6feb;
        }

        /* ================= CARD ================= */

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(23, 32, 51, 0.04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 22px;
            border-bottom: 1px solid #edf0f3;
        }

        .card-header h3 {
            margin: 0;
            font-size: 16px;
            color: #172033;
        }

        .card-header span {
            color: #8a93a2;
            font-size: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            color: #5d6675;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 14px 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #edf0f3;
            vertical-align: top;
            font-size: 13px;
            color: #4b5563;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: #fafcff;
        }

        .nomor {
            width: 50px;
            text-align: center;
            color: #8a93a2;
        }

        /* ================= BUYER ================= */

        .buyer-name {
            font-weight: bold;
            color: #172033;
            margin-bottom: 7px;
        }

        .buyer-info {
            color: #7b8494;
            font-size: 12px;
            line-height: 1.7;
        }

        .buyer-info strong {
            color: #5b6472;
            font-weight: normal;
        }

        /* ================= DETAIL BARANG ================= */

        .detail-box {
            background: #f8fafc;
            border: 1px solid #edf0f3;
            border-radius: 7px;
            padding: 9px 11px;
            margin-bottom: 7px;
        }

        .detail-box:last-child {
            margin-bottom: 0;
        }

        .detail-nama {
            color: #172033;
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .detail-harga {
            color: #7b8494;
            font-size: 12px;
        }

        .detail-harga strong {
            color: #1f6feb;
        }

        .jumlah {
            display: inline-block;
            background: #eaf2ff;
            color: #1f6feb;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .total {
            color: #1f6feb;
            font-weight: bold;
            white-space: nowrap;
        }

        .tanggal {
            white-space: nowrap;
            color: #5d6675;
        }

        .empty-detail {
            color: #9ca3af;
            font-size: 12px;
        }

        /* ================= EMPTY ================= */

        .kosong {
            text-align: center;
            padding: 70px 20px;
        }

        .kosong-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 18px;
            border-radius: 12px;
            background: #f0f4f9;
            color: #7b8494;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .kosong h3 {
            margin: 0 0 8px;
            color: #374151;
            font-size: 17px;
        }

        .kosong p {
            margin: 0;
            color: #8a93a2;
            font-size: 13px;
        }

        /* ================= FOOTER ================= */

        footer {
            padding: 25px 32px;
            text-align: center;
            color: #9ca3af;
            font-size: 11px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
            }

            .topbar {
                padding: 0 22px;
            }

            .content {
                padding: 25px 22px;
            }
        }

        @media (max-width: 700px) {

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .brand {
                padding-bottom: 18px;
                margin-bottom: 15px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }

            .logout {
                position: static;
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: auto;
                padding: 18px;
                gap: 15px;
            }

            .admin-info {
                display: none;
            }

            .content {
                padding: 22px 15px;
            }

            .page-heading {
                flex-direction: column;
            }

            .back-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 450px) {

            .menu {
                grid-template-columns: 1fr;
            }

            .page-heading h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->

<aside class="sidebar">

    <div class="brand">
        <h2>JESIKA MOTOR</h2>
        <p>Panel Administrasi</p>
    </div>

    <div class="menu-title">
        Menu Utama
    </div>

    <nav class="menu">

        <a href="admin.php">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="admin_barang.php">
            <span class="menu-icon">▣</span>
            Data Barang
        </a>

        <a href="tambah_barang.php">
            <span class="menu-icon">＋</span>
            Tambah Barang
        </a>

        <a href="tambah_stok.php">
            <span class="menu-icon">＋</span>
            Tambah Stok
        </a>

        <a href="riwayat.php" class="active">
            <span class="menu-icon">▤</span>
            Riwayat Penjualan
        </a>

    </nav>

    <div class="logout">
        <a href="logout.php">
            Keluar dari Sistem
        </a>
    </div>

</aside>


<!-- ================= MAIN ================= -->

<main class="main">

    <!-- TOPBAR -->

    <header class="topbar">

        <div class="topbar-left">
            <h1>Riwayat Penjualan</h1>
            <p>Kelola dan lihat seluruh transaksi penjualan</p>
        </div>

        <div class="admin-info">

            <div class="admin-circle">
                <?php
                echo strtoupper(
                    substr(
                        htmlspecialchars($_SESSION['nama'] ?? 'A'),
                        0,
                        1
                    )
                );
                ?>
            </div>

            <span>
                <?php
                echo htmlspecialchars(
                    $_SESSION['nama'] ?? 'Administrator'
                );
                ?>
            </span>

        </div>

    </header>


    <!-- CONTENT -->

    <section class="content">

        <div class="page-heading">

            <div>
                <h2>Data Riwayat Transaksi</h2>

                <p>
                    Daftar transaksi pembelian yang telah dilakukan oleh pelanggan.
                </p>
            </div>

            <a href="admin.php" class="back-btn">
                ← Kembali ke Dashboard
            </a>

        </div>


        <!-- CARD -->

        <div class="card">

            <div class="card-header">

                <h3>Daftar Penjualan</h3>

                <span>
                    Data transaksi terbaru ditampilkan di bagian atas
                </span>

            </div>


            <?php if (mysqli_num_rows($result) > 0) { ?>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th class="nomor">
                                    No
                                </th>

                                <th>
                                    Data Pembeli
                                </th>

                                <th>
                                    Barang Dibeli
                                </th>

                                <th>
                                    Jumlah
                                </th>

                                <th>
                                    Total
                                </th>

                                <th>
                                    Tanggal
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php

                        $no = 1;

                        while ($row = mysqli_fetch_assoc($result)) {

                            $id_penjualan = $row['id'];

                            // Ambil detail barang dari transaksi
                            $query_detail = "
                                SELECT
                                    dp.jumlah,
                                    dp.harga,
                                    dp.subtotal,
                                    b.nama
                                FROM detail_penjualan dp
                                INNER JOIN barang b
                                    ON dp.id_barang = b.id
                                WHERE dp.id_penjualan = '$id_penjualan'
                            ";

                            $result_detail = mysqli_query(
                                $conn,
                                $query_detail
                            );

                        ?>

                            <tr>

                                <!-- NOMOR -->

                                <td class="nomor">
                                    <?php
                                    echo $no++;
                                    ?>
                                </td>


                                <!-- DATA PEMBELI -->

                                <td>

                                    <div class="buyer-name">
                                        <?php
                                        echo htmlspecialchars(
                                            $row['nama_pembeli']
                                        );
                                        ?>
                                    </div>

                                    <div class="buyer-info">

                                        <strong>
                                            Telepon:
                                        </strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $row['no_telepon']
                                        );
                                        ?>

                                        <br>

                                        <strong>
                                            Alamat:
                                        </strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $row['alamat']
                                        );
                                        ?>

                                    </div>

                                </td>


                                <!-- BARANG -->

                                <td>

                                    <?php

                                    if (
                                        $result_detail &&
                                        mysqli_num_rows($result_detail) > 0
                                    ) {

                                        while (
                                            $detail =
                                            mysqli_fetch_assoc(
                                                $result_detail
                                            )
                                        ) {

                                    ?>

                                            <div class="detail-box">

                                                <div class="detail-nama">

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $detail['nama']
                                                    );
                                                    ?>

                                                </div>

                                                <div class="detail-harga">

                                                    Rp
                                                    <?php
                                                    echo number_format(
                                                        $detail['harga'],
                                                        0,
                                                        ',',
                                                        '.'
                                                    );
                                                    ?>

                                                    ×

                                                    <?php
                                                    echo $detail['jumlah'];
                                                    ?>

                                                    =

                                                    <strong>

                                                        Rp
                                                        <?php
                                                        echo number_format(
                                                            $detail['subtotal'],
                                                            0,
                                                            ',',
                                                            '.'
                                                        );
                                                        ?>

                                                    </strong>

                                                </div>

                                            </div>

                                    <?php

                                        }

                                    } else {

                                    ?>

                                        <span class="empty-detail">
                                            Detail barang tidak ditemukan
                                        </span>

                                    <?php

                                    }

                                    ?>

                                </td>


                                <!-- JUMLAH -->

                                <td>

                                    <span class="jumlah">

                                        <?php
                                        echo $row['jumlah'];
                                        ?>

                                        barang

                                    </span>

                                </td>


                                <!-- TOTAL -->

                                <td class="total">

                                    Rp
                                    <?php
                                    echo number_format(
                                        $row['total'],
                                        0,
                                        ',',
                                        '.'
                                    );
                                    ?>

                                </td>


                                <!-- TANGGAL -->

                                <td class="tanggal">

                                    <?php
                                    echo date(
                                        'd-m-Y',
                                        strtotime(
                                            $row['tanggal']
                                        )
                                    );
                                    ?>

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else { ?>

                <!-- DATA KOSONG -->

                <div class="kosong">

                    <div class="kosong-icon">
                        ▤
                    </div>

                    <h3>
                        Belum Ada Riwayat Penjualan
                    </h3>

                    <p>
                        Data transaksi akan muncul setelah pembeli melakukan checkout.
                    </p>

                </div>

            <?php } ?>

        </div>

    </section>


    <!-- FOOTER -->

    <footer>
        © <?php echo date('Y'); ?> JESIKA MOTOR — Sistem Informasi Penjualan
    </footer>

</main>

</body>
</html>