<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Peminjaman</title>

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
            padding: 25px;

            background: rgba(0,0,0,.50);

            border: 1px solid rgba(255,255,255,.2);

            backdrop-filter: blur(12px);
        }

        .table {
            color: white;
        }

        .table th {
            color: rgba(255,255,255,.7);
        }

    </style>

</head>

<body>

<div class="container-page">

    <div class="glass">

        <div class="d-flex justify-content-between mb-4">

            <div>

                <h2>
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Peminjaman
                </h2>

                <p class="text-white-50">
                    Daftar peminjaman alat Anda.
                </p>

            </div>

            <a
                href="<?php echo e(route('user.dashboard')); ?>"
                class="btn btn-primary"
            >
                <i class="bi bi-plus-lg me-1"></i>
                Pinjam Alat
            </a>

        </div>


        <div class="table-responsive">

            <table class="table table-dark table-hover">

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
                            Tanggal Kembali
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>
                            Belum ada data
                        </td>

                        <td>
                            -
                        </td>

                        <td>
                            -
                        </td>

                        <td>
                            -
                        </td>

                        <td>

                            <span class="badge bg-secondary">
                                Belum ada peminjaman
                            </span>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html><?php /**PATH D:\project auth_ap\leregion2\resources\views/user/riwayat.blade.php ENDPATH**/ ?>