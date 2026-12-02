<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8f3">
    <title>Dashboard | Leregion</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #172a27;
            --muted: #6b7974;
            --green: #245c4b;
            --green-dark: #193f36;
            --paper: #f7f8f3;
            --line: #e2e8e1;
            --serif: Georgia, "Times New Roman", serif;
            --sans: "Aptos", "Segoe UI", sans-serif;
        }

        * { box-sizing: border-box; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(ellipse at 85% 0%, rgb(219 230 211 / 54%), transparent 32%),
                var(--paper);
            color: var(--ink);
            font-family: var(--sans);
            -webkit-font-smoothing: antialiased;
        }
        .shell { width: min(1050px, calc(100% - 64px)); margin: 0 auto; }
        .header {
            display: flex;
            min-height: 84px;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgb(23 42 39 / 8%);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: var(--ink);
            font-size: 13px;
            font-weight: 750;
            letter-spacing: .12em;
            text-decoration: none;
        }
        .brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 50%;
            background: var(--green);
            color: white;
            font-family: var(--serif);
            font-size: 19px;
            font-weight: 400;
        }
        .header-note { color: var(--muted); font-size: 12px; }
        main { padding: 66px 0 84px; }
        .welcome-card {
            position: relative;
            overflow: hidden;
            padding: clamp(32px, 7vw, 70px);
            border-radius: 8px;
            background:
                radial-gradient(ellipse at 84% 18%, rgb(183 202 132 / 26%), transparent 34%),
                linear-gradient(140deg, #326d58 0%, #214d42 55%, #193f36 100%);
            box-shadow: 0 24px 60px rgb(34 58 47 / 13%);
            color: #f7f8f3;
        }
        .welcome-card::before, .welcome-card::after {
            position: absolute;
            top: -150px;
            right: -100px;
            width: 430px;
            height: 430px;
            border: 1px solid rgb(255 255 255 / 13%);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }
        .welcome-card::after { top: -112px; right: -62px; width: 355px; height: 355px; }
        .welcome-content { position: relative; z-index: 1; max-width: 610px; }
        .eyebrow {
            margin: 0 0 18px;
            color: #d5e0bb;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .17em;
            text-transform: uppercase;
        }
        h1 {
            margin: 0;
            font-family: var(--serif);
            font-size: clamp(40px, 7vw, 64px);
            font-weight: 400;
            letter-spacing: -.035em;
            line-height: 1.05;
        }
        .welcome-message {
            max-width: 430px;
            margin: 18px 0 0;
            color: rgb(247 248 243 / 78%);
            font-size: 14px;
            line-height: 1.75;
        }
        .profile-card {
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: center;
            gap: 16px;
            max-width: 420px;
            margin-top: 37px;
            padding: 17px 19px;
            border: 1px solid rgb(255 255 255 / 18%);
            border-radius: 5px;
            background: rgb(255 255 255 / 8%);
            backdrop-filter: blur(8px);
        }
        .avatar {
            display: grid;
            width: 45px;
            height: 45px;
            place-items: center;
            border: 1px solid rgb(255 255 255 / 35%);
            border-radius: 50%;
            background: rgb(255 255 255 / 10%);
            font-family: var(--serif);
            font-size: 21px;
        }
        .profile-label { margin: 0 0 4px; color: #d5e0bb; font-size: 10px; letter-spacing: .12em; text-transform: uppercase; }
        .profile-name { margin: 0; font-size: 14px; font-weight: 700; overflow-wrap: anywhere; }
        .details {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 24px;
            margin-top: 24px;
            padding: 25px 27px;
            border: 1px solid var(--line);
            border-radius: 5px;
            background: rgb(255 255 255 / 66%);
        }
        .details-label { margin: 0 0 7px; color: #86928a; font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .details-email { margin: 0; color: #354840; font-size: 14px; overflow-wrap: anywhere; }
        .logout-button {
            min-height: 42px;
            padding: 0 17px;
            border: 1px solid #d6e1d7;
            border-radius: 4px;
            background: #fff;
            color: var(--green);
            cursor: pointer;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            transition: border-color 160ms ease, background 160ms ease;
        }
        .logout-button:hover { border-color: #b7cbbb; background: #f5f8f3; }
        .logout-button:focus-visible, .brand:focus-visible { outline: 3px solid #9dbb87; outline-offset: 4px; }
        .footer { margin-top: 28px; color: #78847e; font-size: 11px; }
        @media (max-width: 600px) {
            .shell { width: calc(100% - 36px); }
            .header { min-height: 72px; }
            .header-note { font-size: 11px; }
            main { padding: 38px 0 58px; }
            .welcome-card { padding: 34px 25px; }
            .welcome-card::before { right: -250px; }
            .welcome-card::after { right: -212px; }
            .profile-card { margin-top: 28px; }
            .details { grid-template-columns: 1fr; gap: 18px; padding: 21px; }
            .logout-button { justify-self: start; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <header class="header">
            <a class="brand" href="{{ url('/') }}" aria-label="Leregion, beranda">
                <span class="brand-mark" aria-hidden="true">L</span>
                <span>LEREGION</span>
            </a>
            <span class="header-note">Ruang pribadi Anda</span>
        </header>

        <main>
            <section class="welcome-card" aria-labelledby="welcome-title">
                <div class="welcome-content">
                    <p class="eyebrow">Senang bertemu kembali</p>
                    <h1 id="welcome-title">Selamat datang,<br>{{ auth()->user()->name }}.</h1>
                    <p class="welcome-message">Ruang Anda sudah siap. Lanjutkan perjalanan dan buat setiap langkah berarti.</p>
                    <div class="profile-card">
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <div>
                            <p class="profile-label">Akun Leregion Anda</p>
                            <p class="profile-name">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="details" aria-label="Informasi akun">
                <div>
                    <p class="details-label">Alamat email</p>
                    <p class="details-email">{{ auth()->user()->email }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout-button" type="submit">Keluar dari akun</button>
                </form>
            </section>

            <p class="footer">© {{ date('Y') }} Leregion. Tempat untuk memulai kembali.</p>
        </main>
    </div>
</body>
</html>
