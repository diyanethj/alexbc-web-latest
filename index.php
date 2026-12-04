<?php
// index.php - Alex Business Consultancy
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="google-site-verification" content="f6euxZ_q2nThIxmcxh-7lEu8qUBGrvkOzORe9Qnz018" />
    <meta name="title" content="Alex business consultancy">
    <meta name="description" content="Alex Business Consultancy provides business finance consulting, strategy, operations, digital transformation, corporate finance, sustainability, and educational consultancy solutions.">
    <meta name="keywords" content="Alex business consultancy,business consultancy services,ABC,ABC finance,ABC business,ABC business consultancy,ABC consultancy,ABC educational consultancy,operational Consultancy,Alex operational Consultancy,Alex,business consultancy,consultancy,alexbc,business finance solutions,educational solutions,sri lanka business consultancy,business solutions,Management consulting,Strategic planning,Business strategy,Organizational development,Market analysis,Financial advisory,Process optimization,Change management,Performance improvement,Risk management,Growth strategy,Business transformation,Leadership development,Operational efficiency">
    <meta name="robots" content="index, follow">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="English">
    <meta name="revisit-after" content="1 days">
    <meta name="author" content="alex">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">
    <meta http-equiv="pragma" content="no-cache">
    <title>Alex Business Consultancy (Pvt) Ltd</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="shortcut icon" href="images/Logo/Alexbc Logo.png">
    <style>
        /* ----- RESET & BASE ----- */
        * { margin:0; padding:0; box-sizing:border-box; }
        body#page-top {
            font-family: 'Poppins', sans-serif;
            background: #f5f9fe;
            color: #1e293b;
            line-height: 1.6;
            overflow-x: hidden;
        }
        a { transition: .3s ease; text-decoration: none; }
        img { max-width: 100%; display: block; }

        :root {
            --abc-primary: #0DB3A4;
            --abc-secondary: #04418C;
            --abc-deep: #071C33;
            --abc-accent: #4fd1c5;
            --abc-gold: #f7b733;
            /* Sri Lankan accents: flag maroon & saffron, temple gold, tea green */
            --lk-maroon: #8D153A;
            --lk-saffron: #EB7400;
            --lk-gold: #E8A317;
            --lk-tea: #00534E;
            --lk-sand: #FBF6EC;
            --lk-stripe: linear-gradient(90deg, var(--lk-saffron) 0 18%, var(--lk-tea) 18% 34%, var(--lk-gold) 34% 50%, var(--lk-maroon) 50% 100%);
            --abc-white: #ffffff;
            --abc-muted: #64748b;
            --abc-soft: #f6f9fc;
            --abc-border: rgba(15,23,42,.10);
            --abc-shadow: 0 24px 70px rgba(2, 10, 34, .14);
            --abc-radius: 24px;
        }

        /* ----- PRELOADER ----- */
        .preloader {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 25% 20%, rgba(79,209,197,.35), transparent 30%), linear-gradient(135deg, var(--abc-secondary), var(--abc-primary));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            z-index: 99999;
            transition: opacity .55s ease, visibility .55s ease;
        }
        .preloader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
        .loader-logo {
            width: 106px;
            height: 106px;
            background: #fff url('images/Logo/Alexbc Logo.png') no-repeat center/78%;
            border-radius: 28px;
            box-shadow: 0 20px 55px rgba(0,0,0,.25);
            animation: logoFloat 1.7s ease-in-out infinite;
        }
        .loader-text { margin-top: 18px; color: #fff; font-weight: 600; letter-spacing: .04em; }
        @keyframes logoFloat { 0%,100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-8px) scale(1.04); } }

        /* ----- SCROLL PROGRESS BAR ----- */
        #scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, var(--abc-primary), var(--abc-secondary));
            z-index: 99998;
            transition: width 0.08s ease-out;
            box-shadow: 0 0 16px rgba(13,179,164,0.4);
            border-radius: 0 2px 2px 0;
        }

        /* ----- TICKER ----- */
        .abc-ticker {
            width: 100%;
            height: 44px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(90deg, var(--abc-secondary), var(--abc-primary), var(--abc-secondary));
            box-shadow: 0 8px 28px rgba(4,65,140,.18);
            display: flex;
            align-items: center;
        }
        .abc-ticker-track {
            display: flex;
            width: max-content;
            animation: tickerMove 30s linear infinite;
        }
        .abc-ticker-item {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            padding: 0 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .abc-ticker-item i { color: #ffe08a; }
        .lk-stripe { height: 4px; width: 100%; background: var(--lk-stripe); }
        @keyframes tickerMove { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ----- TOP BAR ----- */
        .top-bar {
            width: 100%;
            background: var(--abc-deep);
            color: rgba(255,255,255,0.75);
            font-size: 13px;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .top-bar .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 28px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 6px 16px;
        }
        .top-bar .contact-info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 20px;
        }
        .top-bar .contact-info a {
            color: rgba(255,255,255,0.7);
            font-size: 12px;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .top-bar .contact-info a:hover { color: #fff; }
        .top-bar .social-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .top-bar .social-links a {
            color: rgba(255,255,255,0.6);
            font-size: 15px;
            transition: 0.2s;
        }
        .top-bar .social-links a:hover { color: var(--abc-primary); }
        .top-bar .divider {
            color: rgba(255,255,255,0.15);
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .top-bar .container {
                flex-direction: column;
                align-items: center;
                padding: 4px 16px;
                gap: 2px;
            }
            .top-bar .contact-info {
                justify-content: center;
                gap: 6px 14px;
                flex-wrap: wrap;
                width: 100%;
            }
            .top-bar .contact-info .address-text {
                width: 100%;
                text-align: center;
                margin-top: 2px;
                font-size: 11px;
            }
            .top-bar .social-links {
                margin-top: 2px;
            }
            .top-bar .divider {
                display: none;
            }
            .top-bar .contact-info a {
                font-size: 11px;
            }
        }
        @media (max-width: 480px) {
            .top-bar .contact-info {
                gap: 4px 10px;
            }
            .top-bar .contact-info a {
                font-size: 10px;
            }
            .top-bar .contact-info .address-text {
                font-size: 10px;
            }
        }

        /* ----- HEADER ----- */
        .navbar-compact {
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            padding: 10px 0;
            border-bottom: 1px solid rgba(13,179,164,0.10);
            position: sticky;
            top: 0;
            z-index: 999;
            width: 100%;
        }
        .navbar-compact .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .navbar-compact .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -0.02em;
            color: var(--abc-deep);
        }
        .navbar-compact .brand img {
            height: 42px;
            width: auto;
            border-radius: 8px;
        }
        .navbar-compact .brand span { color: var(--abc-primary); }

        .navbar-compact .nav-links {
            display: flex;
            gap: 2px;
            align-items: center;
            flex-wrap: wrap;
            list-style: none;
        }
        .navbar-compact .nav-links > li {
            position: relative;
            list-style: none;
        }
        .navbar-compact .nav-links > li > a {
            padding: 0.4rem 0.9rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: #1f2a44;
            border-radius: 40px;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
        }
        .navbar-compact .nav-links > li > a:hover {
            background: rgba(13,179,164,0.08);
            color: var(--abc-secondary);
        }
        .navbar-compact .nav-links > li > a i.fa-angle-down {
            font-size: 11px;
            opacity: 0.6;
            transition: 0.3s;
        }
        .navbar-compact .nav-links > li:hover > a i.fa-angle-down {
            transform: rotate(180deg);
        }

        .navbar-compact .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 260px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
            border: 1px solid rgba(0,0,0,0.04);
            padding: 10px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: all 0.25s ease;
            z-index: 1000;
            list-style: none;
        }
        .navbar-compact .nav-links > li:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .navbar-compact .dropdown-menu li a {
            display: block;
            padding: 8px 20px;
            font-size: 0.82rem;
            font-weight: 500;
            color: #2d3a5e;
            transition: 0.2s;
            border-left: 3px solid transparent;
        }
        .navbar-compact .dropdown-menu li a:hover {
            background: rgba(13,179,164,0.05);
            color: var(--abc-primary);
            border-left-color: var(--abc-primary);
        }

        .navbar-compact .btn-outline {
            border: 1.5px solid var(--abc-primary);
            color: var(--abc-primary);
            padding: 0.35rem 1.4rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: 0.2s;
            background: transparent;
            margin-left: 4px;
        }
        .navbar-compact .btn-outline:hover {
            background: var(--abc-primary);
            color: #fff;
        }
        .hamburger { display: none; font-size: 1.5rem; cursor: pointer; color: var(--abc-deep); }

        /* ----- MOBILE NAV - FIXED DROPDOWN ----- */
        @media (max-width: 992px) {
            .navbar-compact .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                padding: 12px 0;
                gap: 2px;
                background: #fff;
                border-radius: 16px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.06);
                margin-top: 8px;
            }
            .navbar-compact .nav-links.open { display: flex; }
            .hamburger { display: block; }
            .navbar-compact .container { flex-wrap: wrap; }

            .navbar-compact .dropdown-menu {
                position: static;
                box-shadow: none;
                border: none;
                padding-left: 16px;
                opacity: 1;
                visibility: visible;
                transform: none;
                display: none;
                background: transparent;
                width: 100%;
            }
            .navbar-compact .nav-links > li:hover .dropdown-menu { display: none; }
            .navbar-compact .nav-links > li.active-dropdown .dropdown-menu { display: block; }
            .navbar-compact .nav-links > li > a {
                padding: 0.5rem 0.8rem;
                width: 100%;
                justify-content: space-between;
            }
            .navbar-compact .dropdown-menu li a {
                padding: 6px 16px 6px 30px;
                border-left: 3px solid transparent;
            }
            .navbar-compact .dropdown-menu li a:hover {
                border-left-color: var(--abc-primary);
            }
            .navbar-compact .btn-outline {
                margin-left: 0;
                width: 100%;
                text-align: center;
                margin-top: 4px;
            }
            .navbar-compact .nav-links > li > a.dropdown-toggle {
                pointer-events: auto;
            }
        }

        /* ----- HERO with SLIDING BANNER (Sri Lankan themed images) ----- */
        #home {
            width: 100%;
            position: relative;
            min-height: 680px;
            overflow: hidden;
        }
        .hero-slider {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        .hero-slider .slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transform: scale(1.05);
            filter: saturate(1.08) contrast(1.05);
            transition: opacity 1.2s ease-in-out, transform 8s ease-in-out;
            will-change: transform, opacity;
        }
        .hero-slider .slide.active {
            opacity: 1;
            transform: scale(1);
        }
        .hero-slider .slide::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(110deg, rgba(7,28,51,.92) 0%, rgba(4,65,140,.74) 46%, rgba(13,179,164,.22) 100%);
        }
        /* One slide per service: consulting, Ceylon tea products, tea cafe, greenhouse cultivation, University of Peradeniya, system development (Unsplash / Pexels, free licences).
           For production, download these into images/sri-lanka/ and point the URLs at the local copies. */
        .hero-slider .slide { background-color: var(--abc-deep); }
        .hero-slider .slide-1 { background-image: url('https://images.pexels.com/photos/36765718/pexels-photo-36765718.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080'); }
        .hero-slider .slide-2 { background-image: url('https://images.pexels.com/photos/6120446/pexels-photo-6120446.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080'); }
        .hero-slider .slide-3 { background-image: url('https://images.unsplash.com/photo-1646271676294-5efc52c40329?auto=format&fit=crop&w=1920&h=1080&q=80'); }
        .hero-slider .slide-4 { background-image: url('https://images.pexels.com/photos/12222961/pexels-photo-12222961.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080'); }
        .hero-slider .slide-5 { background-image: url('https://images.pexels.com/photos/31048027/pexels-photo-31048027.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080'); }
        .hero-slider .slide-6 { background-image: url('https://images.pexels.com/photos/16129728/pexels-photo-16129728.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080'); }
        .slide-caption {
            position: absolute;
            right: 28px;
            bottom: 96px;
            z-index: 5;
            color: rgba(255,255,255,.82);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .06em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .slide-caption i { color: var(--abc-accent); }
        @media (max-width: 768px) { .slide-caption { display: none; } }

        .abc-hero {
            position: relative;
            z-index: 2;
            width: 100%;
            min-height: 680px;
            display: flex;
            align-items: center;
        }
        .abc-hero-inner {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 70px 28px 100px;
        }
        .abc-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            border: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.10);
            backdrop-filter: blur(12px);
            border-radius: 999px;
            color: #e9fffb;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            animation: fadeUp .8s ease both;
        }
        .abc-hero-title {
            color: #fff;
            font-size: clamp(36px, 5.5vw, 74px);
            line-height: 1.02;
            font-weight: 800;
            letter-spacing: -.05em;
            margin: 0 0 18px;
            max-width: 860px;
            animation: fadeUp .8s ease .12s both;
        }
        .abc-hero-title span {
            background: linear-gradient(90deg, #66fff0, #ffffff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .abc-hero-text {
            color: rgba(255,255,255,.86);
            font-size: 17px;
            line-height: 1.8;
            max-width: 720px;
            margin: 0 0 28px;
            animation: fadeUp .8s ease .22s both;
        }
        .abc-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: center;
            margin-bottom: 30px;
            animation: fadeUp .8s ease .32s both;
        }
        .abc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 999px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid transparent;
            box-shadow: 0 16px 38px rgba(0,0,0,.18);
        }
        .abc-btn-primary {
            background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary));
            color: #fff;
        }
        .abc-btn-primary:hover { color: #fff; transform: translateY(-3px); box-shadow: 0 22px 46px rgba(13,179,164,.30); }
        .abc-btn-outline {
            background: rgba(255,255,255,.10);
            border-color: rgba(255,255,255,.24);
            color: #fff;
            backdrop-filter: blur(12px);
        }
        .abc-btn-outline:hover { background: #fff; color: var(--abc-secondary); transform: translateY(-3px); }
        .abc-hero-badge {
            position: absolute;
            right: 7%;
            top: 17%;
            z-index: 2;
            width: 210px;
            min-height: 210px;
            border-radius: 40px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.20);
            backdrop-filter: blur(16px);
            box-shadow: var(--abc-shadow);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 24px;
        }
        .abc-hero-badge i { font-size: 34px; color: var(--abc-accent); margin-bottom: 10px; }
        .abc-hero-badge strong { font-size: 38px; line-height: 1; font-weight: 800; }
        .abc-hero-badge span { font-size: 13px; opacity: .88; line-height: 1.5; }
                @keyframes fadeUp { from { opacity:0; transform:translateY(26px); } to { opacity:1; transform:translateY(0); } }

        .slider-dots {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            display: flex;
            gap: 12px;
        }
        .slider-dots .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.35);
            cursor: pointer;
            transition: all 0.4s ease;
            border: 2px solid rgba(255,255,255,0.1);
        }
        .slider-dots .dot.active {
            width: 32px;
            border-radius: 99px;
            background: #fff;
            border-color: #fff;
        }
        .slider-dots .dot:hover { background: rgba(255,255,255,0.7); }

        @media (max-width: 992px) {
            .abc-hero-badge { position: relative; right: auto; top: auto; margin-top: 28px; width: 100%; max-width: 280px; min-height: 160px; }
            .abc-hero-inner .row { flex-direction: column; }
        }
        @media (max-width: 768px) {
            #home { min-height: auto; }
            .abc-hero { min-height: auto; }
            .abc-hero-inner { padding: 50px 20px 80px; }
            .abc-hero-title { font-size: 36px; }
            .abc-hero-text { font-size: 15px; }
            .abc-btn { padding: 10px 18px; font-size: 13px; }
            .slider-dots { bottom: 15px; gap: 8px; }
            .slider-dots .dot { width: 10px; height: 10px; }
        }

        /* ----- STATS ----- */
        .abc-stats-wrap {
            width: 100%;
            max-width: 1400px;
            margin: -70px auto 60px;
            padding: 0 28px;
            position: relative;
            z-index: 4;
        }
        .abc-stats-card {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 32px;
            box-shadow: var(--abc-shadow);
            padding: 24px 20px;
        }
        .abc-stats-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 14px;
        }
        .abc-stat {
            position: relative;
            overflow: hidden;
            min-height: 154px;
            border-radius: 24px;
            background: linear-gradient(180deg, #fff, #f8fbff);
            border: 1px solid var(--abc-border);
            padding: 22px 14px;
            text-align: center;
            transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
        }
        .abc-stat:hover { transform: translateY(-8px); box-shadow: 0 22px 45px rgba(4,65,140,.12); border-color: rgba(13,179,164,.32); }
        .abc-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary));
            box-shadow: 0 12px 24px rgba(13,179,164,.25);
        }
        .abc-stat-number {
            font-family: 'Roboto Condensed', sans-serif;
            font-size: 30px;
            line-height: 1;
            font-weight: 800;
            color: var(--abc-deep);
            margin-bottom: 6px;
            word-break: break-word;
        }
        .abc-stat-label { font-size: 12px; font-weight: 700; color: var(--abc-muted); line-height: 1.35; margin: 0; }
        
        @media (max-width: 992px) { .abc-stats-grid { grid-template-columns: repeat(3,1fr); } }
        @media (max-width: 768px) {
            .abc-stats-wrap { margin-top: -50px; margin-bottom: 40px; padding: 0 16px; }
            .abc-stats-grid { grid-template-columns: repeat(2,1fr); gap: 10px; }
            .abc-stat { min-height: 130px; padding: 16px 10px; }
            .abc-stat-number { font-size: 24px; }
        }

        /* ----- SECTIONS ----- */
        .abc-section {
            width: 100%;
            padding: 80px 28px;
        }
        .abc-section .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        .abc-section-soft { background: linear-gradient(180deg, #f8fbff 0%, #fff 100%); }
        .abc-section-title { text-align: center; margin-bottom: 44px; }
        .abc-section-title .abc-small {
            display: inline-block;
            color: var(--abc-primary);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .14em;
            margin-bottom: 8px;
        }
        .abc-section-title h1, .abc-section-title h2 {
            font-size: clamp(30px, 4vw, 48px);
            font-weight: 800;
            letter-spacing: -.03em;
            color: var(--abc-deep);
            margin: 0;
        }
        .abc-title-line {
            position: relative;
            width: 120px;
            height: 4px;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--abc-primary), var(--abc-secondary));
            margin: 16px auto 0;
        }

        /* STORY */
        #story { padding: 80px 28px; background: #fff; }
        .abc-story-image { background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary)); }
        .abc-lk-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(13,179,164,.08);
            border: 1px solid rgba(13,179,164,.30);
            color: var(--abc-secondary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        #story .container { max-width: 1400px; margin: 0 auto; }
        .abc-story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 52px;
            align-items: center;
        }
        .abc-story-image {
            position: relative;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--abc-shadow);
        }
        .abc-story-image img {
            width: 100%;
            height: 480px;
            object-fit: cover;
            display: block;
            filter: saturate(1.08) contrast(1.05) brightness(.96);
            transition: transform .8s ease;
        }
        .abc-story-image:hover img { transform: scale(1.06); }
        .abc-story-image:after {
            content: 'Strategic Growth';
            z-index: 3;
            position: absolute;
            left: 22px;
            bottom: 22px;
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 12px 18px;
            color: var(--abc-deep);
            font-weight: 800;
            box-shadow: 0 16px 40px rgba(0,0,0,.12);
            font-size: 14px;
        }
        .abc-story-content h3 {
            font-size: 36px;
            line-height: 1.14;
            font-weight: 800;
            color: var(--abc-deep);
            letter-spacing: -.03em;
            margin-bottom: 18px;
        }
        .abc-story-content p { font-size: 16px; line-height: 1.85; color: #475569; margin-bottom: 18px; }
        .abc-signature { font-weight: 800; color: var(--abc-secondary); font-style: italic; }
        .abc-feature-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 20px 0 0;
            padding: 0;
            list-style: none;
        }
        .abc-feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            background: #f8fbff;
            border: 1px solid var(--abc-border);
            border-radius: 16px;
            padding: 10px 14px;
        }
        .abc-feature-list i { color: var(--abc-primary); }
        @media (max-width: 992px) { .abc-story-grid { grid-template-columns: 1fr; gap: 34px; } }
        @media (max-width: 768px) {
            #story { padding: 60px 16px; }
            .abc-story-image img { height: 320px; }
            .abc-story-content h3 { font-size: 28px; }
            .abc-feature-list { grid-template-columns: 1fr; }
        }

        /* SERVICES */
        #comp-offer { padding: 80px 28px; background: linear-gradient(180deg, #f5f9fe 0%, #eef7f4 100%); }
        #comp-offer .container { max-width: 1400px; margin: 0 auto; }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
        }
        .service-card, .contact-card {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            background: #fff;
            border: 1px solid rgba(15,23,42,.08);
            box-shadow: 0 18px 50px rgba(4,65,140,.08);
            transition: transform .38s ease, box-shadow .38s ease, border-color .38s ease;
            opacity: 0;
            transform: translateY(28px);
        }
        .service-card.is-visible, .contact-card.is-visible { opacity: 1; transform: translateY(0); }
        .service-card:hover, .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 70px rgba(4,65,140,.16);
            border-color: rgba(13,179,164,.30);
        }
        .service-image-wrap {
            height: 220px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary));
        }
        .service-tag {
            position: absolute;
            left: 16px;
            top: 16px;
            z-index: 3;
            background: rgba(7,28,51,.62);
            backdrop-filter: blur(8px);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            border-radius: 999px;
            padding: 5px 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .service-tag i { color: var(--abc-accent); }
        .service-image-wrap:after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(7,28,51,.40), transparent 60%);
        }
        .service-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: saturate(1.08) contrast(1.05) brightness(.96);
            transition: transform .75s ease;
        }
        .service-card:hover .service-image { transform: scale(1.08); }
        .service-content {
            padding: 24px 22px 26px;
            text-align: left;
            position: relative;
            z-index: 2;
        }
        .service-icon {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            margin-top: -54px;
            margin-bottom: 16px;
            background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary));
            display: flex !important;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 24px;
            box-shadow: 0 18px 35px rgba(13,179,164,.25);
            position: relative;
            z-index: 4;
        }
        .service-title { font-size: 22px; font-weight: 800; color: var(--abc-deep); margin: 0 0 10px; letter-spacing: -.02em; }
        .service-description { font-size: 14px; line-height: 1.7; color: #64748b; margin: 0 0 18px; }
        .service-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 18px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--abc-secondary), var(--abc-primary));
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 14px 28px rgba(4,65,140,.18);
            transition: .3s;
        }
        .service-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 18px 35px rgba(13,179,164,.25); }
        .contact-card {
            background: linear-gradient(145deg, var(--abc-secondary), var(--abc-primary));
            color: #fff;
            padding: 0;
        }
        .contact-card:before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            right: -100px;
            top: -90px;
            background: rgba(255,255,255,.16);
        }
        .contact-card .service-content { padding: 32px 28px; min-height: 100%; display: flex; flex-direction: column; justify-content: center; }
        .contact-card .service-icon { margin: 0 0 16px; background: #fff; color: var(--abc-secondary); }
        .contact-card .service-title { color: #fff; }
        .contact-card .service-description { color: rgba(255,255,255,.90); }
        .contact-card .service-btn { background: #fff; color: var(--abc-secondary); align-self: flex-start; }
        .contact-card .service-btn:hover { color: var(--abc-secondary); }
        .contact-card { grid-column: 1 / -1; background: linear-gradient(120deg, var(--abc-secondary), var(--abc-primary)); }
        .contact-card .service-content { flex-direction: row; flex-wrap: wrap; align-items: center; gap: 18px 32px; }
        .contact-card .service-content > div { flex: 1 1 320px; min-width: 0; }
        .contact-card .service-description { margin: 0; }
        .contact-card .service-icon { margin: 0; }
        .contact-card .service-btn { align-self: center; }
        @media (max-width: 992px) { .services-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) {
            #comp-offer { padding: 60px 16px; }
            .services-grid { grid-template-columns: 1fr; }
            .service-image-wrap { height: 190px; }
        }

        /* ----- COOKIE ----- */
        #cookie-consent {
            display: none;
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(7,28,51,.94);
            backdrop-filter: blur(16px);
            color: #fff;
            padding: 18px 22px;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.26);
            z-index: 10000;
            max-width: 560px;
            width: calc(100% - 32px);
            text-align: left;
            border: 1px solid rgba(255,255,255,.12);
        }
        #cookie-consent p { font-size: 14px; line-height: 1.6; margin: 0 0 14px; color: #fff; }
        #cookie-consent a { color: #9ff8ef; text-decoration: underline; }
        .cookie-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .cookie-actions button {
            border: 0;
            border-radius: 999px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
        }
        #accept-cookies { background: #fff; color: var(--abc-secondary); }
        #decline-cookies { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.45); }

        /* ----- FOOTER ----- */
        .abc-footer {
            width: 100%;
            border-top: 5px solid transparent;
            border-image: var(--lk-stripe) 1;
            background: var(--abc-deep);
            color: rgba(255,255,255,0.7);
            padding: 2.5rem 28px 1.5rem;
            font-size: 0.9rem;
        }
        .abc-footer .container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 30px;
        }
        .abc-footer .footer-brand {
            font-weight: 800;
            font-size: 1.2rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .abc-footer .footer-brand img {
            height: 36px;
            width: auto;
            border-radius: 6px;
        }
        .abc-footer .footer-brand span { color: var(--abc-primary); }
        .abc-footer h5 {
            color: #fff;
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 12px;
        }
        .abc-footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .abc-footer ul li { margin-bottom: 6px; }
        .abc-footer ul li a {
            color: rgba(255,255,255,0.6);
            transition: 0.2s;
            font-size: 0.85rem;
        }
        .abc-footer ul li a:hover { color: #fff; }
        .abc-footer .footer-contact p {
            margin: 4px 0;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .abc-footer .footer-contact i { width: 18px; color: var(--abc-primary); }
        .abc-footer .footer-bottom {
            grid-column: 1 / -1;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 20px;
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.8rem;
        }
        .abc-footer .footer-social a {
            color: rgba(255,255,255,0.5);
            font-size: 1.1rem;
            margin-left: 14px;
            transition: 0.2s;
        }
        .abc-footer .footer-social a:hover { color: var(--abc-primary); }
        .abc-footer .footer-credit { width: 100%; font-size: 0.72rem; color: rgba(255,255,255,0.4); }
        .abc-footer .footer-credit a { color: rgba(255,255,255,0.55); text-decoration: underline; }
        @media (max-width: 992px) {
            .abc-footer .container { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .abc-footer .container { grid-template-columns: 1fr; gap: 20px; }
            .abc-footer { padding: 2rem 16px 1.2rem; }
            .abc-footer .footer-bottom { flex-direction: column; text-align: center; }
        }

        /* ----- WHATSAPP ----- */
        [wa-tooltip] { position: relative; }
        [wa-tooltip]:hover::before {
            content: attr(wa-tooltip);
            position: absolute;
            right: 0;
            bottom: calc(100% + 12px);
            min-width: 190px;
            background: var(--abc-deep);
            color: #fff;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,.2);
        }
        .abc-wa {
            cursor: pointer;
            min-height: 54px;
            width: auto;
            padding: 8px 16px 8px 10px;
            position: fixed !important;
            color: #fff;
            bottom: 20px;
            right: 20px;
            display: flex;
            font-size: 15px;
            font-weight: 800;
            align-items: center;
            gap: 8px;
            z-index: 9999 !important;
            background: linear-gradient(135deg, #25D366, var(--abc-secondary));
            box-shadow: 0 18px 45px rgba(4,65,140,.25);
            border-radius: 100px;
            animation: waPulse 2.5s ease infinite;
            text-decoration: none;
        }
        .abc-wa:hover { color: #fff; transform: translateY(-3px); }
        @keyframes waPulse { 0%,100% { box-shadow: 0 18px 45px rgba(4,65,140,.25); transform: scale(1); } 50% { box-shadow: 0 22px 55px rgba(37,211,102,.35); transform: scale(1.04); } }

        /* ----- REVEAL ----- */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ----- RESPONSIVE FIXES ----- */
        @media (max-width: 992px) {
            .abc-hero-badge { position: relative; right: auto; top: auto; margin-top: 28px; width: 100%; max-width: 280px; min-height: 160px; }
            .abc-hero-inner .row { flex-direction: column; }
        }
        @media (max-width: 768px) {
            .abc-section { padding: 60px 16px; }
            .abc-wa .button-text { display: none; }
            .abc-wa { padding: 8px; }
        }
        @media (max-width: 480px) {
            .abc-stat-number { font-size: 20px; }
            .abc-hero-title { font-size: 30px; }
            .abc-btn { width: 100%; justify-content: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *:before, *:after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
        }
    </style>
</head>
<body id="page-top">

<!-- PRELOADER -->
<div class="preloader" id="preloader">
    <div class="loader-logo"></div>
    <div class="loader-text">Loading AlexBC...</div>
</div>

<!-- SCROLL PROGRESS BAR -->
<div id="scroll-progress"></div>

<!-- COOKIE CONSENT -->
<div id="cookie-consent">
    <p>We use cookies to enhance your website experience. By continuing, you agree to our use of cookies. <a href="privacy-policy.php">Learn more</a></p>
    <div class="cookie-actions">
        <button id="accept-cookies">Accept</button>
        <button id="decline-cookies">Decline</button>
    </div>
</div>

<!-- TOP BAR -->
<div class="top-bar">
    <div class="container">
        <div class="contact-info">
            <a href="mailto:info@alexbc.lk"><i class="fa fa-envelope"></i> info@alexbc.lk</a>
            <span class="divider">|</span>
            <a href="tel:+94768036368"><i class="fa fa-phone"></i> +94 76 803 6368</a>
            <span class="divider">|</span>
            <span class="address-text"><i class="fa fa-map-marker"></i> Colombo, Sri Lanka</span>
        </div>
        <div class="social-links">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-linkedin"></i></a>
            <a href="#"><i class="fa fa-instagram"></i></a>
            <a href="#"><i class="fa fa-youtube-play"></i></a>
        </div>
    </div>
</div>

<!-- HEADER -->
<header class="navbar-compact">
    <div class="container">
        <a href="#page-top" class="brand" style="text-decoration:none;">
            <img src="images/Logo/Alexbc Logo.png" alt="ABC Logo">
            Alex<span>BC</span>
        </a>
        <div class="hamburger" onclick="toggleMobileNav()">
            <i class="fa fa-bars"></i>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home">HOME</a></li>
            <li class="has-dropdown">
                <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event, this)">CONSULTANCY <i class="fa fa-angle-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="business-finance-consultancy-&-solutions.php">Business Finance Consultancy &amp; Solutions</a></li>
                    <li><a href="administrative-&-operational-consultancy-&-solutions.php">Administrative &amp; Operational Consultancy &amp; Solutions</a></li>
                    <li><a href="educational-consultancy-&-solutions.php">Educational Consultancy &amp; Solutions</a></li>
                </ul>
            </li>
            <li><a href="commodities.php">COMMODITIES</a></li>
            <li><a href="our-team.php">OUR TEAM</a></li>
            <li><a href="our-clients.php">CLIENTS</a></li>
            <li><a href="contact.php">CONTACT</a></li>
            <li><a href="contact.php" class="btn-outline">Get started</a></li>
        </ul>
    </div>
</header>

<!-- TICKER -->
<div class="abc-ticker" aria-label="Alex Business Consultancy highlights">
    <div class="abc-ticker-track">
        <div class="abc-ticker-item"><i class="fa fa-line-chart"></i> We Empower Startups: From Concept to Reality</div>
        <div class="abc-ticker-item"><i class="fa fa-cogs"></i> We Support Optimizing Business Operations</div>
        <div class="abc-ticker-item"><i class="fa fa-rocket"></i> We Add Value with Strategic Growth Solutions</div>
        <div class="abc-ticker-item"><i class="fa fa-briefcase"></i> Customized Consultancy for Business Transformation</div>
        <div class="abc-ticker-item"><i class="fa fa-line-chart"></i> We Empower Startups: From Concept to Reality</div>
        <div class="abc-ticker-item"><i class="fa fa-cogs"></i> We Support Optimizing Business Operations</div>
        <div class="abc-ticker-item"><i class="fa fa-rocket"></i> We Add Value with Strategic Growth Solutions</div>
        <div class="abc-ticker-item"><i class="fa fa-briefcase"></i> Customized Consultancy for Business Transformation</div>
    </div>
</div>

<!-- HERO -->
<section id="home">
    <div class="hero-slider">
        <div class="slide slide-1 active"></div>
        <div class="slide slide-2"></div>
        <div class="slide slide-3"></div>
        <div class="slide slide-4"></div>
        <div class="slide slide-5"></div>
        <div class="slide slide-6"></div>
    </div>
    <div class="abc-hero">
        <div class="abc-hero-inner">
            <div class="row" style="display:flex; flex-wrap:wrap; align-items:center; gap:20px;">
                <div style="flex:1 1 500px;">
                    <div class="abc-eyebrow"><i class="fa fa-check-circle"></i> Professional Business Consultancy in Sri Lanka</div>
                    <h1 class="abc-hero-title">Transforming businesses with <span>finance, strategy & growth</span>.</h1>
                    <p class="abc-hero-text">Alex Business Consultancy delivers integrated solutions across accounting, finance, operations, marketing, digital transformation, sustainability, commodities, cultivation, and education consultancy.</p>
                    <div class="abc-hero-actions">
                        <a href="contact.php" class="abc-btn abc-btn-primary">Start a Consultation <i class="fa fa-arrow-right"></i></a>
                        <a href="#comp-offer" class="abc-btn abc-btn-outline smooth-scrolls">Explore Services <i class="fa fa-angle-down"></i></a>
                    </div>
                </div>
                <div style="flex:0 1 280px; display:flex; justify-content:flex-end;">
                    <div class="abc-hero-badge">
                        <i class="fa fa-handshake-o"></i>
                        <strong>15+</strong>
                        <span>Clients guided with strategic business solutions</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="slide-caption" id="slideCaption"><i class="fa fa-check-circle"></i> <span>Consultancy · business strategy</span></div>
    <div class="slider-dots">
        <span class="dot active" data-slide="0"></span>
        <span class="dot" data-slide="1"></span>
        <span class="dot" data-slide="2"></span>
        <span class="dot" data-slide="3"></span>
        <span class="dot" data-slide="4"></span>
        <span class="dot" data-slide="5"></span>
    </div>
</section>

<!-- STATS -->
<div class="abc-stats-wrap">
    <div class="abc-stats-card reveal">
        <div class="abc-stats-grid">
            <div class="abc-stat">
                <div class="abc-stat-icon"><i class="fa fa-users"></i></div>
                <div class="abc-stat-number" id="counter1" data-count="15">0</div>
                <p class="abc-stat-label">Number of Clients</p>
            </div>
            <div class="abc-stat">
                <div class="abc-stat-icon"><i class="fa fa-id-badge"></i></div>
                <div class="abc-stat-number" id="counter2" data-count="1580">0</div>
                <p class="abc-stat-label">Number of Employees</p>
            </div>
            <div class="abc-stat">
                <div class="abc-stat-icon"><i class="fa fa-leaf"></i></div>
                <div class="abc-stat-number" id="counter6" data-count="31011668" data-format="million">0</div>
                <p class="abc-stat-label">Green Leaf KG's</p>
            </div>
            <div class="abc-stat">
                <div class="abc-stat-icon"><i class="fa fa-coffee"></i></div>
                <div class="abc-stat-number" id="counter5" data-count="6609627" data-format="million">0</div>
                <p class="abc-stat-label">Made Tea KG's</p>
            </div>
            <div class="abc-stat">
                <div class="abc-stat-icon"><i class="fa fa-money"></i></div>
                <div class="abc-stat-number" id="counter3-lkr" data-count="9390310022" data-format="billion">0</div>
                <p class="abc-stat-label">Total Revenue LKR</p>
            </div>
            <div class="abc-stat">
                <div class="abc-stat-icon"><i class="fa fa-building"></i></div>
                <div class="abc-stat-number" id="counter4-lkr" data-count="4419806043" data-format="billion">0</div>
                <p class="abc-stat-label">Total Assets LKR</p>
            </div>
        </div>
    </div>
</div>

<!-- STORY -->
<section id="story">
    <div class="container">
        <div class="abc-section-title reveal">
            <span class="abc-small">About AlexBC</span>
            <h1>How to grow the world with us</h1>
            <div class="abc-title-line"></div>
        </div>
        <div class="abc-story-grid">
            <div class="abc-story-image reveal">
                <img src="https://images.pexels.com/photos/5816300/pexels-photo-5816300.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=1000" alt="Business consultants reviewing financial reports with a client" loading="lazy">
            </div>
            <div class="abc-story-content reveal">
                <span class="abc-lk-chip"><i class="fa fa-map-marker"></i> Proudly Sri Lankan · Colombo</span>
                <h3>Integrated consultancy designed for long-term business value.</h3>
                <p>At AleX_BC, we deliver top-tier business finance consulting services, addressing our clients' most critical challenges and opportunities. Our expertise spans Accounting and Finance, Cost and Management Accounting, Business Strategy, Marketing, Organizational Structure, Operations, Technology, Digital Transformation, Advanced Analytics, Corporate Finance, Mergers and Acquisitions, and Sustainability.</p>
                <p>We pride ourselves not only on deep functional expertise but also on a holistic, integrated approach. By breaking down silos and capturing value across organizational boundaries, we deliver solutions that optimize the whole business rather than focusing only on individual components.</p>
                <ul class="abc-feature-list">
                    <li><i class="fa fa-check-circle"></i> Business Finance</li>
                    <li><i class="fa fa-check-circle"></i> Growth Strategy</li>
                    <li><i class="fa fa-check-circle"></i> Operations Advisory</li>
                    <li><i class="fa fa-check-circle"></i> Digital Transformation</li>
                </ul>
                <p class="abc-signature mt-4" style="margin-top:1.5rem;">Alex Business Consultancy</p>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="comp-offer">
    <div class="container">
        <div class="abc-section-title reveal">
            <span class="abc-small">What We Offer</span>
            <h2>Alex Business Consultancy Services</h2>
            <div class="abc-title-line"></div>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-image-wrap"><img src="https://images.pexels.com/photos/5816285/pexels-photo-5816285.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=900&h=600" class="service-image" alt="Consultancy - business consultant advising a client" loading="lazy"></div>
                <div class="service-content">
                    <i class="fa fa-dollar service-icon"></i>
                    <h3 class="service-title">Consultancy</h3>
                    <p class="service-description">Expert business finance guidance to optimize strategies, strengthen decisions, and drive sustainable growth.</p>
                    <a href="business-finance-consultancy-&-solutions.php" class="service-btn">More Details <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image-wrap"><img src="https://images.unsplash.com/photo-1656495783339-0dff556a4601?auto=format&fit=crop&w=900&h=600&q=80" class="service-image" alt="Commodities - packaged Ceylon tea ready for distribution, Badulla" loading="lazy"></div>
                <div class="service-content">
                    <i class="fa fa-industry service-icon"></i>
                    <h3 class="service-title">Commodities</h3>
                    <p class="service-description">Tailored solutions for efficient commodity operations, trading support, and commercial performance.</p>
                    <a href="commodities.php" class="service-btn">More Details <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image-wrap"><img src="https://images.pexels.com/photos/15876332/pexels-photo-15876332.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=900&h=600" class="service-image" alt="Cultivations - vegetables growing in a greenhouse" loading="lazy"></div>
                <div class="service-content">
                    <i class="fa fa-leaf service-icon"></i>
                    <h3 class="service-title">Cultivations</h3>
                    <p class="service-description">Sustainable cultivation advisory focused on productivity, quality, and environmental responsibility.</p>
                    <a href="#" class="service-btn">More Details <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image-wrap"><img src="https://images.unsplash.com/photo-1731126344551-b41ddaf42f74?auto=format&fit=crop&w=900&h=600&q=80" class="service-image" alt="Cafe - tea bar at Mlesna Tea Castle, Nuwara Eliya" loading="lazy"></div>
                <div class="service-content">
                    <i class="fa fa-coffee service-icon"></i>
                    <h3 class="service-title">Cafe</h3>
                    <p class="service-description">Complete support for cafe setup, operations, customer experience, and business growth planning.</p>
                    <a href="#" class="service-btn">More Details <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image-wrap"><img src="https://images.pexels.com/photos/34397881/pexels-photo-34397881.jpeg?auto=compress&cs=tinysrgb&w=900" class="service-image" style="object-position: center 30%;" alt="Campus - Sri Lankan university graduates" loading="lazy"></div>
                <div class="service-content">
                    <i class="fa fa-graduation-cap service-icon"></i>
                    <h3 class="service-title">Campus</h3>
                    <p class="service-description">Educational consultancy, infrastructure planning, and programme development for modern learning.</p>
                    <a href="educational-consultancy-&-solutions.php" class="service-btn">More Details <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="service-card">
                <div class="service-image-wrap"><img src="https://images.pexels.com/photos/36706460/pexels-photo-36706460.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=900&h=600" class="service-image" alt="Computers - software developer coding on dual monitors" loading="lazy"></div>
                <div class="service-content">
                    <i class="fa fa-laptop service-icon"></i>
                    <h3 class="service-title">Computers</h3>
                    <p class="service-description">Computer sales, IT solutions, and technical support to keep businesses and learners connected and productive.</p>
                    <a href="#" class="service-btn">More Details <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="contact-card">
                <div class="service-content">
                    <i class="fa fa-envelope service-icon"></i>
                    <div>
                        <h3 class="service-title">Contact Us</h3>
                        <p class="service-description">Alex Business Consultancy (Pvt) Ltd<br>Colombo, Sri Lanka<br>Mobile: +94 76 803 6368<br>Email: info@alexbc.lk<br>Website: www.alexbc.lk</p>
                    </div>
                    <a href="contact.php" class="service-btn">Get in Touch <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="abc-footer" id="contact">
    <div class="container">
        <div>
            <div class="footer-brand">
                <img src="images/Logo/Alexbc Logo.png" alt="ABC Logo">
                Alex<span>BC</span>
            </div>
            <p style="margin-top: 12px; font-size: 0.85rem; color: rgba(255,255,255,0.6); max-width: 300px;">
                Alex Business Consultancy (Pvt) Ltd provides integrated business finance consulting, strategy, operations, digital transformation, and sustainability solutions.
            </p>
        </div>
        <div>
            <h5>Quick Links</h5>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#story">About Us</a></li>
                <li><a href="#comp-offer">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
        <div>
            <h5>Our Services</h5>
            <ul>
                <li><a href="business-finance-consultancy-&-solutions.php">Consultancy</a></li>
                <li><a href="commodities.php">Commodities</a></li>
                <li><a href="#">Cultivations</a></li>
                <li><a href="#">Cafe</a></li>
                <li><a href="educational-consultancy-&-solutions.php">Campus</a></li>
                <li><a href="#">Computers</a></li>
            </ul>
        </div>
        <div>
            <h5>Contact Info</h5>
            <div class="footer-contact">
                <p><i class="fa fa-map-marker"></i> Colombo, Sri Lanka</p>
                <p><i class="fa fa-phone"></i> +94 76 803 6368</p>
                <p><i class="fa fa-envelope"></i> info@alexbc.lk</p>
                <p><i class="fa fa-globe"></i> www.alexbc.lk</p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 Alex Business Consultancy (Pvt) Ltd. All Rights Reserved.</span>
            <div class="footer-social">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                <a href="#"><i class="fa fa-linkedin"></i></a>
                <a href="#"><i class="fa fa-instagram"></i></a>
                <a href="#"><i class="fa fa-youtube-play"></i></a>
            </div>
            <div class="footer-credit">Photography from <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a> and <a href="https://www.pexels.com" target="_blank" rel="noopener">Pexels</a> photographers.</div>
        </div>
    </div>
</footer>

<!-- WHATSAPP -->
<a class="abc-wa" wa-tooltip="Click here to chat with Us" target="_blank" href="https://wa.me/94768036368?text=Hey,%20Can%20i%20know%20about%20your%20consultancy%20services?" aria-label="Chat with Alex Business Consultancy on WhatsApp">
    <svg width="36" height="36" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M23.8759 4.06939C21.4959 1.68839 18.3316 0.253548 14.9723 0.0320463C11.613 -0.189455 8.28774 0.817483 5.61565 2.86535C2.94357 4.91323 1.10682 7.86244 0.447451 11.1638C-0.21192 14.4652 0.351026 17.8937 2.03146 20.8109L0.0625 28.0004L7.42006 26.0712C9.45505 27.1794 11.7353 27.7601 14.0524 27.7602H14.0583C16.8029 27.7599 19.4859 26.946 21.768 25.4212C24.0502 23.8965 25.829 21.7294 26.8798 19.1939C27.9305 16.6583 28.206 13.8682 27.6713 11.1761C27.1367 8.48406 25.8159 6.01095 23.8759 4.06939Z" fill="white"/><path fill-rule="evenodd" clip-rule="evenodd" d="M10.6291 7.98363C10.3723 7.41271 10.1019 7.40123 9.85771 7.39143C9.65779 7.38275 9.42903 7.38331 9.20083 7.38331C8.8562 7.42837 8.54154 7.57602 8.28663 7.81227C7.899 8.17929 7.08655 9.11526 7.08655 10.6711C7.08655 12.3578 8.31519 13.9877 8.48655 14.2164C8.65791 14.4452 10.8581 18.0169 14.3425 19.3908C17.2382 20.5327 17.8276 20.3056 18.4562 20.2485C19.0848 20.1913 20.4843 19.4194 20.7701 18.6189C21.056 17.8183 21.0557 17.1323 20.9701 16.989C20.8844 16.8456 20.6559 16.7605 20.3129 16.5889C19.9699 16.4172 18.2849 15.5879 17.9704 15.4736C17.656 15.3594 17.4275 15.3023 17.199 15.6455C16.9705 15.9888 16.3139 16.7602 16.1137 16.9895C15.9135 17.2189 15.7136 17.2471 15.3709 17.0758C14.3603 16.6729 13.4275 16.0972 12.6143 15.3745C11.8648 14.6818 11.2221 13.8819 10.7072 13.0007C10.5073 12.6579 10.6857 12.472 10.8579 12.3007C11.0119 12.1472 11.2006 11.9005 11.3722 11.7003C11.5129 11.5271 11.6282 11.3346 11.7147 11.1289C11.7603 11.0343 11.7817 10.9299 11.7768 10.825C11.7719 10.7201 11.7409 10.6182 11.6867 10.5283C11.6001 10.3566 10.9337 8.66151 10.6291 7.98363Z" fill="#25D366"/></svg>
    <span class="button-text">Chat with Us</span>
</a>

<!-- INLINE JS -->
<script>
    (function() {
        // ----- SCROLL PROGRESS BAR -----
        var scrollProgress = document.getElementById('scroll-progress');
        window.addEventListener('scroll', function() {
            var scrollTop = window.scrollY;
            var docHeight = document.documentElement.scrollHeight - window.innerHeight;
            var scrollPercent = (scrollTop / docHeight) * 100;
            scrollProgress.style.width = scrollPercent + '%';
        });

        // ----- PRELOADER -----
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('preloader').classList.add('hidden');
            }, 450);
        });

        // ----- COOKIE -----
        function setCookie(name, value, days) {
            var expires = new Date();
            expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
            document.cookie = name + "=" + value + ";expires=" + expires.toUTCString() + ";path=/";
        }
        function getCookie(name) {
            var nameEQ = name + "=";
            var ca = document.cookie.split(';');
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }
        var consentPopup = document.getElementById('cookie-consent');
        if (!getCookie('cookieConsent')) consentPopup.style.display = 'block';
        document.getElementById('accept-cookies').addEventListener('click', function() {
            setCookie('cookieConsent', 'accepted', 365);
            consentPopup.style.display = 'none';
        });
        document.getElementById('decline-cookies').addEventListener('click', function() {
            setCookie('cookieConsent', 'declined', 365);
            consentPopup.style.display = 'none';
        });

        // ----- HERO SLIDER -----
        var slides = document.querySelectorAll('.hero-slider .slide');
        var dots = document.querySelectorAll('.slider-dots .dot');
        var currentSlide = 0;
        var slideInterval;

        var slideNames = ['Consultancy · business strategy', 'Commodities · Ceylon tea distribution', 'Cafe · Ceylon tea', 'Cultivations · greenhouse farming', 'Campus · higher education', 'Computers · system development'];
        var slideCaption = document.querySelector('#slideCaption span');

        function goToSlide(index) {
            if (slideCaption) slideCaption.textContent = slideNames[index] || '';
            slides.forEach(function(slide, i) {
                slide.classList.toggle('active', i === index);
            });
            dots.forEach(function(dot, i) {
                dot.classList.toggle('active', i === index);
            });
            currentSlide = index;
        }

        function nextSlide() {
            var next = (currentSlide + 1) % slides.length;
            goToSlide(next);
        }

        function startSlider() {
            slideInterval = setInterval(nextSlide, 5000);
        }

        function stopSlider() {
            clearInterval(slideInterval);
        }

        dots.forEach(function(dot, index) {
            dot.addEventListener('click', function() {
                stopSlider();
                goToSlide(index);
                startSlider();
            });
        });

        var heroSection = document.getElementById('home');
        heroSection.addEventListener('mouseenter', stopSlider);
        heroSection.addEventListener('mouseleave', startSlider);
        startSlider();

        // ----- IMAGE FALLBACK (use the original local image if a photo fails to load) -----
        document.querySelectorAll('img.service-image').forEach(function(img) {
            img.addEventListener('error', function() {
                var fb = img.getAttribute('data-fallback');
                if (fb && img.src.indexOf(fb) === -1) { img.src = fb; }
                else { img.style.visibility = 'hidden'; }
            });
        });

        // ----- FORMAT NUMBER -----
        function formatNumber(num, format) {
            if (format === 'billion') return (num / 1e9).toFixed(2) + 'B';
            if (format === 'million') return (num / 1e6).toFixed(2) + 'M';
            return Math.floor(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // ----- ANIMATE COUNTER -----
        function animateCounter(el) {
            if (el.dataset.animated === 'true') return;
            el.dataset.animated = 'true';
            var end = parseInt(el.getAttribute('data-count'), 10) || 0;
            var format = el.getAttribute('data-format') || '';
            var duration = 1800;
            var startTime = performance.now();
            function update(now) {
                var progress = Math.min((now - startTime) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = formatNumber(end * eased, format);
                if (progress < 1) requestAnimationFrame(update);
                else el.textContent = formatNumber(end, format);
            }
            requestAnimationFrame(update);
        }

        // ----- INTERSECTION OBSERVER -----
        var revealItems = document.querySelectorAll('.reveal, .service-card, .contact-card');
        var counters = document.querySelectorAll('.abc-stat-number');
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    if (entry.target.classList.contains('abc-stats-card')) {
                        counters.forEach(animateCounter);
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.16 });
        revealItems.forEach(function(item) { observer.observe(item); });

        var statsCard = document.querySelector('.abc-stats-card');
        if (statsCard) observer.observe(statsCard);

        setTimeout(function() {
            counters.forEach(animateCounter);
        }, 900);

        // ----- SMOOTH SCROLL (only for non-dropdown links) -----
        document.querySelectorAll('a[href*="#"]:not([href="#"])').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                if (this.classList.contains('dropdown-toggle')) return;
                var targetId = this.getAttribute('href');
                if (targetId === '#' || targetId === '#comp-offer') {
                    // Allow #comp-offer to scroll
                }
                var targetEl = document.querySelector(targetId);
                if (targetEl) {
                    e.preventDefault();
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    document.getElementById('navLinks')?.classList.remove('open');
                }
            });
        });

        // ----- HEADER SHADOW -----
        var header = document.querySelector('.navbar-compact');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 30) {
                header.style.boxShadow = '0 8px 30px rgba(0,0,0,0.06)';
            } else {
                header.style.boxShadow = 'none';
            }
        });

        // ----- MOBILE NAV TOGGLE -----
        window.toggleMobileNav = function() {
            var nav = document.getElementById('navLinks');
            nav.classList.toggle('open');
            if (!nav.classList.contains('open')) {
                document.querySelectorAll('.has-dropdown').forEach(function(item) {
                    item.classList.remove('active-dropdown');
                });
            }
        };

        // ----- MOBILE DROPDOWN TOGGLE (FIXED - prevents page scroll) -----
        window.toggleDropdown = function(event, link) {
            if (window.innerWidth <= 992) {
                event.preventDefault();
                event.stopPropagation();
                var parent = link.parentElement;
                document.querySelectorAll('.has-dropdown').forEach(function(item) {
                    if (item !== parent) {
                        item.classList.remove('active-dropdown');
                    }
                });
                parent.classList.toggle('active-dropdown');
                return false;
            }
            return true;
        };

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 992) {
                var isDropdown = e.target.closest('.has-dropdown');
                if (!isDropdown) {
                    document.querySelectorAll('.has-dropdown').forEach(function(item) {
                        item.classList.remove('active-dropdown');
                    });
                }
            }
        });

        // Close mobile nav when clicking a link (except dropdown toggle)
        document.querySelectorAll('.nav-links a').forEach(function(link) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 992) {
                    if (this.classList.contains('dropdown-toggle')) {
                        return;
                    }
                    if (this.closest('.dropdown-menu')) {
                        document.getElementById('navLinks')?.classList.remove('open');
                        return;
                    }
                    document.getElementById('navLinks')?.classList.remove('open');
                }
            });
        });

        // Fix: Prevent dropdown toggle from scrolling
        document.querySelectorAll('.dropdown-toggle').forEach(function(link) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                    return false;
                }
            });
        });

    })();
</script>
</body>
</html>