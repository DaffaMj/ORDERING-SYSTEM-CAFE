@extends('home.templates.index')

@section('page-content')
<style>
    /* Modern Bright Design System - THEME UPDATED */
    :root {
        --primary: #C19A6B;        /* Main Tan Color from Image */
        --primary-light: #D8C7B5; /* Lighter Tan for highlights */
        --primary-dark: #A98C6F;   /* Darker Tan for accents */
        --secondary: #3498db;
        --secondary-light: #5dade2;
        --light: #ffffff;
        --light-gray: #f8f9fa;
        --gray: #ecf0f1;
        --dark-gray: #bdc3c7;
        --dark: #2c3e50;
        --border-radius: 16px;
        --transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        --shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        /* Gradient updated with new theme colors */
        --text-gradient: linear-gradient(90deg, var(--primary-dark) 0%, var(--primary) 100%);
    }

    /* Base Styles */
    body {
        background-color: var(--light);
        color: var(--dark);
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
        line-height: 1.6;
        overflow-x: hidden;
    }

    ::selection {
        background: var(--primary-light);
        color: var(--dark);
    }

    /* Typography */
    h1, h2, h3, h4, h5, h6 {
        font-weight: 700;
        line-height: 1.2;
        color: var(--dark);
    }

    .text-gradient {
        background: var(--text-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    /* Hero Section - Improved Contrast & Alignment */
    .hero-parallax {
        height: 100vh;
        min-height: 800px;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column; /* Arrange content vertically */
        align-items: center;
        justify-content: center;
        background-color: var(--light);
    }

    .hero-parallax::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.3); /* Subtle dark overlay */
        z-index: 1;
    }

    .parallax-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 120%;
        background-size: cover;
        background-position: center;
        will-change: transform;
        z-index: 0;
        transform: translate3d(0, 0, 0);
        opacity: 0.8; /* Slightly increased opacity */
        filter: brightness(0.9) contrast(1.05); /* Slightly reduced brightness, increased contrast */
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 0 2rem;
        max-width: 1200px;
        margin: 0 auto;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.3); /* Added text shadow for better readability */
    }

    .hero-subtitle {
        font-size: 1.2rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 1rem; /* Reduced margin */
        color: var(--light);
        font-weight: 600;
        display: inline-block;
        position: relative;
    }

    .hero-subtitle::after {
        content: '';
        position: absolute;
        bottom: -6px; /* Reduced bottom spacing */
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 2px;
        background: var(--light);
    }

    .hero-title {
        font-size: 4rem; /* Slightly reduced font size for better fit */
        margin-bottom: 1.5rem; /* Reduced margin */
        text-transform: uppercase;
        letter-spacing: 1px; /* Reduced letter spacing */
        color: var(--light);
    }

    .hero-text {
        font-size: 1.1rem; /* Slightly reduced font size */
        max-width: 700px;
        margin: 0 auto 2rem; /* Reduced bottom margin */
        font-weight: 400;
        color: var(--light);
        opacity: 0.9; /* Increased from 0.8 for better readability */
    }

    .hero-buttons {
        display: flex;
        justify-content: center; /* Center the buttons */
        gap: 1rem; /* Space out the buttons */
    }

    /* Modern Button Styles */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 1rem 2rem; /* Slightly reduced padding */
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 1px;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        border: none;
        text-transform: uppercase;
        font-size: 0.85rem; /* Slightly reduced font size */
        z-index: 1;
    }

    /* Button with final fix and new color */
    .btn-primary {
        color: var(--light) !important; /* Changed to white and added !important for stronger specificity */
        box-shadow: 0 8px 24px rgba(193, 154, 107, 0.3);
        background: linear-gradient(to right, var(--primary) 50%, var(--text-gradient) 50%);
        background-size: 200% 100%;
        background-position: right bottom;
        background-color: var(--primary);
        transition: all 0.5s ease-out;
    }

    .btn-primary:hover {
        background-position: left bottom;
        transform: translateY(-5px);
        color: var(--light) !important; /* Changed to white and added !important */
        box-shadow: 0 12px 32px rgba(193, 154, 107, 0.4);
    }


    .btn-outline {
        background: transparent;
        color: var(--light);
        border: 2px solid var(--light);
        backdrop-filter: blur(10px);
    }

    .btn-outline:hover {
        background: var(--light);
        color: var(--dark);
        transform: translateY(-5px);
    }

    /* Section Styles */
    .section {
        padding: 6rem 0; /* Adjusted section padding */
        position: relative;
        background-color: var(--light);
    }

    .section-light {
        background-color: var(--light-gray);
    }

    .section-title {
        font-size: 2.5rem; /* Adjusted section title size */
        margin-bottom: 1rem; /* Adjusted margin */
        position: relative;
        display: inline-block;
    }

    .section-subtitle {
        font-size: 0.9rem; /* Adjusted subtitle size */
        color: var(--primary);
        letter-spacing: 3px; /* Adjusted letter spacing */
        text-transform: uppercase;
        margin-bottom: 1rem; /* Adjusted margin */
        display: block;
        font-weight: 600;
    }

    .section-text {
        font-size: 1rem; /* Adjusted text size */
        opacity: 0.8;
        max-width: 700px;
        margin-bottom: 2.5rem; /* Adjusted margin */
        font-weight: 400;
    }

    /* About Section - Modern Split Layout */
    .about-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 500px; /* Adjusted min height */
        position: relative;
        background-color: var(--light);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
    }

    .about-image {
        position: relative;
        overflow: hidden;
    }

    .about-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, transparent 100%); /* Adjusted opacity */
        z-index: 1;
    }

    .about-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1);
        transition: transform 8s cubic-bezier(0.25, 0.45, 0.45, 0.95);
    }

    .about-section:hover .about-image img {
        transform: scale(1.05); /* Reduced hover scale */
    }

    .about-content {
        padding: 3rem; /* Adjusted padding */
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: var(--light);
        position: relative;
    }

    .about-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary) 0%, transparent 100%);
        opacity: 0.03; /* Adjusted opacity */
        z-index: 0;
    }

    /* Features - Modern Card Grid */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Adjusted minmax width */
        gap: 1.5rem; /* Adjusted gap */
    }

    .feature-card {
        background: var(--light);
        border-radius: var(--border-radius);
        padding: 2rem 1.5rem; /* Adjusted padding */
        text-align: center;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: var(--shadow);
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px; /* Adjusted height */
        background: var(--text-gradient);
        opacity: 0;
        transition: var(--transition);
    }

    .feature-card:hover {
        transform: translateY(-8px); /* Adjusted hover translate */
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1); /* Adjusted shadow */
        border-color: rgba(193, 154, 107, 0.1); /* Adjusted border color */
    }

    .feature-card:hover::before {
        opacity: 1;
    }

    .feature-icon {
        font-size: 2.5rem; /* Adjusted icon size */
        margin-bottom: 1rem;
        background: var(--text-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .feature-title {
        font-size: 1.3rem; /* Adjusted title size */
        margin-bottom: 0.8rem; /* Adjusted margin */
        color: var(--dark);
    }

    .feature-text {
        opacity: 0.7;
        font-size: 0.9rem; /* Adjusted text size */
        font-weight: 400;
        color: var(--dark);
    }

    /* Menu Section - Modern Gallery */
    .menu-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); /* Adjusted minmax width */
        gap: 1.5rem; /* Adjusted gap */
    }

    .menu-item {
        position: relative;
        border-radius: var(--border-radius);
        overflow: hidden;
        height: 350px; /* Adjusted height */
        transition: var(--transition);
        box-shadow: var(--shadow);
    }

    .menu-item:hover {
        transform: translateY(-8px); /* Adjusted hover translate */
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1); /* Adjusted shadow */
    }

    .menu-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 5s cubic-bezier(0.25, 0.45, 0.45, 0.95); /* Adjusted transition duration */
    }

    .menu-item:hover .menu-image {
        transform: scale(1.05); /* Reduced hover scale */
    }

    .menu-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 1.5rem; /* Adjusted padding */
        background: linear-gradient(0deg, rgba(0,0,0,0.6) 0%, transparent 100%); /* Adjusted overlay opacity */
        color: white;
    }

    .menu-category {
        font-size: 0.7rem; /* Adjusted size */
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 1.5px; /* Adjusted spacing */
        margin-bottom: 0.4rem; /* Adjusted margin */
        font-weight: 600;
        font: bold;
    }

    .menu-name {
        font-size: 1.3rem; /* Adjusted size */
        margin-bottom: 0.8rem; /* Adjusted margin */
        color: white;
    }

    .menu-price {
        font-size: 1.1rem; /* Adjusted size */
        font-weight: 700;
        display: flex;
        align-items: center;
        color: white;
    }

    .menu-price::before {
        content: 'Rp';
        font-size: 0.8rem; /* Adjusted size */
        margin-right: 3px; /* Adjusted margin */
        opacity: 0.9;
    }

    /* Stats Section - Modern Glass Morphism */
    .stats-section {
        position: relative;
        padding: 6rem 0; /* Adjusted padding */
        background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
        overflow: hidden;
        color: var(--dark);
    }

    .stats-section::before {
        content: '';
        position: absolute;
        top: -40%; /* Adjusted top position */
        left: -40%; /* Adjusted left position */
        width: 180%; /* Adjusted width */
        height: 180%; /* Adjusted height */
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%); /* Adjusted opacity */
        animation: rotate 15s linear infinite; /* Adjusted animation speed */
    }

    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .stat-item {
        background: rgba(255, 255, 255, 0.2); /* Adjusted opacity */
        backdrop-filter: blur(8px); /* Adjusted blur */
        border-radius: var(--border-radius);
        padding: 2rem; /* Adjusted padding */
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.3); /* Adjusted border opacity */
        transition: var(--transition);
        color: var(--dark);
    }

    .stat-item:hover {
        background: rgba(255, 255, 255, 0.3); /* Adjusted hover opacity */
        transform: translateY(-4px); /* Adjusted hover translate */
    }

    .stat-icon {
        font-size: 2rem; /* Adjusted size */
        margin-bottom: 0.8rem; /* Adjusted margin */
        color: var(--dark);
    }

    .stat-number {
        font-size: 2.5rem; /* Adjusted size */
        font-weight: 700;
        margin-bottom: 0.4rem; /* Adjusted margin */
        color: var(--dark);
    }

    .stat-label {
        font-size: 0.8rem; /* Adjusted size */
        text-transform: uppercase;
        letter-spacing: 1.5px; /* Adjusted spacing */
        opacity: 0.8; /* Adjusted opacity */
    }

    /* Modern Modal */
    .modal-content {
        background: var(--light);
        border-radius: var(--border-radius);
        border: 1px solid rgba(0, 0, 0, 0.1);
        overflow: hidden;
        box-shadow: var(--shadow);
        color: var(--dark);
    }

    .modal-header {
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        padding: 1rem 1.5rem; /* Adjusted padding */
        background: var(--light-gray);
    }

    .modal-title {
        font-size: 1.3rem; /* Adjusted size */
        display: flex;
        align-items: center;
        color: var(--dark);
    }

    .modal-title i {
        margin-right: 0.6rem; /* Adjusted margin */
        color: var(--primary);
    }

    .modal-body {
        padding: 1.5rem; /* Adjusted padding */
    }

    .product-modal-image {
        width: 100%;
        height: 200px; /* Adjusted height */
        object-fit: cover;
        border-radius: var(--border-radius);
        margin-bottom: 1rem; /* Adjusted margin */
        box-shadow: var(--shadow);
    }

    .product-modal-name {
        font-size: 1.5rem; /* Adjusted size */
        margin-bottom: 0.4rem; /* Adjusted margin */
        color: var(--dark);
    }

    .product-modal-category {
        color: var(--primary);
        font-size: 0.8rem; /* Adjusted size */
        text-transform: uppercase;
        letter-spacing: 1.5px; /* Adjusted spacing */
        margin-bottom: 1rem; /* Adjusted margin */
        display: block;
        font-weight: 600;
    }

    .variant-select {
        width: 100%;
        padding: 0.8rem; /* Adjusted padding */
        background: var(--light-gray);
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: var(--border-radius);
        color: var(--dark);
        margin-bottom: 1rem; /* Adjusted margin */
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23C19A6B'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.8rem center; /* Adjusted position */
        background-size: 0.9rem; /* Adjusted size */
    }

    .price-display {
        font-size: 1.5rem; /* Adjusted size */
        font-weight: 700;
        margin-bottom: 1rem; /* Adjusted margin */
        background: var(--text-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem; /* Adjusted margin */
    }

    .quantity-btn {
        width: 40px; /* Adjusted width */
        height: 40px; /* Adjusted height */
        background: var(--light-gray);
        border: none;
        color: var(--dark);
        font-size: 1rem; /* Adjusted size */
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
    }

    .quantity-btn:first-child {
        border-radius: 10px 0 0 10px; /* Adjusted radius */
    }

    .quantity-btn:last-child {
        border-radius: 0 10px 10px 0; /* Adjusted radius */
    }

    .quantity-btn:hover {
        background: var(--primary);
        color: var(--light);
    }

    .quantity-input {
        width: 50px; /* Adjusted width */
        height: 40px; /* Adjusted height */
        text-align: center;
        background: var(--light);
        border: 1px solid var(--light-gray);
        color: var(--dark);
        font-size: 0.9rem; /* Adjusted size */
    }

    .modal-footer {
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        padding: 1rem 1.5rem; /* Adjusted padding */
        background: var(--light-gray);
    }
    
    /* Phone Modal Input Fix */
    #modalNoHp .form-control {
        background-color: var(--light);
        color: var(--dark) !important; /* Set text color to dark */
        border: 1px solid #ced4da;
    }

    #modalNoHp .form-control::placeholder {
        color: #6c757d; /* A standard placeholder color */
        opacity: 1;
    }

    /* Specific style for Save & Continue button */
    #modalNoHp .modal-footer .btn-primary {
        color: var(--light) !important;
    }

    /* Responsive Adjustments */
    @media (max-width: 1200px) {
        .hero-title {
            font-size: 3.5rem;
        }
    }

    @media (max-width: 992px) {
        .about-section {
            grid-template-columns: 1fr;
        }

        .about-image {
            height: 350px;
        }

        .hero-title {
            font-size: 3rem;
        }

        .section-title {
            font-size: 2rem;
        }
        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-text {
            font-size: 0.9rem;
        }

        .section {
            padding: 4rem 0;
        }

        .about-content {
            padding: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .hero-title {
            font-size: 2rem;
        }

        .hero-subtitle {
            font-size: 0.9rem;
            letter-spacing: 1.5px;
        }

        .btn {
            padding: 0.7rem 1.2rem;
            font-size: 0.75rem;
            width: 100%;
            max-width: 250px; /* Set a max-width for buttons on small screens */
        }
        
        .hero-buttons {
            width: 100%;
        }

        .menu-gallery {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="hero-parallax">
    <div class="parallax-bg" style="background-image: url({{ asset('depan/images/bg_1.jpg') }});"></div>
    <div class="hero-content">
        <span class="hero-subtitle">Welcome</span>
        <h1 class="hero-title">KAIKANA<br>COFFEE & KITCHEN</h1>
        <p class="hero-text">Discover the perfect harmony of flavor and craftsmanship in every cup we meticulously prepare for you.</p>
        <div class="hero-buttons">
            <a href="{{ url('home/produk') }}" class="btn btn-primary">ORDER NOW</a>
            <a href="{{ url('home/produk') }}" class="btn btn-outline">EXPLORE MENU</a>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="about-section">
            <div class="about-image">
                <img src="{{ asset('depan/images/OBJEK.jpg') }}" alt="Our Coffee Shop">
            </div>
            <div class="about-content">
                <span class="section-subtitle">Our Story</span>
                <h2 class="section-title">Crafting Coffee Excellence</h2>
                <p class="section-text">Founded with passion in the heart of the city, we've dedicated ourselves to sourcing the finest beans from sustainable farms worldwide. Our master roasters transform these beans into exceptional coffee through precise techniques perfected over years.</p>
                <p class="section-text">Every cup tells a story - from the high-altitude farms where beans are handpicked, to the careful roasting process that unlocks their full potential, to the final artful preparation by our skilled baristas.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-subtitle">Why Choose Us</span>
            <h2 class="section-title">The Perfect Brew</h2>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="feature-title">Lightning Fast</h3>
                <p class="feature-text">Our streamlined ordering process gets your coffee to you faster without compromising quality.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3 class="feature-title">Swift Delivery</h3>
                <p class="feature-text">Temperature-controlled delivery ensures your coffee arrives as fresh as when it was brewed.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-coffee"></i>
                </div>
                <h3 class="feature-title">Premium Quality</h3>
                <p class="feature-text">Direct trade relationships with growers guarantee the highest quality beans for every roast.</p>
            </div>
        </div>
    </div>
</section>

{{-- REMOVED: "Our Selection Signature Creations" section --}}
{{-- The section that contained static menu items --}}

<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-store"></i>
                </div>
                <div class="stat-number" data-count="2">0</div>
                <div class="stat-label">Boutique Locations</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-award"></i>
                </div>
                <div class="stat-number" data-count="85">0</div>
                <div class="stat-label">Industry Awards</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-smile"></i>
                </div>
                <div class="stat-number" data-count="10500">0</div>
                <div class="stat-label">Satisfied Customers</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number" data-count="25">0</div>
                <div class="stat-label">Expert Baristas</div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-subtitle">Customer Favorites</span>
            <h2 class="section-title">Best Sellers</h2>
            <p class="section-text mx-auto">The most loved selections from our regulars</p>
        </div>
        <div class="menu-gallery">
            <?php $no = 1; ?>
            @foreach ($produk as $p)
                <div class="menu-item">
                    <img src="{{ asset('foto/' . $p->fotoproduk) }}" class="menu-image" alt="{{ $p->namaproduk }}">
                    <div class="menu-overlay">
                        <span class="menu-category">{{ $p->namasubkategori }}</span>
                        <h3 class="menu-name">{{ $p->namaproduk }}</h3>
                        <div class="menu-price">{{ number_format($p->hargaproduk, 0, ',', '.') }}</div>
                        <a href="#" data-toggle="modal" data-target="#detail{{ $no }}" class="btn btn-primary mt-2">Order Now</a>
                    </div>
                </div>

                {{-- MODAL PRODUK UNTUK SETIAP ITEM --}}
                <div class="modal fade" id="detail{{ $no }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-shopping-bag"></i> Customize Your Order
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form method="post" action="{{ url('home/pesan') }}">
                                @csrf
                                <div class="modal-body">
                                    <img src="{{ asset('foto/' . $p->fotoproduk) }}" class="product-modal-image" alt="{{ $p->namaproduk }}">
                                    <span class="product-modal-category">{{ $p->namasubkategori }}</span>
                                    <h3 class="product-modal-name">{{ $p->namaproduk }}</h3>
                                    
                                    <?php $produkjenis = DB::table('produkjenis')->where('idproduk', $p->idproduk)->get(); ?>
                                    @if(count($produkjenis) > 0)
                                        <select name="idprodukjenis" class="variant-select" data-hargaid="price-{{ $no }}">
                                            @foreach($produkjenis as $jenis)
                                                <option value="{{ $jenis->idprodukjenis }}" data-harga="{{ $jenis->hargaproduk }}">
                                                    {{ $jenis->namaprodukjenis }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                    
                                    <div class="price-display">
                                        @if(count($produkjenis) > 0)
                                            Rp <span id="price-{{ $no }}">{{ number_format($produkjenis[0]->hargaproduk, 0, ',', '.') }}</span>
                                        @else
                                            Rp {{ number_format($p->hargaproduk, 0, ',', '.') }}
                                        @endif
                                    </div>
                                    
                                    <div class="quantity-control">
                                        <button type="button" class="quantity-btn minus-btn">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" class="quantity-input" name="jumlah" value="1" min="1">
                                        <button type="button" class="quantity-btn plus-btn">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    
                                    <input type="hidden" name="idproduk" value="{{ $p->idproduk }}">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary" name="beli">Add to Cart</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php $no++; ?>
            @endforeach
        </div>
    </div>
</section>

<div class="modal fade" id="modalNoHp" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-mobile-alt"></i> Enter Contact Number
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ url('home/setnohp') }}">
                @csrf
                <div class="modal-body">
                    <input type="text" name="nohp" class="form-control" placeholder="Enter Your Phone Number" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save & Continue</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modern Parallax Effect & Other Scripts
    document.addEventListener('DOMContentLoaded', function() {
        const parallaxBg = document.querySelector('.parallax-bg');
        
        // Parallax scroll effect
        window.addEventListener('scroll', function() {
            if (parallaxBg) {
                const scrollPosition = window.pageYOffset;
                parallaxBg.style.transform = 'translate3d(0, ' + scrollPosition * 0.5 + 'px, 0)';
            }
        });

        // Animate numbers on scroll
        const animateNumbers = (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = entry.target.querySelectorAll('[data-count]');
                    const speed = 200; // The lower the number, the faster the animation
                    
                    counters.forEach(counter => {
                        const updateCount = () => {
                            const target = +counter.getAttribute('data-count');
                            const count = +counter.innerText.replace(/\./g, '');
                            const increment = target / speed;

                            if (count < target) {
                                counter.innerText = Math.ceil(count + increment);
                                setTimeout(updateCount, 10);
                            } else {
                                counter.innerText = new Intl.NumberFormat('id-ID').format(target);
                            }
                        };
                        updateCount();
                    });
                    observer.unobserve(entry.target); // Stop observing after animation
                }
            });
        };
        
        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            const observer = new IntersectionObserver(animateNumbers, { threshold: 0.5 });
            observer.observe(statsSection);
        }

        // Variant selection price handler (needed for product modals in Best Sellers)
        document.querySelectorAll('.variant-select').forEach(function(select) {
            select.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const price = selectedOption.getAttribute('data-harga');
                const priceId = this.getAttribute('data-hargaid');
                
                if (priceId && document.getElementById(priceId)) {
                    document.getElementById(priceId).textContent = new Intl.NumberFormat('id-ID').format(price);
                }
            });
        });

        // Quantity control handler (needed for product modals in Best Sellers)
        document.querySelectorAll('.quantity-control').forEach(function(control) {
            const input = control.querySelector('.quantity-input');
            const minusBtn = control.querySelector('.minus-btn');
            const plusBtn = control.querySelector('.plus-btn');
            
            minusBtn.addEventListener('click', function() {
                let value = parseInt(input.value);
                if (value > 1) {
                    input.value = value - 1;
                }
            });
            
            plusBtn.addEventListener('click', function() {
                let value = parseInt(input.value);
                input.value = value + 1;
            });
        });
    });
</script>
@endsection