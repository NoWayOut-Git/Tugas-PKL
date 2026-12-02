<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIPAS-BANGDA</title>

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Arial, sans-serif;
    }

    body {
        min-height: 100vh;
        display: flex;
        background: #fff;
    }

    .login-art {
        width: 52%;
        min-height: 100vh;
        background: linear-gradient(145deg, #0f2547, #102e56, #174477);
        padding: 55px 65px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .login-art::before {
        content: "";
        position: absolute;
        width: 500px;
        height: 500px;
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 50%;
        right: -180px;
        bottom: -150px;
    }

    .login-art::after {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        border: 1px solid rgba(255, 255, 255, .06);
        border-radius: 50%;
        right: -100px;
        bottom: -80px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 14px;
        position: relative;
        z-index: 1;
    }

    .brand-mark {
        width: 52px;
        height: 52px;
        background: #ffffff;
        color: #15365f;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 19px;
        font-weight: 800;
    }

    .brand b {
        font-size: 19px;
        letter-spacing: 1px;
        display: block;
    }

    .brand small {
        font-size: 12px;
        color: #c2d4e9;
        display: block;
        margin-top: 4px;
    }

    .art-copy {
        max-width: 530px;
        position: relative;
        z-index: 1;
    }

    .eyebrow {
        font-size: 11px;
        letter-spacing: 2px;
        font-weight: 700;
        color: #78b8ff;
    }

    .art-copy h1 {
        font-size: clamp(30px, 3.5vw, 43px);
        line-height: 1.25;
        margin: 20px 0;
        font-weight: 700;
    }

    .art-copy p {
        color: #c4d3e5;
        font-size: 15px;
        line-height: 1.8;
        max-width: 470px;
    }

    .art-copy ul {
        list-style: none;
        margin-top: 35px;
    }

    .art-copy li {
        margin-bottom: 17px;
        font-size: 14px;
        color: #e0eaf5;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .art-copy li::before {
        content: "✓";
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: rgba(96, 165, 250, .2);
        color: #93c5fd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .login-foot {
        color: #91a9c5;
        font-size: 11px;
        position: relative;
        z-index: 1;
    }

    .login-panel {
        width: 48%;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 45px;
        background: #ffffff;
    }

    .login-box {
        width: 100%;
        max-width: 390px;
    }

    .login-box h2 {
        color: #142b49;
        font-size: 29px;
        margin-bottom: 10px;
    }

    .login-box>p {
        color: #7b8798;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 32px;
    }

    .alert {
        padding: 13px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.6;
    }

    .alert.error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
    }

    .alert.success {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        color: #34445b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-group input {
        width: 100%;
        height: 49px;
        border: 1px solid #dce3ec;
        border-radius: 7px;
        padding: 0 15px;
        font-size: 14px;
        color: #24364d;
        outline: none;
        transition: .2s;
    }

    .form-group input:focus {
        border-color: #2864a5;
        box-shadow: 0 0 0 3px rgba(40, 100, 165, .1);
    }

    .form-group input::placeholder {
        color: #aab4c1;
    }

    .btn {
        width: 100%;
        height: 49px;
        background: #174477;
        border: none;
        border-radius: 7px;
        color: white;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        margin-top: 5px;
    }

    .btn:hover {
        background: #10345d;
        transform: translateY(-1px);
    }

    .tracking-box {
        margin-top: 23px;
        padding: 16px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 9px;
        text-align: center;
    }

    .tracking-box b {
        display: block;
        color: #166534;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .tracking-box p {
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 12px;
    }

    .tracking-link {
        display: inline-block;
        padding: 9px 15px;
        background: #16a34a;
        border-radius: 6px;
        color: white;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .tracking-link:hover {
        background: #15803d;
    }

    .demo-note {
        text-align: center;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 25px;
    }

    @media (max-width: 900px) {
        .login-art {
            padding: 40px;
        }

        .login-panel {
            padding: 30px;
        }

        .art-copy h1 {
            font-size: 30px;
        }
    }

    @media (max-width: 650px) {
        body {
            flex-direction: column;
        }

        .login-art {
            width: 100%;
            min-height: auto;
            padding: 35px 28px;
        }

        .art-copy {
            margin: 55px 0 40px;
        }

        .art-copy h1 {
            font-size: 28px;
        }

        .art-copy p {
            font-size: 13px;
        }

        .login-foot {
            margin-top: 10px;
        }

        .login-panel {
            width: 100%;
            min-height: auto;
            padding: 55px 25px;
        }

        .login-box h2 {
            font-size: 26px;
        }
    }
    </style>
</head>

<body>

    <section class="login-art">

        <div class="brand light">
            <div class="brand-mark">SB</div>

            <div>
                <b>SIPAS-BANGDA</b>
                <small>Administrasi Persuratan</small>
            </div>
        </div>

        <div class="art-copy">

            <span class="eyebrow">
                SISTEM INFORMASI ADMINISTRASI
            </span>

            <h1>
                Pengelolaan surat yang tertib, terukur, dan terdokumentasi.
            </h1>

            <p>
                Platform administrasi terpusat Unit Layanan
                Administrasi Ditjen Bina Pembangunan Daerah.
            </p>

            <ul>
                <li>Registrasi surat eksternal dan internal</li>
                <li>Disposisi dan monitoring tindak lanjut</li>
                <li>Arsip digital dan riwayat aktivitas</li>
            </ul>

        </div>

        <div class="login-foot">
            SIPAS-BANGDA · Lingkungan pengembangan lokal
        </div>

    </section>

    <section class="login-panel">

        <div class="login-box">

            <h2>Selamat datang</h2>

            <p>
                Masuk menggunakan akun administrator
                untuk mengakses sistem administrasi.
            </p>

            <?php if ($this->session->flashdata('error')): ?>
            <div class="alert error">
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('success')): ?>
            <div class="alert success">
                <?= html_escape($this->session->flashdata('success')); ?>
            </div>
            <?php endif; ?>

            <form action="<?= site_url('auth/proses_login'); ?>" method="POST" autocomplete="on">

                <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                    value="<?= $this->security->get_csrf_hash(); ?>">
                <?php endif; ?>

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input type="email" id="email" name="email" placeholder="Masukkan email Anda"
                        autocomplete="username" required autofocus>

                </div>

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input type="password" id="password" name="password" placeholder="Masukkan password"
                        autocomplete="current-password" required>

                </div>

                <button class="btn" type="submit">
                    Masuk ke aplikasi
                </button>

            </form>


            <div class="demo-note">
                Akses sistem hanya diberikan kepada
                administrator yang terdaftar.
                <br>
                SIPAS-BANGDA &copy; <?= date('Y'); ?>
            </div>

        </div>

    </section>

</body>

</html>