<?php

include "cek_pembeli.php";
include "koneksi.php";

// kode checkout kamu dilanjutkan di bawah

?>

<?php
session_start();
include "koneksi.php";

// Cek apakah tombol checkout ditekan
// dan keranjang tidak kosong
if (isset($_POST['proses_checkout']) && !empty($_SESSION['keranjang'])) {

    // =========================================================
    // 1. AMBIL DATA PEMBELI
    // =========================================================

    $nama_pembeli = mysqli_real_escape_string(
        $conn,
        trim($_POST['nama_pembeli'] ?? '')
    );

    $no_telepon = mysqli_real_escape_string(
        $conn,
        trim($_POST['no_telepon'] ?? '')
    );

    $alamat = mysqli_real_escape_string(
        $conn,
        trim($_POST['alamat'] ?? '')
    );

    // Tabel penjualan menggunakan tipe DATE
    $tanggal = date('Y-m-d');


    // =========================================================
    // 2. VALIDASI DATA PEMBELI
    // =========================================================

    if (
        empty($nama_pembeli) ||
        empty($no_telepon) ||
        empty($alamat)
    ) {
        echo "<script>
                alert('Harap isi semua data pembeli!');
                window.history.back();
              </script>";
        exit();
    }


    // =========================================================
    // 3. MULAI TRANSAKSI DATABASE
    // =========================================================

    mysqli_begin_transaction($conn);

    try {

        $total_transaksi = 0;
        $total_jumlah = 0;

        // Array untuk menyimpan data barang sementara
        $data_barang_checkout = [];


        // =====================================================
        // 4. CEK SEMUA BARANG DI KERANJANG
        // =====================================================

        foreach ($_SESSION['keranjang'] as $id_barang => $jumlah) {

            $id_barang = (int) $id_barang;
            $jumlah = (int) $jumlah;

            if ($id_barang <= 0 || $jumlah <= 0) {
                throw new Exception("Data barang tidak valid.");
            }


            // Ambil harga dan stok barang
            $query_barang = mysqli_query(
                $conn,
                "SELECT id, nama, harga, stok
                 FROM barang
                 WHERE id = $id_barang
                 FOR UPDATE"
            );

            if (!$query_barang) {
                throw new Exception("Gagal mengambil data barang.");
            }


            $barang = mysqli_fetch_assoc($query_barang);


            // Barang tidak ditemukan
            if (!$barang) {
                throw new Exception(
                    "Barang dengan ID $id_barang tidak ditemukan."
                );
            }


            $harga = (int) $barang['harga'];
            $stok = (int) $barang['stok'];


            // =================================================
            // 5. CEK STOK
            // =================================================

            if ($jumlah > $stok) {

                throw new Exception(
                    "Stok {$barang['nama']} tidak mencukupi. " .
                    "Stok tersedia: $stok."
                );
            }


            // Hitung subtotal
            $subtotal = $harga * $jumlah;


            // Total transaksi
            $total_transaksi += $subtotal;

            // Total jumlah barang
            $total_jumlah += $jumlah;


            // Simpan sementara
            $data_barang_checkout[] = [
                'id_barang' => $id_barang,
                'jumlah' => $jumlah,
                'harga' => $harga,
                'subtotal' => $subtotal
            ];
        }


        // =====================================================
        // 6. SIMPAN TRANSAKSI UTAMA KE TABEL PENJUALAN
        // =====================================================

        /*
         * id_barang dibuat NULL karena sekarang satu transaksi
         * dapat mempunyai banyak barang.
         *
         * Kolom id_barang pada tabel penjualan kamu memang
         * boleh NULL berdasarkan struktur phpMyAdmin.
         */

        $query_penjualan = "
            INSERT INTO penjualan
            (
                id_barang,
                nama_pembeli,
                no_telepon,
                alamat,
                jumlah,
                total,
                tanggal
            )
            VALUES
            (
                NULL,
                '$nama_pembeli',
                '$no_telepon',
                '$alamat',
                '$total_jumlah',
                '$total_transaksi',
                '$tanggal'
            )
        ";


        if (!mysqli_query($conn, $query_penjualan)) {
            throw new Exception(
                "Gagal menyimpan transaksi: " .
                mysqli_error($conn)
            );
        }


        // Ambil ID transaksi yang baru dibuat
        $id_penjualan = mysqli_insert_id($conn);


        // =====================================================
        // 7. SIMPAN DETAIL BARANG
        // =====================================================

        foreach ($data_barang_checkout as $item) {

            $id_barang = $item['id_barang'];
            $jumlah = $item['jumlah'];
            $harga = $item['harga'];
            $subtotal = $item['subtotal'];


            $query_detail = "
                INSERT INTO detail_penjualan
                (
                    id_penjualan,
                    id_barang,
                    jumlah,
                    harga,
                    subtotal
                )
                VALUES
                (
                    '$id_penjualan',
                    '$id_barang',
                    '$jumlah',
                    '$harga',
                    '$subtotal'
                )
            ";


            if (!mysqli_query($conn, $query_detail)) {
                throw new Exception(
                    "Gagal menyimpan detail penjualan: " .
                    mysqli_error($conn)
                );
            }


            // =================================================
            // 8. KURANGI STOK BARANG
            // =================================================

            $query_update_stok = "
                UPDATE barang
                SET stok = stok - $jumlah
                WHERE id = $id_barang
            ";


            if (!mysqli_query($conn, $query_update_stok)) {
                throw new Exception(
                    "Gagal mengurangi stok barang."
                );
            }
        }


        // =====================================================
        // 9. SEMUA BERHASIL → COMMIT
        // =====================================================

        mysqli_commit($conn);


        // =====================================================
        // 10. KOSONGKAN KERANJANG
        // =====================================================

        unset($_SESSION['keranjang']);


        // =====================================================
        // 11. PESAN BERHASIL
        // =====================================================

        echo "<script>
                alert(
                    'Checkout berhasil!\\n\\n' +
                    'Data pembeli tersimpan.\\n' +
                    'Detail barang tersimpan.\\n' +
                    'Stok barang telah diperbarui.'
                );

                window.location = 'riwayat.php';
              </script>";

        exit();


    } catch (Exception $e) {

        // =====================================================
        // JIKA TERJADI ERROR → BATALKAN SEMUA
        // =====================================================

        mysqli_rollback($conn);


        echo "<script>
                alert(
                    'Checkout gagal!\\n\\n" .
                    addslashes($e->getMessage()) .
                    "'
                );

                window.history.back();
              </script>";

        exit();
    }


} else {

    // =========================================================
    // JIKA AKSES LANGSUNG TANPA CHECKOUT
    // =========================================================

    header("Location: index.php");
    exit();
}
?>