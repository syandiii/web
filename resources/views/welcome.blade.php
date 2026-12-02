<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8f3">
    <title>Leregion — Ruang untuk bertumbuh</title>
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
        html { scroll-behavior: smooth; }
        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: var(--sans);
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }
        .site-shell { width: min(1120px, calc(100% - 64px)); margin: 0 auto; }
        .site-header {
            display: flex;
            min-height: 88px;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgb(23 42 39 / 8%);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: var(--ink);
            font-size: 14px;
            font-weight: 750;
            letter-spacing: .12em;
            text-decoration: none;
        }
        .brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 50%;
            background: var(--green);
            color: white;
            font-family: var(--serif);
            font-size: 20px;
            font-weight: 400;
            letter-spacing: 0;
        }
        .header-actions { display: flex; align-items: center; gap: 27px; }
        .text-link {
            color: #43534d;
            font-size: 13px;
            font-weight: 650;
            text-decoration: none;
            transition: color 160ms ease;
        }
        .text-link:hover { color: var(--green); }
        .button {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 20px;
            border: 1px solid transparent;
            border-radius: 5px;
            background: var(--green);
            color: #fff;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background 160ms ease, transform 160ms ease, box-shadow 160ms ease;
        }
        .button:hover {
            transform: translateY(-1px);
            background: var(--green-dark);
            box-shadow: 0 8px 18px rgb(25 63 54 / 15%);
        }
        .button:focus-visible, .text-link:focus-visible, .brand:focus-visible {
            outline: 3px solid #9dbb87;
            outline-offset: 4px;
        }
        .button-arrow { font-size: 17px; line-height: 1; }

        .hero {
            display: grid;
            min-height: 590px;
            grid-template-columns: 1.03fr .97fr;
            align-items: center;
            gap: 52px;
            padding: 64px 0 76px;
        }
        .hero-copy { position: relative; z-index: 1; padding: 10px 0; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 24px;
            color: var(--green);
            font-size: 11px;
            font-weight: 750;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .eyebrow::before {
            width: 26px;
            height: 1px;
            background: #98ae8f;
            content: "";
        }
        h1 {
            max-width: 560px;
            margin: 0;
            font-family: var(--serif);
            font-size: clamp(48px, 6vw, 76px);
            font-weight: 400;
            letter-spacing: -.055em;
            line-height: .99;
        }
        h1 em { color: var(--green); font-weight: 400; }
        .hero-description {
            max-width: 420px;
            margin: 25px 0 29px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.8;
        }
        .hero-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 20px; }
        .hero-actions .text-link { padding: 10px 0; }
        .trust-note {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 46px 0 0;
            color: #66746d;
            font-size: 12px;
        }
        .trust-icon {
            display: grid;
            width: 30px;
            height: 30px;
            place-items: center;
            border: 1px solid #d5dfd3;
            border-radius: 50%;
            color: var(--green);
            font-size: 14px;
        }

        .hero-art {
            position: relative;
            display: grid;
            min-height: 400px;
            place-items: center;
            isolation: isolate;
        }
        .art-glow {
            position: absolute;
            z-index: -2;
            width: min(100%, 440px);
            aspect-ratio: 1;
            border-radius: 50%;
            background: radial-gradient(circle, #e4eadc 0%, #edf0e8 51%, transparent 72%);
        }
        .art-ring {
            position: absolute;
            z-index: -1;
            width: 330px;
            height: 330px;
            border: 1px solid rgb(36 92 75 / 14%);
            border-radius: 50%;
        }
        .art-ring::before, .art-ring::after {
            position: absolute;
            inset: 20px;
            border: 1px solid rgb(36 92 75 / 10%);
            border-radius: 50%;
            content: "";
        }
        .art-ring::after { inset: -22px; border-color: rgb(36 92 75 / 7%); }
        .art-card {
            position: relative;
            width: min(100%, 365px);
            height: 425px;
            overflow: hidden;
            border: 1px solid rgb(255 255 255 / 62%);
            border-radius: 10px;
            background: #dce8d9;
            box-shadow: 0 34px 75px rgb(35 70 53 / 22%), 0 4px 12px rgb(35 70 53 / 8%);
            animation: float-card 7s ease-in-out infinite;
        }
        .art-scene {
            position: absolute;
            inset: 0;
        }
        .art-scene svg { display: block; width: 100%; height: 100%; }
        .art-card::after {
            position: absolute;
            inset: 48% 0 0;
            background: linear-gradient(180deg, transparent, rgb(20 49 40 / 60%));
            content: "";
            pointer-events: none;
        }
        .card-top {
            position: absolute;
            z-index: 1;
            top: 21px;
            right: 21px;
            left: 21px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--green-dark);
        }
        .mini-brand {
            padding: 9px 12px;
            border: 1px solid rgb(255 255 255 / 60%);
            border-radius: 99px;
            background: rgb(255 255 255 / 74%);
            font-size: 9px;
            font-weight: 750;
            letter-spacing: .14em;
            backdrop-filter: blur(8px);
        }
        .mini-mark {
            display: grid;
            width: 35px;
            height: 35px;
            place-items: center;
            border: 1px solid rgb(255 255 255 / 70%);
            border-radius: 50%;
            background: rgb(255 255 255 / 74%);
            font-family: var(--serif);
            font-size: 16px;
        }
        .card-caption { position: absolute; z-index: 1; right: 27px; bottom: 28px; left: 27px; color: #fff; }
        .card-label { margin: 0 0 10px; color: #e2e8d4; font-size: 9px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .card-title { max-width: 260px; margin: 0; font-family: var(--serif); font-size: 34px; font-weight: 400; line-height: 1.05; }
        .card-bottom { display: flex; align-items: center; gap: 9px; margin-top: 17px; color: rgb(255 255 255 / 82%); font-size: 10px; }
        .card-dot { width: 7px; height: 7px; border-radius: 50%; background: #c8d9a8; box-shadow: 0 0 0 4px rgb(200 217 168 / 18%); }
        .floating-note {
            position: absolute;
            right: -12px;
            bottom: 42px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 16px;
            border: 1px solid #edf0e9;
            border-radius: 5px;
            background: #fff;
            box-shadow: 0 13px 35px rgb(30 55 42 / 10%);
            color: var(--ink);
            font-size: 11px;
            font-weight: 650;
            animation: float-note 6s ease-in-out infinite;
        }
        .floating-symbol {
            display: grid;
            width: 28px;
            height: 28px;
            place-items: center;
            border-radius: 50%;
            background: #edf3e8;
            color: var(--green);
            font-size: 14px;
        }
        @keyframes float-card {
            0%, 100% { transform: translateY(0) rotate(2deg); }
            50% { transform: translateY(-9px) rotate(1deg); }
        }
        @keyframes float-note {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-6px) rotate(-1deg); }
        }

        .values {
            padding: 47px 0 70px;
            border-top: 1px solid rgb(23 42 39 / 9%);
        }
        .values-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 27px;
        }
        .values-heading h2 {
            margin: 0;
            font-family: var(--serif);
            font-size: 30px;
            font-weight: 400;
            letter-spacing: -.025em;
        }
        .values-heading p { max-width: 330px; margin: 0; color: var(--muted); font-size: 12px; line-height: 1.65; }
        .value-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .value-card {
            min-height: 142px;
            padding: 22px 23px;
            border: 1px solid var(--line);
            border-radius: 5px;
            background: rgb(255 255 255 / 55%);
            transition: transform 180ms ease, border-color 180ms ease, background 180ms ease;
        }
        .value-card:hover { transform: translateY(-3px); border-color: #c8d6c6; background: #fff; }
        .value-number { color: #809478; font-family: var(--serif); font-size: 13px; }
        .value-card h3 { margin: 13px 0 6px; font-size: 14px; font-weight: 700; }
        .value-card p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.65; }
        .site-footer {
            display: flex;
            min-height: 74px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-top: 1px solid rgb(23 42 39 / 9%);
            color: #78847e;
            font-size: 11px;
        }
        .site-footer p { margin: 0; }

        @media (max-width: 760px) {
            .site-shell { width: min(100% - 40px, 560px); }
            .site-header { min-height: 74px; }
            .header-actions { gap: 17px; }
            .header-actions .button { min-height: 40px; padding: 0 14px; }
            .hero { min-height: 0; grid-template-columns: 1fr; gap: 17px; padding: 64px 0 53px; }
            .hero-copy { max-width: 570px; }
            h1 { font-size: clamp(51px, 12vw, 74px); }
            .hero-description { margin-top: 21px; }
            .trust-note { margin-top: 30px; }
            .hero-art { min-height: 350px; margin: 0 -12px; }
            .art-card { width: min(82%, 330px); height: 375px; }
            .card-title { font-size: 31px; }
            .art-ring { width: 285px; height: 285px; }
            .floating-note { right: 3%; bottom: 34px; }
            .values { padding: 37px 0 48px; }
            .values-heading { align-items: start; flex-direction: column; gap: 10px; }
            .value-grid { grid-template-columns: 1fr; gap: 10px; }
            .value-card { min-height: 0; padding: 18px 20px; }
        }
        @media (max-width: 420px) {
            .site-shell { width: calc(100% - 32px); }
            .brand { gap: 8px; font-size: 12px; }
            .brand-mark { width: 34px; height: 34px; }
            .header-actions { gap: 12px; }
            .header-actions .text-link { font-size: 12px; }
            .header-actions .button { min-height: 38px; padding: 0 11px; font-size: 12px; }
            .hero { padding-top: 49px; }
            .hero-actions { gap: 13px; }
            .hero-art { min-height: 315px; }
            .art-card { width: min(84%, 305px); height: 340px; }
            .card-caption { right: 20px; bottom: 22px; left: 20px; }
            .card-title { font-size: 29px; }
            .card-top { top: 16px; right: 16px; left: 16px; }
            .floating-note { right: 0; bottom: 21px; padding: 10px 12px; font-size: 10px; }
            .site-footer { align-items: flex-start; flex-direction: column; justify-content: center; padding: 17px 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation: none !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="{{ url('/') }}" aria-label="Leregion, beranda">
                <span class="brand-mark" aria-hidden="true">L</span>
                <span>LEREGION</span>
            </a>
            <nav class="header-actions" aria-label="Navigasi utama">
                @auth
                    <a class="text-link" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="text-link" href="{{ route('login') }}">Masuk</a>
                    @if (Route::has('register'))
                        <a class="button" href="{{ route('register') }}">Mulai sekarang <span class="button-arrow" aria-hidden="true">→</span></a>
                    @endif
                @endauth
            </nav>
        </header>

        <main>
            <section class="hero" aria-labelledby="hero-title">
                <div class="hero-copy">
                    <p class="eyebrow">Selamat datang di Leregion</p>
                    <h1 id="hero-title">Ruang untuk<br><em>bertumbuh.</em></h1>
                    <p class="hero-description">Setiap perjalanan dimulai dari satu langkah kecil. Temukan ruang yang terasa milik Anda, dan lanjutkan cerita dari mana pun Anda berada.</p>
                    <div class="hero-actions">
                        @auth
                            <a class="button" href="{{ route('dashboard') }}">Lanjutkan perjalanan <span class="button-arrow" aria-hidden="true">→</span></a>
                        @else
                            <a class="button" href="{{ route('register') }}">Buat akun gratis <span class="button-arrow" aria-hidden="true">→</span></a>
                            <a class="text-link" href="{{ route('login') }}">Saya sudah punya akun</a>
                        @endauth
                    </div>
                    <p class="trust-note"><span class="trust-icon" aria-hidden="true">✦</span>Tempat yang nyaman untuk memulai kembali.</p>
                </div>

                <div class="hero-art" aria-hidden="true">
                    <div class="art-glow"></div>
                    <div class="art-ring"></div>
                    <div class="art-card">
                        <div class="art-scene">
                            <svg viewBox="0 0 420 490" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="sky" x1="210" y1="0" x2="210" y2="490" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#d9e8d8"/>
                                        <stop offset=".55" stop-color="#f0e8ce"/>
                                        <stop offset="1" stop-color="#b2c7a6"/>
                                    </linearGradient>
                                    <linearGradient id="hillBack" x1="210" y1="180" x2="210" y2="385" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#91ad8e"/>
                                        <stop offset="1" stop-color="#66886e"/>
                                    </linearGradient>
                                    <linearGradient id="hillFront" x1="210" y1="275" x2="210" y2="490" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#557c64"/>
                                        <stop offset="1" stop-color="#294f44"/>
                                    </linearGradient>
                                    <radialGradient id="sun" cx="0" cy="0" r="1" gradientTransform="matrix(0 90 -90 0 296 157)" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#fff8d8"/>
                                        <stop offset="1" stop-color="#f2d89f" stop-opacity="0"/>
                                    </radialGradient>
                                </defs>
                                <path fill="url(#sky)" d="M0 0h420v490H0z"/>
                                <circle cx="296" cy="157" r="90" fill="url(#sun)"/>
                                <circle cx="296" cy="157" r="34" fill="#f7e8ba"/>
                                <path fill="#d0ddc8" d="M0 230c57-26 94-22 146 5 54 28 99 24 145-7 42-28 79-32 129-9v124H0z"/>
                                <path fill="url(#hillBack)" d="M0 279c57-30 110-26 166 4 55 29 104 26 159-8 38-23 67-28 95-18v147H0z"/>
                                <path fill="#adc4a4" d="M0 333c72-32 134-28 195 7 47 27 100 24 149-1 27-14 51-19 76-15v102H0z"/>
                                <path fill="url(#hillFront)" d="M0 383c72-33 137-29 196 8 54 33 115 30 174-10 21-14 38-22 50-25v134H0z"/>
                                <path fill="#a9c49b" d="M229 490c29-44 53-73 75-97 22-24 47-43 78-58l5 8c-29 18-51 38-70 63-19 25-35 52-52 84z"/>
                                <path fill="#d4dfbd" d="M277 490c18-30 40-57 65-80 17-16 34-28 52-39l2 5c-17 13-33 27-48 43-21 23-38 47-53 71z"/>
                                <g fill="none" stroke="#e0e8d3" stroke-linecap="round" stroke-width="2" opacity=".8">
                                    <path d="M57 371c-9-42-9-82-2-120"/>
                                    <path d="M54 294c-16-9-24-21-26-37 17 2 28 12 31 29"/>
                                    <path d="M57 275c12-12 17-26 14-42-14 7-21 19-20 36"/>
                                    <path d="M363 350c7-37 7-70 1-98"/>
                                    <path d="M364 290c13-8 19-18 20-31-14 2-22 10-24 24"/>
                                    <path d="M364 274c-10-10-14-21-12-34 12 6 17 16 16 29"/>
                                </g>
                                <g fill="#e0e8d3" opacity=".82">
                                    <ellipse cx="42" cy="258" rx="8" ry="15" transform="rotate(-39 42 258)"/>
                                    <ellipse cx="69" cy="239" rx="7" ry="14" transform="rotate(22 69 239)"/>
                                    <ellipse cx="383" cy="258" rx="7" ry="14" transform="rotate(-26 383 258)"/>
                                    <ellipse cx="353" cy="240" rx="7" ry="13" transform="rotate(31 353 240)"/>
                                </g>
                                <g fill="#fff9e9" opacity=".7">
                                    <circle cx="91" cy="169" r="2"/>
                                    <circle cx="110" cy="191" r="1.5"/>
                                    <circle cx="337" cy="210" r="2"/>
                                    <circle cx="132" cy="138" r="1.5"/>
                                </g>
                            </svg>
                        </div>
                        <div class="card-top">
                            <span class="mini-brand">LEREGION</span>
                            <span class="mini-mark">L</span>
                        </div>
                        <div class="card-caption">
                            <p class="card-label">Satu langkah setiap hari</p>
                            <p class="card-title">Mulai dari ruangmu sendiri.</p>
                            <div class="card-bottom"><span class="card-dot"></span> Perjalananmu dimulai di sini</div>
                        </div>
                    </div>
                    <div class="floating-note"><span class="floating-symbol">✦</span><span>Ruang baru, cerita baru</span></div>
                </div>
            </section>

            <section class="values" aria-labelledby="values-title">
                <div class="values-heading">
                    <h2 id="values-title">Dibuat untuk langkah Anda.</h2>
                    <p>Pengalaman yang sederhana, hangat, dan siap menemani Anda memulai.</p>
                </div>
                <div class="value-grid">
                    <article class="value-card">
                        <span class="value-number">01</span>
                        <h3>Mulai dengan mudah</h3>
                        <p>Buat akun dalam beberapa langkah sederhana dan langsung masuk ke ruang Anda.</p>
                    </article>
                    <article class="value-card">
                        <span class="value-number">02</span>
                        <h3>Ruang yang terasa personal</h3>
                        <p>Halaman akun yang menyambut Anda kembali dengan nama dan detail Anda.</p>
                    </article>
                    <article class="value-card">
                        <span class="value-number">03</span>
                        <h3>Selalu siap dilanjutkan</h3>
                        <p>Masuk kembali kapan saja dan teruskan perjalanan tanpa kehilangan arah.</p>
                    </article>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <p>© {{ date('Y') }} Leregion. Dibuat dengan sepenuh hati.</p>
            <p>Tempat untuk memulai kembali.</p>
        </footer>
    </div>
</body>
</html>
