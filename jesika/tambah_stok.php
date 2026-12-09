<?php
include "cek_admin.php";
include "koneksi.php";

$pesan = "";
$tipe_pesan = "";

$id_barang = "";
$jumlah = "";

/* ==========================================
   PROSES TAMBAH STOK
========================================== */

if (isset($_POST['tambah_stok'])) {

    $id_barang = (int) $_POST['id_barang'];
    $jumlah    = (int) $_POST['jumlah'];

    // Cek jumlah stok
    if ($jumlah <= 0) {

        $pesan = "Jumlah stok harus lebih dari 0!";
        $tipe_pesan = "error";

    } else {

        // Cek apakah barang tersedia
        $cek = mysqli_query(
            $conn,
            "SELECT * FROM barang WHERE id = $id_barang"
        );

        if (mysqli_num_rows($cek) > 0) {

            $barang = mysqli_fetch_assoc($cek);

            // Stok lama
            $stok_lama = (int) $barang['stok'];

            // Stok baru
            $stok_baru = $stok_lama + $jumlah;

            // Update stok
            $update = mysqli_query(
                $conn,
                "UPDATE barang
                 SET stok = $stok_baru
                 WHERE id = $id_barang"
            );

            if ($update) {

                $pesan =
                    "Stok barang berhasil ditambahkan! " .
                    "Stok sebelumnya: $stok_lama, " .
                    "ditambahkan: $jumlah, " .
                    "stok sekarang: $stok_baru.";

                $tipe_pesan = "success";

                $jumlah = "";

            } else {

                $pesan = "Stok gagal diperbarui!";
                $tipe_pesan = "error";
            }

        } else {

            $pesan = "Barang tidak ditemukan!";
            $tipe_pesan = "error";
        }
    }
}


/* ==========================================
   AMBIL DATA BARANG
========================================== */

