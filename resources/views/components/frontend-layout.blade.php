<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'The Soft Oven' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --pink-light: #fce8ee;
            --pink-mid: #f0a0bc;
            --pink: #e06090;
            --pink-dark: #c04070;
            --brown-light: #f5e6dc;
            --brown-mid: #c8906a;
            --brown: #8b4513;
            --brown-deep: #5c2d0e;
            --cream: #fdf0f4;
            --white: #fff;
            --text: #3d1c0e;
            --text-muted: #a06080;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        /* ── NAVBAR ── */
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 40px;
            background: var(--white);
            border-bottom: 1.5px solid var(--pink-light);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-logo {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--brown);
            letter-spacing: 0.01em;
            text-decoration: none;
        }

        .nav-logo span { color: var(--pink); }

        .nav-links {
            display: flex;
            gap: 28px;
        }

        .nav-links a {
            font-size: 14px;
            color: var(--text-muted);
            text-decoration: none;
            letter-spacing: 0.03em;
            transition: color .2s;
        }

        .nav-links a:hover,
        .nav-links a.active { color: var(--brown); }

        .nav-cart {
            display: flex;
            align-items: center;
            gap: 6px;
            background: var(--pink);
            color: #fff;
            border: none;
            border-radius: 20px;
            padding: 9px 18px;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s;
        }

        .nav-cart:hover { background: var(--pink-dark); }

        /* ── FOOTER ── */
        footer {
            background: var(--brown-deep);
            color: rgba(255,255,255,0.85);
            padding: 40px;
            margin-top: 60px;
        }

        .footer-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
        }

        .footer-brand .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #fff;
            margin-bottom: 8px;
        }

        .footer-brand p {
            font-size: 13px;
            color: rgba(255,210,190,0.7);
            line-height: 1.7;
        }

        .footer-col h4 {
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,210,190,0.5);
            margin-bottom: 14px;
        }

        .footer-col a {
            display: block;
            font-size: 13px;
            color: rgba(255,210,190,0.7);
            text-decoration: none;
            margin-bottom: 8px;
            transition: color .2s;
        }

        .footer-col a:hover { color: #fff; }

        .footer-bottom {
            max-width: 1100px;
            margin: 30px auto 0;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: rgba(255,210,190,0.4);
        }

        /* ── MAIN CONTENT ── */
        main {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 40px;
        }
    </style>

    {{ $styles ?? '' }}
</head>
<body>

    <nav>
        <a href="{{ route('home') }}" class="nav-logo">The Soft <span>Oven</span></a>
        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'active' : '' }}">Menu</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
        </div>
        <a href="{{ route('cart') }}" class="nav-cart">
            🛒 Cart ({{ session('cart_count', 0) }})
        </a>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <footer>
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="footer-logo">The Soft Oven</div>
                <p>Handcrafted pastries, cakes & breads<br>baked fresh every day in Kathmandu. ♡</p>
            </div>
            <div class="footer-col">
                <h4>Menu</h4>
                <a href="#">Cakes</a>
                <a href="#">Pastries</a>
                <a href="#">Cookies</a>
                <a href="#">Breads</a>
            </div>
            <div class="footer-col">
                <h4>Info</h4>
                <a href="#">About Us</a>
                <a href="#">Contact</a>
                <a href="#">Custom Orders</a>
                <a href="#">Delivery</a>
            </div>
            <div class="footer-col">
                <h4>Follow us</h4>
                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">TikTok</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} The Soft Oven. All rights reserved.</span>
            <span>Made with 🩷 in Kathmandu</span>
        </div>
    </footer>

</body>
</html>
