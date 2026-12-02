<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transaksi - Peminjaman Alat</title>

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
                    rgba(0, 0, 0, .65),
                    rgba(0, 0, 0, .65)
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
            padding: 30px;

            background: rgba(0, 0, 0, .55);

            border: 1px solid rgba(255, 255, 255, .2);

            border-radius: 18px;

            backdrop-filter: blur(12px);
        }

        .transaction-card {
            background: rgba(255, 255, 255, .08);

            border: 1px solid rgba(255, 255, 255, .15);

            border-radius: 15px;

            padding: 25px;

            transition: .2s;
        }

        .transaction-card:hover {
            background: rgba(255, 255, 255, .13);

            transform: translateY(-3px);
        }

        .transaction-icon {
            width: 55px;
            height: 55px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: #0866ff;

            border-radius: 12px;

            font-size: 25px;
        }

        .table {
            color: white;
        }

        .table th {
            color: rgba(255, 255, 255, .7);
        }

        .btn-primary {
            background: #0866ff;

            border: none;
        }

        .btn-primary:hover {
            background: #0055df;
        }

    </style>

</head>

<body>

<div class="container-page">

    <div class="glass">

        <!-- HEADER -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">

                    <i class="bi bi-receipt me-2"></i>

                    Transaksi

                </h2>

                <p class="text-white-50 mb-0">

                    Kelola transaksi peminjaman alat Anda.

                </p>

            </div>

            <a
                href="<?php echo e(route('user.dashboard')); ?>"
                class="btn btn-primary"
            >

                <i class="bi bi-plus-lg me-1"></i>

                Peminjaman Baru

            </a>

        </div>


        <!-- RINGKASAN -->

        <div class="row g-4 mb-4">

            <div class="col-md-4">

                <div class="transaction-card">

                    <div class="transaction-icon mb-3">

                        <i class="bi bi-hourglass-split"></i>

                    </div>

                    <p class="text-white-50 mb-1">
                        Menunggu
                    </p>

                    <h3 class="fw-bold">
                        0
                    </h3>

                </div>

            </div>


            <div class="col-md-4">

                <div class="transaction-card">

                    <div class="transaction-icon mb-3">

                        <i class="bi bi-check-circle"></i>

                    </div>

                    <p class="text-white-50 mb-1">
                        Disetujui
                    </p>

                    <h3 class="fw-bold">
                        0
                    </h3>

                </div>

            </div>


            <div class="col-md-4">

                <div class="transaction-card">

                    <div class="transaction-icon mb-3">

                        <i class="bi bi-arrow-return-left"></i>

                    </div>

                    <p class="text-white-50 mb-1">
                        Selesai
                    </p>

                    <h3 class="fw-bold">
                        0
                    </h3>

                </div>

            </div>

        </div>


        <!-- TABEL TRANSAKSI -->

        <div class="transaction-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">

                    <i class="bi bi-list-ul me-2"></i>

                    Daftar Transaksi

                </h5>

            </div>


            <div class="table-responsive">

                <table class="table table-dark table-hover align-middle">

                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Alat
                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Jumlah
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <tr>

                            <td colspan="6" class="text-center py-5">

                                <i
                                    class="bi bi-receipt"
                                    style="font-size: 45px;"
                                ></i>

                                <p class="mt-3 mb-1">
                                    Belum ada transaksi
                                </p>

                                <small class="text-white-50">
                                    Transaksi peminjaman Anda akan muncul di sini.
                                </small>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>

</html><?php /**PATH D:\project auth_ap\leregion2\resources\views/user/transaksi.blade.php ENDPATH**/ ?>