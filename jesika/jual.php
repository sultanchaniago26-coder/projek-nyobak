<?php
include "koneksi.php";

/* ==========================================
   CEK ID BARANG
========================================== */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        alert('ID barang tidak valid!');
        window.location='index.php';
    </script>";
    exit;
}

$id = (int) $_GET['id'];


/* ==========================================
   AMBIL DATA BARANG
========================================== */

$query = mysqli_query(
    $conn,
    "SELECT * FROM barang WHERE id = $id"
);

if (mysqli_num_rows($query) == 0) {
    echo "<script>
        alert('Barang tidak ditemukan!');
        window.location='index.php';
    </script>";
    exit;
}

$barang = mysqli_fetch_assoc($query);


/* ==========================================
   PROSES PENJUALAN
========================================== */

if (isset($_POST['jual'])) {

    $jumlah = (int) $_POST['jumlah'];

    $stok = (int) $barang['stok'];
    $harga = (int) $barang['harga'];

    /* Validasi jumlah */

    if ($jumlah <= 0) {

        echo "<script>
            alert('Jumlah penjualan harus lebih dari 0!');
        </script>";

    } elseif ($jumlah > $stok) {

        echo "<script>
            alert('Stok tidak mencukupi!');
        </script>";

    } else {

        /* Hitung total */

        $total = $harga * $jumlah;


        /*
         * UPDATE STOK
         */

        $stok_baru = $stok - $jumlah;

        $update = mysqli_query(
            $conn,
            "UPDATE barang
             SET stok = $stok_baru
             WHERE id = $id"
        );


       if ($update) {

    // Simpan transaksi ke riwayat penjualan
   if ($update) {

    /* ==========================================
       SIMPAN RIWAYAT PENJUALAN
    ========================================== */

    $insert = mysqli_query(
        $conn,
        "INSERT INTO penjualan
        (id_barang, jumlah, total, tanggal)
        VALUES
        ($id, $jumlah, $total, CURDATE())"
    );


    if ($insert) {

        echo "<script>

            alert(
                'Transaksi berhasil! Total pembayaran: Rp " .
                number_format($total, 0, ',', '.') .
                "'
            );

            window.location='index.php';

        </script>";

        exit;

    } else {

        echo "<script>

            alert(
                'Stok berhasil dikurangi, tetapi riwayat penjualan gagal disimpan!'
            );

        </script>";

    }

}


}


}

}

?>


<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    MotorShop | Jual Produk
</title>


<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {

    font-family: Arial, sans-serif;

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            135deg,
            #0f172a,
            #172554
        );

    padding: 20px;
}


/* ==========================================
   CONTAINER
========================================== */

.container {

    width: 100%;

    max-width: 850px;

    background: white;

    border-radius: 25px;

    overflow: hidden;

    box-shadow:
        0 30px 80px
        rgba(0,0,0,0.3);

    display: grid;

    grid-template-columns: 1fr 1fr;
}


/* ==========================================
   PRODUK
========================================== */

.product {

    padding: 40px;

    background:
        linear-gradient(
            145deg,
            #f8fafc,
            #eef4ff
        );

    text-align: center;
}


.product h1 {

    font-size: 25px;

    color: #0f172a;

    margin-bottom: 25px;
}


.product img {

    width: 100%;

    height: 280px;

    object-fit: contain;

    margin-bottom: 20px;
}


.product-name {

    font-size: 22px;

    font-weight: bold;

    color: #172033;

    margin-bottom: 10px;
}


.price {

    font-size: 25px;

    font-weight: bold;

    color: #2563eb;

    margin-bottom: 10px;
}


.stock {

    color: #64748b;

    font-size: 14px;
}


/* ==========================================
   FORM
========================================== */

.form {

    padding: 40px;
}


.form h2 {

    font-size: 27px;

    color: #0f172a;

    margin-bottom: 8px;
}


.subtitle {

    color: #64748b;

    font-size: 14px;

    margin-bottom: 30px;
}


label {

    display: block;

    font-size: 13px;

    font-weight: bold;

    color: #334155;

    margin-bottom: 8px;
}


input {

    width: 100%;

    padding: 14px;

    border:
        1px solid #dbe3ef;

    border-radius: 12px;

    outline: none;

    font-size: 15px;

    margin-bottom: 20px;

    transition: 0.3s;
}


