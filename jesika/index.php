<?php
include "cek_pembeli.php";
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>JESIKA MOTOR | Beranda</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f6f7f9;
            color: #1f2937;
        }

        a {
            text-decoration: none;
        }

        /* =========================
           HEADER
        ========================= */

        header {
            height: 72px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 6%;

            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;

            background: #111827;
            color: white;

            border-radius: 8px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 19px;
        }

        .logo-text h1 {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: .5px;
            color: #111827;
        }

        .logo-text p {
            font-size: 10px;
            color: #8b929d;
            margin-top: 3px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        nav a {
            color: #59616d;
            font-size: 13px;
            padding: 9px 13px;
            border-radius: 6px;
            transition: .2s;
        }

        nav a:hover {
            background: #f1f3f5;
            color: #111827;
        }

        nav a.active {
            background: #111827;
            color: #ffffff;
        }

        .nav-cart {
            border: 1px solid #e1e5ea;
            margin-left: 4px;
        }

        /* =========================
           HERO
        ========================= */

        .hero {
            width: 88%;
            max-width: 1250px;
            min-height: 330px;

            margin: 34px auto 0;

            background: #111827;
            border-radius: 14px;

            display: flex;
            align-items: center;

            padding: 55px 60px;

            position: relative;
            overflow: hidden;

            color: white;
        }

        .hero::after {
            content: "";
            position: absolute;

            width: 360px;
            height: 360px;

            border: 70px solid rgba(255,255,255,.035);
            border-radius: 50%;

            right: -100px;
            top: -130px;
        }

        .hero-content {
            max-width: 600px;
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-block;

            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 600;

            color: #d1d5db;

            border-bottom: 1px solid #6b7280;

            padding-bottom: 7px;
            margin-bottom: 18px;
        }

        .hero h2 {
            font-size: 38px;
            line-height: 1.2;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .hero p {
            color: #c5cad2;
            font-size: 14px;
            line-height: 1.7;
            max-width: 520px;
        }

        .hero-button {
            display: inline-block;

            margin-top: 24px;

            background: white;
            color: #111827;

            padding: 11px 19px;

            border-radius: 6px;

            font-size: 12px;
            font-weight: 600;

            transition: .2s;
        }

        .hero-button:hover {
            background: #e5e7eb;
        }

        /* =========================
           MAIN
        ========================= */

        main {
            width: 88%;
            max-width: 1250px;

            margin: 55px auto 70px;
        }

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;

            margin-bottom: 24px;

            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 16px;
        }

        .section-header h2 {
            font-size: 22px;
            font-weight: 600;
            color: #111827;
        }

        .section-header p {
            font-size: 12px;
            color: #858c97;
            margin-top: 5px;
        }

        .section-note {
            font-size: 11px;
            color: #7b8490;
        }

        /* =========================
           PRODUK
        ========================= */

        .produk-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .card {
            background: #ffffff;

            border: 1px solid #e4e7eb;
            border-radius: 10px;

            overflow: hidden;

            position: relative;

            transition: .2s;

            display: flex;
            flex-direction: column;
        }

        .card:hover {
            border-color: #cbd0d7;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,.06);
        }

        /* =========================
           CHECKBOX
        ========================= */

        .select-item {
            position: absolute;

            top: 12px;
            left: 12px;

            z-index: 5;

            background: rgba(255,255,255,.95);

            border: 1px solid #e1e5e9;

            padding: 5px 8px;

            border-radius: 5px;

            display: flex;
            align-items: center;
            gap: 5px;

            font-size: 10px;
            color: #555d68;

            cursor: pointer;
        }

        .select-item input {
            width: 14px;
            height: 14px;
            cursor: pointer;
        }

        /* =========================
           GAMBAR
        ========================= */

        .gambar-produk {
            height: 190px;

            background: #fafafa;

            border-bottom: 1px solid #eeeeee;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 20px;
        }

        .gambar-produk img {
            max-width: 100%;
            max-height: 150px;

            object-fit: contain;

            transition: .2s;
        }

        .card:hover .gambar-produk img {
            transform: scale(1.03);
        }

        /* =========================
           CARD BODY
        ========================= */

        .card-body {
            padding: 17px;

            display: flex;
            flex-direction: column;

            flex: 1;
        }

        .card h3 {
            font-size: 14px;
            font-weight: 600;

            color: #252b33;

            margin-bottom: 10px;

            min-height: 18px;
        }

        .harga {
            font-size: 16px;
            font-weight: 700;

            color: #111827;

            margin-bottom: 7px;
        }

        .stok {
            font-size: 11px;
            color: #858c96;

            margin-bottom: 8px;
        }

        .stok span {
            color: #23834d;
            font-weight: 600;
        }

        /* =========================
           QTY
        ========================= */

        .qty-wrapper {
            margin-top: 6px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            font-size: 11px;
            color: #707782;
        }

        .qty-input {
            width: 55px;
            height: 29px;

            border: 1px solid #dfe3e8;
            border-radius: 5px;

            text-align: center;

            font-size: 12px;
            color: #333;

            outline: none;
        }

        .qty-input:focus {
            border-color: #9ca3af;
        }

        /* =========================
           STOK HABIS
        ========================= */

        .stok-habis {
            width: 100%;

            background: #f1f2f4;
            color: #8b929b;

            border-radius: 5px;

            padding: 9px;

            text-align: center;

            font-size: 11px;
            font-weight: 600;

            margin-top: auto;
        }

        /* =========================
           ACTION BAR
        ========================= */

        .floating-action-bar {
            margin-top: 24px;

            background: white;

            border: 1px solid #e1e5e9;

            border-radius: 9px;

            padding: 14px 17px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;

            position: sticky;
            bottom: 15px;

            z-index: 100;

            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        .floating-action-bar p {
            color: #727a85;
            font-size: 11px;
        }

        .btn-submit-multi {
            background: #111827;
            color: white;

            border: none;

            padding: 11px 17px;

            border-radius: 6px;

            font-size: 11px;
            font-weight: 600;

            cursor: pointer;

            white-space: nowrap;

            transition: .2s;
        }

        .btn-submit-multi:hover {
            background: #374151;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #111827;
            color: white;

            padding: 45px 6% 20px;
        }

        .footer-container {
            max-width: 1250px;
            margin: auto;

            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr 1.3fr;

            gap: 45px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;

            margin-bottom: 15px;
        }

        .footer-logo-icon {
            width: 36px;
            height: 36px;

            background: #ffffff;
            color: #111827;

            border-radius: 6px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer strong {
            font-size: 14px;
            letter-spacing: .4px;
        }

        .footer h3 {
            font-size: 13px;
            font-weight: 600;

            margin-bottom: 16px;
        }

        .footer p {
            color: #9ca3af;
            font-size: 11px;
            line-height: 1.8;
        }

        .footer ul {
            list-style: none;
        }

        .footer ul li {
            margin-bottom: 10px;
        }

        .footer ul li a {
            color: #9ca3af;
            font-size: 11px;

            transition: .2s;
        }

        .footer ul li a:hover {
            color: white;
        }

        .copyright {
            max-width: 1250px;

            margin: 35px auto 0;

            padding-top: 17px;

            border-top: 1px solid #293241;

            text-align: center;

            color: #737d8c;

            font-size: 10px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1050px) {

            .produk-container {
                grid-template-columns: repeat(3, 1fr);
            }

            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }

            header {
                padding: 0 4%;
            }

        }

        @media (max-width: 800px) {

            header {
                height: auto;
                padding: 15px 5%;

                flex-direction: column;
                gap: 14px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                width: 90%;
                padding: 40px 30px;
            }

            .hero h2 {
                font-size: 32px;
            }

            .produk-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .floating-action-bar {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .btn-submit-multi {
                width: 100%;
            }

        }

        @media (max-width: 520px) {

            .logo-text h1 {
                font-size: 16px;
            }

            nav a {
                font-size: 11px;
                padding: 7px 9px;
            }

            .hero {
                margin-top: 20px;
                padding: 32px 25px;
            }

            .hero h2 {
                font-size: 28px;
            }

            .hero p {
                font-size: 13px;
            }

            main {
                width: 90%;
                margin-top: 40px;
            }

            .section-header {
                display: block;
            }

            .section-note {
                display: block;
                margin-top: 8px;
            }

            .produk-container {
                grid-template-columns: 1fr;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

        }

    </style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<header>

    <div class="logo">

        <div class="logo-icon">
            🏍
        </div>

        <div class="logo-text">

            <h1>JESIKA MOTOR</h1>

            <p>Sparepart & Aksesoris Motor</p>

        </div>

    </div>


    <nav>

        <a href="index.php" class="active">
            Beranda
        </a>

        <a href="#barang">
            Barang
        </a>

        <a href="keranjang.php" class="nav-cart">
            Keranjang
        </a>

        <a href="logout.php">
            Keluar
        </a>

    </nav>

</header>


<!-- =========================
     HERO
========================= -->

<section class="hero">

    <div class="hero-content">

        <span class="hero-label">
            JESIKA MOTOR
        </span>

        <h2>
            Kebutuhan Motor,
            <br>
            Lebih Mudah.
        </h2>

        <p>
            Temukan berbagai sparepart dan aksesoris
            sepeda motor dengan pilihan produk yang
            tersedia dan harga yang jelas.
        </p>

        <a href="#barang" class="hero-button">
            Lihat Produk
        </a>

    </div>

</section>


<!-- =========================
     PRODUK
========================= -->

<main id="barang">

    <div class="section-header">

        <div>

            <h2>Daftar Barang</h2>

            <p>
                Pilih produk yang ingin dimasukkan ke keranjang.
            </p>

        </div>

        <span class="section-note">
            Pilih produk & tentukan jumlah
        </span>

    </div>


    <form action="tambah_keranjang.php" method="POST">

        <div class="produk-container">


            <?php

            $result = mysqli_query(
                $conn,
                "SELECT * FROM barang"
            );

            while ($row = mysqli_fetch_assoc($result)) {

                $id_barang = $row['id'];

            ?>

                <div class="card">


                    <?php if ($row['stok'] > 0) { ?>

                        <label class="select-item">

                            <input
                                type="checkbox"
                                name="pilih_item[]"
                                value="<?php echo $id_barang; ?>"
                            >

                            Pilih

                        </label>

                    <?php } ?>


                    <div class="gambar-produk">

                        <img
                            src="images/<?php echo htmlspecialchars($row['gambar']); ?>"
                            alt="<?php echo htmlspecialchars($row['nama']); ?>"
                        >

                    </div>


                    <div class="card-body">

                        <h3>

                            <?php
                            echo htmlspecialchars(
                                $row['nama']
                            );
                            ?>

                        </h3>


                        <div class="harga">

                            Rp <?php

                            echo number_format(
                                $row['harga'],
                                0,
                                ',',
                                '.'
                            );

                            ?>

                        </div>


                        <div class="stok">

                            Stok:
                            <span>
                                <?php echo $row['stok']; ?>
                            </span>

                        </div>


                        <?php

                        if ($row['stok'] > 0) {

                        ?>

                            <div class="qty-wrapper">

                                <label
                                    for="qty_<?php echo $id_barang; ?>"
                                >
                                    Jumlah
                                </label>

                                <input
                                    type="number"
                                    id="qty_<?php echo $id_barang; ?>"
                                    name="qty[<?php echo $id_barang; ?>]"
                                    class="qty-input"
                                    value="1"
                                    min="1"
                                    max="<?php echo $row['stok']; ?>"
                                >

                            </div>

                        <?php

                        } else {

                        ?>

                            <div class="stok-habis">
                                Stok Habis
                            </div>

                        <?php

                        }

                        ?>

                    </div>

                </div>


            <?php

            }

            ?>

        </div>


        <!-- =========================
             ACTION BAR
        ========================= -->

        <div class="floating-action-bar">

            <p>
                Centang barang yang ingin dibeli dan tentukan jumlahnya.
            </p>

            <button
                type="submit"
                name="submit_multi"
                class="btn-submit-multi"
            >
                Tambahkan ke Keranjang
            </button>

        </div>

    </form>

</main>


<!-- =========================
     FOOTER
========================= -->

<footer>

    <div class="footer-container">


        <div class="footer">

            <div class="footer-logo">

                <div class="footer-logo-icon">
                    🏍
                </div>

                <strong>
                    JESIKA MOTOR
                </strong>

            </div>

            <p>
                Menyediakan berbagai kebutuhan
                sparepart dan aksesoris sepeda motor
                dengan pilihan produk yang tersedia.
            </p>

        </div>


        <div class="footer">

            <h3>Menu</h3>

            <ul>

                <li>
                    <a href="index.php">
                        Beranda
                    </a>
                </li>

                <li>
                    <a href="#barang">
                        Barang
                    </a>
                </li>

                <li>
                    <a href="keranjang.php">
                        Keranjang
                    </a>
                </li>

                <li>
                    <a href="logout.php">
                        Keluar
                    </a>
                </li>

            </ul>

        </div>


        <div class="footer">

            <h3>Informasi</h3>

            <p>
                Telepon
                <br>
                +62 812-3456-7890
            </p>

            <br>

            <p>
                Email
                <br>
                info@jesikamotor.com
            </p>

            <br>

            <p>
                Alamat
                <br>
                Medan, Sumatera Utara
            </p>

        </div>


        <div class="footer">

            <h3>Jam Operasional</h3>

            <p>
                Senin - Jumat
                <br>
                08.00 - 17.00 WIB
            </p>

            <br>

            <p>
                Sabtu
                <br>
                08.00 - 14.00 WIB
            </p>

            <br>

            <p>
                Minggu
                <br>
                Tutup
            </p>

        </div>


    </div>


    <div class="copyright">

        © 2026 JESIKA MOTOR — Jesika Tarigan

    </div>

</footer>


</body>

</html>