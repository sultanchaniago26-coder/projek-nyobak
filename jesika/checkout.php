<?php
session_start();
include "koneksi.php";

// Jika keranjang kosong, kembalikan ke beranda
if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang belanja Anda kosong!'); window.location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | JESIKA MOTOR</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            color: #172033;
        }

        /* ================= HEADER ================= */

        header {
            height: 72px;
            background: #101820;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            color: white;
            border-bottom: 1px solid #202b36;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #1f6feb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            font-weight: bold;
        }

        .logo-text h1 {
            font-size: 17px;
            letter-spacing: 1px;
        }

        .logo-text p {
            font-size: 10px;
            color: #9ca8b5;
            margin-top: 3px;
            letter-spacing: .3px;
        }

        .header-right {
            font-size: 13px;
            color: #b9c2cc;
        }

        /* ================= MAIN ================= */

        main {
            width: 88%;
            max-width: 1100px;
            margin: 42px auto 60px;
        }

        .page-title {
            margin-bottom: 28px;
        }

        .page-title .label {
            font-size: 11px;
            font-weight: bold;
            color: #1f6feb;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .page-title h2 {
            font-size: 30px;
            color: #111827;
            margin-bottom: 7px;
        }

        .page-title p {
            font-size: 14px;
            color: #697586;
        }

        /* ================= CHECKOUT GRID ================= */

        .checkout-grid {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 25px;
            align-items: start;
        }

        .box {
            background: #ffffff;
            border: 1px solid #e6e9ed;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, .05);
            overflow: hidden;
        }

        .box-header {
            padding: 22px 25px;
            border-bottom: 1px solid #edf0f3;
            background: #fff;
        }

        .box-header h3 {
            font-size: 17px;
            color: #172033;
        }

        .box-header p {
            font-size: 12px;
            color: #7a8492;
            margin-top: 5px;
        }

        .box-body {
            padding: 25px;
        }

        /* ================= FORM ================= */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            border: 1px solid #d8dee6;
            background: #fafbfc;
            border-radius: 8px;
            padding: 12px 13px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #172033;
            outline: none;
            transition: .2s;
        }

        .form-group input {
            height: 45px;
        }

        .form-group textarea {
            height: 105px;
            resize: vertical;
            min-height: 90px;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9aa4b2;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            background: #fff;
            border-color: #1f6feb;
            box-shadow: 0 0 0 3px rgba(31, 111, 235, .09);
        }

        /* ================= BUTTON ================= */

        .btn-submit {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 8px;
            background: #1f6feb;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
            margin-top: 5px;
        }

        .btn-submit:hover {
            background: #1558bd;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(31, 111, 235, .18);
        }

        .btn-kembali {
            display: block;
            text-align: center;
            margin-top: 14px;
            color: #667085;
            text-decoration: none;
            font-size: 12px;
            transition: .2s;
        }

        .btn-kembali:hover {
            color: #1f6feb;
        }

        /* ================= ORDER SUMMARY ================= */

        .summary-body {
            padding: 0 25px 25px;
        }

        .item-ringkasan {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 17px 0;
            border-bottom: 1px solid #edf0f3;
        }

        .item-info {
            min-width: 0;
        }

        .item-info strong {
            display: block;
            font-size: 13px;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .item-info span {
            font-size: 11px;
            color: #7a8492;
        }

        .item-price {
            white-space: nowrap;
            font-size: 13px;
            font-weight: bold;
            color: #1f2937;
        }

        .total-box {
            margin-top: 20px;
            padding: 18px;
            background: #f7f9fc;
            border: 1px solid #e8edf3;
            border-radius: 9px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 12px;
            color: #667085;
        }

        .total-price {
            font-size: 18px;
            font-weight: bold;
            color: #1f6feb;
        }

        /* ================= INFO ================= */

        .secure-info {
            margin-top: 15px;
            padding: 13px 15px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #edf1f5;
            font-size: 11px;
            line-height: 1.6;
            color: #748092;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 800px) {
            header {
                padding: 0 5%;
            }

            .header-right {
                display: none;
            }

            main {
                width: 92%;
                margin-top: 30px;
            }

            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .page-title h2 {
                font-size: 26px;
            }
        }

        @media (max-width: 480px) {
            .logo-text h1 {
                font-size: 15px;
            }

            .logo-text p {
                display: none;
            }

            .box-header,
            .box-body,
            .summary-body {
                padding-left: 18px;
                padding-right: 18px;
            }

            .item-ringkasan {
                gap: 10px;
            }

            .total-price {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="logo">

        <div class="logo-icon">
            JM
        </div>

        <div class="logo-text">
            <h1>JESIKA MOTOR</h1>
            <p>Motor Berkualitas untuk Pilihan Terbaik</p>
        </div>

    </div>

    <div class="header-right">
        Checkout Pembelian
    </div>

</header>


<main>

    <div class="page-title">

        <div class="label">
            Order Process
        </div>

        <h2>Checkout</h2>

        <p>
            Lengkapi data pembeli dan periksa kembali pesanan Anda sebelum diproses.
        </p>

    </div>


    <form action="proses_checkout.php" method="POST">

        <div class="checkout-grid">


            <!-- ================= DATA PEMBELI ================= -->

            <div class="box">

                <div class="box-header">

                    <h3>Data Pembeli</h3>

                    <p>
                        Masukkan informasi yang diperlukan untuk proses pembelian.
                    </p>

                </div>


                <div class="box-body">

                    <div class="form-group">

                        <label>Nama Pembeli</label>

                        <input
                            type="text"
                            name="nama_pembeli"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>No. Telepon</label>

                        <input
                            type="text"
                            name="no_telepon"
                            placeholder="Contoh: 081234567890"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Alamat</label>

                        <textarea
                            name="alamat"
                            placeholder="Masukkan alamat lengkap"
                            required
                        ></textarea>

                    </div>


                    <button
                        type="submit"
                        name="proses_checkout"
                        class="btn-submit"
                    >
                        Proses Checkout
                    </button>


                    <a href="keranjang.php" class="btn-kembali">
                        ← Kembali ke Keranjang
                    </a>

                </div>

            </div>


            <!-- ================= RINGKASAN PESANAN ================= -->

            <div class="box">

                <div class="box-header">

                    <h3>Ringkasan Pesanan</h3>

                    <p>
                        Detail barang yang akan Anda beli.
                    </p>

                </div>


                <div class="summary-body">

                    <?php

                    $grand_total = 0;

                    foreach ($_SESSION['keranjang'] as $id_barang => $jumlah) {

                        $query = mysqli_query(
                            $conn,
                            "SELECT * FROM barang WHERE id = '$id_barang'"
                        );

                        $row = mysqli_fetch_assoc($query);

                        $subtotal = $row['harga'] * $jumlah;

                        $grand_total += $subtotal;

                    ?>

                        <div class="item-ringkasan">

                            <div class="item-info">

                                <strong>
                                    <?php
                                    echo htmlspecialchars($row['nama']);
                                    ?>
                                </strong>

                                <span>
                                    <?php
                                    echo $jumlah;
                                    ?>
                                    x Rp
                                    <?php
                                    echo number_format(
                                        $row['harga'],
                                        0,
                                        ',',
                                        '.'
                                    );
                                    ?>
                                </span>

                            </div>


                            <div class="item-price">

                                Rp
                                <?php
                                echo number_format(
                                    $subtotal,
                                    0,
                                    ',',
                                    '.'
                                );
                                ?>

                            </div>

                        </div>

                    <?php } ?>


                    <div class="total-box">

                        <div class="total-label">
                            Total Pembayaran
                        </div>

                        <div class="total-price">

                            Rp
                            <?php
                            echo number_format(
                                $grand_total,
                                0,
                                ',',
                                '.'
                            );
                            ?>

                        </div>

                    </div>


                    <div class="secure-info">

                        Data pembelian akan diproses setelah Anda
                        mengirimkan formulir checkout. Pastikan nama,
                        nomor telepon, dan alamat sudah benar.

                    </div>

                </div>

            </div>

        </div>

    </form>

</main>

</body>
</html>