<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil User</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>

        body {
            margin: 0;
            min-height: 100vh;

            color: white;

            font-family: Arial, sans-serif;

            background-image:
                linear-gradient(
                    rgba(0,0,0,.65),
                    rgba(0,0,0,.65)
                ),
                url("<?php echo e(asset('images/register-bg.jfif')); ?>");

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .container-page {
            padding: 40px;
        }

        .glass {
            max-width: 700px;

            margin: auto;

            padding: 35px;

            background: rgba(0,0,0,.50);

            border: 1px solid rgba(255,255,255,.2);

            backdrop-filter: blur(12px);
        }

        .profile-icon {

            width: 90px;
            height: 90px;

            margin: 0 auto 20px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: #0866ff;

            border-radius: 50%;

            font-size: 42px;
        }

        .form-control {

            color: white;

            background: rgba(255,255,255,.10);

            border: 1px solid rgba(255,255,255,.25);
        }

        .form-control:focus {

            color: white;

            background: rgba(255,255,255,.15);
        }

    </style>

</head>

<body>

<div class="container-page">

    <div class="glass">

        <div class="text-center">

            <div class="profile-icon">

                <i class="bi bi-person-fill"></i>

            </div>

            <h2>
                Profil Saya
            </h2>

            <p class="text-white-50">
                Informasi akun pengguna
            </p>

        </div>


        <div class="mb-3">

            <label class="form-label">
                Nama Lengkap
            </label>

            <input
                type="text"
                class="form-control"
                value="<?php echo e(auth()->user()->name); ?>"
                readonly
            >

        </div>


        <div class="mb-3">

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


        <div class="mb-4">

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


        <a
            href="<?php echo e(route('user.dashboard')); ?>"
            class="btn btn-primary w-100"
        >

            <i class="bi bi-arrow-left me-2"></i>

            Kembali ke Peminjaman

        </a>

    </div>

</div>

</body>

</html><?php /**PATH D:\project auth_ap\leregion2\resources\views/user/profil.blade.php ENDPATH**/ ?>