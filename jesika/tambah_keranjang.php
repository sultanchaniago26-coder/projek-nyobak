<?php
session_start();
include "koneksi.php";

// 1. Cek apakah form dikirim melalui POST dan ada barang yang dicentang
if (isset($_POST['submit_multi']) && !empty($_POST['pilih_item'])) {

    // Inisialisasi session keranjang jika belum ada
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = array();
    }

    // 2. Looping setiap barang yang dicentang oleh user
    foreach ($_POST['pilih_item'] as $id_barang) {
        $id_barang = (int)$id_barang; // Konversi ke integer untuk keamanan

        // Ambil jumlah (qty) dari input form
        $qty = isset($_POST['qty'][$id_barang]) ? (int)$_POST['qty'][$id_barang] : 1;

        // Validasi agar qty minimal 1
        if ($qty < 1) {
            $qty = 1;
        }

        // 3. Cek stok barang dari database
        $query = mysqli_query($conn, "SELECT stok FROM barang WHERE id = '$id_barang'");
        $data  = mysqli_fetch_assoc($query);

        if ($data) {
            $stok_tersedia = (int)$data['stok'];

            // Hitung total jumlah yang akan dimasukkan ke keranjang
            $qty_lama = isset($_SESSION['keranjang'][$id_barang]) ? $_SESSION['keranjang'][$id_barang] : 0;
            $qty_total = $qty_lama + $qty;

            // Pastikan jumlah tidak melebihi stok yang ada di database
            if ($qty_total > $stok_tersedia) {
                $_SESSION['keranjang'][$id_barang] = $stok_tersedia;
            } else {
                $_SESSION['keranjang'][$id_barang] = $qty_total;
            }
        }
    }

    // Direct ke halaman keranjang setelah berhasil
    header("Location: keranjang.php");
    exit();

} else {
    // 4. Jika user menekan tombol submit tanpa mencentang satu barang pun
    echo "<script>
            alert('Silahkan centang minimal satu barang terlebih dahulu!'); 
            window.location='index.php';
          </script>";
    exit();
}
?>