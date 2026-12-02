
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Laravel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        /* BACKGROUND */
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            color: #ffffff;

            background:
                linear-gradient(
                    rgba(20, 30, 48, 0.45),
                    rgba(36, 59, 85, 0.55)
                ),
                url("<?php echo e(asset('images/background-dashboard.jfif')); ?>");

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        /* LAYOUT */
        .dashboard-wrapper {
            min-height: 100vh;
            display: flex;
            gap: 25px;
            padding: 20px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-width: 250px;
            min-height: calc(100vh - 40px);
            padding: 24px 18px;

            display: flex;
            flex-direction: column;

            background: rgba(0, 10, 30, 0.75);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 16px;

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            box-shadow: 0 10px 35px rgba(0,0,0,.3);
        }

        /* LOGO */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 45px;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;
            background: #0866ff;
            font-size: 22px;
        }

        .logo-text {
            font-size: 19px;
            font-weight: 700;
        }

        /* MENU */
        .menu-title {
            padding-left: 12px;
            margin-bottom: 10px;

            color: rgba(255,255,255,.65);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;

            padding: 13px 14px;
            margin-bottom: 7px;

            border-radius: 10px;
            color: rgba(255,255,255,.9);
            text-decoration: none;

            transition: .2s;
        }

        .menu-link i {
            font-size: 19px;
        }

        .menu-link:hover {
            background: rgba(255,255,255,.15);
            color: #fff;
        }

        .menu-link.active {
            background: #0866ff;
            color: #fff;
            box-shadow: 0 7px 20px rgba(8,102,255,.35);
        }

        /* LOGOUT */
        .logout-area {
            margin-top: auto;
            padding-top: 25px;
        }

        .logout-button {
            width: 100%;
            border: none;
            border-radius: 10px;

            padding: 13px;

            background: rgba(255,70,70,.2);
            color: #fff;
            text-align: left;

            transition: .2s;
        }

        .logout-button:hover {
            background: rgba(255,70,70,.45);
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
        }

        .glass-panel {
            background: rgba(0, 10, 30, 0.70);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 16px;

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            box-shadow: 0 10px 30px rgba(0,0,0,.25);
        }

        /* TOPBAR */
        .topbar {
            min-height: 75px;
            padding: 15px 22px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            margin-bottom: 25px;
        }

        .page-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        .page-subtitle {
            margin: 4px 0 0;
            color: rgba(255,255,255,.75);
            font-size: 13px;
        }

        /* PROFILE */
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;
            background: #0866ff;

            font-size: 20px;
            font-weight: bold;
        }

        .user-name {
            font-weight: 700;
            font-size: 14px;
        }

        .user-role {
            color: rgba(255,255,255,.7);
            font-size: 12px;
        }

        /* WELCOME */
        .welcome-card {
            padding: 30px;
            margin-bottom: 25px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            background: linear-gradient(
                135deg,
                rgba(8,102,255,.88),
                rgba(0,80,190,.75)
            );

            border: 1px solid rgba(255,255,255,.3);
            border-radius: 16px;

            box-shadow: 0 15px 40px rgba(0,0,0,.25);
        }

        .welcome-card h2 {
            margin: 0 0 8px;
            font-size: 28px;
            font-weight: 700;
        }

        .welcome-card p {
            margin: 0;
            color: rgba(255,255,255,.9);
        }

        .welcome-icon {
            font-size: 60px;
            opacity: .8;
        }

        /* STATISTICS */
        .stat-card {
            height: 100%;
            padding: 22px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            background: rgba(0,10,30,.85);
        }

        .stat-icon {
            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 15px;

            border-radius: 12px;
            background: rgba(8,102,255,.9);

            font-size: 21px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
        }

        .stat-title {
            margin-top: 3px;
            color: rgba(255,255,255,.7);
            font-size: 13px;
        }

        /* CONTENT CARD */
        .content-card {
            height: 100%;
            padding: 25px;
        }

        .content-card h5 {
            margin-bottom: 20px;
            font-weight: 700;
        }

        /* ACTIVITY */
        .activity {
            display: flex;
            align-items: center;
            gap: 13px;

            padding: 13px 0;

            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .activity:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;
            background: rgba(8,102,255,.85);
        }

        .activity-title {
            font-size: 14px;
            font-weight: 600;
        }

        .activity-time {
            color: rgba(255,255,255,.65);
            font-size: 12px;
            margin-top: 3px;
        }

        /* QUICK MENU */
        .quick-button {
            width: 100%;
            padding: 15px;
            margin-bottom: 10px;

            display: flex;
            align-items: center;
            gap: 12px;

            border: 1px solid rgba(255,255,255,.2);
            border-radius: 10px;

            background: rgba(255,255,255,.1);
            color: #fff;
            text-decoration: none;

            transition: .2s;
        }

        .quick-button:hover {
            background: #0866ff;
            color: #fff;
            transform: translateX(4px);
        }

        .quick-button i {
            font-size: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
                min-width: 210px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-wrapper {
                display: block;
                padding: 10px;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                min-height: auto;
                margin-bottom: 15px;
            }

            .logo {
                margin-bottom: 15px;
            }

            .menu-link {
                display: inline-flex;
                width: auto;
            }

            .menu-title {
                display: none;
            }

            .logout-area {
                margin-top: 10px;
            }

            .main-content {
                padding-left: 0;
            }

            .user-profile {
                display: none;
            }

            .welcome-card h2 {
                font-size: 22px;
            }

            .welcome-icon {
                font-size: 42px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">
                <i class="bi bi-grid-1x2-fill"></i>
            </div>

            <div class="logo-text">
                USER PANEL
            </div>
        </div>

        <div class="menu-title">
            MENU UTAMA
        </div>

        <a href="<?php echo e(url('/user')); ?>" class="menu-link active">
            <i class="bi bi-house-door-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo e(url('/profile')); ?>" class="menu-link">
            <i class="bi bi-person-circle"></i>
            <span>Profil Saya</span>
        </a>

        <!-- LOGOUT -->
        <div class="logout-area">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <button type="submit" class="logout-button">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar glass-panel">

            <div>
                <h1 class="page-title">
                    Dashboard
                </h1>

                <p class="page-subtitle">
                    Selamat datang di halaman pengguna.
                </p>
            </div>

            <div class="user-profile">

                <div class="user-avatar">
                    <?php echo e(strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))); ?>

                </div>

                <div>
                    <div class="user-name">
                        <?php echo e(auth()->user()->name ?? 'Pengguna'); ?>

                    </div>

                    <div class="user-role">
                        User
                    </div>
                </div>

            </div>

        </header>

        <!-- WELCOME CARD -->
        <section class="welcome-card">

            <div>
                <h2>
                    Halo, <?php echo e(auth()->user()->name ?? 'Pengguna'); ?>!
                </h2>

                <p>
                    Selamat datang kembali.
                    Semoga aktivitasmu hari ini menyenangkan.
                </p>
            </div>

            <i class="bi bi-stars welcome-icon"></i>

        </section>

        <!-- STATISTIK -->
        <section class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="stat-card glass-panel">

                    <div class="stat-icon">
                        <i class="bi bi-person-check"></i>
                    </div>

                    <div class="stat-number">
                        01
                    </div>

                    <div class="stat-title">
                        Status Akun
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card glass-panel">

                    <div class="stat-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div class="stat-number">
                        <?php echo e(now()->format('d')); ?>

                    </div>

                    <div class="stat-title">
                        Tanggal Hari Ini
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card glass-panel">

                    <div class="stat-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div class="stat-number">
                        Aktif
                    </div>

                    <div class="stat-title">
                        Status Pengguna
                    </div>

                </div>
            </div>

        </section>

        <!-- AKTIVITAS DAN AKSES CEPAT -->
        <section class="row g-3">

            <div class="col-lg-7">

                <div class="content-card glass-panel">

                    <h5>
                        <i class="bi bi-clock-history me-2"></i>
                        Aktivitas
                    </h5>

                    <div class="activity">

                        <div class="activity-icon">
                            <i class="bi bi-box-arrow-in-right"></i>
                        </div>

                        <div>
                            <div class="activity-title">
                                Berhasil masuk ke dashboard
                            </div>

                            <div class="activity-time">
                                <?php echo e(now()->format('d-m-Y H:i')); ?>

                            </div>
                        </div>

                    </div>

                    <div class="activity">

                        <div class="activity-icon">
                            <i class="bi bi-person"></i>
                        </div>

                        <div>
                            <div class="activity-title">
                                Halaman pengguna siap digunakan
                            </div>

                            <div class="activity-time">
                                Informasi akun
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-5">

                <div class="content-card glass-panel">

                    <h5>
                        <i class="bi bi-lightning-charge me-2"></i>
                        Akses Cepat
                    </h5>

                    <a href="<?php echo e(url('/user')); ?>" class="quick-button">
                        <i class="bi bi-house-door"></i>
                        <span>Kembali ke Dashboard</span>
                    </a>

                    <a href="<?php echo e(url('/profile')); ?>" class="quick-button">
                        <i class="bi bi-person-gear"></i>
                        <span>Lihat Profil</span>
                    </a>

                </div>

            </div>

        </section>

    </main>

</div>

<!-- BOOTSTRAP JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php /**PATH D:\project auth_ap\leregion2\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>