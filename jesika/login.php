<?php
session_start();

/*
    Tetap menggunakan sistem login yang sudah dibuat.
    Jika session lama masih ada, jangan tampilkan halaman login
    secara otomatis ke dashboard.
*/

$role = $_GET['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Jesika Motor</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            color: #202124;
        }

        /* =========================
           CONTAINER
        ========================== */

        .login-wrapper {
            width: 900px;
            min-height: 520px;

            background: #ffffff;

            border-radius: 16px;

            overflow: hidden;

            display: grid;
            grid-template-columns: 42% 58%;

            box-shadow:
                0 12px 35px rgba(0, 0, 0, 0.08);
        }

        /* =========================
           BAGIAN KIRI
        ========================== */

        .login-left {
            background: #1f2937;
            color: white;

            padding: 55px 45px;

            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            margin-bottom: 45px;
        }

        .brand-name {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-line {
            width: 45px;
            height: 3px;

            background: #3b82f6;

            margin: 14px 0;
        }

        .brand-desc {
            color: #cbd5e1;
            font-size: 13px;
            line-height: 1.7;
        }

        .left-title {
            font-size: 28px;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .left-text {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.7;
        }

        .copyright {
            margin-top: 50px;

            color: #94a3b8;

            font-size: 11px;
        }

        /* =========================
           BAGIAN KANAN
        ========================== */

        .login-right {
            padding: 55px 60px;

            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-title {
            font-size: 26px;
            font-weight: 600;

            margin-bottom: 8px;
        }

        .login-subtitle {
            font-size: 13px;
            color: #7b7f85;

            margin-bottom: 30px;
        }

        /* =========================
           PILIH ROLE
        ========================== */

        .role-title {
            font-size: 14px;
            font-weight: 600;

            margin-bottom: 15px;
        }

        .role-container {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 12px;
        }

        .role-card {
            text-decoration: none;

            color: #202124;

            border: 1px solid #e1e4e8;

            border-radius: 10px;

            padding: 20px 15px;

            text-align: center;

            transition: all 0.2s ease;
        }

        .role-card:hover {
            border-color: #3b82f6;

            box-shadow:
                0 5px 15px rgba(59, 130, 246, 0.10);

            transform: translateY(-2px);
        }

        .role-icon {
            width: 42px;
            height: 42px;

            margin: 0 auto 12px;

            border-radius: 8px;

            background: #f1f5f9;

            display: flex;
            justify-content: center;
            align-items: center;

            font-size: 18px;
        }

        .role-card h3 {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .role-card p {
            font-size: 11px;
            color: #8a8f98;
        }

        /* =========================
           FORM LOGIN
        ========================== */

        .back {
            display: inline-block;

            color: #3b82f6;

            text-decoration: none;

            font-size: 12px;
            font-weight: 600;

            margin-bottom: 18px;
        }

        .back:hover {
            text-decoration: underline;
        }

        .selected-role {
            display: inline-block;

            background: #eff6ff;

            color: #2563eb;

            border-radius: 6px;

            padding: 8px 12px;

            font-size: 12px;
            font-weight: 600;

            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;

            font-size: 12px;

            font-weight: 600;

            margin-bottom: 7px;

            color: #374151;
        }

        .form-group input {
            width: 100%;

            height: 44px;

            padding: 0 13px;

            border: 1px solid #d9dde3;

            border-radius: 8px;

            outline: none;

            font-size: 13px;

            color: #222;

            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #3b82f6;

            box-shadow:
                0 0 0 3px rgba(59, 130, 246, 0.08);
        }

        .btn-login {
            width: 100%;

            height: 44px;

            border: none;

            border-radius: 8px;

            background: #2563eb;

            color: white;

            font-size: 13px;

            font-weight: 600;

            cursor: pointer;

            transition: 0.2s;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }

        .login-note {
            text-align: center;

            margin-top: 18px;

            font-size: 11px;

            color: #9ca3af;
        }

        /* =========================
           RESPONSIVE
        ========================== */

        @media (max-width: 750px) {

            .login-wrapper {
                width: 92%;

                grid-template-columns: 1fr;
            }

            .login-left {
                display: none;
            }

            .login-right {
                padding: 40px 30px;
            }

        }

    </style>

</head>

<body>


<div class="login-wrapper">


    <!-- =================================
         BAGIAN KIRI
    ================================== -->

    <div class="login-left">

        <div class="brand">

            <div class="brand-name">
                JESIKA MOTOR
            </div>

            <div class="brand-line"></div>

            <div class="brand-desc">
                Sistem informasi pengelolaan
                barang dan penjualan Jesika Motor.
            </div>

        </div>


        <div>

            <h1 class="left-title">
                Selamat datang.
            </h1>

            <p class="left-text">
                Silakan masuk menggunakan akun
                yang telah terdaftar untuk
                mengakses sistem.
            </p>

        </div>


        <div class="copyright">
            © <?php echo date('Y'); ?> Jesika Motor
        </div>

    </div>


    <!-- =================================
         BAGIAN KANAN
    ================================== -->

    <div class="login-right">


        <?php if ($role == '') { ?>


            <!-- =========================
                 PILIH ROLE
            ========================== -->

            <h2 class="login-title">
                Masuk ke Sistem
            </h2>

            <p class="login-subtitle">
                Pilih jenis akun yang akan digunakan.
            </p>


            <div class="role-title">
                Login sebagai
            </div>


            <div class="role-container">


                <a
                    href="login.php?role=admin"
                    class="role-card"
                >

                    <div class="role-icon">
                        A
                    </div>

                    <h3>
                        Admin
                    </h3>

                    <p>
                        Kelola data dan transaksi
                    </p>

                </a>


                <a
                    href="login.php?role=pembeli"
                    class="role-card"
                >

                    <div class="role-icon">
                        P
                    </div>

                    <h3>
                        Pembeli
                    </h3>

                    <p>
                        Melihat dan membeli produk
                    </p>

                </a>


            </div>


        <?php } else { ?>


            <!-- =========================
                 FORM LOGIN
            ========================== -->

            <a
                href="login.php"
                class="back"
            >
                ← Kembali pilih akun
            </a>


            <?php if ($role == 'admin') { ?>

                <div class="selected-role">
                    ADMIN
                </div>

            <?php } else { ?>

                <div class="selected-role">
                    PEMBELI
                </div>

            <?php } ?>


            <h2 class="login-title">
                Login
            </h2>

            <p class="login-subtitle">
                Masukkan username dan password Anda.
            </p>


            <form
                action="proses_login.php"
                method="POST"
            >


                <input
                    type="hidden"
                    name="role"
                    value="<?php echo htmlspecialchars($role); ?>"
                >


                <div class="form-group">

                    <label>
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        autocomplete="off"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="login"
                    class="btn-login"
                >
                    Masuk
                </button>


            </form>


            <div class="login-note">
                Pastikan username dan password sudah benar.
            </div>


        <?php } ?>


    </div>


</div>


</body>
</html>