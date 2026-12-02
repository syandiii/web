<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Laravel</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
        }


        /* =========================================
           BACKGROUND
        ========================================= */

        .login-page {

            min-height: 100vh;
            width: 100%;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 40px 20px;

            background-image:
                linear-gradient(
                    rgba(0, 0, 0, 0.20),
                    rgba(0, 0, 0, 0.20)
                ),
                url("<?php echo e(asset('images/welcome.jfif')); ?>");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }


        /* =========================================
           CARD LOGIN
        ========================================= */

        .login-card {

            width: 470px;
            max-width: 100%;

            padding: 45px;

            /* CARD TETAP TRANSPARAN */
            background: rgba(255, 255, 255, 0.25);

            border-radius: 0;

            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);

            border: 1px solid rgba(255, 255, 255, 0.45);

            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.35);
        }


        /* =========================================
           ICON USER
        ========================================= */

        .login-icon {

            width: 72px;
            height: 72px;

            margin: 0 auto 20px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: rgba(230, 240, 255, 0.90);

            color: #0866ff;

            font-size: 32px;
        }


        /* =========================================
           JUDUL
        ========================================= */

        .login-title {

            margin: 0;

            text-align: center;

            color: white;

            font-size: 32px;

            font-weight: 700;

            text-shadow:
                0 2px 5px rgba(0, 0, 0, 0.70);
        }


        .login-subtitle {

            margin-top: 8px;
            margin-bottom: 32px;

            text-align: center;

            color: white;

            font-size: 15px;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.70);
        }


        /* =========================================
           LABEL
        ========================================= */

        .form-label {

            color: white;

            font-size: 15px;

            font-weight: 700;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.80);
        }


        /* =========================================
           KOLOM INPUT
        ========================================= */

        .form-control {

            width: 100%;

            height: 54px;

            border-radius: 0;

            /*
             * INPUT LEBIH TERLIHAT
             * Tidak terlalu transparan
             */
            background: rgba(255, 255, 255, 0.88);

            border: 2px solid rgba(255, 255, 255, 0.95);

            color: #111827;

            padding: 0 16px;

            font-size: 15px;

            box-shadow:
                0 4px 12px rgba(0, 0, 0, 0.15);
        }


        /* PLACEHOLDER */

        .form-control::placeholder {

            color: #555;

            opacity: 1;
        }


        /* SAAT DIKLIK */

        .form-control:focus {

            background: rgba(255, 255, 255, 0.98);

            color: #111827;

            border-color: #0866ff;

            box-shadow:
                0 0 0 3px rgba(8, 102, 255, 0.25);
        }


        /* =========================================
           PASSWORD
        ========================================= */

        .password-wrapper {

            position: relative;
        }


        .password-wrapper .form-control {

            padding-right: 55px;
        }


        .password-toggle {

            position: absolute;

            top: 50%;
            right: 15px;

            transform: translateY(-50%);

            border: none;

            background: transparent;

            color: #555;

            cursor: pointer;

            font-size: 18px;

            z-index: 5;
        }


        .password-toggle:hover {

            color: #0866ff;
        }


        /* =========================================
           REMEMBER
        ========================================= */

        .remember-row {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-top: 18px;

            margin-bottom: 28px;
        }


        .form-check-label {

            color: white;

            font-size: 14px;

            font-weight: 600;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.80);
        }


        .form-check-input {

            cursor: pointer;

            width: 17px;
            height: 17px;
        }


        .form-check-input:checked {

            background-color: #0866ff;

            border-color: #0866ff;
        }


        /* =========================================
           LUPA PASSWORD
        ========================================= */

        .forgot-password {

            color: white;

            font-size: 14px;

            font-weight: 700;

            text-decoration: none;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.80);
        }


        .forgot-password:hover {

            color: #ffffff;

            text-decoration: underline;
        }


        /* =========================================
           BUTTON LOGIN
        ========================================= */

        .btn-login {

            width: 100%;

            height: 54px;

            border: none;

            border-radius: 0;

            background: #0866ff;

            color: white;

            font-size: 16px;

            font-weight: 700;

            transition: 0.2s;

            box-shadow:
                0 8px 20px rgba(0, 0, 0, 0.25);
        }


        .btn-login:hover {

            background: #0052d9;

            color: white;

            transform: translateY(-2px);
        }


        /* =========================================
           REGISTER
        ========================================= */

        .register-text {

            margin-top: 30px;

            text-align: center;

            color: white;

            font-size: 14px;

            font-weight: 500;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.80);
        }


        .register-text a {

            color: white;

            font-weight: 700;

            text-decoration: none;
        }


        .register-text a:hover {

            text-decoration: underline;
        }


        /* =========================================
           ERROR
        ========================================= */

        .alert {

            border-radius: 0;

            font-size: 14px;
        }


        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 576px) {

            .login-page {

                padding: 20px 10px;
            }

            .login-card {

                width: 100%;

                padding: 35px 25px;
            }

            .login-title {

                font-size: 26px;
            }
        }

    </style>

