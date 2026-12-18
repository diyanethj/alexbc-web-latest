<?php
require_once __DIR__ . '/site-db.php';
// administrative-&-operational-consultancy-&-solutions.php - Alex Business Consultancy (Pvt) Ltd
// Edit the details below once; they are reused across the page.
$site = [
    'name'      => 'Alex Business Consultancy (Pvt) Ltd',
    'url'       => 'https://www.alexbc.lk',
    'email'     => 'info@alexbc.lk',
    'phone'     => '+94 76 803 6368',
    'phone_raw' => '+94768036368',
    'wa'        => '94768036368',
    'city'      => 'Colombo, Sri Lanka',
    'logo'      => 'images/uploads/Logo/Alexbc Logo.png',
    'social'    => [
        'facebook-f'  => '#',
        'x-twitter'   => '#',
        'linkedin-in' => '#',
        'instagram'   => '#',
        'youtube'     => '#',
    ],
];
$year = date('Y');
function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
$waText = rawurlencode('Hey, can I know about your consultancy services?');
$consultancyServiceGroups = ['finance'=>[], 'operations'=>[], 'education'=>[]];
foreach (alex_consultancy_services() as $service) $consultancyServiceGroups[$service['service_group']][] = $service;
$pageUrl = $site['url'] . '/administrative-%26-operational-consultancy-%26-solutions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrative &amp; Operational Consultancy &amp; Solutions | Alex Business Consultancy</title>
    <meta name="description" content="When your organization is faced with complex business issues that stifle growth, increase costs and introduce new risks, Alex Business Consultancy delivers integrated administrative and operational consultancy and solutions in Sri Lanka.">
    <meta name="keywords" content="operational consultancy, administrative consultancy, project management, supply chain management, quality control, human resources, business setup, systems implementation, Alex Business Consultancy, AlexBC, Sri Lanka">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Alex Business Consultancy">
    <meta name="theme-color" content="#04418C">
    <link rel="canonical" href="<?= e($pageUrl) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:title" content="Administrative &amp; Operational Consultancy &amp; Solutions | AlexBC">
    <meta property="og:description" content="Planning, project management, supply chain, quality, HR and business setup support from Alex Business Consultancy, Colombo.">
    <meta property="og:url" content="<?= e($pageUrl) ?>">
    <meta property="og:image" content="<?= e($site['url']) ?>/images/uploads/Logo/Alexbc%20Logo.png">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="<?= e($site['logo']) ?>">
    <link rel="apple-touch-icon" href="<?= e($site['logo']) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.pexels.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">

    <style>
        /* =========================================================
           TOKENS
           ========================================================= */
        :root {
            --primary: #0DB3A4;
            --primary-600: #0a9a8d;
            --secondary: #04418C;
            --deep: #071C33;
            --deep-2: #0b2744;
            --accent: #4fd1c5;
            --tea: #1f5f3a;
            --tea-soft: #e8f3ea;
            --gold: #d9a441;
            --sand: #fbf7ef;
            --ink: #0f1f33;
            --text: #334155;
            --muted: #64748b;
            --line: rgba(15, 31, 51, .09);
            --bg: #f6f9fc;
            --white: #fff;
            --grad: linear-gradient(135deg, var(--primary), var(--secondary));
            --shadow-sm: 0 4px 14px rgba(7, 28, 51, .06);
            --shadow: 0 18px 50px rgba(7, 28, 51, .10);
            --shadow-lg: 0 30px 80px rgba(7, 28, 51, .18);
            --r-sm: 12px;
            --r: 20px;
            --r-lg: 28px;
            --container: 1280px;
            --font: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            --display: 'Fraunces', Georgia, serif;
            --header-h: 72px;
        }

        /* =========================================================
           BASE
           ========================================================= */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: calc(var(--header-h) + 12px); }
        html, body { overflow-x: clip; }
        body {
            font-family: var(--font);
            font-size: 16px;
            line-height: 1.65;
            color: var(--text);
            background: var(--bg);
            -webkit-font-smoothing: antialiased;
        }
        img { max-width: 100%; display: block; }
        a { color: inherit; text-decoration: none; transition: color .2s, background .2s, transform .2s, box-shadow .2s; }
        ul { list-style: none; }
        button { font: inherit; cursor: pointer; border: 0; background: none; }
        h1, h2, h3, h4 { color: var(--ink); line-height: 1.15; letter-spacing: -.02em; }
        .container { width: 100%; max-width: var(--container); margin: 0 auto; padding: 0 24px; }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
        .skip-link {
            position: absolute; left: 16px; top: -60px; z-index: 100000;
            background: var(--deep); color: #fff; padding: 10px 16px; border-radius: 10px; font-weight: 700;
        }
        .skip-link:focus { top: 12px; }
        :focus-visible { outline: 3px solid var(--accent); outline-offset: 3px; border-radius: 6px; }

        /* =========================================================
           BUTTONS & SHARED
           ========================================================= */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 14px 26px; border-radius: 999px; font-weight: 700; font-size: 15px;
            border: 1.5px solid transparent; white-space: nowrap;
        }
        .btn-primary { background: var(--grad); color: #fff; box-shadow: 0 14px 30px rgba(13, 179, 164, .28); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 20px 40px rgba(13, 179, 164, .35); }
        .btn-ghost { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.35); backdrop-filter: blur(10px); }
        .btn-ghost:hover { background: #fff; color: var(--secondary); }
        .btn-light { background: #fff; color: var(--secondary); }
        .btn-light:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .btn-tea { background: var(--tea); color: #fff; }
        .btn-tea:hover { background: #174a2d; transform: translateY(-2px); }
        .btn-outline { border-color: var(--line); color: var(--ink); background: #fff; }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); }

        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 12.5px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase;
            color: var(--primary);
        }
        .eyebrow::before { content: ''; width: 22px; height: 2px; background: currentColor; border-radius: 2px; }
        .section { padding: 110px 0; }
        .section-head { max-width: 720px; margin: 0 auto 56px; text-align: center; }
        .section-head h2 { font-size: clamp(30px, 4vw, 46px); font-weight: 800; margin: 12px 0 14px; }
        .section-head h2 em { font-family: var(--display); font-style: italic; font-weight: 600; color: var(--secondary); }
        .section-head p { color: var(--muted); font-size: 17px; }

        /* =========================================================
           SECTION LOADING ANIMATIONS (a different one for each section)
           Hero   : headline lines slide up (see "hero entrance")
           Intro  : card floats up, photo wipes open from the top, text slides in from the left
           Offer  : boxes drop in from above and settle, icons turn like gears
           CTA    : banner sweeps across from the left, text and buttons follow
           Footer : columns come into focus from a blur
           --d is the start delay, set by the script
           ========================================================= */
        .reveal { --ease: cubic-bezier(.22,1,.36,1); }

        /* 01 Intro */
        .intro-card.reveal { opacity: 0; transform: translateY(90px); transition: opacity .7s ease var(--d, 0s), transform 1.1s var(--ease) var(--d, 0s); }
        .intro-card.reveal.is-visible { opacity: 1; transform: none; }
        .intro-card .story-img { clip-path: inset(0 0 100% 0 round 28px); transition: clip-path 1.5s cubic-bezier(.65,0,.2,1) calc(var(--d, 0s) + .35s); }
        .intro-card.is-visible .story-img { clip-path: inset(0 0 0 0 round 28px); }
        .intro-card.done .story-img { clip-path: none; }
        .intro-text > * { opacity: 0; transform: translateX(-50px); transition: opacity .8s ease, transform 1s var(--ease); transition-delay: calc(var(--d, 0s) + .35s + var(--n, 0) * .12s); }
        .intro-text > :nth-child(2) { --n: 1; } .intro-text > :nth-child(3) { --n: 2; } .intro-text > :nth-child(4) { --n: 3; } .intro-text > :nth-child(5) { --n: 4; }
        .intro-text > .heading-border { transform: scaleX(0); transform-origin: 0 50%; }
        .intro-card.is-visible .intro-text > * { opacity: 1; transform: none; }

        /* 02 What we offer */
        .offer-head.reveal > * { clip-path: inset(0 100% -20% 0); transition: clip-path 1.1s cubic-bezier(.77,0,.18,1) var(--d, 0s); }
        .offer-head.reveal > h2 { transition-delay: calc(var(--d, 0s) + .15s); }
        .offer-head.is-visible > * { clip-path: inset(0 -5% -20% 0); }
        .toggle-item.reveal:not(.done) { transition-timing-function: ease, cubic-bezier(.34,1.4,.64,1), ease, ease; }
        .toggle-item.reveal:not(.is-visible) { opacity: 0; transform: translateY(-120px) rotate(-4deg); }
        .toggle-item.reveal .icon { transition: transform .9s cubic-bezier(.34,1.56,.64,1) calc(var(--d, 0s) + .45s); }
        .toggle-item.reveal:not(.is-visible) .icon { transform: rotate(-360deg); }

        /* 03 Call to action */
        .cta-reveal .page-cta { clip-path: inset(0 100% 0 0 round 36px); transition: clip-path 1.3s cubic-bezier(.77,0,.18,1) var(--d, 0s); }
        .cta-reveal.is-visible .page-cta { clip-path: inset(-110px -110px -110px -110px round 36px); }
        .cta-reveal .page-cta h2, .cta-reveal .page-cta p, .cta-reveal .cta-actions .btn { opacity: 0; transform: translateY(34px); }
        .cta-reveal:not(.done) .page-cta h2, .cta-reveal:not(.done) .page-cta p, .cta-reveal:not(.done) .cta-actions .btn { transition: opacity .7s ease, transform .9s cubic-bezier(.34,1.4,.64,1); transition-delay: calc(var(--d, 0s) + .7s); }
        .cta-reveal:not(.done) .page-cta p { transition-delay: calc(var(--d, 0s) + .82s); }
        .cta-reveal:not(.done) .cta-actions .btn { transition-delay: calc(var(--d, 0s) + .94s); }
        .cta-reveal:not(.done) .cta-actions .btn + .btn { transition-delay: calc(var(--d, 0s) + 1.06s); }
        .cta-reveal.is-visible .page-cta h2, .cta-reveal.is-visible .page-cta p, .cta-reveal.is-visible .cta-actions .btn { opacity: 1; transform: none; }
        .cta-reveal.done .cta-actions .btn-light:hover { transform: translateY(-2px); }

        /* 04 Footer */
        .footer .reveal { opacity: 0; filter: blur(14px); transition: opacity 1.1s ease var(--d, 0s), filter 1.2s ease var(--d, 0s); }
        .footer .reveal.is-visible { opacity: 1; filter: blur(0); }
        .footer-bottom.reveal { border-top-color: transparent; position: relative; }
        .footer-bottom.reveal::before { content: ''; position: absolute; left: 0; right: 0; top: -1px; height: 1px; background: rgba(255,255,255,.14); transform: scaleX(0); transform-origin: 0 50%; transition: transform 1.6s var(--ease) var(--d, 0s); }
        .footer-bottom.is-visible::before { transform: none; }

        /* =========================================================
           SCROLL PROGRESS
           ========================================================= */
        #scroll-progress {
            position: fixed; top: 0; left: 0; height: 3px; width: 100%;
            transform-origin: 0 50%; transform: scaleX(0);
            background: var(--grad); z-index: 100001;
        }

        /* =========================================================
           TOP BAR
           ========================================================= */
        .top-bar { background: var(--deep); color: rgba(255,255,255,.72); font-size: 13px; }
        .top-bar .container { display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 40px; flex-wrap: wrap; }
        .top-bar .info { display: flex; gap: 22px; flex-wrap: wrap; align-items: center; }
        .top-bar .info a, .top-bar .info span { display: inline-flex; align-items: center; gap: 8px; }
        .top-bar .info i { color: var(--accent); font-size: 12px; }
        .top-bar a:hover { color: #fff; }
        .social { display: flex; gap: 6px; }
        .social a {
            width: 30px; height: 30px; display: grid; place-items: center; border-radius: 50%;
            color: rgba(255,255,255,.65); font-size: 13px;
        }
        .social a:hover { background: rgba(255,255,255,.1); color: #fff; }

        /* =========================================================
           HEADER
           ========================================================= */
        .site-header {
            position: sticky; top: 0; z-index: 1000;
            background: rgba(255,255,255,.88);
            backdrop-filter: saturate(1.6) blur(16px); -webkit-backdrop-filter: saturate(1.6) blur(16px);
            border-bottom: 1px solid transparent;
            transition: box-shadow .3s, border-color .3s;
        }
        .site-header.scrolled { box-shadow: 0 10px 30px rgba(7,28,51,.07); border-color: var(--line); }
        .site-header .container { display: flex; align-items: center; justify-content: space-between; height: var(--header-h); gap: 20px; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 21px; color: var(--deep); letter-spacing: -.02em; }
        .brand img { height: 44px; width: auto; border-radius: 10px; }
        .brand b { color: var(--primary); font-weight: 800; }
        .brand small { display: block; font-size: 10.5px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--muted); line-height: 1; margin-top: 3px; }

        .nav { display: flex; align-items: center; gap: 4px; }
        .nav > li { position: relative; }
        .nav > li > a, .nav > li > button {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 14px; border-radius: 999px;
            font-size: 14px; font-weight: 600; color: var(--ink);
        }
        .nav > li > a:hover, .nav > li > button:hover, .nav > li > a.active { color: var(--secondary); background: rgba(13,179,164,.09); }
        .nav .chev { font-size: 10px; transition: transform .25s; }
        .dropdown {
            position: absolute; top: calc(100% + 8px); left: 0; min-width: 320px;
            background: #fff; border: 1px solid var(--line); border-radius: var(--r);
            box-shadow: var(--shadow-lg); padding: 10px;
            opacity: 0; visibility: hidden; transform: translateY(8px); transition: .22s ease;
        }
        .dropdown::before { content: ''; position: absolute; left: 0; right: 0; top: -12px; height: 12px; }
        .has-dropdown:hover .dropdown, .has-dropdown:focus-within .dropdown, .has-dropdown.open .dropdown { opacity: 1; visibility: visible; transform: none; }
        .has-dropdown:hover .chev, .has-dropdown.open .chev { transform: rotate(180deg); }
        .dropdown a { display: flex; gap: 12px; align-items: flex-start; padding: 12px; border-radius: 14px; }
        .dropdown a:hover { background: var(--bg); }
        .dropdown .ico { flex: 0 0 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; background: rgba(13,179,164,.1); color: var(--primary); }
        .dropdown strong { display: block; color: var(--ink); font-size: 14px; line-height: 1.3; }
        .dropdown span { display: block; color: var(--muted); font-size: 12.5px; line-height: 1.4; margin-top: 2px; }
        .nav-cta { margin-left: 8px; padding: 11px 20px !important; font-size: 14px !important; }
        .nav > li > a.nav-cta, .nav > li > a.nav-cta:hover { color: #fff; background: var(--grad); }
        .menu-toggle { display: none; width: 44px; height: 44px; border-radius: 12px; font-size: 20px; color: var(--deep); }
        .menu-toggle:hover { background: var(--bg); }

        /* =========================================================
           TICKER
           ========================================================= */
        .ticker { background: var(--grad); color: #fff; overflow: hidden; padding: 14px 0; }
        .ticker-track { display: flex; width: max-content; animation: ticker 36s linear infinite; }
        .ticker:hover .ticker-track { animation-play-state: paused; }
        .ticker-item { display: flex; align-items: center; gap: 12px; padding: 0 34px; font-weight: 700; font-size: 14.5px; white-space: nowrap; }
        .ticker-item i { color: #ffe08a; }
        @keyframes ticker { to { transform: translateX(-50%); } }

        /* =========================================================
           FOOTER
           ========================================================= */
        .footer { background: var(--deep); color: rgba(255,255,255,.65); padding-top: 76px; font-size: 14.5px; position: relative; }
        .footer-grid { display: grid; grid-template-columns: 1.6fr 1fr 1fr 1.2fr; gap: 40px; padding-bottom: 50px; }
        .footer .brand { color: #fff; }
        .footer .brand small { color: rgba(255,255,255,.5); }
        .footer-about { margin: 18px 0 22px; max-width: 340px; }
        .footer h4 { color: #fff; font-size: 15px; font-weight: 700; margin-bottom: 18px; }
        .footer ul li { margin-bottom: 10px; }
        .footer ul a:hover { color: #fff; padding-left: 4px; }
        .footer-contact li { display: flex; gap: 12px; align-items: flex-start; }
        .footer-contact i { color: var(--accent); margin-top: 5px; width: 16px; }
        .footer .social a { width: 38px; height: 38px; background: rgba(255,255,255,.06); }
        .footer .social a:hover { background: var(--primary); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.08); padding: 22px 0; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 13px; }
        .footer-bottom a { text-decoration: underline; text-underline-offset: 3px; }
        .footer-bottom a:hover { color: #fff; }

        /* =========================================================
           FLOATING: WHATSAPP, BACK TO TOP, COOKIE
           ========================================================= */
        .wa-float {
            position: fixed; right: 20px; bottom: 20px; z-index: 9999;
            display: inline-flex; align-items: center; gap: 10px; padding: 12px 20px 12px 14px;
            border-radius: 999px; background: #25D366; color: #fff; font-weight: 700; font-size: 15px;
            box-shadow: 0 14px 34px rgba(37,211,102,.4);
        }
        .wa-float i { font-size: 26px; }
        .wa-float:hover { transform: translateY(-3px); background: #1ebe5b; }
        .wa-float::before { content: ''; position: absolute; inset: 0; border-radius: inherit; box-shadow: 0 0 0 0 rgba(37,211,102,.55); animation: waPing 2.4s infinite; }
        @keyframes waPing { 70% { box-shadow: 0 0 0 16px rgba(37,211,102,0); } 100% { box-shadow: 0 0 0 0 rgba(37,211,102,0); } }
        .to-top {
            position: fixed; right: 24px; bottom: 92px; z-index: 9998; width: 46px; height: 46px; border-radius: 50%;
            background: #fff; color: var(--secondary); box-shadow: var(--shadow); display: grid; place-items: center;
            opacity: 0; visibility: hidden; transform: translateY(10px); transition: .3s;
        }
        .to-top.show { opacity: 1; visibility: visible; transform: none; }
        .to-top:hover { background: var(--secondary); color: #fff; }


        /* =========================================================
           PRELOADER
           ========================================================= */
        .preloader {
            position: fixed; inset: 0; z-index: 100002; display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: radial-gradient(circle at 25% 20%, rgba(79,209,197,.35), transparent 35%), var(--grad);
            transition: opacity .5s ease, visibility .5s ease;
        }
        .preloader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
        .loader-logo { width: 100px; height: 100px; border-radius: 26px; background: #fff url('images/uploads/Logo/Alexbc Logo.png') no-repeat center/76%; box-shadow: 0 20px 55px rgba(0,0,0,.25); animation: logoFloat 1.6s ease-in-out infinite; }
        .loader-text { margin-top: 18px; color: #fff; font-weight: 600; letter-spacing: .04em; }
        @keyframes logoFloat { 50% { transform: translateY(-8px) scale(1.04); } }

        /* Custom cursor (mouse only) */
        .c-dot, .c-ring { position: fixed; top: 0; left: 0; z-index: 100003; pointer-events: none; border-radius: 50%; transform: translate(-50%, -50%); opacity: 0; }
        body.has-cursor .c-dot, body.has-cursor .c-ring { opacity: 1; }
        body.has-cursor, body.has-cursor a, body.has-cursor button { cursor: none; }
        .c-dot { width: 7px; height: 7px; background: var(--primary); }
        .c-ring { width: 38px; height: 38px; border: 1.5px solid rgba(13,179,164,.55); display: grid; place-items: center; font-size: 12px; font-weight: 800; color: #fff; transition: width .35s cubic-bezier(.16,.84,.44,1), height .35s cubic-bezier(.16,.84,.44,1), background .35s, border-color .35s; }
        .c-ring span { opacity: 0; transition: opacity .2s; white-space: nowrap; }
        .c-ring.big { width: 88px; height: 88px; background: var(--primary); border-color: var(--primary); }
        .c-ring.big span { opacity: 1; }

        /* Section indicator (bottom-left) */
        .hud {
            position: fixed; left: 22px; bottom: 22px; z-index: 900; pointer-events: none;
            display: flex; align-items: baseline; gap: 10px; padding: 8px 16px; border-radius: 999px;
            background: rgba(255,255,255,.88); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            box-shadow: var(--shadow); border: 1px solid var(--line);
            font-size: 11px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: var(--muted);
            opacity: 0; transition: opacity .6s;
        }
        body.ready .hud { opacity: 1; }
        .hud b { font-size: 20px; line-height: 1; letter-spacing: -.03em; color: var(--primary); font-variant-numeric: tabular-nums; }
        .hud span { transition: opacity .3s; }

        /* Header shrinks on scroll */
        .site-header .container { transition: height .35s ease; }
        .site-header.scrolled .container { height: 62px; }
        .site-header .brand img { transition: height .35s ease; }
        .site-header.scrolled .brand img { height: 38px; }

        /* =========================================================
           FULL-SCREEN SECTIONS, EACH WITH ITS OWN TRANSITION (desktop)
           ========================================================= */
        body.fp { overflow: hidden; height: 100vh; }
        .fp .fp-slide {
            position: fixed; inset: 0; z-index: 1;
            overflow-y: auto; overflow-x: hidden; overscroll-behavior: contain; scrollbar-width: none;
            display: flex; flex-direction: column; padding-top: 62px; background: var(--bg);
            visibility: hidden;
        }
        .fp .fp-slide::-webkit-scrollbar { display: none; }
        .fp .fp-slide.active { visibility: visible; z-index: 3; }
        .fp .fp-slide.leaving { visibility: visible; z-index: 2; } /* stays underneath while the next one opens */
        .fp .fp-slide.entering { animation: 1.2s cubic-bezier(.77,0,.18,1) backwards; }
        .fp .fp-first.entering { animation-name: inZoom; }
        .fp .fp-intro.entering { animation-name: inRise; }
        .fp .fp-white.entering { animation-name: inDoors; }
        .fp .fp-cta.entering   { animation-name: inCurtain; }
        .fp .fp-dark.entering  { animation-name: inDiagonal; }
        @keyframes inZoom     { from { opacity: 0; transform: scale(1.08); } }
        @keyframes inRise     { from { transform: translateY(100%); } }
        @keyframes inDoors    { from { clip-path: inset(0 50% 0 50%); } to { clip-path: inset(0 0 0 0); } }
        @keyframes inCurtain  { from { clip-path: inset(0 100% 0 0); } to { clip-path: inset(0 0 0 0); } }
        @keyframes inDiagonal { from { clip-path: polygon(0 100%, 0 100%, 0 100%); } to { clip-path: polygon(0 -100%, 200% 100%, 0 100%); } }
        .fp .fp-slide > :first-child { margin-top: auto; }
        .fp .fp-slide > :last-child { margin-bottom: auto; }
        .fp .fp-slide.fp-first { padding-top: var(--chrome, 112px); }
        .fp .fp-first > :first-child { margin-top: 0; }
        .fp .fp-white { background: #fff; }
        .fp .fp-svc { background: linear-gradient(180deg, #f5f9fe 0%, #eef7f4 100%); }
        .fp .fp-dark { background: var(--deep); }

        /* fixed top bar + header; top bar slides away after the banner */
        .fp .top-bar { position: fixed; top: 0; left: 0; right: 0; z-index: 1001; transition: transform .5s ease; }
        .fp .site-header { position: fixed; top: var(--tb, 40px); left: 0; right: 0; transition: top .5s ease, box-shadow .3s, border-color .3s; }
        .fp.fp-down .top-bar { transform: translateY(-100%); }
        .fp.fp-down .site-header { top: 0; }


        /* =========================================================
           PAGE HERO
           ========================================================= */
        .page-hero { position: relative; overflow: hidden; isolation: isolate; color: #fff; background: var(--deep); display: flex; flex-direction: column; justify-content: center; min-height: min(80vh, 720px); }
        .page-hero-bg {
            position: absolute; inset: 0; z-index: -2;
            background: url('https://images.pexels.com/photos/7580645/pexels-photo-7580645.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080') center 40% / cover no-repeat;
            transform: scale(1.12); transition: transform 7s ease-out;
        }
        body.ready .page-hero-bg { transform: scale(1); }
        .page-hero::after {
            content: ''; position: absolute; inset: 0; z-index: -1;
            background:
                linear-gradient(100deg, rgba(7,28,51,.95) 0%, rgba(7,28,51,.82) 40%, rgba(4,65,140,.5) 72%, rgba(13,179,164,.18) 100%),
                linear-gradient(to top, rgba(7,28,51,.55), transparent 45%);
        }
        .page-hero .container { display: grid; grid-template-columns: 1.4fr .8fr; gap: 48px; align-items: center; padding-top: 80px; padding-bottom: 130px; }
        .hero-chip {
            display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px 8px 8px;
            border-radius: 999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18);
            font-size: 13px; font-weight: 600; backdrop-filter: blur(10px);
        }
        .hero-chip span { background: var(--grad); padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
        .page-hero h1 { color: #fff; font-size: clamp(36px, 5.2vw, 68px); font-weight: 800; line-height: 1.04; letter-spacing: -.035em; margin: 22px 0 18px; }
        .page-hero h1 em { font-family: var(--display); font-style: italic; font-weight: 600; letter-spacing: -.01em; background: linear-gradient(90deg, #7ff6ea, #e9fffc); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .page-hero-text { font-size: 18px; color: rgba(255,255,255,.82); max-width: 640px; margin-bottom: 28px; }
        .breadcrumb {
            display: inline-flex; flex-wrap: wrap; align-items: center; gap: 10px; padding: 9px 18px; border-radius: 999px;
            background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); backdrop-filter: blur(10px);
            font-size: 13px; font-weight: 600; color: rgba(255,255,255,.65);
        }
        .breadcrumb a { display: inline-flex; align-items: center; gap: 6px; color: rgba(255,255,255,.88); }
        .breadcrumb a:hover { color: var(--accent); }
        .breadcrumb .sep { font-size: 9px; color: var(--accent); }
        .breadcrumb .current { color: #fff; }
        .page-hero-badge {
            justify-self: end; width: 250px; padding: 32px 26px; text-align: center; border-radius: 32px;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); box-shadow: var(--shadow-lg);
        }
        .page-hero-badge .ico { width: 58px; height: 58px; margin: 0 auto 14px; border-radius: 18px; display: grid; place-items: center; background: var(--grad); font-size: 22px; }
        .page-hero-badge strong { display: block; font-size: 22px; line-height: 1.2; color: #fff; margin-bottom: 6px; }
        .page-hero-badge span { display: block; font-size: 14px; color: rgba(255,255,255,.8); line-height: 1.5; }

        /* hero entrance: line-by-line headline, then the rest */
        .page-hero h1 .hl { display: block; overflow: hidden; padding: 0 .12em .08em 0; }
        .page-hero h1 .hl > span { display: block; transform: translateY(112%); transition: transform 1.1s cubic-bezier(.19,1,.22,1); }
        .page-hero h1 .hl:nth-child(2) > span { transition-delay: .12s; }
        body.ready .page-hero h1 .hl > span { transform: none; }
        .hero-fade { opacity: 0; transform: translateY(16px); transition: opacity .9s cubic-bezier(.16,.84,.44,1), transform .9s cubic-bezier(.16,.84,.44,1); }
        .hero-fade.d0 { transition-delay: .05s; } .hero-fade.d1 { transition-delay: .6s; } .hero-fade.d2 { transition-delay: .75s; } .hero-fade.d3 { transition-delay: .9s; }
        body.ready .hero-fade { opacity: 1; transform: none; }

        /* =========================================================
           INTRO (text + photo)
           ========================================================= */
        .intro-section { padding: 0 0 70px; background: linear-gradient(180deg, #f5f9fe 0%, #eef7f4 100%); }
        .intro-card { position: relative; z-index: 3; margin-top: -70px; background: #fff; border-radius: var(--r-lg); border: 1px solid var(--line); box-shadow: var(--shadow-lg); padding: 52px; }
        .tab-pane { display: none; }
        .intro-card .tab-pane.active { display: grid; grid-template-columns: 1.05fr 1fr; gap: 56px; align-items: center; }
        .offer-section .tab-pane.active { display: block; }
        .chip {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px;
            background: rgba(13,179,164,.08); border: 1px solid rgba(13,179,164,.3); color: var(--secondary);
            font-size: 12px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; margin-bottom: 16px;
        }
        .chip i { color: var(--primary); }
        .intro-text h2 { font-size: clamp(28px, 3vw, 40px); font-weight: 800; margin-bottom: 16px; }
        .intro-text h2 em { font-family: var(--display); font-style: italic; font-weight: 600; color: var(--secondary); }
        .heading-border { width: 110px; height: 4px; border-radius: 99px; background: var(--grad); margin-bottom: 22px; }
        .intro-text p { font-size: 16.5px; line-height: 1.8; margin-bottom: 16px; }
        .intro-text p:last-child { margin-bottom: 0; }
        .story-img { position: relative; border-radius: var(--r-lg); overflow: hidden; box-shadow: var(--shadow-lg); background: var(--grad); aspect-ratio: 5 / 4; }
        .story-img img { width: 100%; height: 100%; object-fit: cover; transform: scale(1.15); transition: transform 7s ease-out; }
        .story-img.is-visible img, .is-visible .story-img img { transform: scale(1); }
        .story-img::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(7,28,51,.35), transparent 50%); }

        /* =========================================================
           WHAT WE OFFER (expandable boxes)
           ========================================================= */
        .offer-section { padding: 100px 0 110px; background: #fff; }
        .offer-head { margin-bottom: 40px; }
        .offer-head h2 { font-size: clamp(28px, 3.4vw, 44px); font-weight: 800; margin-top: 12px; }
        .offer-head h2 em { font-family: var(--display); font-style: italic; font-weight: 600; color: var(--secondary); }
        .toggle-list { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; align-items: stretch; }
        .toggle-item {
            display: flex; align-items: center; gap: 14px; padding: 18px 20px; border-radius: var(--r);
            background: #fff; border: 1px solid var(--line); box-shadow: var(--shadow-sm);
            font-size: 15px; font-weight: 700; color: var(--ink); transition: transform .3s, box-shadow .3s, border-color .3s;
        }
        .toggle-item:hover { transform: translateY(-4px); box-shadow: var(--shadow); border-color: rgba(13,179,164,.32); }
        .toggle-item .icon { flex: 0 0 40px; height: 40px; border-radius: 13px; display: grid; place-items: center; color: #fff; font-size: 15px; background: var(--grad); }
        .toggle-item.reveal:not(.done) { transition: opacity .6s ease var(--d, 0s), transform 1.2s cubic-bezier(.2,1.2,.35,1) var(--d, 0s), box-shadow .3s, border-color .3s; }
        details.toggle-item { flex-direction: column; align-items: stretch; gap: 0; padding: 0; overflow: hidden; }
        details.toggle-item summary {
            display: flex; align-items: center; gap: 14px; padding: 18px 20px; cursor: pointer; list-style: none;
            background: linear-gradient(180deg, #eef6fd, #e6f4f3); border-bottom: 1px solid transparent;
        }
        details.toggle-item summary::-webkit-details-marker { display: none; }
        details.toggle-item summary .label { flex: 1; line-height: 1.35; }
        details.toggle-item summary .arrow { color: var(--primary); font-size: 14px; transition: transform .3s; }
        details.toggle-item[open] summary { border-bottom-color: var(--line); }
        details.toggle-item[open] summary .arrow { transform: rotate(180deg); }
        details.toggle-item[open] { border-color: rgba(13,179,164,.28); }
        .toggle-detail { flex: 1; padding: 18px 22px 22px; }
        .toggle-detail li { position: relative; padding-left: 20px; margin-bottom: 10px; font-size: 14.5px; font-weight: 500; line-height: 1.65; color: var(--text); }
        .toggle-detail li:last-child { margin-bottom: 0; }
        .toggle-detail li::before { content: ''; position: absolute; left: 0; top: 9px; width: 7px; height: 7px; border-radius: 50%; background: var(--primary); box-shadow: 0 0 0 3px rgba(13,179,164,.15); }

        .toggle-list.cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        @media (max-width: 1100px) { .toggle-list.cols-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 768px) { .toggle-list.cols-4 { grid-template-columns: 1fr; } }

        /* =========================================================
           CALL TO ACTION
           ========================================================= */
        .cta-section { padding: 0 0 110px; background: #fff; }
        .page-cta {
            position: relative; overflow: hidden; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 26px 40px;
            padding: 60px 64px; border-radius: 36px; color: #fff; box-shadow: var(--shadow-lg);
            background: linear-gradient(120deg, var(--secondary), var(--primary));
        }
        .page-cta::before { content: ''; position: absolute; width: 320px; height: 320px; border-radius: 50%; right: -100px; top: -140px; background: rgba(255,255,255,.12); }
        .page-cta > * { position: relative; }
        .page-cta h2 { color: #fff; font-size: clamp(28px, 3vw, 42px); font-weight: 800; margin-bottom: 10px; }
        .page-cta p { color: rgba(255,255,255,.88); font-size: 17px; }
        .page-cta .cta-actions { display: flex; flex-wrap: wrap; gap: 12px; }

        /* =========================================================
           FULL-SCREEN MODE: page sizes
           ========================================================= */
        .fp .page-hero { min-height: calc(100vh - var(--chrome, 112px) - 44px); flex: 1 0 auto; }
        .fp .page-hero .container { padding-top: 40px; padding-bottom: 60px; }
        .fp .fp-soft { background: linear-gradient(180deg, #f5f9fe 0%, #eef7f4 100%); }
        .fp .fp-white { background: #fff; }
        .fp .intro-section, .fp .offer-section, .fp .cta-section { padding: 36px 0; background: none; }
        .fp .intro-card { margin-top: 0; }
        .fp .offer-head { margin-bottom: 28px; }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 1100px) {
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .toggle-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 992px) {
            :root { --header-h: 66px; }
            /* toggle sits in the right corner */
            .site-header .container { justify-content: flex-start; gap: 0; }
            .menu-toggle { display: grid; place-items: center; margin: 0 -8px 0 auto; flex: 0 0 44px; }
            /* menu opens directly below the header and fills the rest of the screen */
            .nav {
                position: absolute; top: 100%; left: 0; right: 0;
                height: calc(100vh - var(--menu-top, 106px)); height: calc(100dvh - var(--menu-top, 106px));
                flex-direction: column; align-items: stretch; gap: 2px;
                background: #fff; padding: 16px 20px 40px; overflow-y: auto;
                opacity: 0; transform: translateY(-8px); transition: opacity .25s ease, transform .25s ease, visibility .25s; visibility: hidden;
            }
            .nav.open { opacity: 1; transform: none; visibility: visible; }
            .nav > li > a, .nav > li > button { width: 100%; justify-content: space-between; padding: 14px 16px; font-size: 16px; border-radius: 14px; }
            .dropdown { position: static; opacity: 1; visibility: visible; transform: none; box-shadow: none; border: 0; padding: 0 0 8px 8px; min-width: 0; display: none; }
            .has-dropdown:hover .dropdown { display: none; }
            .has-dropdown.open .dropdown { display: block; }
            .has-dropdown:hover .chev { transform: none; }
            .has-dropdown.open .chev { transform: rotate(180deg); }
            .nav-cta { margin: 14px 0 0; justify-content: center !important; color: #fff !important; }
            html.nav-lock { overflow: hidden; }
            body.nav-open .wa-float, body.nav-open .to-top, body.nav-open .hud { opacity: 0; visibility: hidden; }
            .nav > li { flex: 0 0 auto; }

            .page-hero .container { grid-template-columns: 1fr; padding-top: 60px; }
            .page-hero-badge { display: none; }
            .intro-card .tab-pane.active { grid-template-columns: 1fr; gap: 32px; }
            .story-img { order: -1; aspect-ratio: 16 / 9; }
        }
        @media (max-width: 768px) {
            .top-bar .container { justify-content: center; padding-top: 6px; padding-bottom: 6px; }
            .top-bar .info { justify-content: center; gap: 6px 16px; font-size: 12px; }
            .top-bar .info .loc, .top-bar .social { display: none; }
            .page-hero { min-height: auto; }
            .page-hero .container { padding-bottom: 110px; }
            .page-hero-text { font-size: 16px; }
            .intro-card { padding: 28px 20px; border-radius: 24px; }
            .intro-text p { font-size: 15.5px; }
            .offer-section { padding: 70px 0 80px; }
            .toggle-list { grid-template-columns: 1fr; gap: 14px; }
            .cta-section { padding-bottom: 80px; }
            .page-cta { padding: 36px 26px; border-radius: 28px; }
            .page-cta .cta-actions, .page-cta .btn { width: 100%; }
            .footer-grid { grid-template-columns: 1fr; gap: 32px; }
            .footer-bottom { justify-content: center; text-align: center; }
            .wa-float { padding: 14px; }
            .wa-float .label { display: none; }
            .to-top { bottom: 86px; right: 26px; }
            .hud { left: 12px; bottom: 14px; padding: 6px 12px; }
            .hud b { font-size: 16px; }
        }
        @media (max-width: 480px) { .container { padding: 0 18px; } }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
            .reveal, .reveal *, .hero-fade, .page-hero h1 .hl > span { opacity: 1 !important; transform: none !important; clip-path: none !important; filter: none !important; }
            .story-img img, .page-hero-bg { transform: none; }
        }
        .nav > li > button.active { color: var(--secondary); background: rgba(13,179,164,.09); }
        .dropdown a[aria-current="page"] { background: var(--bg); }
        .dropdown a[aria-current="page"] strong { color: var(--secondary); }
        .footer-bottom .credit { width: 100%; font-size: 12px; color: rgba(255,255,255,.4); }
        .footer-bottom .credit a { color: rgba(255,255,255,.55); }
    </style>
</head>
<body>

<a class="skip-link" href="#main">Skip to content</a>

<!-- ============ PRELOADER ============ -->
<div class="preloader" id="preloader" aria-hidden="true">
    <div class="loader-logo"></div>
    <div class="loader-text">Loading AlexBC...</div>
</div>

<!-- Cursor and section indicator -->
<div class="c-dot" id="cDot" aria-hidden="true"></div>
<div class="c-ring" id="cRing" aria-hidden="true"><span>View ↗</span></div>
<div class="hud" id="hud" aria-hidden="true"><b id="hudN">00</b><span id="hudT">Overview</span></div>
<div id="scroll-progress" aria-hidden="true"></div>

<!-- ============ TOP BAR ============ -->
<div class="top-bar">
    <div class="container">
        <div class="info">
            <a href="mailto:<?= e($site['email']) ?>"><i class="fa-solid fa-envelope"></i> <?= e($site['email']) ?></a>
            <a href="tel:<?= e($site['phone_raw']) ?>"><i class="fa-solid fa-phone"></i> <?= e($site['phone']) ?></a>
            <span class="loc"><i class="fa-solid fa-location-dot"></i> <?= e($site['city']) ?></span>
        </div>
        <div class="social" aria-label="Social media">
            <?php foreach ($site['social'] as $icon => $link): ?>
                <a href="<?= e($link) ?>" aria-label="<?= e(ucfirst(explode('-', $icon)[0])) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-<?= e($icon) ?>"></i></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ============ HEADER ============ -->
<header class="site-header" id="siteHeader">
    <div class="container">
        <a href="index.php" class="brand" aria-label="AlexBC home">
            <img src="<?= e($site['logo']) ?>" alt="ABC Logo" width="44" height="44">
            <div>Alex<b>BC</b></div>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="mainNav">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav aria-label="Main">
            <ul class="nav" id="mainNav">
                <li><a href="index.php">Home</a></li>
                <li class="has-dropdown">
                    <button type="button" class="dropdown-toggle active" aria-expanded="false" aria-haspopup="true">Consultancy <i class="fa-solid fa-chevron-down chev"></i></button>
                    <div class="dropdown">
                        <a href="business-finance-consultancy-&amp;-solutions.php">
                            <div class="ico"><i class="fa-solid fa-chart-line"></i></div>
                            <div><strong>Business Finance Consultancy &amp; Solutions</strong></div>
                        </a>
                        <a href="administrative-&amp;-operational-consultancy-&amp;-solutions.php" aria-current="page">
                            <div class="ico"><i class="fa-solid fa-gears"></i></div>
                            <div><strong>Administrative &amp; Operational Consultancy &amp; Solutions</strong></div>
                        </a>
                        <a href="educational-consultancy-&amp;-solutions.php">
                            <div class="ico"><i class="fa-solid fa-graduation-cap"></i></div>
                            <div><strong>Educational Consultancy &amp; Solutions</strong></div>
                        </a>
                    </div>
                </li>
                <li><a href="commodities.php">Commodities</a></li>
                <li><a href="our-team.php">Our Team</a></li>
                <li><a href="our-clients.php">Clients</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="contact.php" class="btn btn-primary nav-cta">Get started <i class="fa-solid fa-arrow-right"></i></a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- ============ TICKER ============ -->
<div class="ticker" aria-label="Alex Business Consultancy highlights">
    <div class="ticker-track">
        <?php
        $ticker = [
            ['fa-chart-line', 'We Empower Startups: From Concept to Reality'],
            ['fa-gears', 'We Support Optimizing Business Operations'],
            ['fa-rocket', 'We Add Value with Strategic Growth Solutions'],
            ['fa-briefcase', 'Customized Consultancy for Business Transformation'],
        ];
        for ($i = 0; $i < 2; $i++):
            foreach ($ticker as $t): ?>
                <div class="ticker-item"<?= $i ? ' aria-hidden="true"' : '' ?>><i class="fa-solid <?= $t[0] ?>"></i> <?= e($t[1]) ?></div>
        <?php endforeach; endfor; ?>
    </div>
</div>

<main id="main">

<!-- ============ PAGE HERO ============ -->
<section class="page-hero" id="home" data-n="00" data-t="Overview">
    <div class="page-hero-bg" aria-hidden="true"></div>
    <div class="container">
        <div>
            <div class="hero-chip hero-fade d0"><span>Sri Lanka</span> Professional Business Consultancy in Sri Lanka</div>
            <h1><span class="hl"><span>Administrative &amp; Operational</span></span><span class="hl"><span>Consultancy <em>&amp; Solutions</em></span></span></h1>
            <p class="page-hero-text hero-fade d1">When your organization is faced with complex business issues that stifle growth, increase costs and introduce new risks, you need more than just best practices or simple point solutions.</p>
            <nav class="breadcrumb hero-fade d2" aria-label="Breadcrumb">
                <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span>Consultancy</span>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span class="current" aria-current="page">Administrative &amp; Operational</span>
            </nav>
        </div>
        <aside class="page-hero-badge hero-fade d3">
            <div class="ico"><i class="fa-solid fa-gears"></i></div>
            <strong>Integrated Solutions</strong>
            <span>Finance, operations and education consultancy</span>
        </aside>
    </div>
</section>

<!-- ============ INTRO ============ -->
<!-- The page shows #tab2 by default; add #tab1 or #tab3 to the URL to open the other sections. -->
<section class="intro-section" id="consultancy" data-n="01" data-t="About This Service">
    <div class="container">
        <div class="intro-card reveal">
            <div class="tab-pane" data-tab="tab1" id="tab1">
                <div class="intro-text">
                    <span class="chip"><i class="fa-solid fa-chart-line"></i> Finance Transformation</span>
                    <h2>Business Finance Consultancy <em>&amp; Solutions</em></h2>
                    <div class="heading-border"></div>
                    <p>At AleX_BC, we help organizations drive finance transformation through a suite of integrated solutions. Our approach provides a clear roadmap for navigating the present and achieving a future where long-term sustainable value is created and protected for a wide range of stakeholders.</p>
                    <p>With extensive experience across key areas of business, AleX_BC excels in pinpointing financial opportunities and delivering actionable insights.</p>
                </div>
                <div class="story-img">
                    <img src="https://images.pexels.com/photos/7580824/pexels-photo-7580824.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=800" data-fallback="images/uploads/service/finance.png" alt="Business Finance Consultancy - South Asian business consultants reviewing financial documents" width="1000" height="800">
                </div>
            </div>

            <div class="tab-pane active" data-tab="tab2" id="tab2">
                <div class="intro-text">
                    <span class="chip"><i class="fa-solid fa-gears"></i> Operations Excellence</span>
                    <h2>Administrative &amp; Operational Consultancy <em>&amp; Solutions</em></h2>
                    <div class="heading-border"></div>
                    <p>Operations departments are essential for ensuring that everyday business functions run smoothly. Their primary focus is on maintaining the efficiency of production processes while helping teams make informed, strategic decisions. At AleX_BC, we specialize in optimizing these functions to enhance overall performance and achieve corporate goals.</p>
                    <p>Our expertise covers the seven key areas of operations management, each critical to organizational success. We develop sophisticated platforms with enhanced efficiency to ensure smooth operations across all levels.</p>
                </div>
                <div class="story-img">
                    <img src="https://images.pexels.com/photos/7581110/pexels-photo-7581110.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=800" data-fallback="images/uploads/service/operational.png" alt="Operational Consultancy - South Asian team reviewing project progress at a planning board" loading="lazy" width="1000" height="800">
                </div>
            </div>

            <div class="tab-pane" data-tab="tab3" id="tab3">
                <div class="intro-text">
                    <span class="chip"><i class="fa-solid fa-graduation-cap"></i> Education Advisory</span>
                    <h2>Educational Consultancy <em>&amp; Solutions</em></h2>
                    <div class="heading-border"></div>
                    <p>Education is a dynamic and constantly evolving field. As contexts shift and guidelines change, the way education is delivered must also adapt. With increasing emphasis on specialized educational approaches, consultants play a critical role in enhancing teaching methods, refining learning materials, and supporting institutions and students with diverse educational needs.</p>
                    <p>As an education consultant, your expertise in learning, teaching, and assessment enables you to contribute meaningfully in various areas. You may help design and develop curricula, implement innovative strategies to improve education programs or collaborate with organizations and learners to identify and meet specialized needs.</p>
                </div>
                <div class="story-img">
                    <img src="https://images.pexels.com/photos/34397466/pexels-photo-34397466.jpeg?auto=compress&cs=tinysrgb&w=1000" data-fallback="images/uploads/service/campus.png" style="object-position: center 35%;" alt="Educational Consultancy - Sri Lankan graduates in sarees holding their diplomas" loading="lazy" width="1000" height="800">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ WHAT WE OFFER ============ -->
<section class="offer-section" id="services" data-n="02" data-t="What We Offer">
    <div class="container">
        <div class="tab-pane" data-tab="tab1">
            <div class="offer-head reveal">
                <span class="eyebrow">What we offer</span>
                <h2>Our financial services <em>include</em></h2>
            </div>
            <?php if (!empty($consultancyServiceGroups['finance'])): ?><style>.tab-pane[data-tab="tab1"] > .toggle-list:not(.db-services){display:none}</style><div class="toggle-list db-services"><?php alex_render_consultancy_services($consultancyServiceGroups['finance'],'accordion'); ?></div><?php endif; ?>
            <div class="toggle-list">
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-file-invoice-dollar"></i></span> <span class="label">Financial Reporting</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Finalizing monthly management accounts</li>
                        <li>Finalizing the external audit of the company with external auditors</li>
                        <li>Preparation of divisional / SBU-wise Profit &amp; Loss statements with budgets and actuals</li>
                        <li>Preparation of cash flow statements on balance sheet and bank basis, with a comparison of profitability and cash flows</li>
                        <li>Financial statement analysis: horizontal, vertical, trend and ratio analysis</li>
                    </ul>
                </details>
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-chart-pie"></i></span> <span class="label">Comprehensive Financial Planning and Solutions</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Preparation of annual budgets on SBU basis and performance analysis of actuals against budgets</li>
                        <li>Preparation of standard costing and variance analysis on actuals vs standards and budgets</li>
                        <li>Preparation of monthly forecasted cash flows based on annual budgets, and weekly follow-up of actuals against forecasts with variances</li>
                        <li>Conducting meetings with respective SBU heads and top management</li>
                        <li>Preparation of expenditure analysis and advice on cost reduction and cash flow improvements</li>
                    </ul>
                </details>
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-chess-knight"></i></span> <span class="label">Business Planning</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Conducting monthly management meetings on financial performance and advising on financial aspects</li>
                        <li>Advice on improving the financial discipline of the company</li>
                        <li>Advice on financial aspects of strategy implementation: diversifications, expansions, restructuring, amalgamations and combinations</li>
                    </ul>
                </details>
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-building-columns"></i></span> <span class="label">Corporate Finance</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Preparation of business valuations and share valuations</li>
                        <li>Preparation of CAPEX business proposals with financial plans based on capital budgeting requirements for new investments</li>
                        <li>Preparation of feasibility reports on new investments covering operational, economic, marketing, social and financial feasibility, suitable for prospective investors and financial institutions</li>
                        <li>Advice on new business opportunities, new ventures and banking facilities</li>
                    </ul>
                </details>
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-magnifying-glass-chart"></i></span> <span class="label">Internal Control Evaluation and Internal Audits</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Conducting internal audits and providing internal audit reports on a regular basis on selected areas to improve the 3Es (Economy, Efficiency &amp; Effectiveness)</li>
                        <li>Implementation of internal control procedures suitable for the organisation&rsquo;s business processes</li>
                        <li>Advice on improving the internal control procedures of the company</li>
                        <li>Conducting periodic stock verifications and providing stock verification and reconciliation reports</li>
                    </ul>
                </details>
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-scale-balanced"></i></span> <span class="label">Tax Regulatory Reporting &amp; Compliance</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Compliance with income tax and other tax matters with the Inland Revenue Department and other tax-related institutions</li>
                        <li>Compliance with the company&rsquo;s finance-related statutory requirements</li>
                    </ul>
                </details>
            </div>
        </div>

        <div class="tab-pane active" data-tab="tab2">
            <div class="offer-head reveal">
                <span class="eyebrow">What we offer</span>
                <h2>Our services <em>include</em></h2>
            </div>
            <?php if (!empty($consultancyServiceGroups['operations'])): ?><style>.tab-pane[data-tab="tab2"] > .toggle-list:not(.db-services){display:none}</style><div class="toggle-list cols-4 db-services"><?php alex_render_consultancy_services($consultancyServiceGroups['operations'],'accordion'); ?></div><?php endif; ?>
            <div class="toggle-list cols-4">
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-diagram-project"></i></span> <span class="label">Planning &amp; Project Management</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Strategic Planning</li>
                        <li>Operational Planning</li>
                        <li>Project Management</li>
                    </ul>
                </details>
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-truck-fast"></i></span> <span class="label">Supply Chain, Production &amp; Quality</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Supply Chain Management</li>
                        <li>Product Design &amp; Process Planning</li>
                        <li>Set up Quality Control measures</li>
                    </ul>
                </details>
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-users-gear"></i></span> <span class="label">Human Resources</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Setup of manpower requirements with JDs and KPIs</li>
                        <li>Performance analysis of staff and management on a periodic basis</li>
                    </ul>
                </details>
                <details class="toggle-item reveal" open>
                    <summary><span class="icon"><i class="fa-solid fa-building"></i></span> <span class="label">Business Setup &amp; Systems Implementation</span> <i class="fa-solid fa-chevron-down arrow"></i></summary>
                    <ul class="toggle-detail">
                        <li>Company incorporations and setup of new business ventures</li>
                        <li>Implementation of Accounting, Marketing, Human Resources and Manufacturing related IT systems with external service providers, suitable to the company environment</li>
                    </ul>
                </details>
            </div>
        </div>

        <div class="tab-pane" data-tab="tab3">
            <div class="offer-head reveal">
                <span class="eyebrow">What we offer</span>
                <h2>Our expertise <em>includes</em></h2>
            </div>
            <?php if (!empty($consultancyServiceGroups['education'])): ?><style>.tab-pane[data-tab="tab3"] > .toggle-list:not(.db-services){display:none}</style><ul class="toggle-list db-services"><?php alex_render_consultancy_services($consultancyServiceGroups['education'],'list'); ?></ul><?php endif; ?>
            <ul class="toggle-list">
                <?php foreach (['Online and Technical Education Support', 'Teacher Training and Development', 'Developing National and International Partnerships', 'Career Advice and Guidance', 'Curriculum Development', 'Certificate, Diploma, HND, Degree & Master level program development (UGC, TVEC, OTHM, etc)', 'Leadership Support for School Administrators', 'Institutional Approvals for Educational Organizations (UGC, TVEC, Pearson, OTHM, etc)', 'Advising on Teaching and Learning Processes'] as $item): ?>
                    <li class="toggle-item reveal"><span class="icon"><i class="fa-solid fa-check"></i></span> <?= e($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- ============ CALL TO ACTION ============ -->
<section class="cta-section" id="get-started" data-n="03" data-t="Let's Talk">
    <div class="container cta-reveal reveal">
        <div class="page-cta">
            <div>
                <h2>Let's talk about your business operations</h2>
                <p><?= e($site['name']) ?> &middot; <?= e($site['phone']) ?> &middot; <?= e($site['email']) ?></p>
            </div>
            <div class="cta-actions">
                <a href="contact.php" class="btn btn-light">Start a Consultation <i class="fa-solid fa-arrow-right"></i></a>
                <a href="tel:<?= e($site['phone_raw']) ?>" class="btn btn-ghost"><i class="fa-solid fa-phone"></i> Call Us</a>
            </div>
        </div>
    </div>
</section>

</main>

<!-- ============ FOOTER ============ -->
<footer class="footer" id="contact" data-n="04" data-t="Quick Links">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="index.php" class="brand">
                    <img src="<?= e($site['logo']) ?>" alt="ABC Logo" width="40" height="40">
                    <div>Alex<b>BC</b></div>
                </a>
                <p class="footer-about"><?= e($site['name']) ?> provides integrated business finance consulting, strategy, operations, digital transformation, and sustainability solutions.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#story">About Us</a></li>
                    <li><a href="index.php#comp-offer">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Our Services</h4>
                <ul>
                    <li><a href="business-finance-consultancy-&amp;-solutions.php">Consultancy</a></li>
                    <li><a href="commodities.php">Commodities</a></li>
                    <li><a href="#">Cultivations</a></li>
                    <li><a href="#">Cafe</a></li>
                    <li><a href="educational-consultancy-&amp;-solutions.php">Campus</a></li>
                    <li><a href="#">Computers</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact Info</h4>
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i> <?= e($site['city']) ?></li>
                    <li><i class="fa-solid fa-phone"></i> <a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a></li>
                    <li><i class="fa-solid fa-envelope"></i> <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
                    <li><i class="fa-solid fa-globe"></i> <a href="<?= e($site['url']) ?>">www.alexbc.lk</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= $year ?> <?= e($site['name']) ?>. All Rights Reserved.</span>
            <div class="social">
                <?php foreach ($site['social'] as $icon => $link): ?>
                    <a href="<?= e($link) ?>" aria-label="<?= e(ucfirst(explode('-', $icon)[0])) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-<?= e($icon) ?>"></i></a>
                <?php endforeach; ?>
            </div>
            <span class="credit">Photography from <a href="https://unsplash.com" target="_blank" rel="noopener">Unsplash</a> and <a href="https://www.pexels.com" target="_blank" rel="noopener">Pexels</a> photographers.</span>
        </div>
    </div>
</footer>

<!-- ============ WHATSAPP & BACK TO TOP ============ -->
<a class="wa-float" href="https://wa.me/<?= e($site['wa']) ?>?text=<?= $waText ?>" target="_blank" rel="noopener" aria-label="Chat with Alex Business Consultancy on WhatsApp">
    <i class="fa-brands fa-whatsapp"></i><span class="label">Chat with Us</span>
</a>
<button class="to-top" id="toTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

<script>
(function () {
    'use strict';
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
    var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
    var reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = matchMedia('(pointer: fine)').matches;
    var body = document.body;
    var chapter = '';

    /* ---------- Group the page into full-screen slides ---------- */
    var mainEl = $('#main');
    var fpSlides = [
        [$('.ticker'), $('#home')],
        [$('#consultancy')],
        [$('#services')],
        [$('#get-started')],
        [$('.footer')]
    ].map(function (group, i) {
        var d = document.createElement('div');
        d.className = 'fp-slide' + (i === 0 ? ' fp-first active' : '') + (i === 1 ? ' fp-soft fp-intro' : '') + (i === 3 ? ' fp-soft fp-cta' : '') + (i === 2 ? ' fp-white' : '') + (i === 4 ? ' fp-dark' : '');
        group.forEach(function (el) { d.appendChild(el); });
        mainEl.appendChild(d);
        return d;
    });

    /* ---------- Sections from the URL (#tab1, #tab2, #tab3) ---------- */
    function showTab(id) {
        var panes = $$('.tab-pane[data-tab="' + id + '"]');
        if (!panes.length) return false;
        $$('.tab-pane').forEach(function (p) { p.classList.toggle('active', p.dataset.tab === id); });
        if (typeof revealStarted !== 'undefined' && revealStarted) {
            $$('.tab-pane.active .reveal').filter(function (el) { return !el.classList.contains('is-visible'); })
                .forEach(function (el, k) { show(el, 0.2 + k * 0.1); });
        }
        return true;
    }
    if (location.hash) showTab(location.hash.slice(1));
    addEventListener('hashchange', function () { if (showTab(location.hash.slice(1)) && fpOn) goTo(1); });

    /* ---------- Preloader, then the banner animates in ---------- */
    var pre = $('#preloader'), started = false;
    function begin() {
        if (started) return; started = true;
        pre.classList.add('hidden');
        body.classList.add('ready');
        sched();
        setTimeout(startReveal, reduceMotion ? 0 : 1300);
    }
    addEventListener('load', function () { setTimeout(begin, 300); });
    setTimeout(begin, 2500);

    /* ---------- Custom cursor ---------- */
    var ring = $('#cRing');
    if (finePointer && !reduceMotion) {
        var dot = $('#cDot'), mx = -100, my = -100, rx = -100, ry = -100;
        body.classList.add('has-cursor');
        addEventListener('mousemove', function (e) { mx = e.clientX; my = e.clientY; dot.style.left = mx + 'px'; dot.style.top = my + 'px'; }, { passive: true });
        (function follow() { rx += (mx - rx) * .18; ry += (my - ry) * .18; ring.style.left = rx + 'px'; ring.style.top = ry + 'px'; requestAnimationFrame(follow); })();
        document.addEventListener('mouseleave', function () { body.classList.remove('has-cursor'); });
        document.addEventListener('mouseenter', function () { body.classList.add('has-cursor'); });
        $$('.story-img').forEach(function (el) {
            el.addEventListener('mouseenter', function () { ring.classList.add('big'); });
            el.addEventListener('mouseleave', function () { ring.classList.remove('big'); });
        });
    }

    /* ---------- Mobile nav & dropdown ---------- */
    var nav = $('#mainNav'), toggle = $('#menuToggle');
    function measureMenu() { body.style.setProperty('--menu-top', Math.round($('#siteHeader').getBoundingClientRect().bottom) + 'px'); }
    function setNav(open) {
        if (open) measureMenu();
        document.documentElement.classList.toggle('nav-lock', open);
        nav.classList.toggle('open', open);
        body.classList.toggle('nav-open', open);
        toggle.setAttribute('aria-expanded', open);
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        toggle.innerHTML = open ? '<i class="fa-solid fa-xmark"></i>' : '<i class="fa-solid fa-bars"></i>';
    }
    function closeDropdowns() {
        $$('.has-dropdown.open').forEach(function (d) { d.classList.remove('open'); $('.dropdown-toggle', d).setAttribute('aria-expanded', 'false'); });
    }
    toggle.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
    $$('a', nav).forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setNav(false); closeDropdowns(); } });
    $$('.dropdown-toggle').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var li = btn.parentElement, open = !li.classList.contains('open');
            closeDropdowns(); li.classList.toggle('open', open); btn.setAttribute('aria-expanded', open);
        });
    });
    document.addEventListener('click', function (e) { if (!e.target.closest('.has-dropdown')) closeDropdowns(); });

    /* ---------- In-page links & back to top ---------- */
    $$('a[href^="#"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var id = a.getAttribute('href'); if (id.length < 2) return;
            var el = $(id); if (!el) return;
            e.preventDefault();
            if (fpOn) { var si = slideOf(el); if (si >= 0) goTo(si); return; }
            scrollTo({ top: Math.max(0, el.getBoundingClientRect().top + scrollY - 70), behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    });
    $('#toTop').addEventListener('click', function () { if (fpOn) { goTo(0, -1); return; } scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); });

    /* ---------- Section loading: each section has its own animation (see CSS) ---------- */
    $$('.footer-grid > div, .footer-bottom').forEach(function (el) { el.classList.add('reveal'); });
    function markDone(el, delay) { setTimeout(function () { el.classList.add('done'); }, (delay + 2.1) * 1000); }
    function show(el, delay) {
        el.style.setProperty('--d', delay.toFixed(2) + 's');
        el.classList.add('is-visible'); markDone(el, delay);
    }
    var io = new IntersectionObserver(function (entries) {
        var batch = entries.filter(function (en) { return en.isIntersecting; });
        batch.sort(function (a, b) { return a.boundingClientRect.top - b.boundingClientRect.top || a.boundingClientRect.left - b.boundingClientRect.left; });
        batch.forEach(function (en, k) { show(en.target, k * 0.15); io.unobserve(en.target); });
    }, { threshold: .12, rootMargin: '0px 0px -8% 0px' });
    var revealStarted = false;
    function startReveal() {
        if (revealStarted) return; revealStarted = true;
        if (reduceMotion) { $$('.reveal').forEach(function (el) { el.classList.add('is-visible', 'done'); }); return; }
        if (fpOn) { activateSlide(fpSlides[idx]); return; }
        $$('.reveal').forEach(function (el) { io.observe(el); });
    }

    /* ---------- Section indicator (bottom-left) ---------- */
    var hudN = $('#hudN'), hudT = $('#hudT'), sections = $$('[data-n]');
    function setChapter(el) {
        if (!el || chapter === el.dataset.n) return;
        chapter = el.dataset.n; hudN.textContent = el.dataset.n; hudT.textContent = el.dataset.t;
    }

    /* ---------- Full-screen sections, each with its own transition (desktop) ---------- */
    var fpOn = false, idx = 0, locked = false, needPause = false, lastWheel = 0, acc = 0, lockTimer, leaveTimer;
    var topBar = $('.top-bar');
    function wantFP() { return innerWidth > 992 && innerHeight >= 600 && !reduceMotion; }
    function measureChrome() {
        var hh = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 72;
        body.style.setProperty('--tb', topBar.offsetHeight + 'px');
        body.style.setProperty('--chrome', (topBar.offsetHeight + hh) + 'px');
    }
    function activateSlide(slide) {
        if (!revealStarted) return;
        $$('.reveal', slide).filter(function (el) { return !el.classList.contains('is-visible') && el.offsetParent !== null; })
            .forEach(function (el, k) { show(el, 0.55 + k * 0.12); });
    }
    function lock(ms) {
        locked = true; needPause = true; clearTimeout(lockTimer);
        lockTimer = setTimeout(function () { locked = false; }, ms);
    }
    function goTo(i, dir) {
        i = clamp(i, 0, fpSlides.length - 1);
        if (i === idx) return;
        dir = dir || (i > idx ? 1 : -1);
        var prev = fpSlides[idx], next = fpSlides[i];
        clearTimeout(leaveTimer);
        fpSlides.forEach(function (s) { s.classList.remove('leaving', 'entering'); });
        prev.classList.remove('active'); prev.classList.add('leaving');
        next.scrollTop = dir > 0 ? 0 : next.scrollHeight;
        next.classList.add('active', 'entering');
        leaveTimer = setTimeout(function () { prev.classList.remove('leaving'); next.classList.remove('entering'); }, 1250);
        idx = i;
        activateSlide(next);
        lock(1300); sched();
    }
    function step(dir) { goTo(idx + dir, dir); }
    function canScrollInside(dir) {
        var s = fpSlides[idx];
        return dir > 0 ? s.scrollTop + s.clientHeight < s.scrollHeight - 2 : s.scrollTop > 2;
    }
    function slideOf(el) {
        for (var k = 0; k < fpSlides.length; k++) if (fpSlides[k].contains(el)) return k;
        return -1;
    }
    function setFP(on) {
        if (on === fpOn) return;
        fpOn = on; body.classList.toggle('fp', on);
        if (on) {
            scrollTo(0, 0); measureChrome();
            fpSlides.forEach(function (s, k) { s.classList.toggle('active', k === idx); });
            activateSlide(fpSlides[idx]);
        } else if (revealStarted) {
            $$('.reveal').forEach(function (el) { if (!el.classList.contains('is-visible')) io.observe(el); });
        }
        sched();
    }
    addEventListener('wheel', function (e) {
        if (!fpOn || e.ctrlKey) return;
        var now = performance.now(), gap = now - lastWheel; lastWheel = now;
        if (gap > 220) needPause = false;
        var dy = e.deltaY * (e.deltaMode === 1 ? 30 : 1);
        if (locked || needPause) { e.preventDefault(); return; }
        if (Math.abs(dy) < 1) return;
        var dir = dy > 0 ? 1 : -1;
        if (canScrollInside(dir)) { acc = 0; return; }
        e.preventDefault();
        acc += dy;
        if (Math.abs(acc) >= 30) { acc = 0; step(dir); }
    }, { passive: false });
    addEventListener('keydown', function (e) {
        if (!fpOn) return;
        if (e.target.closest && e.target.closest('input, textarea, select, summary, [contenteditable]')) return;
        var k = e.key, dir = 0;
        if (k === 'ArrowDown' || k === 'PageDown' || (k === ' ' && !e.shiftKey)) dir = 1;
        else if (k === 'ArrowUp' || k === 'PageUp' || (k === ' ' && e.shiftKey)) dir = -1;
        else if (k === 'Home') { e.preventDefault(); goTo(0, -1); return; }
        else if (k === 'End') { e.preventDefault(); goTo(fpSlides.length - 1, 1); return; }
        if (!dir) return;
        e.preventDefault();
        if (canScrollInside(dir)) { fpSlides[idx].scrollBy({ top: dir * innerHeight * .7, behavior: 'smooth' }); return; }
        if (!locked) step(dir);
    });
    var ty = null;
    addEventListener('touchstart', function (e) { ty = e.touches[0].clientY; }, { passive: true });
    addEventListener('touchend', function (e) {
        if (!fpOn || ty === null) return;
        var dy = ty - e.changedTouches[0].clientY; ty = null;
        if (Math.abs(dy) < 60 || locked) return;
        var dir = dy > 0 ? 1 : -1;
        if (!canScrollInside(dir)) step(dir);
    }, { passive: true });
    fpSlides.forEach(function (s) { s.addEventListener('scroll', sched, { passive: true }); });

    /* ---------- One loop for progress bar, header and indicator ---------- */
    var header = $('#siteHeader'), progress = $('#scroll-progress'), toTop = $('#toTop'), queued = false;
    function frame() {
        queued = false;
        if (fpOn) {
            progress.style.transform = 'scaleX(' + (idx / (fpSlides.length - 1)) + ')';
            header.classList.toggle('scrolled', idx > 0);
            body.classList.toggle('fp-down', idx > 0);
            toTop.classList.toggle('show', idx > 0);
            setChapter($('[data-n]', fpSlides[idx]));
            return;
        }
        body.classList.remove('fp-down');
        var y = scrollY, H = innerHeight, max = document.documentElement.scrollHeight - H, p = max > 0 ? y / max : 0;
        progress.style.transform = 'scaleX(' + p + ')';
        header.classList.toggle('scrolled', y > 20);
        toTop.classList.toggle('show', y > 700);
        if (p > .985) setChapter(sections[sections.length - 1]);
        else {
            var best = null;
            sections.forEach(function (sec) { var r = sec.getBoundingClientRect(); if (r.top <= H * .5 && r.bottom > H * .5) best = sec; });
            setChapter(best);
        }
    }
    function sched() { if (!queued) { queued = true; requestAnimationFrame(frame); } }
    addEventListener('scroll', sched, { passive: true });
    addEventListener('resize', function () { setFP(wantFP()); if (fpOn) measureChrome(); sched(); if (innerWidth > 992) setNav(false); else if (nav.classList.contains('open')) measureMenu(); });
    addEventListener('load', sched);
    setFP(wantFP()); frame();

    /* ---------- Photo fallback: use the local image if a photo fails to load ---------- */
    $$('img').forEach(function (img) {
        img.addEventListener('error', function () {
            var fb = img.getAttribute('data-fallback');
            if (fb && img.src.indexOf(fb) === -1) img.src = fb;
            else img.style.opacity = '0';
        });
    });
})();
</script>
</body>
</html>
