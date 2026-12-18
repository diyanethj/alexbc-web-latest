<?php
require_once __DIR__ . '/site-db.php';
// index.php - Alex Business Consultancy (Pvt) Ltd
// Edit the details below once; they are reused across the page.
$site = [
    'name'      => 'Alex Business Consultancy (Pvt) Ltd',
    'short'     => 'AlexBC',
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
$waText = rawurlencode('Hi, I would like to know more about your consultancy services and Ceylon tea.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="f6euxZ_q2nThIxmcxh-7lEu8qUBGrvkOzORe9Qnz018">
    <title>Alex Business Consultancy | Business Consultancy &amp; Ceylon Tea, Sri Lanka</title>
    <meta name="description" content="Alex Business Consultancy (AlexBC) provides business finance consulting, strategy, operations, digital transformation and educational consultancy in Sri Lanka, together with pure Ceylon tea and commodity solutions.">
    <meta name="keywords" content="Alex Business Consultancy, AlexBC, ABC consultancy, business consultancy Sri Lanka, business finance consultancy, management consulting Colombo, Ceylon tea, Sri Lanka tea supplier, commodities, educational consultancy, operational consultancy, digital transformation">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Alex Business Consultancy">
    <meta name="theme-color" content="#04418C">
    <link rel="canonical" href="<?= e($site['url']) ?>/">

    <!-- Open Graph / social sharing -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:title" content="Alex Business Consultancy | Business Consultancy &amp; Ceylon Tea">
    <meta property="og:description" content="Finance, strategy and growth consultancy, together with pure Ceylon tea, from Colombo, Sri Lanka.">
    <meta property="og:url" content="<?= e($site['url']) ?>/">
    <meta property="og:image" content="<?= e($site['url']) ?>/images/uploads/Logo/Alexbc%20Logo.png">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="<?= e($site['logo']) ?>">
    <link rel="apple-touch-icon" href="<?= e($site['logo']) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.pexels.com">
    <link rel="preconnect" href="https://images.unsplash.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">

    <!-- Structured data for search engines -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "<?= e($site['name']) ?>",
      "alternateName": "AlexBC",
      "url": "<?= e($site['url']) ?>",
      "logo": "<?= e($site['url']) ?>/images/uploads/Logo/Alexbc%20Logo.png",
      "email": "<?= e($site['email']) ?>",
      "telephone": "<?= e($site['phone_raw']) ?>",
      "address": { "@type": "PostalAddress", "addressLocality": "Colombo", "addressCountry": "LK" }
    }
    </script>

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
           Hero     : headline lines slide up (see "Hero entrance")
           Stats    : tiles flip down like a scoreboard, icons pop
           About    : photo opens like a curtain, text glides in from the right
           Services : cards are dealt up from a tilted stack
           Contact  : card unfolds from a thin line, content follows
           Footer   : columns come into focus from a blur
           --d is the start delay, set by the script
           ========================================================= */
        .reveal { --ease: cubic-bezier(.22,1,.36,1); }

        /* 01 Stats */
        #stats { perspective: 900px; }
        #stats.reveal { opacity: 0; transition: opacity .5s ease var(--d, 0s); }
        #stats.is-visible { opacity: 1; }
        #stats .stat {
            opacity: 0; transform: rotateX(-95deg); transform-origin: 50% 0;
            transition: opacity .4s ease, transform 1.1s cubic-bezier(.34,1.45,.64,1);
            transition-delay: calc(var(--d, 0s) + var(--i, 0) * .13s + .2s);
        }
        #stats .stat .ico { transform: scale(0) rotate(-120deg); transition: transform .8s cubic-bezier(.34,1.7,.64,1); transition-delay: calc(var(--d, 0s) + var(--i, 0) * .13s + .55s); }
        #stats.is-visible .stat { opacity: 1; transform: none; }
        #stats.is-visible .stat .ico { transform: none; }

        /* 02 About */
        #story .section-head > * { opacity: 0; transform: translateX(-70px); transition: opacity .8s ease var(--d, 0s), transform 1.1s var(--ease) var(--d, 0s); }
        #story .section-head h2 { transform: translateX(70px); }
        #story .section-head.is-visible > * { opacity: 1; transform: none; }
        #story .about-media .main { clip-path: inset(0 100% 0 0 round 28px); transition: clip-path 1.5s cubic-bezier(.77,0,.18,1) var(--d, 0s); }
        #story .about-media.is-visible .main { clip-path: inset(-110px -110px -110px -110px round 28px); }
        #story .about-float { opacity: 0; transform: translateY(40px) scale(.7); transition: opacity .5s ease calc(var(--d, 0s) + 1.1s), transform .9s cubic-bezier(.34,1.56,.64,1) calc(var(--d, 0s) + 1.1s); }
        #story .about-media.is-visible .about-float { opacity: 1; transform: none; }
        #story .about-copy > *:not(.checks), #story .about-copy .checks li { opacity: 0; transform: translateX(60px); transition: opacity .8s ease, transform 1s var(--ease); transition-delay: calc(var(--d, 0s) + var(--n, 0) * .1s); }
        #story .about-copy.is-visible > *:not(.checks), #story .about-copy.is-visible .checks li { opacity: 1; transform: none; }
        #story .about-copy > :nth-child(2) { --n: 1; } #story .about-copy > :nth-child(3) { --n: 2; } #story .about-copy > :nth-child(4) { --n: 3; }
        #story .checks li:nth-child(1) { --n: 4; } #story .checks li:nth-child(2) { --n: 5; } #story .checks li:nth-child(3) { --n: 6; } #story .checks li:nth-child(4) { --n: 7; }
        #story .about-copy > .signature { --n: 9; }

        /* 03 Services */
        #comp-offer .section-head > * { clip-path: inset(0 0 100% 0); transform: translateY(50px); transition: clip-path .9s var(--ease) var(--d, 0s), transform .9s var(--ease) var(--d, 0s); }
        #comp-offer .section-head.is-visible > * { clip-path: inset(0 0 -20% 0); transform: none; }
        .service.reveal { opacity: 0; transform: perspective(1100px) translateY(110px) rotateX(-28deg) rotateZ(var(--tilt, -5deg)) scale(.88); transform-origin: 50% 100%; }
        .service.reveal:nth-child(3n+2) { --tilt: 0deg; }
        .service.reveal:nth-child(3n) { --tilt: 5deg; }
        .service.reveal.is-visible { opacity: 1; transform: none; }
        .service.reveal.done { transform-origin: 50% 50%; }

        /* 04 Contact */
        .contact-reveal .contact-card { clip-path: inset(49.5% 46% 49.5% 46% round 36px); transition: clip-path 1.3s cubic-bezier(.77,0,.18,1) var(--d, 0s); }
        .contact-reveal.is-visible .contact-card { clip-path: inset(-110px -110px -110px -110px round 36px); }
        .contact-reveal .contact-card > .ico { transform: scale(0) rotate(-180deg); transition: transform .9s cubic-bezier(.34,1.56,.64,1) calc(var(--d, 0s) + .85s); }
        .contact-reveal .contact-text > * { opacity: 0; transform: translateY(26px); transition: opacity .7s ease, transform .8s var(--ease); transition-delay: calc(var(--d, 0s) + .95s); }
        .contact-reveal .contact-text > :nth-child(2) { transition-delay: calc(var(--d, 0s) + 1.07s); }
        .contact-reveal .contact-text > :nth-child(3) { transition-delay: calc(var(--d, 0s) + 1.19s); }
        .contact-reveal .contact-btn { opacity: 0; transform: translateX(60px); transition: opacity .6s ease calc(var(--d, 0s) + 1.3s), transform .9s var(--ease) calc(var(--d, 0s) + 1.3s); }
        .contact-reveal.is-visible .contact-card > .ico, .contact-reveal.is-visible .contact-text > *, .contact-reveal.is-visible .contact-btn { opacity: 1; transform: none; }

        /* 05 Footer */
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
           HERO
           ========================================================= */
        .hero { position: relative; min-height: min(92vh, 820px); display: flex; flex-direction: column; justify-content: center; overflow: hidden; background: var(--deep); color: #fff; isolation: isolate; }
        .hero-slides { position: absolute; inset: 0; z-index: -2; }
        .hero-slide {
            position: absolute; inset: 0; background-size: cover; background-position: center;
            opacity: 0; transform: scale(1.08); transition: opacity 1.2s ease, transform 7s ease-out;
        }
        .hero-slide.active { opacity: 1; transform: scale(1); }
        .hero::after {
            content: ''; position: absolute; inset: 0; z-index: -1;
            background:
                linear-gradient(100deg, rgba(7,28,51,.95) 0%, rgba(7,28,51,.82) 38%, rgba(4,65,140,.45) 70%, rgba(13,179,164,.15) 100%),
                linear-gradient(to top, rgba(7,28,51,.6), transparent 40%);
        }
        .hero .container { display: grid; grid-template-columns: 1.35fr .9fr; gap: 48px; align-items: center; padding-top: 90px; padding-bottom: 36px; }
        .hero-chip {
            display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px 8px 8px;
            border-radius: 999px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18);
            font-size: 13px; font-weight: 600; backdrop-filter: blur(10px);
        }
        .hero-chip span { background: var(--grad); padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
        .hero h1 { color: #fff; font-size: clamp(38px, 5.6vw, 72px); font-weight: 800; line-height: 1.04; letter-spacing: -.035em; margin: 22px 0 20px; }
        .hero h1 em { font-family: var(--display); font-style: italic; font-weight: 600; letter-spacing: -.01em; background: linear-gradient(90deg, #7ff6ea, #e9fffc); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero-lead { font-size: 18px; color: rgba(255,255,255,.82); max-width: 600px; margin-bottom: 34px; }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }


        .hero-controls { position: relative; z-index: 3; padding-bottom: 110px; }
        .hero-controls .container { display: flex; align-items: center; gap: 18px; }
        .slide-caption { font-size: 12.5px; font-weight: 600; letter-spacing: .06em; color: rgba(255,255,255,.75); display: inline-flex; gap: 8px; align-items: center; min-width: 0; }
        .slide-caption i { color: var(--accent); }
        .dots { display: flex; gap: 8px; margin-left: auto; }
        .dots button { width: 10px; height: 10px; border-radius: 999px; background: rgba(255,255,255,.35); transition: .35s; }
        .dots button.active { width: 30px; background: #fff; }
        .arrow-btn { width: 42px; height: 42px; border-radius: 50%; color: #fff; border: 1px solid rgba(255,255,255,.3); display: grid; place-items: center; }
        .arrow-btn:hover { background: #fff; color: var(--secondary); }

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
           STATS
           ========================================================= */
        .stats-wrap { position: relative; z-index: 5; margin-top: -72px; }
        .stats {
            display: grid; grid-template-columns: repeat(6, 1fr);
            background: linear-gradient(120deg, var(--primary) 0%, #078d9d 48%, var(--secondary) 100%); border-radius: var(--r-lg); box-shadow: var(--shadow-lg); border: 1px solid rgba(255,255,255,.22);
            overflow: hidden;
        }
        .stat { padding: 28px 18px; text-align: center; position: relative; }
        .stat + .stat::before { content: ''; position: absolute; left: 0; top: 24%; bottom: 24%; width: 1px; background: rgba(255,255,255,.26); }
        .stat .ico { width: 44px; height: 44px; border-radius: 14px; margin: 0 auto 12px; display: grid; place-items: center; color: #fff; background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.25); font-size: 17px; }
        .stat.tea .ico { background: rgba(255,255,255,.18); }
        .stat-num { font-size: 30px; font-weight: 800; color: #fff; line-height: 1.1; letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
        .stat-num small { font-size: 14px; font-weight: 700; color: rgba(255,255,255,.8); margin-left: 3px; }
        .stat-label { font-size: 13px; font-weight: 600; color: rgba(255,255,255,.86); margin-top: 4px; }

        /* =========================================================
           ABOUT
           ========================================================= */
        .about { display: grid; grid-template-columns: 1fr 1.05fr; gap: 70px; align-items: center; }
        .about-media { position: relative; }
        .about-media .main { border-radius: var(--r-lg); overflow: hidden; box-shadow: var(--shadow-lg); aspect-ratio: 4/4.4; background: var(--grad); }
        .about-media .main img { width: 100%; height: 100%; object-fit: cover; transform: scale(1.15); transition: transform 7s ease-out; }
        .about-media.is-visible .main img { transform: scale(1); }
        .about-media.is-visible:hover .main img { transform: scale(1.05); transition: transform .9s ease; }
        .about-float {
            position: absolute; right: -24px; bottom: 34px; background: #fff; border-radius: var(--r);
            box-shadow: var(--shadow-lg); padding: 18px 22px; display: flex; gap: 14px; align-items: center; max-width: 280px;
        }
        .about-float .ico { flex: 0 0 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; background: var(--grad); color: #fff; font-size: 20px; }
        .about-float strong { display: block; color: var(--ink); font-size: 15px; }
        .about-float span { font-size: 13px; color: var(--muted); }
        .about-tag { position: absolute; left: 20px; top: 20px; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); padding: 8px 14px; border-radius: 999px; font-size: 12.5px; font-weight: 700; color: var(--deep); display: inline-flex; gap: 8px; align-items: center; }
        .about-tag i { color: var(--primary); }
        .about h2 { font-size: clamp(30px, 3.6vw, 44px); font-weight: 800; margin: 14px 0 20px; }
        .about h2 em { font-family: var(--display); font-style: italic; font-weight: 600; color: var(--secondary); }
        .about p { margin-bottom: 16px; font-size: 16.5px; }
        .checks { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 26px 0 32px; }
        .checks li { display: flex; gap: 10px; align-items: center; font-weight: 700; color: var(--ink); font-size: 14.5px; padding: 12px 14px; border-radius: 14px; background: #fff; border: 1px solid var(--line); }
        .checks i { color: var(--primary); }

        /* =========================================================
           SERVICES
           ========================================================= */
        .services { display: grid; grid-template-columns: repeat(3, 1fr); gap: 26px; }
        .service {
            background: #fff; border-radius: var(--r-lg); overflow: hidden; border: 1px solid var(--line);
            box-shadow: var(--shadow-sm); display: flex; flex-direction: column;
            transition: transform .35s ease, box-shadow .35s ease, border-color .35s;
        }
        .service:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); border-color: rgba(13,179,164,.3); }
        .service-media { position: relative; aspect-ratio: 16/10; overflow: hidden; background: var(--grad); }
        .service-media img { width: 100%; height: 100%; object-fit: cover; transition: transform .8s ease; }
        .service:hover .service-media img { transform: scale(1.07); }
        .service-media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(7,28,51,.45), transparent 55%); }
        .service-num { position: absolute; right: 16px; top: 14px; z-index: 2; font-family: var(--display); font-size: 22px; font-weight: 600; color: rgba(255,255,255,.9); }
        .service-body { padding: 0 26px 28px; display: flex; flex-direction: column; flex: 1; }
        .service-icon { width: 58px; height: 58px; margin-top: -29px; position: relative; z-index: 3; border-radius: 18px; display: grid; place-items: center; background: var(--grad); color: #fff; font-size: 22px; box-shadow: 0 12px 26px rgba(13,179,164,.3); border: 4px solid #fff; }
        .service.is-tea .service-icon { background: linear-gradient(135deg, #3a9a5b, var(--tea)); box-shadow: 0 12px 26px rgba(31,95,58,.3); }
        .service h3 { font-size: 21px; font-weight: 800; margin: 18px 0 8px; }
        .service p { font-size: 14.5px; color: var(--muted); margin-bottom: 20px; flex: 1; }
        .service-link { display: inline-flex; align-items: center; gap: 8px; font-weight: 700; font-size: 14px; color: var(--secondary); }
        .service-link i { transition: transform .25s; }
        .service:hover .service-link i { transform: translateX(4px); }
        .service-link.soon { color: var(--muted); }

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

        .cookie {
            position: fixed; left: 20px; bottom: 20px; z-index: 10000; max-width: 420px; width: calc(100% - 40px);
            background: #fff; color: var(--text); border-radius: var(--r); box-shadow: var(--shadow-lg); border: 1px solid var(--line);
            padding: 22px; display: none;
        }
        .cookie.show { display: block; animation: slideUp .45s ease both; }
        .cookie strong { display: flex; align-items: center; gap: 8px; color: var(--ink); margin-bottom: 6px; }
        .cookie strong i { color: var(--gold); }
        .cookie p { font-size: 14px; margin-bottom: 16px; }
        .cookie p a { color: var(--secondary); text-decoration: underline; }
        .cookie .btns { display: flex; gap: 10px; }
        .cookie .btn { padding: 10px 20px; font-size: 14px; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } }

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

        /* ----- Hero badge ----- */
        .hero-badge-card {
            justify-self: end; width: 240px; padding: 32px 26px; text-align: center; border-radius: 32px;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); box-shadow: var(--shadow-lg);
        }
        .hero-badge-card .ico { width: 58px; height: 58px; margin: 0 auto 14px; border-radius: 18px; display: grid; place-items: center; background: var(--grad); font-size: 24px; }
        .hero-badge-card strong { display: block; font-family: var(--display); font-size: 52px; line-height: 1; color: #fff; }
        .hero-badge-card span { display: block; margin-top: 8px; font-size: 14px; color: rgba(255,255,255,.8); line-height: 1.5; }

        /* ----- Story extras ----- */
        #story { background: #fff; }
        #story .about-tag { position: static; display: inline-flex; background: rgba(13,179,164,.08); border: 1px solid rgba(13,179,164,.3); color: var(--secondary); margin-bottom: 16px; }
        .about-title { font-size: clamp(26px, 3vw, 36px); font-weight: 800; margin-bottom: 18px; }
        .about-title em { font-family: var(--display); font-style: italic; font-weight: 600; color: var(--secondary); }
        .signature { font-family: var(--display); font-style: italic; font-weight: 600; font-size: 20px; color: var(--secondary); margin: 0; }
        .about-float { max-width: none; }

        /* ----- Services background & contact card ----- */
        .services-section { background: linear-gradient(180deg, #f5f9fe 0%, #eef7f4 100%); }
        .contact-card {
            grid-column: 1 / -1; display: flex; align-items: center; gap: 24px 32px; flex-wrap: wrap;
            padding: 36px 40px; border-radius: var(--r-lg); color: #fff; position: relative; overflow: hidden;
            background: linear-gradient(120deg, var(--secondary), var(--primary)); box-shadow: var(--shadow-lg);
        }
        .contact-card::before { content: ''; position: absolute; width: 300px; height: 300px; border-radius: 50%; right: -90px; top: -130px; background: rgba(255,255,255,.12); }
        .contact-card > * { position: relative; }
        .contact-card > .ico { flex: 0 0 64px; height: 64px; border-radius: 20px; display: grid; place-items: center; background: #fff; color: var(--secondary); font-size: 24px; }
        .contact-text { flex: 1 1 360px; }
        .contact-text h3 { color: #fff; font-size: 26px; margin-bottom: 4px; }
        .contact-text p { color: rgba(255,255,255,.85); margin-bottom: 10px; }
        .contact-lines { display: flex; flex-wrap: wrap; gap: 8px 22px; font-weight: 600; }
        .contact-lines a { display: inline-flex; align-items: center; gap: 8px; }
        .contact-lines a:hover { color: #d6fffb; }
        .contact-section { padding: 0 0 110px; background: linear-gradient(180deg, #eef7f4 0%, var(--bg) 100%); }
        .contact-section .contact-card { padding: 60px 64px; gap: 28px 44px; border-radius: 36px; }
        .contact-section .contact-card > .ico { flex: 0 0 84px; height: 84px; border-radius: 26px; font-size: 32px; }
        .contact-section .contact-text h3 { font-size: clamp(30px, 3.2vw, 44px); margin-bottom: 8px; }
        .contact-section .contact-text p { font-size: 17px; margin-bottom: 18px; }
        .contact-section .contact-lines { gap: 12px 30px; font-size: 17px; }
        .contact-section .contact-card .btn { padding: 16px 30px; font-size: 16px; }
        @media (max-width: 768px) { .contact-section { padding-bottom: 80px; } .contact-section .contact-card { padding: 36px 26px; } }
        .footer-bottom .credit { width: 100%; font-size: 12px; color: rgba(255,255,255,.4); }
        .footer-bottom .credit a { color: rgba(255,255,255,.55); }
        @media (max-width: 992px) { .hero-badge-card { justify-self: start; width: 100%; max-width: 280px; } }
        @media (max-width: 768px) { .contact-card { padding: 30px 24px; } .contact-card .btn { width: 100%; } .hero-badge-card { display: none; } }

        /* =========================================================
           SCROLL ANIMATIONS
           ========================================================= */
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

        /* Hero entrance: line-by-line headline, then the rest */
        .hero h1 .hl { display: block; overflow: hidden; padding: 0 .12em .08em 0; }
        .hero h1 .hl > span { display: block; transform: translateY(112%); transition: transform 1.1s cubic-bezier(.19,1,.22,1); }
        .hero h1 .hl:nth-child(2) > span { transition-delay: .12s; }
        .hero h1 .hl:nth-child(3) > span { transition-delay: .24s; }
        body.ready .hero h1 .hl > span { transform: none; }
        .hero-fade { opacity: 0; transform: translateY(16px); transition: opacity .9s cubic-bezier(.16,.84,.44,1), transform .9s cubic-bezier(.16,.84,.44,1); }
        .hero-fade.d0 { transition-delay: .05s; } .hero-fade.d1 { transition-delay: .7s; } .hero-fade.d2 { transition-delay: .85s; } .hero-fade.d3 { transition-delay: 1s; }
        body.ready .hero-fade { opacity: 1; transform: none; }
        #heroInner, .hero-slides { will-change: transform; }

        /* Words light up as you scroll */
        .scrub .w { opacity: .15; transition: opacity .2s linear; }

        /* Service cards: 3D tilt */
        .service { transition: transform .35s ease, box-shadow .35s ease, border-color .35s, opacity .8s cubic-bezier(.22,1,.36,1); }

        /* Services: all cards load together, one after another */
        .hs-track { display: grid; grid-template-columns: repeat(3, 1fr); gap: 26px; }
        .hs-track .service-media img { transform: scale(1.12); transition: transform 7s ease-out; }
        .hs-track .service.is-visible .service-media img { transform: scale(1); }
        .hs-track .service.is-visible:hover .service-media img { transform: scale(1.06); transition: transform .8s ease; }
        .service.reveal:not(.done) { transition: opacity .7s ease var(--d, 0s), transform 1.3s cubic-bezier(.2,1.15,.35,1) var(--d, 0s), box-shadow .35s, border-color .35s; }
        @media (max-width: 992px) {
            .hs { padding: 80px 0; }
            .hs-track { grid-template-columns: repeat(2, 1fr); gap: 24px; }
            .hs-track .contact-card { grid-column: 1 / -1; }
        }
        @media (max-width: 768px) { .hs-track { grid-template-columns: 1fr; } }

        body.cookie-open .hud, body.nav-open .hud { opacity: 0 !important; }

        @media (max-width: 768px) {
            .hud { left: 12px; bottom: 14px; padding: 6px 12px; }
            .hud b { font-size: 16px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .hero h1 .hl > span, .hero-fade { transform: none !important; opacity: 1 !important; }
            .scrub .w { opacity: 1 !important; }
        }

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
        .fp .fp-first.entering   { animation-name: inZoom; }
        .fp .fp-stats.entering   { animation-name: inIris; }
        .fp .fp-white.entering   { animation-name: inCurtain; }
        .fp .fp-svc.entering     { animation-name: inRise; }
        .fp .fp-contact.entering { animation-name: inDoors; }
        .fp .fp-dark.entering    { animation-name: inDiagonal; }
        @keyframes inZoom     { from { opacity: 0; transform: scale(1.08); } }
        @keyframes inIris     { from { clip-path: circle(0% at 50% 50%); } to { clip-path: circle(75% at 50% 50%); } }
        @keyframes inCurtain  { from { clip-path: inset(0 0 0 100%); } to { clip-path: inset(0 0 0 0); } }
        @keyframes inRise     { from { transform: translateY(100%); } }
        @keyframes inDoors    { from { clip-path: inset(0 50% 0 50%); } to { clip-path: inset(0 0 0 0); } }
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

        /* banner fills the first screen */
        .fp .ticker { flex: 0 0 auto; }
        .fp .hero { min-height: calc(100vh - var(--chrome, 112px) - var(--ticker-h, 48px)); flex: 1 0 auto; }
        .fp .hero .container { padding-top: 28px; padding-bottom: 20px; }
        .fp .hero-controls { padding-bottom: 26px; }
        .fp .hero h1 { font-size: clamp(36px, min(4.6vw, 7.2vh), 64px); margin: 16px 0 14px; }
        .fp .hero-lead { margin-bottom: 24px; }

        /* stats get their own screen, in brand colours */
        .fp .fp-stats {
            background:
                radial-gradient(circle at 12% 18%, rgba(13,179,164,.55), transparent 38%),
                radial-gradient(circle at 88% 85%, rgba(79,209,197,.28), transparent 42%),
                linear-gradient(135deg, var(--deep) 0%, #06305f 45%, var(--secondary) 70%, #0a7f8f 100%);
        }
        .fp .fp-stats::after {
            content: ''; position: absolute; width: 42vh; height: 42vh; border-radius: 50%; left: 62%; top: 6%; pointer-events: none;
            background: radial-gradient(circle, rgba(79,209,197,.35), transparent 65%); filter: blur(10px);
            animation: statGlow 10s ease-in-out infinite alternate;
        }
        @keyframes statGlow { to { left: 8%; top: 40%; } }
        .fp .stats-wrap { margin-top: auto; }
        .fp .fp-stats .stats { background: none; border: 0; box-shadow: none; border-radius: 0; overflow: visible; }
        .fp .fp-stats .stat { padding: 30px 18px; }
        .fp .fp-stats .stat + .stat::before { display: none; }
        .fp .fp-stats .stat .ico { width: 58px; height: 58px; font-size: 21px; border-radius: 18px; box-shadow: 0 0 0 6px rgba(255,255,255,.06), 0 14px 30px rgba(13,179,164,.45); }
        .fp .fp-stats .stat-num { font-size: 46px; color: #fff; text-shadow: 0 6px 30px rgba(13,179,164,.45); }
        .fp .fp-stats .stat-num small { color: var(--accent); }
        .fp .fp-stats .stat-label { color: rgba(255,255,255,.72); letter-spacing: .02em; }

        /* services: all 6 + contact on one screen (4 columns, contact spans 2) */
        .fp .hs { padding: 24px 0; }
        .fp .hs .section-head { margin: 0 0 26px; text-align: left; max-width: none; }
        .fp .hs .section-head h2 { margin-bottom: 0; }
        .fp .hs-track { grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .fp .hs-track .service-media { aspect-ratio: 16/8; }
        .fp .hs-track .service-body { padding: 0 20px 20px; }
        .fp .hs-track .service-icon { width: 50px; height: 50px; margin-top: -25px; font-size: 19px; }
        .fp .hs-track .service h3 { font-size: 18px; margin: 12px 0 6px; }
        .fp .hs-track .service p { font-size: 13.5px; line-height: 1.55; margin-bottom: 12px; }
        @media (max-height: 950px) {
            .fp .hs { padding: 12px 0; }
            .fp .hs .section-head { margin-bottom: 18px; }
            .fp .hs .section-head h2 { font-size: clamp(28px, 3.4vw, 40px); }
            .fp .hs-track .service-media { aspect-ratio: 16/5; }
            .fp .hs-track .service p { margin-bottom: 8px; }
        }

        /* contact: its own screen */
        .fp .fp-contact { background: linear-gradient(180deg, #f5f9fe 0%, #eef7f4 100%); }
        .fp .contact-section { padding: 40px 0; background: none; }

        .fp #story { padding: 70px 0; }

        /* =========================================================
           RESPONSIVE
           ========================================================= */
        @media (max-width: 1100px) {
            .stats { grid-template-columns: repeat(3, 1fr); }
            .stat:nth-child(4)::before { display: none; }
            .stat:nth-child(n+4) { border-top: 1px solid var(--line); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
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
            body.nav-open .wa-float, body.nav-open .to-top, body.nav-open .cookie { opacity: 0; visibility: hidden; }
            .nav > li { flex: 0 0 auto; }

            .hero .container { grid-template-columns: 1fr; padding-top: 60px; padding-bottom: 30px; }
            .about { grid-template-columns: 1fr; gap: 50px; }
            .about-float { right: 16px; }
            .services { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .section { padding: 80px 0; }
            .top-bar .container { justify-content: center; padding-top: 6px; padding-bottom: 6px; }
            .top-bar .info { justify-content: center; gap: 6px 16px; font-size: 12px; }
            .top-bar .info .loc, .top-bar .social { display: none; }
            .hero { min-height: auto; }
            .hero-lead { font-size: 16px; }
            .hero-controls { padding-bottom: 90px; }
            .brand small { display: none; }
            .slide-caption { display: none; }
            .dots { margin-left: 0; }
            .hero-controls .container { justify-content: center; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .stat:nth-child(odd)::before { display: none; }
            .stat:nth-child(4)::before { display: block; }
            .stat:nth-child(n+3) { border-top: 1px solid var(--line); }
            .stat-num { font-size: 24px; }
            .checks { grid-template-columns: 1fr; }
            .services { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; gap: 32px; }
            .footer-bottom { justify-content: center; text-align: center; }
            .wa-float { padding: 14px; }
            .wa-float .label { display: none; }
            .to-top { bottom: 86px; right: 26px; }
            .cookie { left: 12px; bottom: 12px; width: calc(100% - 24px); }
        }
        @media (max-width: 480px) {
            .container { padding: 0 18px; }
            .hero-actions .btn { width: 100%; }
            .about-float { position: relative; right: auto; bottom: auto; margin: -40px 16px 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
            .reveal, .reveal *:not(.w) { opacity: 1 !important; transform: none !important; clip-path: none !important; filter: none !important; }
            .about-media .main img { transform: none; }
        }
    </style>
</head>
<body>

<a class="skip-link" href="#home">Skip to content</a>

<!-- ============ PRELOADER ============ -->
<div class="preloader" id="preloader" aria-hidden="true">
    <div class="loader-logo"></div>
    <div class="loader-text">Loading AlexBC...</div>
</div>

<!-- Cursor and section indicator -->
<div class="c-dot" id="cDot" aria-hidden="true"></div>
<div class="c-ring" id="cRing" aria-hidden="true"><span>View ↗</span></div>
<div class="hud" id="hud" aria-hidden="true"><b id="hudN">00</b><span id="hudT">Welcome</span></div>

<div id="scroll-progress" aria-hidden="true"></div>

<!-- ============ COOKIE CONSENT ============ -->
<div class="cookie" id="cookieBox" role="dialog" aria-live="polite" aria-label="Cookie consent">
    <strong><i class="fa-solid fa-cookie-bite"></i> We use cookies</strong>
    <p>We use cookies to enhance your website experience. By continuing, you agree to our use of cookies. <a href="privacy-policy.php">Learn more</a></p>
    <div class="btns">
        <button class="btn btn-primary" id="cookieAccept">Accept</button>
        <button class="btn btn-outline" id="cookieDecline">Decline</button>
    </div>
</div>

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
        <a href="#home" class="brand" aria-label="AlexBC home">
            <img src="<?= e($site['logo']) ?>" alt="ABC Logo" width="44" height="44">
            <div>Alex<b>BC</b></div>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="mainNav">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav aria-label="Main">
            <ul class="nav" id="mainNav">
                <li><a href="#home" class="active">Home</a></li>
                <li class="has-dropdown">
                    <button type="button" class="dropdown-toggle" aria-expanded="false" aria-haspopup="true">Consultancy <i class="fa-solid fa-chevron-down chev"></i></button>
                    <div class="dropdown">
                        <a href="business-finance-consultancy-&amp;-solutions.php">
                            <div class="ico"><i class="fa-solid fa-chart-line"></i></div>
                            <div><strong>Business Finance Consultancy &amp; Solutions</strong></div>
                        </a>
                        <a href="administrative-&amp;-operational-consultancy-&amp;-solutions.php">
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

<!-- ============ HERO ============ -->
<section class="hero" id="home" aria-label="Introduction" data-n="00" data-t="Welcome">
    <div class="hero-slides" aria-hidden="true">
        <div class="hero-slide active" style="background-image:url('https://images.pexels.com/photos/36765718/pexels-photo-36765718.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080')"></div>
        <div class="hero-slide" style="background-image:url('https://images.pexels.com/photos/6120446/pexels-photo-6120446.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080')"></div>
        <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1646271676294-5efc52c40329?auto=format&fit=crop&w=1920&h=1080&q=80')"></div>
        <div class="hero-slide" style="background-image:url('https://images.pexels.com/photos/12222961/pexels-photo-12222961.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080')"></div>
        <div class="hero-slide" style="background-image:url('https://images.pexels.com/photos/31048027/pexels-photo-31048027.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080')"></div>
        <div class="hero-slide" style="background-image:url('https://images.pexels.com/photos/16129728/pexels-photo-16129728.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1920&h=1080')"></div>
    </div>

    <div class="container" id="heroInner">
        <div>
            <div class="hero-chip hero-fade d0"><span>Sri Lanka</span> Professional Business Consultancy in Sri Lanka</div>
            <h1><span class="hl"><span>Transforming businesses</span></span><span class="hl"><span>with <em>finance, strategy</em></span></span><span class="hl"><span><em>&amp; growth</em>.</span></span></h1>
            <p class="hero-lead hero-fade d1">Alex Business Consultancy delivers integrated solutions across accounting, finance, operations, marketing, digital transformation, sustainability, commodities, cultivation, and education consultancy.</p>
            <div class="hero-actions hero-fade d2">
                <a href="contact.php" class="btn btn-primary">Start a Consultation <i class="fa-solid fa-arrow-right"></i></a>
                <a href="#comp-offer" class="btn btn-ghost">Explore Services <i class="fa-solid fa-chevron-down"></i></a>
            </div>
        </div>

        <aside class="hero-badge-card hero-fade d3">
            <div class="ico"><i class="fa-solid fa-handshake"></i></div>
            <strong>15+</strong>
            <span>Clients guided with strategic business solutions</span>
        </aside>
    </div>

    <div class="hero-controls">
        <div class="container">
            <div class="slide-caption" aria-live="polite"><i class="fa-solid fa-circle-check"></i> <span id="slideCaption">Consultancy · business strategy</span></div>
            <div class="dots" id="heroDots" role="tablist" aria-label="Choose slide"></div>
            <button class="arrow-btn" id="heroPrev" aria-label="Previous slide"><i class="fa-solid fa-arrow-left"></i></button>
            <button class="arrow-btn" id="heroNext" aria-label="Next slide"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</section>

<!-- ============ STATS ============ -->
<div class="stats-wrap" data-n="01" data-t="Our Impact">
    <div class="container">
        <div class="stats reveal" id="stats">
            <div class="stat">
                <div class="ico"><i class="fa-solid fa-users"></i></div>
                <div class="stat-num" data-count="15">0</div>
                <div class="stat-label">Number of Clients</div>
            </div>
            <div class="stat">
                <div class="ico"><i class="fa-solid fa-id-badge"></i></div>
                <div class="stat-num" data-count="1580">0</div>
                <div class="stat-label">Number of Employees</div>
            </div>
            <div class="stat tea">
                <div class="ico"><i class="fa-solid fa-leaf"></i></div>
                <div class="stat-num" data-count="31011668" data-format="million">0</div>
                <div class="stat-label">Green Leaf KG's</div>
            </div>
            <div class="stat tea">
                <div class="ico"><i class="fa-solid fa-mug-hot"></i></div>
                <div class="stat-num" data-count="6609627" data-format="million">0</div>
                <div class="stat-label">Made Tea KG's</div>
            </div>
            <div class="stat">
                <div class="ico"><i class="fa-solid fa-coins"></i></div>
                <div class="stat-num" data-count="9390310022" data-format="billion">0</div>
                <div class="stat-label">Total Revenue LKR</div>
            </div>
            <div class="stat">
                <div class="ico"><i class="fa-solid fa-building"></i></div>
                <div class="stat-num" data-count="4419806043" data-format="billion">0</div>
                <div class="stat-label">Total Assets LKR</div>
            </div>
        </div>
    </div>
</div>

<!-- ============ STORY ============ -->
<section class="section" id="story" data-n="02" data-t="About Us">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">About AlexBC</span>
            <h2>How to grow the world <em>with us</em></h2>
        </div>
        <div class="about">
            <div class="about-media reveal">
                <div class="main">
                    <img src="https://images.pexels.com/photos/5816300/pexels-photo-5816300.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1000&h=1100" alt="Business consultants reviewing financial reports with a client" loading="lazy" width="1000" height="1100">
                </div>
                <div class="about-float">
                    <div class="ico"><i class="fa-solid fa-chart-line"></i></div>
                    <div><strong>Strategic Growth</strong></div>
                </div>
            </div>

            <div class="about-copy reveal">
                <span class="about-tag"><i class="fa-solid fa-location-dot"></i> Proudly Sri Lankan · Colombo</span>
                <h3 class="about-title scrub">Integrated consultancy designed for <em>long-term business value</em>.</h3>
                <p class="scrub">At AleX_BC, we deliver top-tier business finance consulting services, addressing our clients' most critical challenges and opportunities. Our expertise spans Accounting and Finance, Cost and Management Accounting, Business Strategy, Marketing, Organizational Structure, Operations, Technology, Digital Transformation, Advanced Analytics, Corporate Finance, Mergers and Acquisitions, and Sustainability.</p>
                <p>We pride ourselves not only on deep functional expertise but also on a holistic, integrated approach. By breaking down silos and capturing value across organizational boundaries, we deliver solutions that optimize the whole business rather than focusing only on individual components.</p>
                <ul class="checks">
                    <li><i class="fa-solid fa-circle-check"></i> Business Finance</li>
                    <li><i class="fa-solid fa-circle-check"></i> Growth Strategy</li>
                    <li><i class="fa-solid fa-circle-check"></i> Operations Advisory</li>
                    <li><i class="fa-solid fa-circle-check"></i> Digital Transformation</li>
                </ul>
                <p class="signature">Alex Business Consultancy</p>
            </div>
        </div>
    </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="services-section hs" id="comp-offer" data-n="03" data-t="Services">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">What We Offer</span>
            <h2>Alex Business Consultancy <em>Services</em></h2>
        </div>
    </div>
        <?php
        $services = [
            ['Consultancy', 'Expert business finance guidance to optimize strategies, strengthen decisions, and drive sustainable growth.', 'fa-dollar-sign', 'business-finance-consultancy-&-solutions.php', 'https://images.pexels.com/photos/5816285/pexels-photo-5816285.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=900&h=560', 'Consultancy - business consultant advising a client', false],
            ['Commodities', 'Tailored solutions for efficient commodity operations, trading support, and commercial performance.', 'fa-industry', 'commodities.php', 'https://images.unsplash.com/photo-1656495783339-0dff556a4601?auto=format&fit=crop&w=900&h=560&q=80', 'Commodities - packaged Ceylon tea ready for distribution, Badulla', true],
            ['Cultivations', 'Sustainable cultivation advisory focused on productivity, quality, and environmental responsibility.', 'fa-leaf', '#', 'https://images.pexels.com/photos/15876332/pexels-photo-15876332.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=900&h=560', 'Cultivations - vegetables growing in a greenhouse', true],
            ['Cafe', 'Complete support for cafe setup, operations, customer experience, and business growth planning.', 'fa-mug-hot', '#', 'https://images.unsplash.com/photo-1731126344551-b41ddaf42f74?auto=format&fit=crop&w=900&h=560&q=80', 'Cafe - tea bar at Mlesna Tea Castle, Nuwara Eliya', true],
            ['Campus', 'Educational consultancy, infrastructure planning, and programme development for modern learning.', 'fa-graduation-cap', 'educational-consultancy-&-solutions.php', 'https://images.pexels.com/photos/34397881/pexels-photo-34397881.jpeg?auto=compress&cs=tinysrgb&w=900', 'Campus - Sri Lankan university graduates', false],
            ['Computers', 'Computer sales, IT solutions, and technical support to keep businesses and learners connected and productive.', 'fa-laptop', '#', 'https://images.pexels.com/photos/36706460/pexels-photo-36706460.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=900&h=560', 'Computers - software developer coding on dual monitors', false],
        ];
        ?>
        <div class="hs-track container" id="hsTrack">
            <?php foreach ($services as $i => $s):
                [$title, $desc, $icon, $link, $img, $alt, $isTea] = $s; ?>
            <article class="service reveal reveal-delay-<?= $i % 3 ?> <?= $isTea ? 'is-tea' : '' ?>">
                <div class="service-media">
                    <img src="<?= e($img) ?>" alt="<?= e($alt) ?>" loading="lazy" width="900" height="560"<?= $title === 'Campus' ? ' style="object-position:center 30%"' : '' ?>>
                    <span class="service-num">0<?= $i + 1 ?></span>
                </div>
                <div class="service-body">
                    <div class="service-icon"><i class="fa-solid <?= $icon ?>"></i></div>
                    <h3><?= e($title) ?></h3>
                    <p><?= e($desc) ?></p>
                    <a href="<?= e($link) ?>" class="service-link">More Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>
            <?php endforeach; ?>

        </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="contact-section" id="contact-us" data-n="04" data-t="Contact">
    <div class="container contact-reveal reveal">
        <article class="contact-card">
            <div class="ico"><i class="fa-solid fa-envelope"></i></div>
            <div class="contact-text">
                <h3>Contact Us</h3>
                <p><?= e($site['name']) ?> · <?= e($site['city']) ?></p>
                <div class="contact-lines">
                    <a href="tel:<?= e($site['phone_raw']) ?>"><i class="fa-solid fa-phone"></i> <?= e($site['phone']) ?></a>
                    <a href="mailto:<?= e($site['email']) ?>"><i class="fa-solid fa-envelope"></i> <?= e($site['email']) ?></a>
                    <a href="<?= e($site['url']) ?>"><i class="fa-solid fa-globe"></i> www.alexbc.lk</a>
                </div>
            </div>
            <a href="contact.php" class="btn btn-light contact-btn">Get in Touch <i class="fa-solid fa-arrow-right"></i></a>
        </article>
    </div>
</section>

</main>

<!-- ============ FOOTER ============ -->
<footer class="footer" id="contact" data-n="05" data-t="Quick Links">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="#home" class="brand">
                    <img src="<?= e($site['logo']) ?>" alt="ABC Logo" width="40" height="40">
                    <div>Alex<b>BC</b></div>
                </a>
                <p class="footer-about"><?= e($site['name']) ?> provides integrated business finance consulting, strategy, operations, digital transformation, and sustainability solutions.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#story">About Us</a></li>
                    <li><a href="#comp-offer">Services</a></li>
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
    var scrollP = 0, chapter = '00';

    /* ---------- Group the page into full-screen slides ---------- */
    var mainEl = $('#main');
    var fpSlides = [
        [$('.ticker'), $('#home')],
        [$('.stats-wrap')],
        [$('#story')],
        [$('#comp-offer')],
        [$('#contact-us')],
        [$('.footer')]
    ].map(function (group, i) {
        var d = document.createElement('div');
        d.className = 'fp-slide' + (i === 0 ? ' fp-first active' : '') + (i === 1 ? ' fp-stats' : '') + (i === 2 ? ' fp-white' : '') + (i === 3 ? ' fp-svc' : '') + (i === 4 ? ' fp-contact' : '') + (i === 5 ? ' fp-dark' : '');
        group.forEach(function (el) { d.appendChild(el); });
        mainEl.appendChild(d);
        return d;
    });

    /* ---------- Preloader, then the hero animates in ---------- */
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
    }

    /* ---------- Mobile nav ---------- */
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

    /* ---------- Smooth anchor scrolling ---------- */
    $$('a[href^="#"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var id = a.getAttribute('href'); if (id.length < 2) return;
            var el = $(id); if (!el) return;
            e.preventDefault();
            if (fpOn) { var si = slideOf(el); if (si >= 0) goTo(si); return; }
            var offset = el.id === 'home' ? 0 : 70;
            scrollTo({ top: Math.max(0, el.getBoundingClientRect().top + scrollY - offset), behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    });
    $('#toTop').addEventListener('click', function () { if (fpOn) { goTo(0, -1); return; } scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); });

    /* ---------- Hero slider ---------- */
    var slides = $$('.hero-slide'), dotsWrap = $('#heroDots'), caption = $('#slideCaption');
    var names = ['Consultancy · business strategy', 'Commodities · Ceylon tea distribution', 'Cafe · Ceylon tea', 'Cultivations · greenhouse farming', 'Campus · higher education', 'Computers · system development'];
    var current = 0, timer = null;
    slides.forEach(function (_, i) {
        var b = document.createElement('button');
        b.setAttribute('role', 'tab'); b.setAttribute('aria-label', 'Slide ' + (i + 1) + ': ' + names[i]);
        if (i === 0) b.className = 'active';
        b.addEventListener('click', function () { go(i); restart(); });
        dotsWrap.appendChild(b);
    });
    var dots = $$('button', dotsWrap);
    function go(i) {
        current = (i + slides.length) % slides.length;
        slides.forEach(function (s, k) { s.classList.toggle('active', k === current); });
        dots.forEach(function (d, k) { d.classList.toggle('active', k === current); d.setAttribute('aria-selected', k === current); });
        caption.textContent = names[current];
    }
    function start() { if (!reduceMotion) timer = setInterval(function () { go(current + 1); }, 6000); }
    function stop() { clearInterval(timer); }
    function restart() { stop(); start(); }
    $('#heroPrev').addEventListener('click', function () { go(current - 1); restart(); });
    $('#heroNext').addEventListener('click', function () { go(current + 1); restart(); });
    var hero = $('#home');
    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', restart);
    document.addEventListener('visibilitychange', function () { document.hidden ? stop() : restart(); });
    var sx = null;
    hero.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend', function (e) {
        if (sx === null) return;
        var dx = e.changedTouches[0].clientX - sx;
        if (Math.abs(dx) > 50) { go(current + (dx < 0 ? 1 : -1)); restart(); }
        sx = null;
    });
    start();

    /* ---------- Words that light up with scroll ---------- */
    var scrubs = $$('.scrub').map(function (el) {
        var walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT), nodes = [], t;
        while ((t = walker.nextNode())) nodes.push(t);
        nodes.forEach(function (node) {
            var frag = document.createDocumentFragment();
            node.textContent.split(/(\s+)/).forEach(function (part) {
                if (!part) return;
                if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
                var sp = document.createElement('span'); sp.className = 'w'; sp.textContent = part; frag.appendChild(sp);
            });
            node.parentNode.replaceChild(frag, node);
        });
        return { el: el, words: $$('.w', el) };
    });

    /* ---------- Counters ---------- */
    function fmt(v, format) {
        if (format === 'billion') return (v / 1e9).toFixed(2) + '<small>B</small>';
        if (format === 'million') return (v / 1e6).toFixed(2) + '<small>M</small>';
        return Math.floor(v).toLocaleString('en-US');
    }
    function animateCount(el) {
        if (el.dataset.done) return; el.dataset.done = '1';
        var end = parseFloat(el.dataset.count) || 0, format = el.dataset.format || '';
        if (reduceMotion) { el.innerHTML = fmt(end, format); return; }
        var t0 = performance.now();
        (function tick(now) {
            var k = Math.min((now - t0) / 1800, 1);
            el.innerHTML = fmt(end * (1 - Math.pow(1 - k, 3)), format);
            if (k < 1) requestAnimationFrame(tick);
        })(t0);
    }

    /* ---------- Section loading: banner first, then each section as you reach it ---------- */
    $$('.footer-grid > div, .footer-bottom').forEach(function (el) { el.classList.add('reveal'); });
    $$('.reveal').forEach(function (el) { el.className = el.className.replace(/\breveal-delay-\d\b/g, ''); });
    $$('#stats .stat').forEach(function (el, i) { el.style.setProperty('--i', i); });
    var io = new IntersectionObserver(function (entries) {
        // items that arrive together load one after another
        var batch = entries.filter(function (en) { return en.isIntersecting; });
        batch.sort(function (a, b) { return a.boundingClientRect.top - b.boundingClientRect.top || a.boundingClientRect.left - b.boundingClientRect.left; });
        batch.forEach(function (en, k) {
            var el = en.target;
            el.style.setProperty('--d', (k * 0.18).toFixed(2) + 's');
            el.classList.add('is-visible'); markDone(el, k * 0.18);
            if (el.id === 'stats') $$('.stat-num', el).forEach(function (n) { setTimeout(function () { animateCount(n); }, 500); });
            io.unobserve(el);
        });
    }, { threshold: .15, rootMargin: '0px 0px -8% 0px' });
    var revealStarted = false;
    function startReveal() {
        if (revealStarted) return; revealStarted = true;
        if (reduceMotion) { $$('.reveal').forEach(function (el) { el.classList.add('is-visible'); }); $$('.stat-num').forEach(animateCount); return; }
        if (fpOn) { activateSlide(fpSlides[idx]); return; }
        $$('.reveal').forEach(function (el) { io.observe(el); });
    }

    /* ---------- Section indicator (bottom-left) ---------- */
    var hudN = $('#hudN'), hudT = $('#hudT'), sections = $$('[data-n]');
    function setChapter(el) {
        if (!el || chapter === el.dataset.n) return;
        chapter = el.dataset.n; hudN.textContent = el.dataset.n; hudT.textContent = el.dataset.t;
    }

    /* ---------- Service cards: 3D tilt + big cursor ---------- */
    $$('.service').forEach(function (card) {
        if (!finePointer || reduceMotion) return;
        card.addEventListener('mousemove', function (e) {
            var r = card.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
            card.style.transform = 'perspective(1000px) rotateY(' + x * 8 + 'deg) rotateX(' + (-y * 8) + 'deg) translateY(-6px)';
        });
        card.addEventListener('mouseenter', function () { ring.classList.add('big'); });
        card.addEventListener('mouseleave', function () { card.style.transform = ''; ring.classList.remove('big'); });
    });

    /* ---------- Services ---------- */
    var hs = $('#comp-offer');
    function markDone(el, delay) { setTimeout(function () { el.classList.add('done'); }, (delay + 1.5) * 1000); }

    /* ---------- Full-screen sections, each with its own transition (desktop) ---------- */
    var fpOn = false, idx = 0, locked = false, needPause = false, lastWheel = 0, acc = 0, lockTimer, leaveTimer;
    var topBar = $('.top-bar');
    // Short laptop viewports need normal page scrolling so the ticker and
    // homepage hero are not forced into a fixed screen and clipped below it.
    function wantFP() { return innerWidth > 992 && innerHeight >= 800 && !reduceMotion; }
    function measureChrome() {
        var hh = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--header-h')) || 72;
        body.style.setProperty('--tb', topBar.offsetHeight + 'px');
        body.style.setProperty('--chrome', (topBar.offsetHeight + hh) + 'px');
        body.style.setProperty('--ticker-h', $('.ticker').offsetHeight + 'px');
    }
    function activateSlide(slide) {
        if (!revealStarted) return;
        $$('.reveal', slide).filter(function (el) { return !el.classList.contains('is-visible'); }).forEach(function (el, k) {
            el.style.setProperty('--d', (0.55 + k * 0.15).toFixed(2) + 's');
            el.classList.add('is-visible'); markDone(el, 0.55 + k * 0.15);
            if (el.id === 'stats') $$('.stat-num', el).forEach(function (n) { setTimeout(function () { animateCount(n); }, 950); });
        });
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
        leaveTimer = setTimeout(function () { prev.classList.remove('leaving'); next.classList.remove('entering'); sched(); }, 1250);
        idx = i;
        activateSlide(next);
        lock(1300); sched();
    }
    function step(dir) {
        goTo(idx + dir, dir);
    }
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

    // mouse wheel / trackpad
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

    // keyboard
    addEventListener('keydown', function (e) {
        if (!fpOn) return;
        if (e.target.closest && e.target.closest('input, textarea, select, [contenteditable]')) return;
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

    // touch (large tablets in landscape)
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

    /* ---------- One scroll loop for everything ---------- */
    var header = $('#siteHeader'), progress = $('#scroll-progress'), toTop = $('#toTop'), heroInner = $('#heroInner'), heroSlides = $('.hero-slides'), queued = false;
    function frame() {
        queued = false;
        if (fpOn) {
            var last = fpSlides.length - 1, sub = 0;
            progress.style.transform = 'scaleX(' + ((idx + sub) / last) + ')';
            header.classList.toggle('scrolled', idx > 0);
            body.classList.toggle('fp-down', idx > 0);
            toTop.classList.toggle('show', idx > 0);
            heroInner.style.transform = ''; heroInner.style.opacity = ''; heroSlides.style.transform = '';
            var H0 = innerHeight;
            scrubs.forEach(function (s) {
                var r = s.el.getBoundingClientRect();
                var p = clamp((H0 * .95 - r.top) / (r.height + H0 * .25), 0, 1), k = p * 1.25 * s.words.length;
                s.words.forEach(function (w, i) { w.style.opacity = (.15 + .85 * clamp(k - i, 0, 1)).toFixed(2); });
            });
            setChapter($('[data-n]', fpSlides[idx]));
            return;
        }
        var y = scrollY, H = innerHeight, max = document.documentElement.scrollHeight - H;
        scrollP = max > 0 ? y / max : 0;
        progress.style.transform = 'scaleX(' + scrollP + ')';
        header.classList.toggle('scrolled', y > 20);
        toTop.classList.toggle('show', y > 700);

        // hero parallax: content drifts up and fades, photos zoom gently
        if (!reduceMotion && y < H * 1.2) {
            heroInner.style.transform = 'translate3d(0,' + (y * .28) + 'px,0)';
            heroInner.style.opacity = clamp(1 - y / (H * .75), 0, 1);
            heroSlides.style.transform = 'scale(' + (1 + y / H * .12) + ')';
        }

        // words light up
        scrubs.forEach(function (s) {
            var r = s.el.getBoundingClientRect();
            if (r.bottom < 0 || r.top > H) return;
            var p = clamp((H * .88 - r.top) / (r.height + H * .35), 0, 1), k = p * 1.25 * s.words.length;
            s.words.forEach(function (w, i) { w.style.opacity = reduceMotion ? 1 : (.15 + .85 * clamp(k - i, 0, 1)).toFixed(2); });
        });

        // section indicator
        if (scrollP > .985) setChapter(sections[sections.length - 1]);
        else {
            var mid = H * .5, best = null;
            sections.forEach(function (sec) { var r = sec.getBoundingClientRect(); if (r.top <= mid && r.bottom > mid) best = sec; });
            setChapter(best);
        }
    }
    function sched() { if (!queued) { queued = true; requestAnimationFrame(frame); } }
    addEventListener('scroll', sched, { passive: true });
    addEventListener('resize', function () { setFP(wantFP()); if (fpOn) measureChrome(); sched(); if (innerWidth > 992) setNav(false); else if (nav.classList.contains('open')) measureMenu(); });
    addEventListener('load', sched);
    setFP(wantFP()); frame();
    // arriving from another page with a link like index.php#story
    if (fpOn && location.hash.length > 1) {
        var target = document.getElementById(location.hash.slice(1));
        var ti = target ? slideOf(target) : -1;
        if (ti > 0) {
            fpSlides[idx].classList.remove('active'); idx = ti; fpSlides[idx].classList.add('active');
            body.classList.add('fp-down'); sched();
        }
    }

    /* ---------- Hide broken images gracefully ---------- */
    $$('img').forEach(function (img) { img.addEventListener('error', function () { img.style.opacity = '0'; }); });

    /* ---------- Cookie consent ---------- */
    var box = $('#cookieBox');
    function getCookie(k) { var m = document.cookie.match('(?:^|; )' + k + '=([^;]*)'); return m ? decodeURIComponent(m[1]) : null; }
    function setCookie(k, v, days) { var d = new Date(); d.setTime(d.getTime() + days * 864e5); document.cookie = k + '=' + encodeURIComponent(v) + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax'; }
    function closeCookie(v) { setCookie('cookieConsent', v, 365); box.classList.remove('show'); body.classList.remove('cookie-open'); }
    if (!getCookie('cookieConsent')) setTimeout(function () { box.classList.add('show'); body.classList.add('cookie-open'); }, 3600);
    $('#cookieAccept').addEventListener('click', function () { closeCookie('accepted'); });
    $('#cookieDecline').addEventListener('click', function () { closeCookie('declined'); });
})();
</script>
</body>
</html>