input:focus {

    border-color: #2563eb;

    box-shadow:
        0 0 0 3px
        rgba(37,99,235,0.1);
}


/* ==========================================
   TOTAL
========================================== */

.total-box {

    padding: 18px;

    border-radius: 15px;

    background: #eff6ff;

    border:
        1px solid #bfdbfe;

    margin-bottom: 20px;
}


.total-label {

    color: #64748b;

    font-size: 12px;
}


.total {

    color: #2563eb;

    font-size: 25px;

    font-weight: bold;

    margin-top: 5px;
}


/* ==========================================
   BUTTON
========================================== */

.btn {

    width: 100%;

    padding: 14px;

    border: none;

    border-radius: 12px;

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #06b6d4
        );

    color: white;

    font-size: 14px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;
}


.btn:hover {

    transform: translateY(-2px);

    box-shadow:
        0 10px 25px
        rgba(37,99,235,0.3);
}


.back {

    display: block;

    text-align: center;

    margin-top: 15px;

    color: #64748b;

    text-decoration: none;

    font-size: 13px;
}


.back:hover {

    color: #2563eb;
}


/* ==========================================
   RESPONSIVE
========================================== */

@media (max-width: 700px) {

    .container {

        grid-template-columns: 1fr;
    }

    .product {

        padding: 25px;
    }

    .product img {

        height: 200px;
    }

    .form {

        padding: 30px;
    }

}

</style>

</head>


<body>


<div class="container">


    <!-- ======================================
         INFORMASI PRODUK
    ======================================= -->

    <div class="product">

        <h1>
            🛒 Detail Produk
        </h1>


        <img
            src="images/<?php
                echo htmlspecialchars(
                    $barang['gambar']
                );
            ?>"
            alt="<?php
                echo htmlspecialchars(
                    $barang['nama']
                );
            ?>"
        >


        <div class="product-name">

            <?php
            echo htmlspecialchars(
                $barang['nama']
            );
            ?>

        </div>


        <div class="price">

            Rp
            <?php

            echo number_format(
                $barang['harga'],
                0,
                ',',
                '.'
            );

            ?>

        </div>


        <div class="stock">

            📦 Stok tersedia:
            <strong>
                <?php
                echo $barang['stok'];
                ?>
            </strong>
            unit

        </div>

    </div>


    <!-- ======================================
         FORM PENJUALAN
    ======================================= -->

    <div class="form">

        <h2>
            Jual Produk
        </h2>

        <p class="subtitle">
            Masukkan jumlah barang yang ingin dijual.
        </p>


        <form
            method="POST"
            action=""
        >


            <label>
                Nama Produk
            </label>

            <input
                type="text"
                value="<?php
                    echo htmlspecialchars(
                        $barang['nama']
                    );
                ?>"
                readonly
            >


            <label>
                Harga Satuan
            </label>

            <input
                type="text"
                value="Rp <?php
                    echo number_format(
                        $barang['harga'],
                        0,
                        ',',
                        '.'
                    );
                ?>"
                readonly
            >


            <label>
                Jumlah Penjualan
            </label>

            <input
                type="number"
                name="jumlah"
                id="jumlah"
                min="1"
                max="<?php echo $barang['stok']; ?>"
                value="1"
                required
                oninput="hitungTotal()"
            >


            <div class="total-box">

                <div class="total-label">
                    Total Pembayaran
                </div>

                <div
                    class="total"
                    id="total"
                >
                    Rp <?php

                    echo number_format(
                        $barang['harga'],
                        0,
                        ',',
                        '.'
                    );

                    ?>
                </div>

            </div>


            <button
                type="submit"
                name="jual"
                class="btn"
            >
                🛒 Proses Penjualan
            </button>


        </form>


        <a
            href="index.php"
            class="back"
        >
            ← Kembali ke Produk
        </a>

    </div>

</div>


<script>

/* ==========================================
   HITUNG TOTAL OTOMATIS
========================================== */

const harga = <?php echo (int)$barang['harga']; ?>;

const jumlahInput =
    document.getElementById("jumlah");

const totalElement =
    document.getElementById("total");


function hitungTotal() {

    let jumlah =
        parseInt(jumlahInput.value) || 0;

    let total =
        harga * jumlah;


    totalElement.innerHTML =
        "Rp " +
        total.toLocaleString(
            "id-ID"
        );
}


jumlahInput.addEventListener(
    "input",
    hitungTotal
);

</script>


</body>

</html>