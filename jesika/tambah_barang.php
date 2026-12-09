<?php
include "cek_admin.php";
include "koneksi.php";

$pesan = "";
$tipe_pesan = "";

$nama = "";
$harga = "";
$stok = "";

if (isset($_POST['simpan'])) {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    // ==============================
    // CEK DATA
    // ==============================

    if (empty($nama) || empty($harga) || empty($stok)) {

        $pesan = "Semua data harus diisi!";
        $tipe_pesan = "error";

    } else {

        // ==============================
        // PROSES UPLOAD GAMBAR
        // ==============================

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {

            $nama_file = $_FILES['gambar']['name'];
            $tmp_file  = $_FILES['gambar']['tmp_name'];
            $ukuran    = $_FILES['gambar']['size'];

            // Ambil ekstensi
            $ekstensi = strtolower(
                pathinfo($nama_file, PATHINFO_EXTENSION)
            );

            // Format yang diperbolehkan
            $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $ekstensi_valid)) {

                $pesan = "Format gambar harus JPG, JPEG, PNG, atau WEBP!";
                $tipe_pesan = "error";

            } elseif ($ukuran > 5 * 1024 * 1024) {

                $pesan = "Ukuran gambar maksimal 5 MB!";
                $tipe_pesan = "error";

            } else {

                // Nama file unik
                $nama_gambar = time() . "_" . uniqid() . "." . $ekstensi;

                $folder = "images/";

                // Buat folder jika belum ada
                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }

                $tujuan = $folder . $nama_gambar;

                // ==============================
                // PINDAHKAN GAMBAR
                // ==============================

                if (move_uploaded_file($tmp_file, $tujuan)) {

                    // ==============================
                    // SIMPAN KE DATABASE
                    // ==============================

                    $query = mysqli_query(
                        $conn,
                        "INSERT INTO barang
                        (nama, harga, stok, gambar)
                        VALUES
                        ('$nama', '$harga', '$stok', '$nama_gambar')"
                    );

                    if ($query) {

                        $pesan = "Data barang berhasil ditambahkan!";
                        $tipe_pesan = "success";

                        $nama = "";
                        $harga = "";
                        $stok = "";

                    } else {

                        // Hapus gambar jika database gagal
                        if (file_exists($tujuan)) {
                            unlink($tujuan);
                        }

                        $pesan = "Data gagal disimpan ke database!";
                        $tipe_pesan = "error";
                    }

                } else {

                    $pesan = "Gambar gagal di-upload!";
                    $tipe_pesan = "error";
                }
            }

        } else {

            $pesan = "Silakan pilih gambar barang!";
            $tipe_pesan = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Tambah Barang | JESIKA MOTOR</title>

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

        /* ==============================
           LAYOUT
        ============================== */

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* ==============================
           SIDEBAR
        ============================== */

        .sidebar {
            width: 245px;
            background: #0f172a;
            color: white;
            padding: 25px 16px;

            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;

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

            font-size: 19px;
            font-weight: bold;
        }

        .brand-text h2 {
            font-size: 17px;
            color: white;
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

        /* ==============================
           MAIN
        ============================== */

        .main {
            margin-left: 245px;
            width: calc(100% - 245px);
            min-height: 100vh;
        }

        /* ==============================
           TOPBAR
        ============================== */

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
            font-size: 20px;
            color: #0f172a;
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

            background: #e8f0ff;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #1f6feb;

            font-size: 13px;
            font-weight: bold;
        }

        .admin-info span {
            color: #334155;

            font-size: 12px;
            font-weight: 600;
        }

        /* ==============================
           CONTENT
        ============================== */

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

        /* ==============================
           FORM LAYOUT
        ============================== */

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
                0 5px 20px rgba(15, 23, 42, 0.04);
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

        /* ==============================
           ALERT
        ============================== */

        .alert {
            padding: 12px 14px;

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 12px;
            font-weight: 600;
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

        /* ==============================
           FORM
        ============================== */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;

            margin-bottom: 7px;

            color: #334155;

            font-size: 12px;
            font-weight: 700;
        }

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

        .form-group input:focus {
            border-color: #1f6feb;

            background: white;

            box-shadow:
                0 0 0 3px rgba(31, 111, 235, 0.08);
        }

        .form-group input[type="file"] {
            padding: 9px;

            background: white;

            cursor: pointer;
        }

        .form-group input::placeholder {
            color: #a8b1bf;
        }

        .info-text {
            margin-top: 6px;

            color: #94a3b8;

            font-size: 10px;
            line-height: 1.5;
        }

        /* ==============================
           BUTTON
        ============================== */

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
            background: #f1f5f9;
            color: #475569;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        .btn-save {
            background: #1f6feb;
            color: white;

            box-shadow:
                0 5px 14px rgba(31, 111, 235, 0.18);
        }

        .btn-save:hover {
            background: #185abc;
            transform: translateY(-1px);
        }

        /* ==============================
           INFO CARD
        ============================== */

        .info-card {
            padding: 22px;
            height: fit-content;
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

            background: #eff6ff;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #1f6feb;

            font-size: 15px;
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

        /* ==============================
           RESPONSIVE
        ============================== */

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

    <!-- ==============================
         SIDEBAR
    ============================== -->

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                JM
            </div>

            <div class="brand-text">

                <h2>JESIKA MOTOR</h2>

                <p>ADMIN PANEL</p>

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


            <a href="tambah_barang.php" class="active">

                <div class="menu-icon">
                    ＋
                </div>

                <span>
                    Tambah Barang
                </span>

            </a>


            <a href="tambah_stok.php">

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

            <a href="logout.php" class="logout">

                <div class="menu-icon">
                    ⇥
                </div>

                <span>
                    Keluar
                </span>

            </a>

        </div>

    </aside>


    <!-- ==============================
         MAIN
    ============================== -->

    <main class="main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <h1>
                    Tambah Barang
                </h1>

                <p>
                    Menambahkan produk baru ke dalam sistem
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
                        $_SESSION['nama'] ?? 'Administrator'
                    );
                    ?>
                </span>

            </div>

        </header>


        <!-- CONTENT -->

        <section class="content">

            <div class="page-heading">

                <span class="label">
                    Product Management
                </span>

                <h2>
                    Tambah Barang
                </h2>

                <p>
                    Isi informasi produk yang ingin ditambahkan ke data barang.
                </p>

            </div>


            <div class="form-wrapper">


                <!-- FORM CARD -->

                <div class="form-card">

                    <div class="card-header">

                        <h3>
                            Informasi Barang
                        </h3>

                        <p>
                            Lengkapi seluruh data produk di bawah ini.
                        </p>

                    </div>


                    <?php if (!empty($pesan)) { ?>

                        <div class="alert <?php echo $tipe_pesan; ?>">

                            <?php
                            echo htmlspecialchars($pesan);
                            ?>

                        </div>

                    <?php } ?>


                    <form
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        <!-- NAMA -->

                        <div class="form-group">

                            <label>
                                Nama Barang
                            </label>

                            <input
                                type="text"
                                name="nama"
                                placeholder="Contoh: Oli Motor"
                                value="<?php
                                echo htmlspecialchars($nama);
                                ?>"
                                required
                            >

                        </div>


                        <!-- HARGA -->

                        <div class="form-group">

                            <label>
                                Harga Barang
                            </label>

                            <input
                                type="number"
                                name="harga"
                                placeholder="Contoh: 50000"
                                min="0"
                                value="<?php
                                echo htmlspecialchars($harga);
                                ?>"
                                required
                            >

                        </div>


                        <!-- STOK -->

                        <div class="form-group">

                            <label>
                                Stok Barang
                            </label>

                            <input
                                type="number"
                                name="stok"
                                placeholder="Contoh: 20"
                                min="0"
                                value="<?php
                                echo htmlspecialchars($stok);
                                ?>"
                                required
                            >

                        </div>


                        <!-- GAMBAR -->

                        <div class="form-group">

                            <label>
                                Foto Barang
                            </label>

                            <input
                                type="file"
                                name="gambar"
                                accept=".jpg,.jpeg,.png,.webp"
                                required
                            >

                            <div class="info-text">
                                Format yang diperbolehkan:
                                JPG, JPEG, PNG, WEBP.
                                Ukuran maksimal 5 MB.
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
                                name="simpan"
                                class="btn btn-save"
                            >
                                Simpan Barang
                            </button>

                        </div>

                    </form>

                </div>


                <!-- INFO CARD -->

                <div class="info-card">

                    <div class="info-card-title">

                        <div class="info-icon">
                            i
                        </div>

                        <h3>
                            Informasi
                        </h3>

                    </div>


                    <div class="info-list">

                        <div class="info-item">

                            <strong>
                                Nama Barang
                            </strong>

                            <span>
                                Masukkan nama produk secara jelas agar
                                mudah dikenali pada daftar barang.
                            </span>

                        </div>


                        <div class="info-item">

                            <strong>
                                Harga
                            </strong>

                            <span>
                                Masukkan harga barang dalam angka
                                tanpa tanda titik atau koma.
                            </span>

                        </div>


                        <div class="info-item">

                            <strong>
                                Stok
                            </strong>

                            <span>
                                Masukkan jumlah stok barang yang
                                tersedia saat ini.
                            </span>

                        </div>


                        <div class="info-item">

                            <strong>
                                Foto Barang
                            </strong>

                            <span>
                                Gunakan gambar dengan format JPG,
                                JPEG, PNG, atau WEBP dengan ukuran
                                maksimal 5 MB.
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