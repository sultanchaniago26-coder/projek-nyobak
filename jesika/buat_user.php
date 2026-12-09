<?php
include "koneksi.php";

$users = [
    [
        'nama' => 'Administrator',
        'username' => 'admin',
        'password' => 'admin123',
        'role' => 'admin'
    ],
    [
        'nama' => 'Pembeli',
        'username' => 'pembeli',
        'password' => 'pembeli123',
        'role' => 'pembeli'
    ]
];

foreach ($users as $user) {

    $nama = mysqli_real_escape_string($conn, $user['nama']);
    $username = mysqli_real_escape_string($conn, $user['username']);
    $password = password_hash($user['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $user['role']);

    $cek = mysqli_query(
        $conn,
        "SELECT id FROM users WHERE username = '$username'"
    );

    if (mysqli_num_rows($cek) > 0) {

        echo "Username <b>$username</b> sudah ada.<br>";

    } else {

        $query = "
            INSERT INTO users
            (nama, username, password, role)
            VALUES
            ('$nama', '$username', '$password', '$role')
        ";

        if (mysqli_query($conn, $query)) {
            echo "Akun <b>$username</b> berhasil dibuat sebagai <b>$role</b>.<br>";
        } else {
            echo "Gagal membuat akun $username: " . mysqli_error($conn) . "<br>";
        }
    }
}
?>