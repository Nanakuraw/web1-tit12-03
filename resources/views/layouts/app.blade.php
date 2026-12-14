<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#103d32">
    <title>@yield('title', 'การ์ดปีใหม่') | {{ config('app.name', 'New Year Wishes') }}</title>
    <style>
        :root {
            color-scheme: light;
            --pine: #103d32;
            --pine-deep: #092b24;
            --cream: #fffaf0;
            --paper: #f7efdf;
            --berry: #ad3b45;
            --gold: #d7b66c;
            --ink: #203b32;
            --muted: #64736a;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 28px 22px 24px;
            color: var(--cream);
            background-color: var(--pine-deep);
            background-image:
                radial-gradient(circle, rgba(215, 182, 108, .42) 1px, transparent 1.8px),
                radial-gradient(circle, rgba(255, 250, 240, .17) 1px, transparent 1.8px),
                linear-gradient(145deg, #16483b, var(--pine-deep) 72%);
            background-position: 0 0, 20px 24px, 0 0;
            background-size: 42px 42px, 58px 58px, auto;
            font: 16px/1.65 Tahoma, "Leelawadee UI", sans-serif;
        }

        .site-header, .site-footer {
            width: min(100%, 1040px);
            margin-inline: auto;
        }

        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 62px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: var(--cream);
            text-decoration: none;
        }

        .brand-mark {
            display: grid;
            width: 38px;
            aspect-ratio: 1;
            place-items: center;
            border: 1px solid rgba(215, 182, 108, .78);
            border-radius: 50%;
            color: var(--gold);
            font: 700 12px/1 Georgia, serif;
            letter-spacing: 0;
        }

        .brand-name { font-weight: 700; }
        .header-note { color: #d6dfd7; font-size: 13px; }

        main {
            width: min(100%, 560px);
            margin: 0 auto;
        }

        .page-intro { margin-bottom: 28px; text-align: center; }

        .eyebrow {
            margin: 0 0 11px;
            color: var(--gold);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h1, h2, p { margin-top: 0; }

        .page-intro h1 {
            margin-bottom: 10px;
            font: 700 34px/1.3 Georgia, Tahoma, serif;
            letter-spacing: 0;
        }

        .page-intro p { margin-bottom: 0; color: #d6dfd7; }

        .greeting-form, .greeting-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(215, 182, 108, .62);
            border-radius: 8px;
            background: var(--cream);
            box-shadow: 0 24px 70px rgba(0, 0, 0, .24);
            color: var(--ink);
        }

        .greeting-form { padding: 34px; }

        .field { margin-bottom: 20px; }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: var(--ink);
            font-size: 14px;
            font-weight: 700;
        }

        .field input, .field textarea {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 11px 13px;
            border: 1px solid #d8d1c2;
            border-radius: 4px;
            background: #fffdf8;
            color: var(--ink);
            font: inherit;
        }

        .field textarea { min-height: 112px; resize: vertical; }

        .field input:focus, .field textarea:focus {
            border-color: var(--pine);
            outline: 3px solid rgba(16, 61, 50, .14);
        }

        .submit-button, .back-link {
            display: inline-flex;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            border: 0;
            border-radius: 4px;
            background: var(--berry);
            color: white;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            transition: background-color .18s ease, transform .18s ease;
        }

        .submit-button { width: 100%; cursor: pointer; }
        .submit-button:hover, .back-link:hover { background: #8e2d38; transform: translateY(-1px); }
        .submit-button:focus-visible, .back-link:focus-visible, .brand:focus-visible { outline: 3px solid var(--gold); outline-offset: 4px; }

        .greeting-card {
            padding: 42px 38px 36px;
            text-align: center;
        }

        .greeting-card::before, .greeting-card::after {
            position: absolute;
            top: 16px;
            width: 24px;
            height: 24px;
            border: 1px solid var(--gold);
            border-radius: 50%;
            content: "";
        }

        .greeting-card::before { left: 16px; }
        .greeting-card::after { right: 16px; }
        .greeting-card .eyebrow { color: var(--berry); }
        .greeting-card h1 { margin-bottom: 8px; font: 700 32px/1.35 Georgia, Tahoma, serif; }
        .greeting-card .recipient { margin-bottom: 23px; color: var(--muted); }
        .greeting-card .wish { margin: 0 auto 28px; max-width: 34ch; font-size: 20px; line-height: 1.8; white-space: pre-line; }
        .greeting-card .sender { margin-bottom: 28px; color: var(--muted); }

        .site-footer {
            margin-top: 56px;
            color: #b6c7bc;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 600px) {
            body { padding: 20px 16px; }
            .site-header { margin-bottom: 44px; }
            .header-note { max-width: 125px; text-align: right; }
            .page-intro h1 { font-size: 28px; }
            .greeting-form { padding: 25px 20px; }
            .greeting-card { padding: 38px 22px 28px; }
            .greeting-card h1 { font-size: 28px; }
            .greeting-card .wish { font-size: 18px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('card.index') }}">
            <span class="brand-mark" aria-hidden="true">NY</span>
            <span class="brand-name">ส่งความสุข</span>
        </a>
        <span class="header-note">ส่งคำอวยพรให้กันในคืนพิเศษ</span>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">ขอให้ปีใหม่นี้เต็มไปด้วยเรื่องดี ๆ</footer>
</body>
</html>