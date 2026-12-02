<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Laravel</title>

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
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
        }


        /* =========================================
           BACKGROUND FOTO
        ========================================= */

        .register-page {

            min-height: 100vh;
            width: 100%;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 40px 20px;

            background-image:
                linear-gradient(
                    rgba(0, 0, 0, 0.20),
                    rgba(0, 0, 0, 0.20)
                ),
                url("{{ asset('images/register-bg.jfif') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            overflow-y: auto;
        }


        /* =========================================
           CARD REGISTER TRANSPARAN
        ========================================= */

        .register-card {

            width: 470px;
            max-width: 100%;

            padding: 40px 45px;

            /* TRANSPARAN */
            background: rgba(255, 255, 255, 0.25);

            /* PERSEGI */
            border-radius: 0;

            /* GLASS EFFECT */
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);

            border: 1px solid rgba(255, 255, 255, 0.45);

            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.40);
        }


        /* =========================================
           ICON
        ========================================= */

        .register-icon {

            width: 72px;
            height: 72px;

            margin: 0 auto 18px;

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

        .register-title {

            margin: 0;

            text-align: center;

            color: #ffffff;

            font-size: 32px;

            font-weight: 700;

            text-shadow:
                0 2px 5px rgba(0, 0, 0, 0.75);
        }


        .register-subtitle {

            margin-top: 8px;
            margin-bottom: 30px;

            text-align: center;

            color: #ffffff;

            font-size: 15px;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.75);
        }


        /* =========================================
           LABEL
        ========================================= */

        .form-label {

            color: #ffffff;

            font-size: 15px;

            font-weight: 700;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.80);
        }


        /* =========================================
           INPUT
        ========================================= */

        .form-control {

            width: 100%;

            height: 54px;

            border-radius: 0;

            /*
             * INPUT DIBUAT JELAS
             */
            background: rgba(255, 255, 255, 0.88);

            border: 2px solid rgba(255, 255, 255, 0.95);

            color: #111827;

            padding: 0 16px;

            font-size: 15px;

            box-shadow:
                0 4px 12px rgba(0, 0, 0, 0.15);
        }


        .form-control::placeholder {

            color: #555555;

            opacity: 1;
        }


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

            color: #555555;

            cursor: pointer;

            font-size: 18px;

            z-index: 5;
        }


        .password-toggle:hover {

            color: #0866ff;
        }


        /* =========================================
           BUTTON
        ========================================= */

        .btn-register {

            width: 100%;

            height: 54px;

            margin-top: 10px;

            border: none;

            border-radius: 0;

            background: #0866ff;

            color: #ffffff;

            font-size: 16px;

            font-weight: 700;

            box-shadow:
                0 8px 20px rgba(0, 0, 0, 0.25);

            transition: 0.2s;
        }


        .btn-register:hover {

            background: #0052d9;

            color: #ffffff;

            transform: translateY(-2px);
        }


        /* =========================================
           LOGIN LINK
        ========================================= */

        .login-text {

            margin-top: 28px;

            text-align: center;

            color: #ffffff;

            font-size: 14px;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.80);
        }


        .login-text a {

            color: #ffffff;

            font-weight: 700;

            text-decoration: none;

            text-shadow:
                0 2px 4px rgba(0, 0, 0, 0.80);
        }


        .login-text a:hover {

            text-decoration: underline;
        }


        /* =========================================
           ERROR
        ========================================= */

        .alert {

            border-radius: 0;

            font-size: 14px;

            margin-bottom: 20px;
        }


        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 576px) {

            .register-page {

                padding: 20px 10px;
            }

            .register-card {

                width: 100%;

                padding: 35px 25px;
            }

            .register-title {

                font-size: 27px;
            }
        }

    </style>

</head>


<body>


<div class="register-page">


    <div class="register-card">


        <!-- ICON USER -->

        <div class="register-icon">

            <i class="bi bi-person-plus-fill"></i>

        </div>


        <!-- JUDUL -->

        <h1 class="register-title">
            Buat Akun
        </h1>


        <p class="register-subtitle">
            Daftar untuk memulai
        </p>


        <!-- ERROR -->

        @if ($errors->any())

            <div class="alert alert-danger">

                @foreach ($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif


        <!-- FORM REGISTER -->

        <form
            action="{{ route('register') }}"
            method="POST"
        >

            @csrf


            <!-- NAMA -->

            <div class="mb-3">

                <label
                    for="name"
                    class="form-label"
                >
                    Nama Lengkap
                </label>


                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                >

            </div>


            <!-- EMAIL -->

            <div class="mb-3">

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
                    value="{{ old('email') }}"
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
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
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


            <!-- KONFIRMASI PASSWORD -->

            <div class="mb-3">

                <label
                    for="password_confirmation"
                    class="form-label"
                >
                    Konfirmasi Password
                </label>


                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >


                    <button
                        type="button"
                        class="password-toggle"
                        id="toggleConfirmPassword"
                    >

                        <i class="bi bi-eye"></i>

                    </button>

                </div>

            </div>


            <!-- BUTTON -->

            <button
                type="submit"
                class="btn btn-register"
            >
                Daftar
            </button>


        </form>


        <!-- LOGIN -->

        <div class="login-text">

            Sudah punya akun?

            <a href="{{ route('login') }}">
                Masuk sekarang
            </a>

        </div>


    </div>

</div>


<!-- Bootstrap -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- Password -->

<script>

    const togglePassword =
        document.getElementById('togglePassword');

    const password =
        document.getElementById('password');


    togglePassword.addEventListener('click', function () {

        if (password.type === 'password') {

            password.type = 'text';

            this.innerHTML =
                '<i class="bi bi-eye-slash"></i>';

        } else {

            password.type = 'password';

            this.innerHTML =
                '<i class="bi bi-eye"></i>';

        }

    });


    const toggleConfirmPassword =
        document.getElementById('toggleConfirmPassword');

    const confirmPassword =
        document.getElementById('password_confirmation');


    toggleConfirmPassword.addEventListener('click', function () {

        if (confirmPassword.type === 'password') {

            confirmPassword.type = 'text';

            this.innerHTML =
                '<i class="bi bi-eye-slash"></i>';

        } else {

            confirmPassword.type = 'password';

            this.innerHTML =
                '<i class="bi bi-eye"></i>';

        }

    });

</script>


</body>

</html>
