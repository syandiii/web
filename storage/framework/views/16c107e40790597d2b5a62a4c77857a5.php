
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Peminjaman Alat - Laravel</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>
        html {
    scroll-behavior: smooth;
}

.menu-link {
    cursor: pointer;
}

.menu-link:active {
    transform: scale(0.98);
}

        * {
            box-sizing: border-box;
        }

        body {

            margin: 0;

            min-height: 100vh;

            font-family: Arial, Helvetica, sans-serif;

            color: white;

            background-image:

                linear-gradient(
                    rgba(0, 0, 0, 0.55),
                    rgba(0, 0, 0, 0.55)
                ),

                url("<?php echo e(asset('images/register-bg.jfif')); ?>");

            background-size: cover;

            background-position: center;

            background-attachment: fixed;
        }


        /* ==============================
           WRAPPER
        ============================== */

        .page-wrapper {

            min-height: 100vh;

            padding: 20px;

            display: flex;

            gap: 20px;
        }


        /* ==============================
           SIDEBAR
        ============================== */

        .sidebar {

            width: 245px;

            min-height: calc(100vh - 40px);

            padding: 25px 18px;

            background: rgba(0, 0, 0, 0.50);

            border: 1px solid rgba(255,255,255,0.20);

            backdrop-filter: blur(12px);

            -webkit-backdrop-filter: blur(12px);

            display: flex;

            flex-direction: column;

            flex-shrink: 0;
        }


        .logo {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 35px;

            padding: 8px;
        }


        .logo-icon {

            width: 45px;

            height: 45px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #0866ff;

            font-size: 21px;
        }


        .logo-text {

            font-size: 19px;

            font-weight: bold;
        }


        .menu-title {

            margin: 15px 10px 10px;

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: 1px;

            color: rgba(255,255,255,0.55);
        }


        .menu-link {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 13px 15px;

            margin-bottom: 6px;

            color: rgba(255,255,255,0.80);

            text-decoration: none;

            transition: .2s;
        }


        .menu-link:hover {

            color: white;

            background: rgba(255,255,255,0.12);
        }


        .menu-link.active {

            color: white;

            background: #0866ff;

            box-shadow:
                0 8px 20px rgba(8,102,255,.30);
        }


        .logout-area {

            margin-top: auto;
        }


        .logout-button {

            width: 100%;

            border: none;

            padding: 13px 15px;

            text-align: left;

            color: white;

            background: rgba(255,60,60,.15);

            transition: .2s;
        }


        .logout-button:hover {

            background: rgba(255,60,60,.35);
        }


        /* ==============================
           MAIN
        ============================== */

        .main-content {

            flex: 1;

            min-width: 0;
        }


        /* ==============================
           TOPBAR
        ============================== */

        .topbar {

            min-height: 72px;

            padding: 15px 22px;

            margin-bottom: 20px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            background: rgba(0,0,0,.45);

            border: 1px solid rgba(255,255,255,.18);

            backdrop-filter: blur(12px);

            -webkit-backdrop-filter: blur(12px);
        }


        .topbar h1 {

            margin: 0;

            font-size: 24px;

            font-weight: bold;
        }


        .topbar p {

            margin: 4px 0 0;

            color: rgba(255,255,255,.65);

            font-size: 13px;
        }


        .user-info {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .user-avatar {

            width: 42px;

            height: 42px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #0866ff;

            font-size: 18px;
        }


        /* ==============================
           WELCOME
        ============================== */

        .welcome {

            padding: 25px;

            margin-bottom: 20px;

            background:
                linear-gradient(
                    135deg,
                    rgba(8,102,255,.85),
                    rgba(35,40,180,.70)
                );

            border: 1px solid rgba(255,255,255,.20);
        }


        .welcome h2 {

            margin: 0 0 7px;

            font-size: 27px;
        }


        .welcome p {

            margin: 0;

            color: rgba(255,255,255,.80);
        }


        /* ==============================
           CARD
        ============================== */

        .glass-card {

            padding: 24px;

            background: rgba(0,0,0,.48);

            border: 1px solid rgba(255,255,255,.18);

            backdrop-filter: blur(12px);

            -webkit-backdrop-filter: blur(12px);

            height: 100%;
        }


        .card-title {

            margin-bottom: 20px;

            font-size: 19px;

            font-weight: bold;
        }


        /* ==============================
           FORM
        ============================== */

        .form-label {

            color: white;

            font-weight: 600;

            font-size: 14px;
        }


        .form-control,
        .form-select {

            min-height: 48px;

            color: white;

            background: rgba(255,255,255,.12);

            border: 1px solid rgba(255,255,255,.30);
        }


        .form-control:focus,
        .form-select:focus {

            color: white;

            background: rgba(255,255,255,.18);

            border-color: #4d94ff;

            box-shadow:
                0 0 0 .2rem rgba(8,102,255,.25);
        }


        .form-control::placeholder {

            color: rgba(255,255,255,.55);
        }


        .form-select option {

            color: #111;

            background: white;
        }


        .btn-pinjam {

            width: 100%;

            min-height: 48px;

            border: none;

            background: #0866ff;

            color: white;

            font-weight: bold;

            transition: .2s;
        }


        .btn-pinjam:hover {

            background: #0053d6;

            color: white;

            transform: translateY(-2px);
        }


        /* ==============================
           ALAT
        ============================== */

        .alat-card {

            padding: 18px;

            margin-bottom: 12px;

            background: rgba(255,255,255,.08);

            border: 1px solid rgba(255,255,255,.12);

            transition: .2s;
        }


        .alat-card:hover {

            background: rgba(255,255,255,.13);

            transform: translateY(-2px);
        }


        .alat-icon {

            width: 50px;

            height: 50px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: rgba(8,102,255,.75);

            font-size: 22px;
        }


        .alat-name {

            font-weight: bold;

            font-size: 15px;
        }


        .alat-stock {

            color: rgba(255,255,255,.60);

            font-size: 12px;

            margin-top: 3px;
        }


        .badge-tersedia {

            background: rgba(25,200,120,.20);

            color: #72ffb7;

            border: 1px solid rgba(25,200,120,.30);
        }


        /* ==============================
           TABLE
        ============================== */

        .table {

            --bs-table-bg: transparent;

            --bs-table-color: white;

            margin: 0;
        }


        .table th {

            color: rgba(255,255,255,.60);

            font-size: 12px;

            text-transform: uppercase;

            border-bottom-color: rgba(255,255,255,.15);
        }


        .table td {

            vertical-align: middle;

            border-bottom-color: rgba(255,255,255,.10);

            font-size: 13px;
        }


        .status {

            padding: 5px 10px;

            font-size: 11px;

            border-radius: 20px;
        }


        .status-menunggu {

            background: rgba(255,193,7,.18);

            color: #ffd65c;
        }


        .status-disetujui {

            background: rgba(25,200,120,.18);

            color: #72ffb7;
        }


        /* ==============================
           RESPONSIVE
        ============================== */

        @media(max-width: 900px) {

            .page-wrapper {

                display: block;

                padding: 10px;
            }


            .sidebar {

                width: 100%;

                min-height: auto;

                margin-bottom: 15px;
            }


            .main-content {

                width: 100%;
            }


            .menu-link {

                display: inline-flex;

                margin-right: 5px;
            }


            .logout-area {

                margin-top: 10px;
            }
        }


        @media(max-width: 600px) {

            .topbar {

                padding: 15px;
            }


            .user-info {

                display: none;
            }


            .welcome {

                padding: 20px;
            }


            .glass-card {

                padding: 18px;
            }

        }

    </style>

</head>


<body>


<div class="page-wrapper">


    <!-- ==========================
         SIDEBAR
    =========================== -->

    <aside class="sidebar">


        <div class="logo">

            <div class="logo-icon">

                <i class="bi bi-tools"></i>

            </div>

            <div class="logo-text">

                Peminjaman Alat

            </div>

        </div>


        <div class="menu-title">
            Menu Utama
        </div>


      <a href="<?php echo e(route('user.dashboard')); ?>" class="menu-link active">
    <i class="bi bi-box-seam"></i>
    <span>
        Peminjaman Alat
    </span>
</a>

<a href="<?php echo e(route('user.riwayat')); ?>" class="menu-link">
    <i class="bi bi-clock-history"></i>
    <span>
        Riwayat Peminjaman
    </span>
</a>

<a href="<?php echo e(route('user.alat')); ?>" class="menu-link">
    <i class="bi bi-grid"></i>
    <span>
        Daftar Alat
    </span>
</a>

<a href="<?php echo e(route('user.transaksi')); ?>" class="menu-link">
    <i class="bi bi-receipt"></i>
    <span>Transaksi</span>
</a>

<a href="<?php echo e(route('user.profil')); ?>" class="menu-link">
    <i class="bi bi-person"></i>
    <span>
        Profil
    </span>
</a>


        <div class="logout-area">

            <div class="menu-title">
                Akun
            </div>


            <form
                action="<?php echo e(route('logout')); ?>"
                method="POST"
            >

                <?php echo csrf_field(); ?>

                <button
                    type="submit"
                    class="logout-button"
                >

                    <i class="bi bi-box-arrow-right me-2"></i>

                    Keluar

                </button>

            </form>

        </div>


    </aside>



    <!-- ==========================
         MAIN CONTENT
    =========================== -->

    <main class="main-content">


        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h1>
                    Peminjaman Alat
                </h1>

                <p>
                    Kelola peminjaman alat dengan mudah
                </p>

            </div>


            <div class="user-info">

                <div class="text-end">

                    <strong>
                        <?php echo e(auth()->user()->name); ?>

                    </strong>

                    <div
                        style="
                            font-size:12px;
                            color:rgba(255,255,255,.60);
                        "
                    >
                        User
                    </div>

                </div>


                <div class="user-avatar">

                    <i class="bi bi-person-fill"></i>

                </div>

            </div>

        </div>



        <!-- WELCOME -->

        <div class="welcome">

            <h2>

                Halo, <?php echo e(auth()->user()->name); ?> 👋

            </h2>

            <p>

                Silakan pilih alat yang ingin Anda pinjam
                dan tentukan tanggal penggunaannya.

            </p>

        </div>



        <!-- FORM + DAFTAR ALAT -->

        <div class="row g-4 mb-4">


            <!-- FORM PEMINJAMAN -->

            <div class="col-12 col-lg-5">

                <div class="glass-card">


                    <div class="card-title">

                        <i class="bi bi-plus-circle me-2"></i>

                        Form Peminjaman

                    </div>


                    <form
                        action="#"
                        method="POST"
                    >

                        <?php echo csrf_field(); ?>


                        <!-- NAMA -->

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Peminjam
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?php echo e(auth()->user()->name); ?>"
                                readonly
                            >

                        </div>


                        <!-- ALAT -->

                        <div class="mb-3">

                            <label class="form-label">
                                Pilih Alat
                            </label>

                            <select
                                class="form-select"
                                name="alat"
                                required
                            >

                                <option value="">
                                    -- Pilih alat --
                                </option>

                                <option value="Laptop">
                                    Laptop
                                </option>

                                <option value="Proyektor">
                                    Proyektor
                                </option>

                                <option value="Kamera">
                                    Kamera
                                </option>

                                <option value="Tripod">
                                    Tripod
                                </option>

                                <option value="Microphone">
                                    Microphone
                                </option>

                                <option value="Speaker">
                                    Speaker
                                </option>

                            </select>

                        </div>


                        <!-- JUMLAH -->

                        <div class="mb-3">

                            <label class="form-label">
                                Jumlah
                            </label>

                            <input
                                type="number"
                                name="jumlah"
                                class="form-control"
                                min="1"
                                value="1"
                                required
                            >

                        </div>


                        <!-- TANGGAL PINJAM -->

                        <div class="mb-3">

                            <label class="form-label">
                                Tanggal Peminjaman
                            </label>

                            <input
                                type="date"
                                name="tanggal_pinjam"
                                class="form-control"
                                required
                            >

                        </div>


                        <!-- TANGGAL KEMBALI -->

                        <div class="mb-4">

                            <label class="form-label">
                                Tanggal Pengembalian
                            </label>

                            <input
                                type="date"
                                name="tanggal_kembali"
                                class="form-control"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn-pinjam"
                        >

                            <i class="bi bi-box-arrow-up-right me-2"></i>

                            Ajukan Peminjaman

                        </button>


                    </form>


                </div>

            </div>



            <!-- DAFTAR ALAT -->

            <div
                class="col-12 col-lg-7"
                id="alat"
            >

                <div class="glass-card">


                    <div class="card-title">

                        <i class="bi bi-grid-fill me-2"></i>

                        Alat Tersedia

                    </div>


                    <!-- ALAT 1 -->

                    <div class="alat-card">


                        <div class="d-flex align-items-center">


                            <div class="alat-icon me-3">

                                <i class="bi bi-laptop"></i>

                            </div>


                            <div class="flex-grow-1">

                                <div class="alat-name">

                                    Laptop

                                </div>

                                <div class="alat-stock">

                                    Stok tersedia: 5 unit

                                </div>

                            </div>


                            <span class="badge status badge-tersedia">

                                Tersedia

                            </span>


                        </div>


                    </div>



                    <!-- ALAT 2 -->

                    <div class="alat-card">


                        <div class="d-flex align-items-center">


                            <div class="alat-icon me-3">

                                <i class="bi bi-projector"></i>

                            </div>


                            <div class="flex-grow-1">

                                <div class="alat-name">

                                    Proyektor

                                </div>

                                <div class="alat-stock">

                                    Stok tersedia: 3 unit

                                </div>

                            </div>


                            <span class="badge status badge-tersedia">

                                Tersedia

                            </span>


                        </div>


                    </div>



                    <!-- ALAT 3 -->

                    <div class="alat-card">


                        <div class="d-flex align-items-center">


                            <div class="alat-icon me-3">

                                <i class="bi bi-camera-fill"></i>

                            </div>


                            <div class="flex-grow-1">

                                <div class="alat-name">

                                    Kamera

                                </div>

                                <div class="alat-stock">

                                    Stok tersedia: 4 unit

                                </div>

                            </div>


                            <span class="badge status badge-tersedia">

                                Tersedia

                            </span>


                        </div>


                    </div>



                    <!-- ALAT 4 -->

                    <div class="alat-card">


                        <div class="d-flex align-items-center">


                            <div class="alat-icon me-3">

                                <i class="bi bi-mic-fill"></i>

                            </div>


                            <div class="flex-grow-1">

                                <div class="alat-name">

                                    Microphone

                                </div>

                                <div class="alat-stock">

                                    Stok tersedia: 8 unit

                                </div>

                            </div>


                            <span class="badge status badge-tersedia">

                                Tersedia

                            </span>


                        </div>


                    </div>


                </div>

            </div>


        </div>



        <!-- ==========================
             RIWAYAT
        =========================== -->

        <div
            class="glass-card"
            id="riwayat"
        >


            <div class="card-title">

                <i class="bi bi-clock-history me-2"></i>

                Riwayat Peminjaman

            </div>


            <div class="table-responsive">


                <table class="table">


                    <thead>

                        <tr>

                            <th>
                                Alat
                            </th>

                            <th>
                                Jumlah
                            </th>

                            <th>
                                Tanggal Pinjam
                            </th>

                            <th>
                                Pengembalian
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <tr>

                            <td>

                                <i class="bi bi-laptop me-2"></i>

                                Laptop

                            </td>

                            <td>
                                1
                            </td>

                            <td>
                                -
                            </td>

                            <td>
                                -
                            </td>

                            <td>

                                <span
                                    class="status status-menunggu"
                                >

                                    Belum ada peminjaman

                                </span>
<div class="glass-card mt-4" id="profil">

    <div class="card-title">
        <i class="bi bi-person-circle me-2"></i>
        Profil Saya
    </div>

    <div class="row">

        <div class="col-md-6 mb-3">

            <label class="form-label">
                Nama
            </label>

            <input
                type="text"
                class="form-control"
                value="<?php echo e(auth()->user()->name); ?>"
                readonly
            >

        </div>

        <div class="col-md-6 mb-3">

            <label class="form-label">
                Email
            </label>

            <input
                type="email"
                class="form-control"
                value="<?php echo e(auth()->user()->email); ?>"
                readonly
            >

        </div>

        <div class="col-md-6">

            <label class="form-label">
                Role
            </label>

            <input
                type="text"
                class="form-control"
                value="<?php echo e(ucfirst(auth()->user()->role)); ?>"
                readonly
            >

        </div>

    </div>

</div>
                            </td>

                        </tr>


                    </tbody>


                </table>


            </div>


        </div>


    </main>


</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>
<?php /**PATH D:\project auth_ap\leregion2\resources\views/user/dashboard.blade.php ENDPATH**/ ?>