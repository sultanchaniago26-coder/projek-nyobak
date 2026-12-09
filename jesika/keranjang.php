<?php
include "cek_pembeli.php";
include "koneksi.php";

$keranjang = $_SESSION['keranjang'] ?? [];

$total = 0;
$total_item = 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang | Jesika Motor</title>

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
            color: white;
        }

        /* =========================
           MAIN
        ========================= */

        main {
            width: 88%;
            max-width: 1100px;

            margin: 50px auto 70px;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-label {
            display: inline-block;

            font-size: 10px;
            font-weight: 600;

            letter-spacing: 1.3px;

            color: #737b86;

            margin-bottom: 9px;
        }

        .page-header h2 {
            font-size: 27px;
            font-weight: 600;

            color: #111827;

            margin-bottom: 7px;
        }

        .page-header p {
            color: #858d98;
            font-size: 12px;
        }

        /* =========================
           CONTENT
        ========================= */

        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 300px;

            gap: 22px;

            align-items: start;
        }

        /* =========================
           CART LIST
        ========================= */

        .cart-box {
            background: white;

            border: 1px solid #e2e6eb;

            border-radius: 10px;

            overflow: hidden;
        }

        .cart-heading {
            padding: 17px 20px;

            border-bottom: 1px solid #e8ebef;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-heading h3 {
            font-size: 14px;
            font-weight: 600;

            color: #252b33;
        }

        .cart-heading span {
            font-size: 11px;
            color: #8a929d;
        }

        .cart-item {
            padding: 18px 20px;

            display: grid;

            grid-template-columns: 75px 1fr auto;

            gap: 17px;

            align-items: center;

            border-bottom: 1px solid #edf0f2;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        /* =========================
           PRODUCT IMAGE
        ========================= */

        .product-image {
            width: 75px;
            height: 75px;

            background: #fafafa;

            border: 1px solid #eceef1;

            border-radius: 7px;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 8px;
        }

        .product-image img {
            max-width: 100%;
            max-height: 100%;

            object-fit: contain;
        }

        /* =========================
           PRODUCT INFO
        ========================= */

        .product-info h4 {
            font-size: 13px;
            font-weight: 600;

            color: #252b33;

            margin-bottom: 7px;
        }

        .product-info p {
            font-size: 11px;
            color: #858c96;

            margin-bottom: 5px;
        }

        .product-info .price {
            font-size: 12px;
            font-weight: 600;

            color: #111827;
        }

        .quantity {
            font-size: 11px;
            color: #777f89;

            margin-top: 6px;
        }

        /* =========================
           SUBTOTAL
        ========================= */

        .item-total {
            text-align: right;
        }

        .item-total small {
            display: block;

            font-size: 10px;

            color: #9299a3;

            margin-bottom: 5px;
        }

        .item-total strong {
            font-size: 13px;

            color: #111827;
        }

        /* =========================
           SUMMARY
        ========================= */

        .summary-box {
            background: white;

            border: 1px solid #e2e6eb;

            border-radius: 10px;

            padding: 21px;

            position: sticky;
            top: 95px;
        }

        .summary-box h3 {
            font-size: 14px;

            font-weight: 600;

            color: #252b33;

            padding-bottom: 15px;

            border-bottom: 1px solid #e8ebef;
        }

        .summary-row {
            display: flex;

            justify-content: space-between;
            align-items: center;

            margin-top: 15px;

            font-size: 11px;

            color: #777f89;
        }

        .summary-row strong {
            color: #333a44;
            font-weight: 600;
        }

        .summary-total {
            margin-top: 17px;
            padding-top: 17px;

            border-top: 1px solid #e5e7eb;

            display: flex;

            justify-content: space-between;
            align-items: center;
        }

        .summary-total span {
            font-size: 12px;

            color: #555d68;
        }

        .summary-total strong {
            font-size: 18px;

            color: #111827;
        }

        /* =========================
           BUTTON
        ========================= */

        .btn-checkout {
            display: block;

            width: 100%;

            margin-top: 19px;

            padding: 12px;

            background: #111827;
            color: white;

            border: none;

            border-radius: 6px;

            text-align: center;

            font-size: 12px;
            font-weight: 600;

            transition: .2s;
        }

        .btn-checkout:hover {
            background: #374151;
        }

        .btn-shopping {
            display: block;

            width: 100%;

            margin-top: 9px;

            padding: 11px;

            background: white;
            color: #4b5563;

            border: 1px solid #dfe3e8;

            border-radius: 6px;

            text-align: center;

            font-size: 11px;
            font-weight: 600;

            transition: .2s;
        }

        .btn-shopping:hover {
            background: #f7f8f9;
        }

        /* =========================
           EMPTY CART
        ========================= */

        .empty-cart {
            background: white;

            border: 1px solid #e2e6eb;

            border-radius: 10px;

            padding: 65px 25px;

            text-align: center;
        }

        .empty-icon {
            width: 55px;
            height: 55px;

            margin: 0 auto 18px;

            background: #f1f3f5;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;
        }

        .empty-cart h3 {
            font-size: 16px;

            color: #303640;

            margin-bottom: 8px;
        }

        .empty-cart p {
            font-size: 11px;

            color: #8b929c;

            margin-bottom: 20px;
        }

        .empty-cart a {
            display: inline-block;

            background: #111827;
            color: white;

            padding: 10px 18px;

            border-radius: 6px;

            font-size: 11px;
            font-weight: 600;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #111827;

            color: white;

            padding: 40px 6% 20px;
        }

        .footer-container {
            max-width: 1100px;

            margin: auto;

            display: grid;

            grid-template-columns: 2fr 1fr 1.5fr;

            gap: 45px;
        }

        .footer-logo {
            display: flex;
            align-items: center;

            gap: 10px;

            margin-bottom: 14px;
        }

        .footer-logo-icon {
            width: 36px;
            height: 36px;

            background: white;
            color: #111827;

            border-radius: 6px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer strong {
            font-size: 14px;
        }

        .footer h3 {
            font-size: 13px;

            margin-bottom: 14px;
        }

        .footer p {
            color: #9ca3af;

            font-size: 11px;

            line-height: 1.8;
        }

        .footer ul {
            list-style: none;
        }

        .footer li {
            margin-bottom: 9px;
        }

        .footer li a {
            color: #9ca3af;

            font-size: 11px;
        }

        .footer li a:hover {
            color: white;
        }

        .copyright {
            max-width: 1100px;

            margin: 30px auto 0;

            padding-top: 16px;

            border-top: 1px solid #293241;

            text-align: center;

            color: #737d8c;

            font-size: 10px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 850px) {

            header {
                height: auto;

                padding: 15px 5%;

                flex-direction: column;

                gap: 13px;
            }

            nav {
                flex-wrap: wrap;

                justify-content: center;
            }

            .cart-layout {
                grid-template-columns: 1fr;
            }

            .summary-box {
                position: static;
            }

            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 550px) {

            main {
                width: 90%;

                margin-top: 35px;
            }

            .page-header h2 {
                font-size: 23px;
            }

            .cart-item {
                grid-template-columns: 60px 1fr;

                gap: 12px;
            }

            .product-image {
                width: 60px;
                height: 60px;
            }

            .item-total {
                grid-column: 2;

                text-align: left;

                margin-top: -5px;
            }

            .footer-container {
                grid-template-columns: 1fr;

                gap: 28px;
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

        <a href="index.php">
            Beranda
        </a>

        <a href="index.php#barang">
            Barang
        </a>

        <a href="keranjang.php" class="active">
            Keranjang
        </a>

        <a href="logout.php">
            Keluar
        </a>

    </nav>

</header>


<!-- =========================
     MAIN
========================= -->

<main>

    <div class="page-header">

        <span class="page-label">
            PEMBELIAN
        </span>

        <h2>
            Keranjang Belanja
        </h2>

        <p>
            Periksa kembali produk dan jumlah barang sebelum melanjutkan transaksi.
        </p>

    </div>


    <?php if (empty($keranjang)) { ?>


        <!-- =========================
             KERANJANG KOSONG
        ========================= -->

        <div class="empty-cart">

            <div class="empty-icon">
                🛒
            </div>

            <h3>
                Keranjang masih kosong
            </h3>

            <p>
                Belum ada barang yang dipilih untuk dibeli.
            </p>

            <a href="index.php">
                Kembali Belanja
            </a>

        </div>


    <?php } else { ?>


        <div class="cart-layout">


            <!-- =========================
                 DAFTAR BARANG
            ========================= -->

            <div class="cart-box">

                <div class="cart-heading">

                    <h3>
                        Barang yang Dipilih
                    </h3>

                    <span>
                        <?php echo count($keranjang); ?> produk
                    </span>

                </div>


                <?php

                foreach ($keranjang as $id_barang => $jumlah) {

                    $id_barang = (int) $id_barang;
                    $jumlah = (int) $jumlah;

                    $query = mysqli_query(
                        $conn,
                        "SELECT * FROM barang WHERE id = $id_barang"
                    );

                    $barang = mysqli_fetch_assoc($query);

                    if (!$barang) {
                        continue;
                    }

                    $subtotal = $barang['harga'] * $jumlah;

                    $total += $subtotal;
                    $total_item += $jumlah;

                ?>


                    <div class="cart-item">


                        <!-- GAMBAR -->

                        <div class="product-image">

                            <img
                                src="images/<?php echo htmlspecialchars($barang['gambar']); ?>"
                                alt="<?php echo htmlspecialchars($barang['nama']); ?>"
                            >

                        </div>


                        <!-- INFORMASI -->

                        <div class="product-info">

                            <h4>
                                <?php
                                echo htmlspecialchars(
                                    $barang['nama']
                                );
                                ?>
                            </h4>

                            <p>
                                Harga satuan:
                                Rp
                                <?php
                                echo number_format(
                                    $barang['harga'],
                                    0,
                                    ',',
                                    '.'
                                );
                                ?>
                            </p>

                            <div class="quantity">
                                Jumlah:
                                <?php echo $jumlah; ?> pcs
                            </div>

                        </div>


                        <!-- SUBTOTAL -->

                        <div class="item-total">

                            <small>
                                Subtotal
                            </small>

                            <strong>
                                Rp
                                <?php
                                echo number_format(
                                    $subtotal,
                                    0,
                                    ',',
                                    '.'
                                );
                                ?>
                            </strong>

                        </div>


                    </div>


                <?php } ?>


            </div>


            <!-- =========================
                 RINGKASAN
            ========================= -->

            <div class="summary-box">

                <h3>
                    Ringkasan Pesanan
                </h3>


                <div class="summary-row">

                    <span>
                        Jumlah barang
                    </span>

                    <strong>
                        <?php echo $total_item; ?> pcs
                    </strong>

                </div>


                <div class="summary-row">

                    <span>
                        Produk
                    </span>

                    <strong>
                        <?php echo count($keranjang); ?>
                    </strong>

                </div>


                <div class="summary-total">

                    <span>
                        Total
                    </span>

                    <strong>
                        Rp
                        <?php
                        echo number_format(
                            $total,
                            0,
                            ',',
                            '.'
                        );
                        ?>
                    </strong>

                </div>


                <a
                    href="checkout.php"
                    class="btn-checkout"
                >
                    Lanjut ke Checkout
                </a>


                <a
                    href="index.php"
                    class="btn-shopping"
                >
                    Kembali Belanja
                </a>

            </div>


        </div>


    <?php } ?>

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

            <h3>
                Menu
            </h3>

            <ul>

                <li>
                    <a href="index.php">
                        Beranda
                    </a>
                </li>

                <li>
                    <a href="index.php#barang">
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

            <h3>
                Informasi
            </h3>

            <p>
                Telepon
                <br>
                +62 812-3456-7890
            </p>

            <p>
                Email
                <br>
                info@jesikamotor.com
            </p>

        </div>


    </div>


    <div class="copyright">

        © 2026 JESIKA MOTOR — Jesika Tarigan

    </div>

</footer>


</body>

</html>