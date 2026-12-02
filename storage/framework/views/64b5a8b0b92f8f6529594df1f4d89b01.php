<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Alat</title>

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

            font-family: Arial, sans-serif;

            color: white;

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
            padding: 25px;

            background: rgba(0,0,0,.50);

            border: 1px solid rgba(255,255,255,.2);

            backdrop-filter: blur(12px);
        }

        .alat {
            padding: 25px;

            background: rgba(255,255,255,.08);

            border: 1px solid rgba(255,255,255,.15);

            transition: .2s;
        }

        .alat:hover {
            transform: translateY(-5px);

            background: rgba(255,255,255,.14);
        }

        .alat-icon {
            width: 60px;
            height: 60px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: #0866ff;

            font-size: 28px;
        }

        .btn-primary {
            background: #0866ff;
            border: none;
        }

    </style>

</head>

<body>

<div class="container-page">

    <div class="glass">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2>
                    <i class="bi bi-grid-fill me-2"></i>
                    Daftar Alat
                </h2>

                <p class="text-white-50">
                    Lihat alat yang tersedia untuk dipinjam.
                </p>

            </div>

            <a
                href="<?php echo e(route('user.dashboard')); ?>"
                class="btn btn-primary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Peminjaman
            </a>

        </div>


        <div class="row g-4">


            <div class="col-md-4">

                <div class="alat">

                    <div class="alat-icon mb-3">

                        <i class="bi bi-laptop"></i>

                    </div>

                    <h5>
                        Laptop
                    </h5>

                    <p class="text-white-50">
                        Laptop untuk kegiatan belajar dan pekerjaan.
                    </p>

                    <span class="badge bg-success">
                        5 tersedia
                    </span>

                </div>

            </div>


            <div class="col-md-4">

                <div class="alat">

                    <div class="alat-icon mb-3">

                        <i class="bi bi-projector"></i>

                    </div>

                    <h5>
                        Proyektor
                    </h5>

                    <p class="text-white-50">
                        Proyektor untuk presentasi.
                    </p>

                    <span class="badge bg-success">
                        3 tersedia
                    </span>

                </div>

            </div>


            <div class="col-md-4">

                <div class="alat">

                    <div class="alat-icon mb-3">

                        <i class="bi bi-camera-fill"></i>

                    </div>

                    <h5>
                        Kamera
                    </h5>

                    <p class="text-white-50">
                        Kamera untuk dokumentasi kegiatan.
                    </p>

                    <span class="badge bg-success">
                        4 tersedia
                    </span>

                </div>

            </div>


            <div class="col-md-4">

                <div class="alat">

                    <div class="alat-icon mb-3">

                        <i class="bi bi-mic-fill"></i>

                    </div>

                    <h5>
                        Microphone
                    </h5>

                    <p class="text-white-50">
                        Microphone untuk acara dan presentasi.
                    </p>

                    <span class="badge bg-success">
                        8 tersedia
                    </span>

                </div>

            </div>


            <div class="col-md-4">

                <div class="alat">

                    <div class="alat-icon mb-3">

                        <i class="bi bi-speaker-fill"></i>

                    </div>

                    <h5>
                        Speaker
                    </h5>

                    <p class="text-white-50">
                        Speaker untuk kegiatan dan acara.
                    </p>

                    <span class="badge bg-success">
                        2 tersedia
                    </span>

                </div>

            </div>


            <div class="col-md-4">

                <div class="alat">

                    <div class="alat-icon mb-3">

                        <i class="bi bi-camera-video-fill"></i>

                    </div>

                    <h5>
                        Handycam
                    </h5>

                    <p class="text-white-50">
                        Handycam untuk merekam kegiatan.
                    </p>

                    <span class="badge bg-success">
                        2 tersedia
                    </span>

                </div>

            </div>


        </div>

    </div>

</div>

</body>

</html><?php /**PATH D:\project auth_ap\leregion2\resources\views/user/alat.blade.php ENDPATH**/ ?>