</head>


<body>


<div class="login-page">


    <!-- CARD LOGIN -->

    <div class="login-card">


        <!-- ICON -->

        <div class="login-icon">

            <i class="bi bi-person-fill"></i>

        </div>


        <!-- JUDUL -->

        <h1 class="login-title">
            Masuk ke Akun
        </h1>


        <p class="login-subtitle">
            Gunakan akun Anda untuk melanjutkan
        </p>


        <!-- ERROR -->

        <?php if($errors->any()): ?>

            <div class="alert alert-danger">

                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <div>
                        <?php echo e($error); ?>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        <?php endif; ?>


        <!-- FORM LOGIN -->

        <form
            action="<?php echo e(route('login.post')); ?>"
            method="POST"
        >

            <?php echo csrf_field(); ?>


            <!-- EMAIL -->

            <div class="mb-4">

                <label
                    for="email"
                    class="form-label"
                >
                    Email
                </label>


                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="<?php echo e(old('email')); ?>"
                    autocomplete="email"
                    required
                >

            </div>


            <!-- PASSWORD -->

            <div class="mb-3">

                <label
                    for="password"
                    class="form-label"
                >
                    Password
                </label>


                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >


                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                    >

                        <i class="bi bi-eye"></i>

                    </button>

                </div>

            </div>


            <!-- INGAT SAYA -->

            <div class="remember-row">

                <div class="form-check">

                    <input
                        type="checkbox"
                        class="form-check-input"
                        id="remember"
                        name="remember"
                        value="1"
                    >


                    <label
                        class="form-check-label"
                        for="remember"
                    >
                        Ingat saya
                    </label>

                </div>


                <a
                    href="#"
                    class="forgot-password"
                >
                    Lupa password?
                </a>

            </div>


            <!-- BUTTON LOGIN -->

            <button
                type="submit"
                class="btn btn-login"
            >
                Masuk
            </button>


        </form>


        <!-- REGISTER -->

        <div class="register-text">

            Belum punya akun?

            <a href="<?php echo e(route('register.form')); ?>">
                Daftar sekarang
            </a>

        </div>


    </div>

</div>


<!-- Bootstrap -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- Password Show / Hide -->

<script>

    const togglePassword =
        document.getElementById('togglePassword');

    const password =
        document.getElementById('password');


    togglePassword.addEventListener(
        'click',
        function () {

            if (password.type === 'password') {

                password.type = 'text';

                this.innerHTML =
                    '<i class="bi bi-eye-slash"></i>';

            } else {

                password.type = 'password';

                this.innerHTML =
                    '<i class="bi bi-eye"></i>';

            }

        }
    );

</script>


</body>

</html>
<?php /**PATH D:\project auth_ap\leregion2\resources\views/auth/login.blade.php ENDPATH**/ ?>