$result = mysqli_query(
    $conn,
    "SELECT * FROM barang
     ORDER BY nama ASC"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Tambah Stok | JESIKA MOTOR
    </title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #172033;
            min-height: 100vh;
        }

        /* ==========================================
           LAYOUT
        ========================================== */

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* ==========================================
           SIDEBAR
        ========================================== */

        .sidebar {
            width: 245px;

            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;

            padding: 25px 16px;

            background: #0f172a;
            color: white;

            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 5px 10px 30px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #1f6feb;

            color: white;

            font-size: 13px;
            font-weight: 800;
        }

        .brand-text h2 {
            color: white;
            font-size: 17px;
        }

        .brand-text p {
            margin-top: 3px;

            color: #94a3b8;

            font-size: 10px;
            letter-spacing: 1px;
        }

        .menu-title {
            color: #64748b;

            font-size: 10px;
            font-weight: bold;

            text-transform: uppercase;
            letter-spacing: 1.2px;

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
            gap: 12px;

            padding: 12px;

            color: #cbd5e1;

            text-decoration: none;

            border-radius: 9px;

            font-size: 13px;
            font-weight: 600;

            transition: 0.2s;
        }

        .menu a:hover {
            background: #1e293b;
            color: white;
        }

        .menu a.active {
            background: #1f6feb;
            color: white;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 14px;
        }

        .sidebar-bottom {
            position: absolute;

            left: 16px;
            right: 16px;
            bottom: 22px;

            padding-top: 18px;

            border-top: 1px solid #1e293b;
        }

        .logout {
            display: flex;
            align-items: center;
            gap: 10px;

            padding: 11px 12px;

            color: #f87171;

            text-decoration: none;

            border-radius: 9px;

            font-size: 13px;
            font-weight: 600;
        }

        .logout:hover {
            background: #1e293b;
        }

        /* ==========================================
           MAIN
        ========================================== */

        .main {
            margin-left: 245px;

            width: calc(100% - 245px);

            min-height: 100vh;
        }

        /* ==========================================
           TOPBAR
        ========================================== */

        .topbar {
            height: 72px;

            background: white;

            border-bottom: 1px solid #e5e7eb;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 35px;
        }

        .topbar-left h1 {
            color: #0f172a;
            font-size: 20px;
        }

        .topbar-left p {
            margin-top: 4px;

            color: #64748b;

            font-size: 12px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #e8f0ff;

            color: #1f6feb;

            font-size: 13px;
            font-weight: bold;
        }

        .admin-info span {
            color: #334155;

            font-size: 12px;
            font-weight: 600;
        }

        /* ==========================================
           CONTENT
        ========================================== */

        .content {
            padding: 35px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading .label {
            display: inline-block;

            margin-bottom: 8px;

            color: #1f6feb;

            font-size: 10px;
            font-weight: bold;

            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .page-heading h2 {
            color: #0f172a;
            font-size: 27px;
        }

        .page-heading p {
            margin-top: 7px;

            color: #64748b;

            font-size: 13px;
        }

        /* ==========================================
           FORM WRAPPER
        ========================================== */

        .form-wrapper {
            max-width: 900px;

            display: grid;

            grid-template-columns: 1fr 280px;

            gap: 22px;
        }

        .form-card,
        .info-card {
            background: white;

            border: 1px solid #e5e7eb;

            border-radius: 14px;

            box-shadow:
                0 5px 20px
                rgba(15, 23, 42, 0.04);
        }

        .form-card {
            padding: 28px;
        }

        .card-header {
            padding-bottom: 20px;

            margin-bottom: 23px;

            border-bottom: 1px solid #edf0f4;
        }

        .card-header h3 {
            color: #0f172a;
            font-size: 16px;
        }

        .card-header p {
            margin-top: 5px;

            color: #94a3b8;

            font-size: 12px;
        }

        /* ==========================================
           ALERT
        ========================================== */

        .alert {
            padding: 13px 14px;

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 12px;
            font-weight: 600;

            line-height: 1.5;
        }

        .success {
            background: #ecfdf3;

            color: #15803d;

            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fef2f2;

            color: #b91c1c;

            border: 1px solid #fecaca;
        }

        /* ==========================================
           FORM
        ========================================== */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;

            margin-bottom: 7px;

            color: #334155;

            font-size: 12px;
            font-weight: 700;
        }

        .form-group select,
        .form-group input {
            width: 100%;

            padding: 12px 13px;

            border: 1px solid #dbe2ea;

            border-radius: 8px;

            background: #fafbfc;

            outline: none;

            color: #172033;

            font-size: 13px;

            transition: 0.2s;
        }

        .form-group select {
            cursor: pointer;
        }

        .form-group select:focus,
        .form-group input:focus {
            border-color: #1f6feb;

            background: white;

            box-shadow:
                0 0 0 3px
                rgba(31, 111, 235, 0.08);
        }

        .form-group input::placeholder {
            color: #a8b1bf;
        }

        /* ==========================================
           INFO BOX
        ========================================== */

        .info-box {
            margin-top: 10px;

            padding: 13px 14px;

            border-radius: 8px;

            background: #eff6ff;

            border: 1px solid #dbeafe;

            color: #1d4ed8;

            font-size: 11px;

            line-height: 1.6;
        }

        .info-box strong {
            font-weight: 700;
        }

        /* ==========================================
           BUTTON
        ========================================== */

        .button-group {
            display: flex;

            gap: 10px;

            margin-top: 25px;

            padding-top: 20px;

            border-top: 1px solid #edf0f4;
        }

        .btn {
            display: inline-flex;

            align-items: center;

            justify-content: center;

            padding: 11px 18px;

            border: none;

            border-radius: 8px;

            text-decoration: none;

            font-size: 12px;
            font-weight: 700;

            cursor: pointer;

            transition: 0.2s;
        }

        .btn-back {
            flex: 1;

            background: #f1f5f9;

            color: #475569;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        .btn-save {
            flex: 1;

            background: #1f6feb;

            color: white;

            box-shadow:
                0 5px 14px
                rgba(31, 111, 235, 0.18);
        }

        .btn-save:hover {
            background: #185abc;

            transform: translateY(-1px);
        }

        /* ==========================================
           INFO CARD
        ========================================== */

        .info-card {
            height: fit-content;

            padding: 22px;
        }

        .info-card-title {
            display: flex;

            align-items: center;

            gap: 9px;

            margin-bottom: 20px;
        }

        .info-icon {
            width: 34px;
            height: 34px;

            border-radius: 8px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #eff6ff;

            color: #1f6feb;

            font-size: 15px;
            font-weight: bold;
        }

        .info-card-title h3 {
            color: #0f172a;
            font-size: 14px;
        }

        .info-list {
            display: flex;

            flex-direction: column;

            gap: 15px;
        }

        .info-item {
            padding-bottom: 14px;

            border-bottom: 1px solid #edf0f4;
        }

        .info-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-item strong {
            display: block;

            margin-bottom: 4px;

            color: #334155;

            font-size: 11px;
        }

        .info-item span {
            color: #94a3b8;

            font-size: 10px;

            line-height: 1.5;
        }

        /* ==========================================
           RESPONSIVE
        ========================================== */

        @media (max-width: 900px) {

            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;

                width: calc(100% - 210px);
            }

            .form-wrapper {
                grid-template-columns: 1fr;

                max-width: 700px;
            }

            .info-card {
                order: 2;
            }
        }

        @media (max-width: 700px) {

            .sidebar {
                width: 70px;

                padding: 20px 10px;
            }

            .brand {
                justify-content: center;

                padding: 5px 0 25px;
            }

            .brand-text,
            .menu-title,
            .menu a span,
            .logout span {
                display: none;
            }

            .brand-icon {
                width: 40px;
                height: 40px;
            }

            .menu a,
            .logout {
                justify-content: center;

                padding: 12px 5px;
            }

            .main {
                margin-left: 70px;

                width: calc(100% - 70px);
            }

            .topbar {
                padding: 0 20px;
            }

            .topbar-left h1 {
                font-size: 17px;
            }

            .admin-info span {
                display: none;
            }

            .content {
                padding: 25px 18px;
            }
        }

        @media (max-width: 500px) {

            .page-heading h2 {
                font-size: 23px;
            }

            .form-card {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .info-card {
                padding: 18px;
            }
        }

    </style>

</head>

<body>

<div class="layout">

    <!-- ==========================================
         SIDEBAR
    ========================================== -->

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                JM
            </div>

            <div class="brand-text">

                <h2>
                    JESIKA MOTOR
                </h2>

                <p>
                    ADMIN PANEL
                </p>

            </div>

        </div>


        <div class="menu-title">
            Menu Utama
        </div>


        <div class="menu">

            <a href="admin.php">

                <div class="menu-icon">
                    ▦
                </div>

                <span>
                    Dashboard
                </span>

            </a>


            <a href="admin_barang.php">

                <div class="menu-icon">
                    ▤
                </div>

                <span>
                    Data Barang
                </span>

            </a>


            <a href="tambah_barang.php">

                <div class="menu-icon">
                    ＋
                </div>

                <span>
                    Tambah Barang
                </span>

            </a>


            <a
                href="tambah_stok.php"
                class="active"
            >

                <div class="menu-icon">
                    ＋
                </div>

                <span>
                    Tambah Stok
                </span>

            </a>


            <a href="riwayat.php">

                <div class="menu-icon">
                    ◷
                </div>

                <span>
                    Riwayat Penjualan
                </span>

            </a>

        </div>


        <div class="sidebar-bottom">

            <a
                href="logout.php"
                class="logout"
            >

                <div class="menu-icon">
                    ⇥
                </div>

                <span>
                    Keluar
                </span>

            </a>

        </div>

    </aside>


    <!-- ==========================================
         MAIN
    ========================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <h1>
                    Tambah Stok
                </h1>

                <p>
                    Kelola dan perbarui persediaan barang
                </p>

            </div>


            <div class="admin-info">

                <div class="admin-avatar">

                    <?php

                    echo strtoupper(
                        substr(
                            $_SESSION['nama'] ?? 'A',
                            0,
                            1
                        )
                    );

                    ?>

                </div>

                <span>

                    <?php

                    echo htmlspecialchars(
                        $_SESSION['nama']
                        ?? 'Administrator'
                    );

                    ?>

                </span>

            </div>

        </header>


        <!-- CONTENT -->

        <section class="content">


            <div class="page-heading">

                <span class="label">
                    Inventory Management
                </span>

                <h2>
                    Tambah Stok Barang
                </h2>

                <p>
                    Pilih barang dan masukkan jumlah stok
                    yang ingin ditambahkan.
                </p>

            </div>


            <div class="form-wrapper">


                <!-- ==================================
                     FORM CARD
                =================================== -->

                <div class="form-card">


                    <div class="card-header">

                        <h3>
                            Perbarui Persediaan
                        </h3>

                        <p>
                            Data stok akan langsung diperbarui
                            setelah proses berhasil.
                        </p>

                    </div>


                    <!-- PESAN -->

                    <?php if (!empty($pesan)) { ?>

                        <div
                            class="alert
                            <?php echo $tipe_pesan; ?>"
                        >

                            <?php

                            echo htmlspecialchars($pesan);

                            ?>

                        </div>

                    <?php } ?>


                    <!-- FORM -->

                    <form method="POST">


                        <!-- PILIH BARANG -->

                        <div class="form-group">

                            <label>
                                Pilih Barang
                            </label>


                            <select
                                name="id_barang"
                                required
                            >

                                <option value="">
                                    -- Pilih Barang --
                                </option>


                                <?php

                                if (
                                    mysqli_num_rows($result)
                                    > 0
                                ) {

                                    while (
                                        $row =
                                        mysqli_fetch_assoc(
                                            $result
                                        )
                                    ) {

                                ?>

                                    <option
                                        value="<?php
                                            echo $row['id'];
                                        ?>"
                                        <?php
                                        if (
                                            $id_barang
                                            == $row['id']
                                        ) {
                                            echo 'selected';
                                        }
                                        ?>
                                    >

                                        <?php

                                        echo htmlspecialchars(
                                            $row['nama']
                                        );

                                        ?>

                                        &nbsp;—&nbsp;

                                        Stok:
                                        <?php
                                        echo $row['stok'];
                                        ?>

                                    </option>

                                <?php

                                    }

                                }

                                ?>

                            </select>

                        </div>


                        <!-- JUMLAH -->

                        <div class="form-group">

                            <label>
                                Jumlah Stok yang Ditambahkan
                            </label>


                            <input
                                type="number"
                                name="jumlah"
                                min="1"
                                placeholder="Contoh: 10"
                                value="<?php
                                    echo htmlspecialchars(
                                        $jumlah
                                    );
                                ?>"
                                required
                            >


                            <div class="info-box">

                                Masukkan jumlah stok tambahan
                                yang ingin dimasukkan.

                                <br><br>

                                Contoh:
                                stok saat ini <strong>10</strong>,
                                ditambah <strong>5</strong>,
                                maka stok menjadi
                                <strong>15</strong>.

                            </div>

                        </div>


                        <!-- BUTTON -->

                        <div class="button-group">

                            <a
                                href="admin_barang.php"
                                class="btn btn-back"
                            >
                                ← Kembali
                            </a>


                            <button
                                type="submit"
                                name="tambah_stok"
                                class="btn btn-save"
                            >
                                Tambah Stok
                            </button>

                        </div>


                    </form>

                </div>


                <!-- ==================================
                     INFO CARD
                =================================== -->

                <div class="info-card">


                    <div class="info-card-title">

                        <div class="info-icon">
                            i
                        </div>

                        <h3>
                            Informasi Stok
                        </h3>

                    </div>


                    <div class="info-list">


                        <div class="info-item">

                            <strong>
                                Pilih Barang
                            </strong>

                            <span>
                                Pilih produk yang ingin
                                ditambahkan stoknya dari
                                daftar yang tersedia.
                            </span>

                        </div>


                        <div class="info-item">

                            <strong>
                                Jumlah Tambahan
                            </strong>

                            <span>
                                Masukkan jumlah stok baru
                                yang ingin ditambahkan.
                                Nilai harus lebih dari 0.
                            </span>

                        </div>


                        <div class="info-item">

                            <strong>
                                Perhitungan Stok
                            </strong>

                            <span>
                                Stok baru dihitung dari stok
                                lama ditambah jumlah stok
                                yang dimasukkan.
                            </span>

                        </div>


                        <div class="info-item">

                            <strong>
                                Contoh
                            </strong>

                            <span>
                                Jika stok awal 20 dan
                                ditambahkan 10, stok akhir
                                menjadi 30.
                            </span>

                        </div>


                    </div>

                </div>


            </div>

        </section>

    </main>

</div>

</body>

</html>