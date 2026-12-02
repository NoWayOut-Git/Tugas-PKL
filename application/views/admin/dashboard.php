<?php
$admin_name = isset($name) ? $name : 'Administrator';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SIPAS-BANGDA</title>

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        background: #f3f6fa;
        color: #1e293b;
    }

    .navbar {
        width: 100%;
        height: 72px;
        background: #102b50;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 6%;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
    }

    /* buat posisi logo*/
    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        color: white;
    }

    .brand-logo {
        width: 42px;
        height: 42px;
        background: #ffffff;
        color: #102b50;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 17px;
    }

    .brand-name h3 {
        font-size: 16px;
        letter-spacing: 1px;
    }

    .brand-name p {
        font-size: 11px;
        color: #bdcce0;
        margin-top: 4px;
    }

    /* mosisiin navbar */
    .nav-right {
        display: flex;
        align-items: center;
        gap: 22px;
    }

    .nav-admin {
        color: #e2e8f0;
        font-size: 13px;
    }

    /* tombol logout */
    .logout-btn {
        text-decoration: none;
        background: #dc4c4c;
        color: white;
        padding: 10px 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: bold;
        transition: 0.2s;
    }

    .logout-btn:hover {
        background: #c93636;
    }

    /* banner yang ada fotonya */
    .hero-banner {
        width: 100%;
        min-height: 340px;
        background:
            linear-gradient(90deg,
                rgba(10, 29, 54, 0.88),
                rgba(10, 29, 54, 0.25)),
            url("<?= base_url('assets/images/dashboard-banner.jpg'); ?>");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        padding: 55px 8%;
        color: white;
    }

    .hero-content {
        max-width: 650px;
    }

    .hero-content .label {
        color: #9de2c0;
        font-size: 12px;
        font-weight: bold;
        letter-spacing: 2px;
        margin-bottom: 15px;
    }

    .hero-content h1 {
        font-size: 34px;
        margin-bottom: 14px;
    }

    .hero-content p {
        font-size: 15px;
        line-height: 1.8;
        color: #e2e8f0;
    }

    .container {
        max-width: 1200px;
        margin: 38px auto;
        padding: 0 25px;
    }


    .info-panel {
        padding: 22px 25px;
        background: white;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
    }

    .info-panel h3 {
        font-size: 15px;
        margin-bottom: 9px;
        color: #17365d;
    }

    .info-panel p {
        font-size: 13px;
        color: #718096;
        line-height: 1.7;
    }

    footer {
        text-align: center;
        padding: 25px 15px;
        color: #94a3b8;
        font-size: 12px;
        margin-top: 25px;
    }

    @media (max-width: 768px) {
        .navbar {
            padding: 0 20px;
        }

        .nav-admin {
            display: none;
        }

        .hero-banner {
            min-height: 280px;
            padding: 35px 25px;
        }

        .hero-content h1 {
            font-size: 25px;
        }

        .container {
            margin-top: 25px;
        }
    }
    </style>

</head>

<body>

    <nav class="navbar">
        <div class="brand">
            <div class="brand-logo">SB</div>

            <div class="brand-name">
                <h3>SIPAS-BANGDA</h3>
                <p>Administrasi Persuratan</p>
            </div>
        </div>

        <div class="nav-right">
            <span class="nav-admin">
                Administrator
            </span>

            <a href="<?= site_url('logout'); ?>" class="logout-btn">
                Keluar
            </a>
        </div>
    </nav>

    <section class="hero-banner">
        <div class="hero-content">

            <div class="label">
                ADMINISTRATOR DASHBOARD
            </div>

            <h1>
                Selamat Datang, <?= html_escape($admin_name); ?>!
            </h1>

            <p>
                Selamat datang di Sistem Informasi Pengelolaan
                Administrasi Persuratan. Kelola aktivitas administrasi
                dengan lebih tertib, mudah, dan terorganisir.
            </p>

        </div>
    </section>

    <main class="container">

        <section class="info-panel">
            <h3>Informasi Sistem</h3>
            <p>
                SIPAS-BANGDA merupakan sistem pengelolaan administrasi
                persuratan yang membantu proses pencatatan, pemantauan,
                dan pengarsipan dokumen secara terstruktur.
            </p>
        </section>

    </main>

    <footer>
        &copy; <?= date('Y'); ?> SIPAS-BANGDA. All Rights Reserved.
    </footer>

</body>

</html>