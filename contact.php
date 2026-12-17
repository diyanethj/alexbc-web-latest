<?php
// contact.php - Alex Business Consultancy
session_name('alexbc_contact');
session_start();
if (empty($_SESSION['contact_csrf'])) $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
require_once __DIR__ . '/site-db.php';
$socialLinks = ['facebook'=>alex_site_social('social_facebook'),'twitter'=>alex_site_social('social_x'),'linkedin'=>alex_site_social('social_linkedin'),'instagram'=>alex_site_social('social_instagram'),'youtube'=>alex_site_social('social_youtube')];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="title" content="Alex business consultancy">
    <meta name="description" content="Alex business consultancy When your organization is faced with complex business issues that stifle growth, increase costs and introduce new risks, you need more than just best practices or simple point solutions. Profitable long-term growth and value-added insights require rethinking what you do with the resources you have in a strategic manner to drive transformative change.">
    <meta name="keywords" content="Alex business consultancy,ABC,ABC finance,ABC business,ABC business consultancy,ABC consultancy,ABC educational consultancy,operational Consultancy,Alex operational Consultancy,Alex,business consultancy,consultancy,alex,alexbc,business finance solutions,educational solutions,sri lanka business,sri lanka business consultancy,sri lanka consultancy,sri lanka,sri lanka finance,lanka consultancy,lanka business consultancy,lanka business,business solutions,solutions,educational consultancy,consultant,Business consultancy,Management consulting,Strategic planning,Business strategy,Organizational development,Market analysis,Financial advisory,Process optimization,Change management,Performance improvement,Risk management,Growth strategy,Business transformation,Leadership development,Operational efficiency,sri lankan best business consultancy services,best business consultancy services,sri lankan business consultancy services,lankan business consultancy services,lankan best business consultancy services,business consultancy">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="1 days">
    <meta name="author" content="alex">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">
    <meta http-equiv="pragma" content="no-cache">
    <title>Contact Us - Alex Business Consultancy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="shortcut icon" href="images/uploads/Logo/Alexbc Logo.png">
    <style>
        /* ----- RESET & BASE ----- */
        * { margin:0; padding:0; box-sizing:border-box; }
        body#page-top {
            font-family: 'Poppins', sans-serif;
            background: #f5f9fe;
            color: #1e293b;
            line-height: 1.6;
        }
        html, body { overflow-x: clip; }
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
            /* Kandyan diamond lattice, used as a faint background texture */
            --lk-pattern: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 56 56'%3E%3Cg fill='none' stroke='%23E8A317' stroke-opacity='.22' stroke-width='1.2'%3E%3Cpath d='M28 4 52 28 28 52 4 28Z'/%3E%3Cpath d='M28 16 40 28 28 40 16 28Z'/%3E%3Ccircle cx='28' cy='28' r='3'/%3E%3C/g%3E%3C/svg%3E");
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
            background: #fff url('images/uploads/Logo/Alexbc Logo.png') no-repeat center/78%;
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

        /* ----- MOBILE MENU: toggle in the right corner, menu fills the screen below the header ----- */
        @media (max-width: 992px) {
            .hamburger { display: grid; place-items: center; width: 44px; height: 44px; margin: 0 -10px 0 auto; border: 0; background: none; border-radius: 12px; }
            .navbar-compact .container { flex-wrap: nowrap; }
            .navbar-compact .nav-links {
                position: absolute; top: 100%; left: 0; right: 0;
                height: calc(100vh - var(--menu-top, 150px)); height: calc(100dvh - var(--menu-top, 150px));
                display: flex; flex-direction: column; flex-wrap: nowrap; align-items: stretch; gap: 2px;
                padding: 16px 20px 40px; background: #fff; overflow-y: auto;
                opacity: 0; visibility: hidden; transform: translateY(-8px);
                transition: opacity .25s ease, transform .25s ease, visibility .25s;
            }
            .navbar-compact .nav-links.open { opacity: 1; visibility: visible; transform: none; }
            .navbar-compact .nav-links > li { flex: 0 0 auto; }
            .navbar-compact .nav-links > li > a { padding: 13px 16px; font-size: 15px; border-radius: 14px; justify-content: space-between; }
            .navbar-compact .nav-links > li > a.btn-outline { margin: 14px 0 0; justify-content: center; border-radius: 40px; background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary)); border-color: transparent; color: #fff; }
            .navbar-compact .dropdown-menu { position: static; display: none; width: 100%; min-width: 0; padding: 4px 0 8px 12px; background: transparent; border: 0; box-shadow: none; opacity: 1; visibility: visible; transform: none; }
            .navbar-compact .nav-links > li:hover .dropdown-menu { display: none; transform: none; }
            .navbar-compact .nav-links > li.active-dropdown .dropdown-menu { display: block; }
            .navbar-compact .nav-links > li:hover > a i.fa-angle-down { transform: none; }
            .navbar-compact .nav-links > li.active-dropdown > a i.fa-angle-down { transform: rotate(180deg); }
            .navbar-compact .dropdown-menu li a { padding: 10px 16px; font-size: 14px; }
            html.nav-lock { overflow: hidden; }
            html.nav-lock .abc-wa { display: none; }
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

        /* ----- SECTION LOADING ANIMATIONS (a different one for each section; --d is set by the script) ----- */
        .reveal { --ease: cubic-bezier(.22,1,.36,1); }
        /* Hero: waits for the loading screen, then rises in */
        body:not(.ready) .page-hero * { animation-play-state: paused; }
        .page-hero-badge { animation: badgeIn 1s cubic-bezier(.34,1.4,.64,1) .5s both; }
        @keyframes badgeIn { from { opacity: 0; transform: translateY(-50%) scale(.6) rotate(8deg); } to { opacity: 1; transform: translateY(-50%); } }
        /* Contact form: card rises, then the heading and each field slide in one by one */
        .contact-form-wrap.reveal { opacity: 0; transform: translateY(90px); transition: opacity .6s ease var(--d, 0s), transform 1.1s var(--ease) var(--d, 0s); }
        .contact-form-wrap.reveal.is-visible { opacity: 1; transform: none; }
        .contact-form-wrap > *:not(form), .contact-form .form-group, .contact-form .btn-submit { opacity: 0; transform: translateX(-46px); }
        .contact-form-wrap:not(.done) > *:not(form), .contact-form-wrap:not(.done) .form-group, .contact-form-wrap:not(.done) .btn-submit { transition: opacity .7s ease, transform .9s var(--ease); transition-delay: calc(var(--d, 0s) + .3s + var(--n, 0) * .1s); }
        .contact-form-wrap > h3 { --n: 1; } .contact-form-wrap > .line { --n: 2; } .contact-form-wrap > p { --n: 3; }
        .contact-form .form-group:nth-child(1) { --n: 4; } .contact-form .form-group:nth-child(2) { --n: 5; } .contact-form .form-group:nth-child(3) { --n: 6; }
        .contact-form > .form-group { --n: 7 !important; } .contact-form .btn-submit { --n: 8; }
        .contact-form-wrap.is-visible > *:not(form), .contact-form-wrap.is-visible .form-group, .contact-form-wrap.is-visible .btn-submit { opacity: 1; transform: none; }
        .contact-form-wrap.done .btn-submit:hover { transform: translateY(-3px); }
        /* Contact information: card swings open from the right, icons pop in */
        .contact-info-wrap.reveal { opacity: 0; transform: perspective(1200px) rotateY(-55deg); transform-origin: 100% 50%; transition: opacity .6s ease calc(var(--d, 0s) + .15s), transform 1.3s var(--ease) calc(var(--d, 0s) + .15s); }
        .contact-info-wrap.reveal.is-visible { opacity: 1; transform: none; }
        .contact-info-wrap .info-icon { transform: scale(0) rotate(-90deg); transition: transform .8s cubic-bezier(.34,1.56,.64,1) calc(var(--d, 0s) + .7s + var(--n, 0) * .12s); }
        .contact-info-wrap .info-item:nth-child(3) { --n: 1; } .contact-info-wrap .info-item:nth-child(4) { --n: 2; } .contact-info-wrap .info-item:nth-child(5) { --n: 3; }
        .contact-info-wrap.is-visible .info-icon { transform: none; }
        /* Footer: columns come into focus from a blur */
        .abc-footer .reveal { opacity: 0; filter: blur(14px); transition: opacity 1.1s ease var(--d, 0s), filter 1.2s ease var(--d, 0s); }
        .abc-footer .reveal.is-visible { opacity: 1; filter: blur(0); }

        /* ----- PAGE HERO (Colombo skyline) ----- */
        .page-hero {
            width: 100%;
            position: relative;
            overflow: hidden;
            padding: 96px 28px 120px;
            background-color: var(--abc-deep);
            background-image:
                linear-gradient(110deg, rgba(7,28,51,.92) 0%, rgba(4,65,140,.78) 48%, rgba(13,179,164,.28) 100%),
                linear-gradient(0deg, rgba(141,21,58,.35), transparent 45%),
                url('https://images.pexels.com/photos/30129034/pexels-photo-30129034.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=900');
            background-size: cover;
            background-position: center 60%;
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

        /* ----- CONTACT SECTION ----- */
        .contact-section {
            width: 100%;
            padding: 0 28px 90px;
            background: linear-gradient(180deg, #fbf8f1 0%, #eef7f4 100%);
        }
        .contact-section .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 3;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 28px;
            margin-top: -64px;
            align-items: start;
        }
        .contact-form-wrap, .contact-info-wrap {
            position: relative;
            overflow: hidden;
            background: #fff;
            border-radius: 32px;
            border: 1px solid rgba(15,23,42,.08);
            box-shadow: var(--abc-shadow);
        }
        .contact-form-wrap { padding: 44px; }
        .contact-form-wrap:after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 5px;
            background: var(--lk-stripe);
        }
        .abc-lk-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--lk-sand);
            border: 1px solid rgba(232,163,23,.45);
            color: var(--lk-maroon);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .contact-form-wrap h3 {
            font-size: 34px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.03em;
            color: var(--abc-deep);
            margin-bottom: 14px;
        }
        .contact-form-wrap .line {
            position: relative;
            width: 120px;
            height: 4px;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--abc-primary) 0 40%, transparent 40% 60%, var(--abc-secondary) 60% 100%);
            margin: 0 0 22px;
        }
        .contact-form-wrap .line::after {
            content: '';
            position: absolute;
            left: 50%;
            top: 50%;
            width: 12px;
            height: 12px;
            background: var(--lk-gold);
            border: 2px solid var(--lk-maroon);
            transform: translate(-50%, -50%) rotate(45deg);
        }
        .contact-form-wrap p { color: #475569; font-size: 16px; line-height: 1.85; margin-bottom: 26px; }

        .contact-form .form-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .contact-form .form-group { margin-bottom: 16px; position: relative; }
        .contact-form .form-group input,
        .contact-form .form-group textarea {
            width: 100%;
            padding: 15px 18px;
            border: 1px solid var(--abc-border);
            border-radius: 16px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            background: #f8fbff;
            color: #1e293b;
            transition: border-color .3s ease, box-shadow .3s ease, background .3s ease;
        }
        .contact-form .form-group input:focus,
        .contact-form .form-group textarea:focus {
            outline: none;
            background: #fff;
            border-color: var(--abc-primary);
            box-shadow: 0 0 0 4px rgba(13,179,164,.12);
        }
        .contact-form .form-group textarea { height: 170px; resize: vertical; }
        .contact-form .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary));
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 16px 38px rgba(13,179,164,.25);
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .contact-form .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 22px 46px rgba(4,65,140,.30); }

        /* Contact info card */
        .contact-info-wrap { padding: 0 0 28px; }
        .contact-info-wrap .info-head {
            padding: 30px 28px 26px;
            color: #fff;
            background: linear-gradient(120deg, var(--abc-secondary), var(--abc-primary) 70%, var(--lk-tea));
            border-bottom: 4px solid transparent;
            border-image: var(--lk-stripe) 1;
            margin-bottom: 22px;
        }
        .contact-info-wrap h4 { font-size: 22px; font-weight: 800; margin: 0; letter-spacing: -.02em; }
        .contact-info-wrap .info-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            margin: 0 28px 18px;
        }
        .contact-info-wrap .info-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 17px;
            background: linear-gradient(135deg, var(--abc-primary), var(--abc-secondary));
            box-shadow: 0 12px 24px rgba(13,179,164,.22);
        }
        .contact-info-wrap .info-icon.lk-tea { background: linear-gradient(135deg, #2f9e57, var(--lk-tea)); box-shadow: 0 12px 24px rgba(0,83,78,.22); }
        .contact-info-wrap .info-icon.lk-gold { background: linear-gradient(135deg, var(--lk-gold), var(--lk-maroon)); box-shadow: 0 12px 24px rgba(141,21,58,.2); }
        .contact-info-wrap .label {
            font-weight: 800;
            font-size: 12px;
            color: var(--abc-muted);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 2px;
        }
        .contact-info-wrap .value { font-size: 15px; font-weight: 600; color: #1e293b; line-height: 1.6; }
        .contact-info-wrap .value a { color: var(--abc-secondary); }
        .contact-info-wrap .value a:hover { color: var(--abc-primary); }
        .contact-info-wrap .social-links-wrap {
            margin: 22px 28px 0;
            padding-top: 20px;
            border-top: 1px solid var(--abc-border);
        }
        .contact-info-wrap .social-links-wrap .social-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            align-items: center;
            justify-content: center;
            color: #fff;
            margin: 0 6px 6px 0;
            font-size: 16px;
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .contact-info-wrap .social-links-wrap .social-icon:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,.15); }
        .social-icon.facebook { background: #3b5998; }
        .social-icon.twitter { background: #1da1f2; }
        .social-icon.linkedin { background: #0077b5; }
        .social-icon.instagram { background: #e4405f; }
        .social-icon.youtube { background: #cd201f; }

        /* Alert messages */
        .alert { padding: 14px 20px; border-radius: 16px; margin-bottom: 20px; font-weight: 600; }
        .alert-success { background: #e8f7ee; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #fbe9eb; color: #721c24; border: 1px solid #f5c6cb; }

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
            background: linear-gradient(120deg, var(--abc-secondary), var(--abc-primary) 70%, var(--lk-tea));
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
            .contact-grid { grid-template-columns: 1fr; }
            .contact-form .form-row { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .page-hero { padding: 60px 16px 100px; }
            .page-hero .page-hero-text { font-size: 15px; }
            .contact-section { padding: 0 16px 60px; }
            .contact-form-wrap { padding: 30px 18px; border-radius: 24px; }
            .contact-info-wrap { border-radius: 24px; }
            .contact-form-wrap h3 { font-size: 26px; }
            .contact-form-wrap p { font-size: 15px; }
            .contact-form .form-row { grid-template-columns: 1fr; gap: 0; }
            .contact-form .btn-submit { width: 100%; justify-content: center; }
            .abc-wa .button-text { display: none; }
            .abc-wa { padding: 8px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *:before, *:after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
            .reveal, .reveal * { opacity: 1 !important; transform: none !important; clip-path: none !important; filter: none !important; }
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
<a href="<?= alex_site_h($socialLinks['facebook']) ?>" target="_blank" rel="noopener"><i class="fa fa-facebook"></i></a>
<a href="<?= alex_site_h($socialLinks['twitter']) ?>" target="_blank" rel="noopener"><i class="fa fa-twitter"></i></a>
<a href="<?= alex_site_h($socialLinks['linkedin']) ?>" target="_blank" rel="noopener"><i class="fa fa-linkedin"></i></a>
<a href="<?= alex_site_h($socialLinks['instagram']) ?>" target="_blank" rel="noopener"><i class="fa fa-instagram"></i></a>
<a href="<?= alex_site_h($socialLinks['youtube']) ?>" target="_blank" rel="noopener"><i class="fa fa-youtube-play"></i></a>
        </div>
    </div>
</div>

<!-- HEADER -->
<header class="navbar-compact">
    <div class="container">
        <a href="index.php" class="brand" style="text-decoration:none;">
            <img src="images/uploads/Logo/Alexbc Logo.png" alt="ABC Logo">
            <div>Alex<span>BC</span></div>
        </a>
        <button type="button" class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="navLinks"><i class="fa fa-bars"></i></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">HOME</a></li>
            <li class="has-dropdown">
                <a href="#" class="dropdown-toggle">CONSULTANCY <i class="fa fa-angle-down"></i></a>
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
        <h1>Contact <span>Us</span></h1>
        <p class="page-hero-text">Get in touch with our experienced team</p>
        <div class="breadcrumb">
            <a href="index.php"><i class="fa fa-home"></i> Home</a>
            <span class="sep"><i class="fa fa-diamond"></i></span>
            <span class="current">Contact</span>
        </div>
        <div class="page-hero-badge">
            <i class="fa fa-comments"></i>
            <strong>Let's Talk</strong>
            <span>Call, email or message us on WhatsApp</span>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section" id="contact">
    <div class="container">
        <div class="contact-grid">

            <!-- Left: Contact Form -->
            <div class="contact-form-wrap reveal">
                <span class="abc-lk-chip"><i class="fa fa-paper-plane"></i> Send us a message</span>
                <h3>Contact our experienced team</h3>
                <div class="line"></div>
                <p>You can get in touch with us for your queries. You are free to call us or write to us. Just drop an e-mail with your question, we will assure you that your queries will be replied instantaneously. Our courteous staff will assist you and at your services at all times.</p>

                <!-- Alert messages -->
                <?php if (isset($_GET['status'])): ?>
                    <?php if ($_GET['status'] == 'success'): ?>
                        <div class="alert alert-success">Your message has been sent successfully!</div>
                    <?php elseif ($_GET['status'] == 'error'): ?>
                        <div class="alert alert-danger">There was an error sending your message. Please try again.</div>
                    <?php endif; ?>
                <?php endif; ?>

                <form class="contact-form" action="send_mail.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['contact_csrf'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <input type="text" name="name" id="name" required placeholder="Full Name" class="form-control">
                        </div>
                        <div class="form-group">
                            <input type="text" name="phone_no" id="phone_no" required placeholder="Phone Number" class="form-control">
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" id="email" required placeholder="Email" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <textarea name="message" id="message" required placeholder="Message"></textarea>
                    </div>
                    <button class="btn-submit" type="submit">Send Message <i class="fa fa-arrow-right"></i></button>
                </form>
            </div>

            <!-- Right: Contact Info -->
            <div class="contact-info-wrap reveal">
                <div class="info-head">
                    <h4>Contact Information</h4>
                </div>

                <div class="info-item">
                    <span class="info-icon"><i class="fa fa-home"></i></span>
                    <div>
                        <div class="label">Personal Address</div>
                        <div class="value">23B, C.S.A.Perera Mawatha, Uyana, Moratuwa, Colombo, Sri Lanka</div>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon lk-tea"><i class="fa fa-building"></i></span>
                    <div>
                        <div class="label">Office Address</div>
                        <div class="value">No: 388/1B, Kaduwela Road, Malabe, Sri Lanka</div>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon lk-gold"><i class="fa fa-phone"></i></span>
                    <div>
                        <div class="label">Phone</div>
                        <div class="value"><a href="tel:+94768036368">+94 76 803 6368</a></div>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon"><i class="fa fa-envelope"></i></span>
                    <div>
                        <div class="label">Email</div>
                        <div class="value"><a href="mailto:alex@alexbc.lk">alex@alexbc.lk</a></div>
                    </div>
                </div>

                <div class="social-links-wrap">
                    <div class="label" style="margin-bottom:10px;">Follow Us</div>
<a href="<?= alex_site_h($socialLinks['facebook']) ?>" class="social-icon facebook" target="_blank" rel="noopener"><i class="fa fa-facebook"></i></a>
<a href="<?= alex_site_h($socialLinks['twitter']) ?>" class="social-icon twitter" target="_blank" rel="noopener"><i class="fa fa-twitter"></i></a>
<a href="<?= alex_site_h($socialLinks['linkedin']) ?>" class="social-icon linkedin" target="_blank" rel="noopener"><i class="fa fa-linkedin"></i></a>
<a href="<?= alex_site_h($socialLinks['instagram']) ?>" class="social-icon instagram" target="_blank" rel="noopener"><i class="fa fa-instagram"></i></a>
<a href="<?= alex_site_h($socialLinks['youtube']) ?>" class="social-icon youtube" target="_blank" rel="noopener"><i class="fa fa-youtube-play"></i></a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="abc-footer" id="footer">
    <div class="container">
        <div>
            <div class="footer-brand">
                <img src="images/uploads/Logo/Alexbc Logo.png" alt="ABC Logo">
                <div>Alex<span>BC</span></div>
            </div>
            <p style="margin-top: 12px; font-size: 0.85rem; color: rgba(255,255,255,0.6); max-width: 300px;">
                Alex Business Consultancy (Pvt) Ltd provides integrated business finance consulting, strategy, operations, digital transformation, and sustainability solutions.
            </p>
        </div>
        <div>
            <h5>Quick Links</h5>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="index.php#comp-offer">Services</a></li>
                <li><a href="our-team.php">Our Team</a></li>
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
<a href="<?= alex_site_h($socialLinks['facebook']) ?>" target="_blank" rel="noopener"><i class="fa fa-facebook"></i></a>
<a href="<?= alex_site_h($socialLinks['twitter']) ?>" target="_blank" rel="noopener"><i class="fa fa-twitter"></i></a>
<a href="<?= alex_site_h($socialLinks['linkedin']) ?>" target="_blank" rel="noopener"><i class="fa fa-linkedin"></i></a>
<a href="<?= alex_site_h($socialLinks['instagram']) ?>" target="_blank" rel="noopener"><i class="fa fa-instagram"></i></a>
<a href="<?= alex_site_h($socialLinks['youtube']) ?>" target="_blank" rel="noopener"><i class="fa fa-youtube-play"></i></a>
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

        // ----- PRELOADER, then the page animates in -----
        var started = false;
        function begin() {
            if (started) return; started = true;
            document.getElementById('preloader').classList.add('hidden');
            document.body.classList.add('ready');
            setTimeout(startReveal, 350);
        }
        window.addEventListener('load', function() { setTimeout(begin, 450); });
        setTimeout(begin, 3000); // never leave the visitor waiting on a slow image

        // ----- SECTION LOADING ANIMATIONS (styles are in the CSS) -----
        document.querySelectorAll('.abc-footer .container > div').forEach(function(el) { el.classList.add('reveal'); });
        var observer = new IntersectionObserver(function(entries) {
            var batch = entries.filter(function(en) { return en.isIntersecting; });
            batch.sort(function(a, b) { return a.boundingClientRect.top - b.boundingClientRect.top || a.boundingClientRect.left - b.boundingClientRect.left; });
            batch.forEach(function(en, k) {
                var el = en.target;
                el.style.setProperty('--d', (k * 0.12).toFixed(2) + 's');
                el.classList.add('is-visible');
                setTimeout(function() { el.classList.add('done'); }, k * 120 + 2400);
                observer.unobserve(el);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
        function startReveal() {
            document.querySelectorAll('.reveal').forEach(function(item) { observer.observe(item); });
        }

        // ----- HEADER SHADOW -----
        var header = document.querySelector('.navbar-compact');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 30) {
                header.style.boxShadow = '0 8px 30px rgba(0,0,0,0.06)';
            } else {
                header.style.boxShadow = 'none';
            }
        });

        // ----- MOBILE MENU -----
        var nav = document.getElementById('navLinks'), burger = document.getElementById('hamburger');
        var dropdowns = document.querySelectorAll('.has-dropdown');
        function isMobile() { return window.innerWidth <= 992; }
        function closeDropdowns() { dropdowns.forEach(function(d) { d.classList.remove('active-dropdown'); }); }
        function measureMenu() { document.body.style.setProperty('--menu-top', Math.round(header.getBoundingClientRect().bottom) + 'px'); }
        function setNav(open) {
            if (open) measureMenu(); else closeDropdowns();
            nav.classList.toggle('open', open);
            document.documentElement.classList.toggle('nav-lock', open);
            burger.setAttribute('aria-expanded', open);
            burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            burger.innerHTML = open ? '<i class="fa fa-times"></i>' : '<i class="fa fa-bars"></i>';
        }
        burger.addEventListener('click', function() { setNav(!nav.classList.contains('open')); });
        document.querySelectorAll('.dropdown-toggle').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                if (isMobile()) link.parentElement.classList.toggle('active-dropdown');
            });
        });
        document.querySelectorAll('.nav-links a:not(.dropdown-toggle)').forEach(function(link) {
            link.addEventListener('click', function() { setNav(false); });
        });
        document.addEventListener('keydown', function(e) { if (e.key === 'Escape') setNav(false); });
        window.addEventListener('resize', function() { if (!isMobile()) setNav(false); else if (nav.classList.contains('open')) measureMenu(); });
    })();
</script>
</body>
</html>
