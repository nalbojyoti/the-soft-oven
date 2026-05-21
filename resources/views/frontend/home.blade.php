<x-layout title="The Soft Oven — Freshly Baked in Kathmandu">

    <x-slot:styles>
    <style>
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

        /* ── HERO ── */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 420px;
            border-radius: 20px;
            overflow: hidden;
            margin: 40px 0;
        }

        .hero-text {
            background: var(--pink-light);
            padding: 60px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-eyebrow {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.14em;
            color: var(--pink-dark);
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            line-height: 1.2;
            color: var(--brown-deep);
            margin-bottom: 18px;
        }

        .hero-title em { color: var(--pink); font-style: italic; }

        .hero-sub {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 28px;
            max-width: 320px;
        }

        .hero-btn {
            display: inline-block;
            background: var(--brown);
            color: #fff;
            padding: 13px 28px;
            border-radius: 28px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            width: fit-content;
            transition: background .2s;
        }

        .hero-btn:hover { background: var(--brown-deep); }

        .hero-img {
            background: linear-gradient(160deg, #f9ccd8 0%, #f0a8bc 40%, #e89070 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            font-size: 120px;
        }

        .hero-illustration { animation: float 3s ease-in-out infinite; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero-badge {
            position: absolute;
            bottom: 28px;
            right: 24px;
            background: var(--white);
            border-radius: 14px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--brown);
            box-shadow: 0 4px 20px rgba(120,40,20,0.12);
        }

        /* ── CATEGORIES ── */
        .categories {
            display: flex;
            gap: 10px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .cat-pill {
            padding: 9px 20px;
            border-radius: 22px;
            font-size: 13px;
            cursor: pointer;
            border: 1.5px solid transparent;
            text-decoration: none;
            transition: all .2s;
            background: var(--white);
            color: var(--text-muted);
            border-color: var(--pink-light);
        }

        .cat-pill:hover, .cat-pill.active {
            background: var(--pink);
            color: #fff;
            border-color: var(--pink);
        }

        /* ── SECTION HEADER ── */
        .section-header {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: var(--brown-deep);
        }

        .section-link {
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
        }

        .section-link:hover { color: var(--pink); }

        /* ── PRODUCT GRID ── */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 60px;
        }

        .product-card {
            background: var(--white);
            border-radius: 18px;
            overflow: hidden;
            border: 1.5px solid var(--pink-light);
            transition: transform .2s, box-shadow .2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(200,80,100,0.12);
        }

        .product-img {
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 54px;
            position: relative;
        }

        .bg1 { background: linear-gradient(135deg, #fce8ee, #f9c8d8); }
        .bg2 { background: linear-gradient(135deg, #fdebd5, #f5c9a0); }
        .bg3 { background: linear-gradient(135deg, #fce8ee, #f5c0cc); }

        .badge-tag {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--pink);
            color: #fff;
            font-size: 9px;
            font-weight: 500;
            padding: 3px 9px;
            border-radius: 10px;
            letter-spacing: 0.05em;
        }

        .product-info { padding: 14px; }

        .product-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 3px;
        }

        .product-desc {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .product-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .product-price {
            font-size: 15px;
            font-weight: 500;
            color: var(--brown);
        }

        .add-btn {
            width: 30px;
            height: 30px;
            background: var(--pink-light);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 20px;
            color: var(--pink);
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            transition: background .2s;
        }

        .add-btn:hover { background: var(--pink-mid); color: #fff; }

        /* ── PROMO BANNER ── */
        .banner {
            background: linear-gradient(120deg, var(--brown-light), #f0c8a8);
            border-radius: 20px;
            padding: 40px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1.5px solid #e8b090;
            margin-bottom: 60px;
        }

        .banner-text .eyebrow {
            font-size: 11px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--brown);
            margin-bottom: 8px;
        }

        .banner-text h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: var(--brown-deep);
            margin-bottom: 10px;
        }

        .banner-text p {
            font-size: 14px;
            color: #a06040;
            margin-bottom: 20px;
        }

        .banner-btn {
            background: var(--brown);
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 24px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background .2s;
        }

        .banner-btn:hover { background: var(--brown-deep); }
        .banner-emoji { font-size: 90px; }

        /* ── TESTIMONIALS ── */
        .testi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 60px;
        }

        .testi-card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            border: 1.5px solid var(--pink-light);
        }

        .stars { color: var(--pink); font-size: 14px; margin-bottom: 10px; }

        .testi-text {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 14px;
            font-style: italic;
        }

        .testi-author { display: flex; align-items: center; gap: 10px; }

        .author-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--pink-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 500;
            color: var(--pink-dark);
        }

        .author-name { font-size: 13px; font-weight: 500; color: var(--text); }
    </style>
    </x-slot:styles>

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-text">
            <div class="hero-eyebrow">Baked fresh daily</div>
            <h1 class="hero-title">
                Made with love,<br><em>served with joy</em>
            </h1>
            <p class="hero-sub">
                Handcrafted pastries, cakes & breads straight
                from our little oven to you in Kathmandu.
            </p>
            <a href="{{ route('menu') }}" class="hero-btn">Shop now</a>
        </div>
        <div class="hero-img">
            <div class="hero-illustration">🎂</div>
            <div class="hero-badge">⭐ 4.9 · 200+ happy customers</div>
        </div>
    </section>

    {{-- CATEGORIES --}}
    <div class="categories">
        <a href="{{ route('menu') }}" class="cat-pill active">All</a>
        <a href="{{ route('menu', ['category' => 'cakes']) }}" class="cat-pill">Cakes 🎂</a>
        <a href="{{ route('menu', ['category' => 'pastries']) }}" class="cat-pill">Pastries 🥐</a>
        <a href="{{ route('menu', ['category' => 'cookies']) }}" class="cat-pill">Cookies 🍪</a>
        <a href="{{ route('menu', ['category' => 'breads']) }}" class="cat-pill">Breads 🍞</a>
        <a href="{{ route('menu', ['category' => 'seasonal']) }}" class="cat-pill">Seasonal 🌸</a>
    </div>

    {{-- BESTSELLERS --}}
    <div class="section-header">
        <h2 class="section-title">Our bestsellers</h2>
        <a href="{{ route('menu') }}" class="section-link">View all →</a>
    </div>

    <div class="product-grid">
        @forelse($products as $product)
            <a href="{{ route('product', $product->slug) }}" class="product-card">
                <div class="product-img {{ $loop->even ? 'bg2' : ($loop->index % 3 == 0 ? 'bg1' : 'bg3') }}">
                    {{ $product->emoji ?? '🍰' }}
                    @if($product->is_new)
                        <span class="badge-tag">NEW</span>
                    @elseif($product->is_hot)
                        <span class="badge-tag">HOT</span>
                    @endif
                </div>
                <div class="product-info">
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-desc">{{ $product->short_description }}</div>
                    <div class="product-footer">
                        <span class="product-price">Rs {{ number_format($product->price) }}</span>
                        <button class="add-btn" onclick="addToCart(event, {{ $product->id }})">+</button>
                    </div>
                </div>
            </a>
        @empty
            {{-- Fallback placeholder cards --}}
            @foreach([
                ['🍰','Strawberry Cake','Layers of fresh cream','850','bg1','NEW'],
                ['🥐','Butter Croissant','Flaky, golden, perfect','180','bg2',''],
                ['🍪','Choco Chip Cookie','Crispy edge, gooey center','120','bg3',''],
                ['🧁','Rose Cupcake','Rosewater buttercream','220','bg1',''],
            ] as [$emoji,$name,$desc,$price,$bg,$badge])
            <div class="product-card">
                <div class="product-img {{ $bg }}">
                    {{ $emoji }}
                    @if($badge)<span class="badge-tag">{{ $badge }}</span>@endif
                </div>
                <div class="product-info">
                    <div class="product-name">{{ $name }}</div>
                    <div class="product-desc">{{ $desc }}</div>
                    <div class="product-footer">
                        <span class="product-price">Rs {{ $price }}</span>
                        <button class="add-btn">+</button>
                    </div>
                </div>
            </div>
            @endforeach
        @endforelse
    </div>

    {{-- PROMO BANNER --}}
    <div class="banner">
        <div class="banner-text">
            <div class="eyebrow">Special offer</div>
            <h2>Order a custom cake<br>for your special day</h2>
            <p>Free delivery on orders above Rs 1500</p>
            <a href="{{ route('contact') }}" class="banner-btn">Book now</a>
        </div>
        <div class="banner-emoji">🎀</div>
    </div>

    {{-- TESTIMONIALS --}}
    <div class="section-header">
        <h2 class="section-title">What people say</h2>
    </div>
    <div class="testi-grid">
        <div class="testi-card">
            <div class="stars">★★★★★</div>
            <p class="testi-text">"The strawberry cake was absolutely dreamy — everyone asked where I got it!"</p>
            <div class="testi-author">
                <div class="author-avatar">P</div>
                <div class="author-name">Priya S.</div>
            </div>
        </div>
        <div class="testi-card">
            <div class="stars">★★★★★</div>
            <p class="testi-text">"Croissants are better than anything I've had in Thamel. So buttery!"</p>
            <div class="testi-author">
                <div class="author-avatar">A</div>
                <div class="author-name">Aakash T.</div>
            </div>
        </div>
        <div class="testi-card">
            <div class="stars">★★★★★</div>
            <p class="testi-text">"Ordered a custom cake and they nailed every detail. Will definitely order again!"</p>
            <div class="testi-author">
                <div class="author-avatar">S</div>
                <div class="author-name">Sita M.</div>
            </div>
        </div>
    </div>

    <script>
        function addToCart(event, productId) {
            event.preventDefault();
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify({ product_id: productId, quantity: 1 })
            }).then(() => {
                const btn = event.target;
                btn.textContent = '✓';
                btn.style.background = '#e06090';
                btn.style.color = '#fff';
                setTimeout(() => {
                    btn.textContent = '+';
                    btn.style.background = '';
                    btn.style.color = '';
                }, 1200);
            });
        }
    </script>

</x-layout>
