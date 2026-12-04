<?php
// administrative-&-operational-consultancy-&-solutions.php - Alex Business Consultancy
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="title" content="Alex business consultancy">
    <meta name="description" content="Alex business consultancy When your organization is faced with complex business issues that stifle growth, increase costs and introduce new risks, you need more than just best practices or simple point solutions. Profitable long-term growth and value-added insights require rethinking what you do with the resources you have in a strategic manner to drive transformative change.">
    <meta name="keywords" content="Alex business consultancy,ABC,ABC finance,ABC business,ABC business consultancy,ABC consultancy,ABC educational consultancy,operational Consultancy,Alex operational Consultancy,Alex,business consultancy,consultancy,alex,alexbc,business finance solutions,educational solutions,sri lanka business,sri lanka business consultancy,sri lanka consultancy,sri lanka,sri lanka finance,lanka consultancy,lanka business consultancy,lanka business,business solutions,solutions,educational consultancy,consultant,Business consultancy,Management consulting,Strategic planning,Business strategy,Organizational development,Market analysis,Financial advisory,Process optimization,Change management,Performance improvement,Risk management,Growth strategy,Business transformation,Leadership development,Operational efficiency">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="1 days">
    <meta name="author" content="alex">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">
    <meta http-equiv="pragma" content="no-cache">
    <title>Administrative &amp; Operational Consultancy &amp; Solutions</title>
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

        /* ----- PAGE HERO (administrative team at work) ----- */
        .page-hero {
            width: 100%;
            position: relative;
            overflow: hidden;
            padding: 96px 28px 120px;
            background-color: var(--abc-deep);
            background-image:
                linear-gradient(110deg, rgba(7,28,51,.92) 0%, rgba(4,65,140,.78) 48%, rgba(13,179,164,.28) 100%),
                linear-gradient(0deg, rgba(141,21,58,.35), transparent 45%),
                url('https://images.pexels.com/photos/7580645/pexels-photo-7580645.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=900');
            background-size: cover;
            background-position: center 40%;
        }
        .page-hero .container {
            position: relative;
            z-index: 2;
            max-width: 1400px;
            margin: 0 auto;
        }
        .page-hero h1 {
            color: #fff;
            font-size: clamp(34px, 5vw, 64px);
            line-height: 1.05;
            font-weight: 800;
            letter-spacing: -.04em;
            margin: 0 0 14px;
            max-width: 820px;
            animation: fadeUp .8s ease .12s both;
        }
        .page-hero h1 span {
            background: linear-gradient(90deg, #66fff0, #fff, #ffc94d);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .page-hero .page-hero-text {
            color: rgba(255,255,255,.86);
            font-size: 17px;
            line-height: 1.8;
            max-width: 680px;
            margin: 0 0 24px;
            animation: fadeUp .8s ease .22s both;
        }
        .breadcrumb {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding: 8px 18px;
            border-radius: 999px;
            background: rgba(255,255,255,.10);
            border: 1px solid rgba(255,255,255,.18);
            backdrop-filter: blur(12px);
            color: rgba(255,255,255,.65);
            font-size: 13px;
            font-weight: 600;
            animation: fadeUp .8s ease .32s both;
        }
        .breadcrumb a { color: rgba(255,255,255,.85); }
        .breadcrumb a:hover { color: #ffd36b; }
        .breadcrumb .sep { color: var(--lk-gold); font-size: 10px; }
        .breadcrumb .current { color: #fff; }
        .page-hero-badge {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 210px;
            border-radius: 36px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.20);
            backdrop-filter: blur(16px);
            box-shadow: var(--abc-shadow);
            text-align: center;
            color: #fff;
            padding: 26px 22px;
        }
        .page-hero-badge i { font-size: 36px; color: #ffd36b; margin-bottom: 10px; }
        .page-hero-badge strong { display: block; font-size: 20px; font-weight: 800; line-height: 1.2; margin-bottom: 6px; }
        .page-hero-badge span { font-size: 13px; opacity: .88; line-height: 1.5; display: block; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(26px); } to { opacity:1; transform:translateY(0); } }

        /* ----- CONTENT SECTION ----- */
        .tabs-section {
            width: 100%;
            padding: 0 28px 90px;
            background: linear-gradient(180deg, #f5f9fe 0%, #eef7f4 100%);
        }
        .tabs-section .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 3;
        }

        .tab-content {
            position: relative;
            margin-top: -64px;
            background: #fff;
            border-radius: 32px;
            padding: 44px;
            box-shadow: 0 18px 50px rgba(4,65,140,.08);
            border: 1px solid rgba(15,23,42,.08);
        }
        .tab-pane { display: none; animation: fadeSlide .5s ease both; }
        .tab-pane.active { display: block; }
        @keyframes fadeSlide { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }

        .tab-pane .row {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 52px;
            align-items: center;
            margin-bottom: 36px;
        }
        .story-desc .abc-lk-chip {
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
        .story-desc h3 {
            font-size: 34px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.03em;
            color: var(--abc-deep);
            margin-bottom: 14px;
        }
        .story-desc .heading-border {
            width: 120px;
            height: 4px;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--abc-primary), var(--abc-secondary));
            margin: 0 0 22px;
        }
        .story-desc p { font-size: 16px; line-height: 1.85; color: #475569; margin-bottom: 16px; }
        .story-desc p.lead-in { font-weight: 700; color: var(--abc-secondary); margin-bottom: 0; }
        .story-img {
            position: relative;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--abc-shadow);
            background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary));
        }
        .story-img img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            filter: saturate(1.08) contrast(1.05) brightness(.96);
            transition: transform .8s ease;
        }
        .story-img:hover img { transform: scale(1.06); }

        .toggle-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .toggle-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8fbff;
            border: 1px solid var(--abc-border);
            border-radius: 18px;
            padding: 14px 18px;
            font-size: 15px;
            font-weight: 700;
            color: #334155;
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease, background .3s ease;
        }
        .toggle-item:hover { background: #fff; transform: translateY(-3px); border-color: rgba(13,179,164,.32); box-shadow: 0 16px 34px rgba(4,65,140,.10); }
        .toggle-item .icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary));
        }

        /* ----- EXPANDABLE SERVICE BOXES (equal-height, aligned grid) ----- */
        .tab-pane .toggle-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            align-items: stretch;
        }
        details.toggle-item {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 0;
            height: 100%;
            padding: 0;
            border-radius: 20px;
            background: #fff;
            overflow: hidden;
        }
        details.toggle-item:hover { transform: translateY(-3px); }
        details.toggle-item summary {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            box-sizing: border-box;
            padding: 14px 18px;
            list-style: none;
            cursor: pointer;
            background: linear-gradient(180deg, #eef6fd, #e6f4f3);
            border-bottom: 1px solid transparent;
            font-size: 15px;
            font-weight: 700;
            color: #334155;
        }
        details.toggle-item summary::-webkit-details-marker { display: none; }
        details.toggle-item summary .label { flex: 1; }
        details.toggle-item summary .arrow { justify-self: end; color: var(--abc-primary); font-size: 18px; transition: transform .3s ease; }
        details.toggle-item[open] summary { border-bottom-color: rgba(15,23,42,.08); }
        details.toggle-item[open] summary .arrow { transform: rotate(180deg); }
        details.toggle-item[open] { border-color: rgba(13,179,164,.28); box-shadow: 0 14px 32px rgba(4,65,140,.08); }
        .toggle-detail {
            flex: 1;
            list-style: none;
            margin: 0;
            padding: 16px 18px 18px 64px;
        }
        .toggle-detail li {
            position: relative;
            font-size: 14.5px;
            font-weight: 500;
            line-height: 1.7;
            color: #475569;
            margin-bottom: 10px;
            padding-left: 18px;
        }
        .toggle-detail li:last-child { margin-bottom: 0; }
        .toggle-detail li:before {
            content: '';
            position: absolute;
            left: 0;
            top: 10px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--abc-primary);
            box-shadow: 0 0 0 3px rgba(13,179,164,.15);
        }

        /* ----- CTA ----- */
        .page-cta {
            margin-top: 50px;
            border-radius: 28px;
            padding: 34px 32px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px 32px;
            color: #fff;
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, var(--abc-secondary), var(--abc-primary));
            box-shadow: 0 18px 50px rgba(4,65,140,.14);
        }
        .page-cta:before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            right: -100px;
            top: -90px;
            background: rgba(255,255,255,.16);
        }
        .page-cta > * { position: relative; z-index: 2; }
        .page-cta h3 { font-size: 24px; font-weight: 800; margin: 0 0 6px; letter-spacing: -.02em; }
        .page-cta p { margin: 0; color: rgba(255,255,255,.9); font-size: 15px; }
        .page-cta .cta-actions { display: flex; flex-wrap: wrap; gap: 12px; }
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
        .abc-btn-white { background: #fff; color: var(--abc-secondary); }
        .abc-btn-white:hover { color: var(--abc-secondary); transform: translateY(-3px); }
        .abc-btn-outline { background: rgba(255,255,255,.10); border-color: rgba(255,255,255,.4); color: #fff; }
        .abc-btn-outline:hover { background: #fff; color: var(--abc-secondary); transform: translateY(-3px); }

        @media (max-width: 1100px) { .page-hero-badge { display: none; } }
        @media (max-width: 992px) {
            .tab-pane .row { grid-template-columns: 1fr; gap: 30px; }
            .story-img { order: -1; }
            .story-img img { height: 300px; }
        }
        @media (max-width: 768px) {
            .page-hero { padding: 60px 16px 100px; }
            .page-hero .page-hero-text { font-size: 15px; }
            .tabs-section { padding: 0 16px 60px; }
            .tab-content { padding: 26px 18px; border-radius: 24px; }
            .story-desc h3 { font-size: 26px; }
            .story-desc p { font-size: 15px; }
            .story-img img { height: 230px; }
            .toggle-list { grid-template-columns: 1fr; }
            .tab-pane .toggle-list { grid-template-columns: 1fr; gap: 14px; }
            details.toggle-item summary { padding: 12px 14px; font-size: 14px; }
            .toggle-detail { padding: 14px 16px 16px 20px; }
            .toggle-detail li { font-size: 14px; }
            .toggle-item { font-size: 14px; padding: 12px 14px; }
            .page-cta { padding: 26px 20px; }
            .abc-wa .button-text { display: none; }
            .abc-wa { padding: 8px; }
        }
        @media (max-width: 480px) {
            .abc-btn { width: 100%; }
            .page-cta .cta-actions { width: 100%; }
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
        <a href="index.php" class="brand" style="text-decoration:none;">
            <img src="images/Logo/Alexbc Logo.png" alt="ABC Logo">
            Alex<span>BC</span>
        </a>
        <div class="hamburger" onclick="toggleMobileNav()">
            <i class="fa fa-bars"></i>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">HOME</a></li>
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

<!-- PAGE HERO -->
<section class="page-hero" id="home">
    <div class="container">
        <div class="abc-eyebrow"><i class="fa fa-check-circle"></i> Professional Business Consultancy in Sri Lanka</div>
        <h1>Administrative &amp; Operational Consultancy <span>&amp; Solutions</span></h1>
        <p class="page-hero-text">When your organization is faced with complex business issues that stifle growth, increase costs and introduce new risks, you need more than just best practices or simple point solutions.</p>
        <div class="breadcrumb">
            <a href="index.php"><i class="fa fa-home"></i> Home</a>
            <span class="sep"><i class="fa fa-diamond"></i></span>
            <span>Consultancy</span>
            <span class="sep"><i class="fa fa-diamond"></i></span>
            <span class="current">Administrative &amp; Operational</span>
        </div>
        <div class="page-hero-badge">
            <i class="fa fa-cogs"></i>
            <strong>Integrated Solutions</strong>
            <span>Finance, operations and education consultancy</span>
        </div>
    </div>
</section>

<!-- CONTENT SECTION -->
<section class="tabs-section" id="consultancy">
    <div class="container">
        <!-- Content -->
        <div class="tab-content reveal">
            <!-- TAB 1: Business Finance (opens via #tab1 in the URL) -->
            <div class="tab-pane" id="tab1" role="tabpanel">
                <div class="row">
                    <div class="story-desc">
                        <span class="abc-lk-chip"><i class="fa fa-line-chart"></i> Finance Transformation</span>
                        <h3>Business Finance Consultancy &amp; Solutions</h3>
                        <div class="heading-border"></div>
                        <p>At AleX_BC, we help organizations drive finance transformation through a suite of integrated solutions. Our approach provides a clear roadmap for navigating the present and achieving a future where long-term sustainable value is created and protected for a wide range of stakeholders.</p>
                        <p>With extensive experience across key areas of business, AleX_BC excels in pinpointing financial opportunities and delivering actionable insights.</p>
                        <p class="lead-in">Our financial services include:</p>
                    </div>
                    <div class="story-img">
                        <img src="https://images.pexels.com/photos/7580824/pexels-photo-7580824.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=700" data-fallback="images/service/finance.png" alt="Business Finance Consultancy - South Asian business consultants reviewing financial documents">
                    </div>
                </div>
                <div class="toggle-list">
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Financial Reporting</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Finalizing monthly management accounts</li>
                            <li>Finalizing the external audit of the company with external auditors</li>
                            <li>Preparation of divisional / SBU-wise Profit &amp; Loss statements with budgets and actuals</li>
                            <li>Preparation of cash flow statements on balance sheet and bank basis, with a comparison of profitability and cash flows</li>
                            <li>Financial statement analysis: horizontal, vertical, trend and ratio analysis</li>
                        </ul>
                    </details>
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Comprehensive Financial Planning and Solutions</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Preparation of annual budgets on SBU basis and performance analysis of actuals against budgets</li>
                            <li>Preparation of standard costing and variance analysis on actuals vs standards and budgets</li>
                            <li>Preparation of monthly forecasted cash flows based on annual budgets, and weekly follow-up of actuals against forecasts with variances</li>
                            <li>Conducting meetings with respective SBU heads and top management</li>
                            <li>Preparation of expenditure analysis and advice on cost reduction and cash flow improvements</li>
                        </ul>
                    </details>
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Business Planning</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Conducting monthly management meetings on financial performance and advising on financial aspects</li>
                            <li>Advice on improving the financial discipline of the company</li>
                            <li>Advice on financial aspects of strategy implementation: diversifications, expansions, restructuring, amalgamations and combinations</li>
                        </ul>
                    </details>
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Corporate Finance</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Preparation of business valuations and share valuations</li>
                            <li>Preparation of CAPEX business proposals with financial plans based on capital budgeting requirements for new investments</li>
                            <li>Preparation of feasibility reports on new investments covering operational, economic, marketing, social and financial feasibility, suitable for prospective investors and financial institutions</li>
                            <li>Advice on new business opportunities, new ventures and banking facilities</li>
                        </ul>
                    </details>
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Internal Control Evaluation and Internal Audits</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Conducting internal audits and providing internal audit reports on a regular basis on selected areas to improve the 3Es (Economy, Efficiency &amp; Effectiveness)</li>
                            <li>Implementation of internal control procedures suitable for the organisation&rsquo;s business processes</li>
                            <li>Advice on improving the internal control procedures of the company</li>
                            <li>Conducting periodic stock verifications and providing stock verification and reconciliation reports</li>
                        </ul>
                    </details>
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Tax Regulatory Reporting &amp; Compliance</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Compliance with income tax and other tax matters with the Inland Revenue Department and other tax-related institutions</li>
                            <li>Compliance with the company&rsquo;s finance-related statutory requirements</li>
                        </ul>
                    </details>
                </div>
            </div>

            <!-- TAB 2: Administrative & Operational -->
            <div class="tab-pane active" id="tab2" role="tabpanel">
                <div class="row">
                    <div class="story-desc">
                        <span class="abc-lk-chip"><i class="fa fa-cogs"></i> Operations Excellence</span>
                        <h3>Administrative &amp; Operational Consultancy &amp; Solutions</h3>
                        <div class="heading-border"></div>
                        <p>Operations departments are essential for ensuring that everyday business functions run smoothly. Their primary focus is on maintaining the efficiency of production processes while helping teams make informed, strategic decisions. At AleX_BC, we specialize in optimizing these functions to enhance overall performance and achieve corporate goals.</p>
                        <p>Our expertise covers the seven key areas of operations management, each critical to organizational success. We develop sophisticated platforms with enhanced efficiency to ensure smooth operations across all levels.</p>
                        <p class="lead-in">Our services include:</p>
                    </div>
                    <div class="story-img">
                        <img src="https://images.pexels.com/photos/7581110/pexels-photo-7581110.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=700" data-fallback="images/service/operational.png" alt="Operational Consultancy - South Asian team reviewing project progress at a planning board">
                    </div>
                </div>
                <div class="toggle-list">
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Planning &amp; Project Management</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Strategic Planning</li>
                            <li>Operational Planning</li>
                            <li>Project Management</li>
                        </ul>
                    </details>
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Supply Chain, Production &amp; Quality</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Supply Chain Management</li>
                            <li>Product Design &amp; Process Planning</li>
                            <li>Set up Quality Control measures</li>
                        </ul>
                    </details>
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Human Resources</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Setup of manpower requirements with JDs and KPIs</li>
                            <li>Performance analysis of staff and management on a periodic basis</li>
                        </ul>
                    </details>
                    <details class="toggle-item" open>
                        <summary><span class="icon"><i class="fa fa-check"></i></span> <span class="label">Business Setup &amp; Systems Implementation</span> <i class="fa fa-angle-down arrow"></i></summary>
                        <ul class="toggle-detail">
                            <li>Company incorporations and setup of new business ventures</li>
                            <li>Implementation of Accounting, Marketing, Human Resources and Manufacturing related IT systems with external service providers, suitable to the company environment</li>
                        </ul>
                    </details>
                </div>
            </div>

            <!-- TAB 3: Educational (opens via #tab3 in the URL) -->
            <div class="tab-pane" id="tab3" role="tabpanel">
                <div class="row">
                    <div class="story-desc">
                        <span class="abc-lk-chip"><i class="fa fa-graduation-cap"></i> Education Advisory</span>
                        <h3>Educational Consultancy &amp; Solutions</h3>
                        <div class="heading-border"></div>
                        <p>Education is a dynamic and constantly evolving field. As contexts shift and guidelines change, the way education is delivered must also adapt. With increasing emphasis on specialized educational approaches, consultants play a critical role in enhancing teaching methods, refining learning materials, and supporting institutions and students with diverse educational needs.</p>
                        <p>As an education consultant, your expertise in learning, teaching, and assessment enables you to contribute meaningfully in various areas. You may help design and develop curricula, implement innovative strategies to improve education programs or collaborate with organizations and learners to identify and meet specialized needs.</p>
                        <p class="lead-in">Our expertise includes:</p>
                    </div>
                    <div class="story-img">
                        <img src="https://images.pexels.com/photos/34397466/pexels-photo-34397466.jpeg?auto=compress&cs=tinysrgb&w=1000" data-fallback="images/service/campus.png" style="object-position: center 35%;" alt="Educational Consultancy - Sri Lankan graduates in sarees holding their diplomas">
                    </div>
                </div>
                <ul class="toggle-list">
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Online and Technical Education Support</li>
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Teacher Training and Development</li>
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Developing National and International Partnerships</li>
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Career Advice and Guidance</li>
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Curriculum Development</li>
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Certificate, Diploma, HND, Degree &amp; Master level program development (UGC, TVEC, OTHM, etc)</li>
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Leadership Support for School Administrators</li>
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Institutional Approvals for Educational Organizations (UGC, TVEC, Pearson, OTHM, etc)</li>
                    <li class="toggle-item"><span class="icon"><i class="fa fa-check"></i></span> Advising on Teaching and Learning Processes</li>
                </ul>
            </div>
        </div>

        <!-- CTA -->
        <div class="page-cta reveal">
            <div>
                <h3>Let's talk about your business operations</h3>
                <p>Alex Business Consultancy (Pvt) Ltd &middot; +94 76 803 6368 &middot; info@alexbc.lk</p>
            </div>
            <div class="cta-actions">
                <a href="contact.php" class="abc-btn abc-btn-white">Start a Consultation <i class="fa fa-arrow-right"></i></a>
                <a href="tel:+94768036368" class="abc-btn abc-btn-outline"><i class="fa fa-phone"></i> Call Us</a>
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
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#story">About Us</a></li>
                <li><a href="index.php#comp-offer">Services</a></li>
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
                <p><i class="fa fa-phone"></i> <a href="tel:+94768036368" style="color:inherit;">+94 76 803 6368</a></p>
                <p><i class="fa fa-envelope"></i> <a href="mailto:info@alexbc.lk" style="color:inherit;">info@alexbc.lk</a></p>
                <p><i class="fa fa-globe"></i> <a href="https://www.alexbc.lk" style="color:inherit;">www.alexbc.lk</a></p>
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

        // ----- SECTION SWITCH (no buttons; open a section from the URL, e.g. ...solutions.php#tab2) -----
        var tabPanes = document.querySelectorAll('.tab-pane');
        function showTab(id) {
            var pane = document.getElementById(id);
            if (!pane || !pane.classList.contains('tab-pane')) return false;
            tabPanes.forEach(function(p) { p.classList.toggle('active', p === pane); });
            return true;
        }
        if (location.hash) showTab(location.hash.slice(1));

        // ----- IMAGE FALLBACK (use the original local image if a photo fails to load) -----
        document.querySelectorAll('.story-img img').forEach(function(img) {
            img.addEventListener('error', function() {
                var fb = img.getAttribute('data-fallback');
                if (fb && img.src.indexOf(fb) === -1) { img.src = fb; }
                else { img.style.visibility = 'hidden'; }
            });
        });

        // ----- REVEAL ON SCROLL -----
        var revealItems = document.querySelectorAll('.reveal');
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
        revealItems.forEach(function(item) { observer.observe(item); });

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