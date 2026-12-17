<?php require_once __DIR__ . '/site-db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="google-site-verification" content="f6euxZ_q2nThIxmcxh-7lEu8qUBGrvkOzORe9Qnz018" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="title" content="Alex business consultancy">
    <meta name="description" content="Alex business consultancy When your organization is faced with complex business issues that stifle growth, increase costs and introduce new risks, you need more than just best practices or simple point solutions. Profitable long-term growth and value-added insights require rethinking what you do with the resources you have in a strategic manner to drive transformative change. In today’s business environment, organizations that delay their response or ignore the need to transform risk slow growth and lost competitive advantage, or worse.">
    <meta name="keywords" content="Alex business consultancy,business consultancy services,ABC,ABC finance,ABC business,ABC business consultancy,ABC consultancy,ABC educational consultancy,operational Consultancy,Alex operational Consultancy,Alex,business consultancy,consultancy, consultancy,alex,alexbc,business finance solutions,educational solutions,sri lanka business,sri lanka business consultancy,sri lanka consultancy,sri lanka,sri lanka finance,lanka consultancy,lanka business consultancy,lanka business,business solutions,solutions,educational consultancy,consultant,Business consultancy,Management consulting,Strategic planning,Business strategy,Organizational development,Market analysis,Financial advisory,Process optimization,Change management,Performance improvement,Risk management,Growth strategy,Business transformation,Leadership development,Operational efficiency,sri lankan best business consultancy services,best business consultancy services,sri lankan business consultancy services,lankan business consultancy services,lankan best business consultancy services,business consultancy">
    <meta name="robots" content="index, follow">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="English">
    <meta name="revisit-after" content="1 days">
    <meta name="author" content="alex">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">
    <meta http-equiv="pragma" content="no-cache">

    <title>Alex Business Consultancy (Pvt)Ltd</title>

    <!-- Global Stylesheets -->
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i" rel="stylesheet">
    <link href="css/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/animate/animate.min.css">
    <link rel="stylesheet" href="css/owl-carousel/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl-carousel/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/style.css">

    <link rel="shortcut icon" href="images/uploads/ABC.png">
</head>

<body id="page-top" style="margin: 0;">

<!--====================================================
                    COOKIE CONSENT POPUP
======================================================-->
<div id="cookie-consent" style="display: none; position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); background: linear-gradient(135deg, #0DB3A4, #04418C); color: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); z-index: 1000; max-width: 500px; width: 90%; text-align: center; font-family: 'Roboto Condensed', sans-serif;">
    <p style="font-size: 16px; margin: 0 0 15px; line-height: 1.5; color:white;">We use cookies to enhance your experience on our website. By continuing, you agree to our use of cookies. <a href="privacy-policy.php" style="color: #fff; text-decoration: underline;">Learn more</a></p>
    <div style="display: flex; justify-content: flex-start; gap: 10px;">
        <button id="accept-cookies" style="background: #fff; color: #04418C; border: none; padding: 10px 20px; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; font-family: 'Roboto Condensed', sans-serif;">Accept</button>
        <button id="decline-cookies" style="background: transparent; color: #fff; border: 2px solid #fff; padding: 10px 20px; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; font-family: 'Roboto Condensed', sans-serif;">Decline</button>
    </div>
</div>

<style>
    @media screen and (max-width: 768px) {
        #cookie-consent {
            bottom: 10px;
            padding: 15px;
            max-width: 400px;
        }
        #cookie-consent p {
            font-size: 14px;
        }
        #cookie-consent button {
            padding: 8px 15px;
            font-size: 14px;
        }
    }

    @media screen and (max-width: 400px) {
        #cookie-consent {
            bottom: 5px;
            padding: 10px;
            max-width: 320px;
        }
        #cookie-consent p {
            font-size: 12px;
            margin-bottom: 10px;
        }
        #cookie-consent button {
            padding: 6px 12px;
            font-size: 12px;
        }
    }
</style>

<script>
    // Cookie Consent Logic
    function setCookie(name, value, days) {
        const expires = new Date();
        expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
        document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/`;
    }

    function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const cookieConsent = getCookie('cookieConsent');
        const consentPopup = document.getElementById('cookie-consent');
        const acceptButton = document.getElementById('accept-cookies');
        const declineButton = document.getElementById('decline-cookies');

        if (!cookieConsent) {
            consentPopup.style.display = 'block';
        }

        acceptButton.addEventListener('click', function() {
            setCookie('cookieConsent', 'accepted', 365);
            consentPopup.style.display = 'none';
            // Add logic for non-essential cookies here (e.g., analytics)
        });

        declineButton.addEventListener('click', function() {
            setCookie('cookieConsent', 'declined', 365);
            consentPopup.style.display = 'none';
            // No non-essential cookies will be set
        });
    });
</script>

<!--====================================================
                         HEADER
======================================================-->
<?php include 'header.php';?>

<!--====================================================
                         TEXT SLIDER
======================================================-->
<div style="width: 100vw; margin: 0; text-align: center; font-family: 'Segoe UI', Arial, sans-serif; overflow: hidden; position: relative; height: 60px; background: linear-gradient(135deg, #0DB3A4, #04418C); border-radius: 0; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2); padding: 10px 20px; box-sizing: border-box;">
    <div class="slide" style="position: absolute; white-space: nowrap; font-size: 24px; font-weight: 600; color: #ffffff; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); transform: translateX(100vw); display: none;">We Empower Startups: From Concept to Reality</div>
    <div class="slide" style="position: absolute; white-space: nowrap; font-size: 24px; font-weight: 600; color: #ffffff; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); transform: translateX(100vw); display: none;">We Support Optimizing Business Operations</div>
    <div class="slide" style="position: absolute; white-space: nowrap; font-size: 24px; font-weight: 600; color: #ffffff; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); transform: translateX(100vw); display: none;">We Add Value with Strategic Growth Solutions</div>
    <div class="slide" style="position: absolute; white-space: nowrap; font-size: 24px; font-weight: 600; color: #ffffff; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); transform: translateX(100vw); display: none;">We Provide Customized Consultancy for Business Transformation</div>
</div>

<style>
    @keyframes slideRightToLeft {
        0% { transform: translateX(100vw); opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { transform: translateX(-100%); opacity: 0; }
    }

    .counter-circle {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .counter-circle:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
    }

    .counter-circle > div {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
    }

    .counter-circle > div::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);
    }

    .counter-circle p {
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        transition: color 0.3s ease;
    }

    .counter-circle:hover p {
        color: #0DB3A4 !important;
    }

    /* Desktop view (≥ 992px) */
    @media screen and (min-width: 992px) {
        .hero > div {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        .counter-row {
            display: flex;
            justify-content: space-around;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }
        .counter-circle {
            flex: 0 0 33.33%;
            min-width: 180px;
        }
        .counter-circle > div {
            width: 180px;
            height: 180px;
        }
        .counter-circle span {
            font-size: 28px;
        }
        .counter-circle div div span {
            font-size: 14px;
        }
        .counter-circle div div span:nth-child(2),
        .counter-circle div div span:nth-child(4) {
            font-size: 24px;
        }
        .counter-circle p {
            font-size: 18px;
        }
    }

    @media screen and (max-width: 991px) {
        .counter-row {
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
    }

    @media screen and (max-width: 600px) {
        .slide {
            font-size: 18px !important;
        }
        div[style*='width: 100vw'] {
            padding: 10px 15px !important;
            height: 50px !important;
        }
    }

    @media screen and (max-width: 400px) {
        .slide {
            font-size: 16px !important;
        }
        div[style*='width: 100vw'] {
            padding: 10px 10px !important;
            height: 40px !important;
        }
    }

    @media screen and (max-width: 768px) {
        .hero > div {
            flex-direction: column !important;
            gap: 20px !important;
        }
        .counter-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            width: 100%;
            gap: 20px;
        }
        .counter-circle {
            flex: 0 0 50%;
            min-width: 140px;
            max-width: 160px;
            margin: 0 auto 20px;
            text-align: center;
        }
        .counter-circle > div {
            width: 160px !important;
            height: 160px !important;
            margin: 0 auto;
        }
        .counter-circle span {
            font-size: 24px !important;
        }
        .counter-circle div div span {
            font-size: 12px !important;
        }
        .counter-circle div div span:nth-child(2),
        .counter-circle div div span:nth-child(4) {
            font-size: 20px !important;
        }
        .counter-circle p {
            font-size: 16px !important;
        }
    }

    @media screen and (max-width: 400px) {
        .counter-circle {
            flex: 0 0 50%;
            min-width: 120px;
            max-width: 120px;
        }
        .counter-circle > div {
            width: 120px !important;
            height: 120px !important;
        }
        .counter-circle span {
            font-size: 20px !important;
        }
        .counter-circle div div span {
            font-size: 10px !important;
        }
        .counter-circle div div span:nth-child(2),
        .counter-circle div div span:nth-child(4) {
            font-size: 18px !important;
        }
        .counter-circle p {
            font-size: 14px !important;
        }
    }

    /* Ensure the home section and carousel are visible */
    #home {
        position: relative;
        z-index: 1;
        min-height: 500px;
    }
    #carousel {
        height: 100vh;
        min-height: 500px;
    }
    .carousel-item {
        height: 100%;
    }
    .slide-1 {
        background: url('images/uploads/slide-1.jpg') no-repeat center center/cover;
        height: 100%;
    }
</style>

<script>
    const slides = document.querySelectorAll('.slide');
    let currentSlide = 0;

    function showSlide(index) {
        slides.forEach(slide => {
            slide.style.display = 'none';
            slide.style.animation = 'none';
            slide.style.transform = 'translateX(100vw)';
        });

        slides[index].style.display = 'block';
        slides[index].style.animation = 'slideRightToLeft 15s ease-in-out forwards';
    }

    function nextSlide() {
        showSlide(currentSlide);
        currentSlide = (currentSlide + 1) % slides.length;
    }

    nextSlide();
    setInterval(nextSlide, 11000);

    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function animateCounter(id, start, end, duration) {
        const obj = document.getElementById(id);
        const range = end - start;
        let startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = timestamp - startTime;
            const increment = Math.min(Math.floor((progress / duration) * range + start), end);
            obj.textContent = formatNumber(increment);
            if (progress < duration) {
                requestAnimationFrame(step);
            }
        }
        requestAnimationFrame(step);
    }

    document.addEventListener('DOMContentLoaded', function() {
        animateCounter("counter1", 0, 15, 2000);
        animateCounter("counter2", 0, 1580, 2000);
        animateCounter("counter3-lkr", 0, 9390310022, 2000);
        animateCounter("counter3-usd", 0, 32380379, 2000);
        animateCounter("counter4-lkr", 0, 4419806043, 2000);
        animateCounter("counter4-usd", 0, 14732686, 2000);
        animateCounter("counter5", 0, 6609627, 2000);
        animateCounter("counter6", 0, 31011668, 2000);
    });
</script>

<!--====================================================
                         HOME
======================================================-->
<section id="home">
    <div id="carousel" class="carousel slide carousel-fade" data-ride="carousel">
        <!-- Carousel items -->
        <div class="carousel-inner">
            <div class="carousel-item active slides">
                <div class="overlay" style="background: rgba(0,0,0,0.2); position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;"></div>
                <div class="slide-1" style="background: url('images/uploads/slide-1.jpg') no-repeat center center/cover; height: 100%;"></div>
                <div class="hero" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white; width: 100%; max-width: 1400px; padding: 20px; z-index: 2;">
                    <div style="display: flex; flex-direction: column; gap: 30px;">
                        <!-- First Row: Clients, Employees, Green Leaf -->
                        <div class="counter-row" style="display: flex; justify-content: space-around; flex-wrap: wrap;">
                            <div class="counter-circle" style="flex: 1; min-width: 180px; text-align: center;">
                                <div style="width: 180px; height: 180px; border-radius: 50%; background: linear-gradient(135deg, #7a54c1, #2a0845); display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto;">
                                    <span style="font-size: 28px; font-weight: 700; font-family: 'Roboto Condensed', sans-serif; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);" id="counter1">0</span>
                                </div>
                                <p style="color: white; font-size: 18px; margin: 15px 0 0; font-weight: 600; font-family: 'Roboto Condensed', sans-serif;"><b>Number of<br>Clients</b></p>
                            </div>

                            <div class="counter-circle" style="flex: 1; min-width: 180px; text-align: center;">
                                <div style="width: 180px; height: 180px; border-radius: 50%; background: linear-gradient(135deg, #EB5757, #000000); display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto;">
                                    <span style="font-size: 28px; font-weight: 700; font-family: 'Roboto Condensed', sans-serif; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);" id="counter2">0</span>
                                </div>
                                <p style="color: white; font-size: 18px; margin: 15px 0 0; font-weight: 600; font-family: 'Roboto Condensed', sans-serif;"><b>Number of<br>Employees</b></p>
                            </div>

                            <div class="counter-circle" style="flex: 1; min-width: 180px; text-align: center;">
                                <div style="width: 180px; height: 180px; border-radius: 50%; background: linear-gradient(135deg, #DECBA4, #3E5151); display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto;">
                                    <span style="font-size: 28px; font-weight: 700; font-family: 'Roboto Condensed', sans-serif; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);" id="counter6">0</span>
                                </div>
                                <p style="color: white; font-size: 18px; margin: 15px 0 0; font-weight: 600; font-family: 'Roboto Condensed', sans-serif;"><b>Number of KG's -<br>Green leaf</b></p>
                            </div>
                        </div>

                        <!-- Second Row: Made Tea, Revenue, Assets -->
                        <div class="counter-row" style="display: flex; justify-content: space-around; flex-wrap: wrap;">
                            <div class="counter-circle" style="flex: 1; min-width: 180px; text-align: center;">
                                <div style="width: 180px; height: 180px; border-radius: 50%; background: linear-gradient(135deg, #1CB5E0, #000046); display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto;">
                                    <span style="font-size: 28px; font-weight: 700; font-family: 'Roboto Condensed', sans-serif; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);" id="counter5">0</span>
                                </div>
                                <p style="color: white; font-size: 18px; margin: 15px 0 0; font-weight: 600; font-family: 'Roboto Condensed', sans-serif;"><b>Number of KG's -<br>Made tea</b></p>
                            </div>

                            <div class="counter-circle" style="flex: 1; min-width: 180px; text-align: center;">
                                <div style="width: 180px; height: 180px; border-radius: 50%; background: linear-gradient(135deg, #ad5389, #3c1053); display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto;">
                                    <div style="display: flex; flex-direction: column; gap: 10px;">
                                        <span style="font-size: 14px; font-weight: 700; letter-spacing: 0.5px; font-family: 'Roboto Condensed', sans-serif; color: #fff;">LKR</span>
                                        <span style="font-size: 24px; font-weight: 700; letter-spacing: 0.5px; font-family: 'Roboto Condensed', sans-serif; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);" id="counter3-lkr">0</span>
                                        <span style="font-size: 14px; font-weight: 700; letter-spacing: 0.5px; font-family: 'Roboto Condensed', sans-serif; color: #fff;">USD</span>
                                        <span style="font-size: 24px; font-weight: 700; letter-spacing: 0.5px; font-family: 'Roboto Condensed', sans-serif; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);" id="counter3-usd">0</span>
                                    </div>
                                </div>
                                <p style="color: white; font-size: 18px; margin: 15px 0 0; font-weight: 600; font-family: 'Roboto Condensed', sans-serif;"><b>Total<br>Revenue</b></p>
                            </div>

                            <div class="counter-circle" style="flex: 1; min-width: 180px; text-align: center;">
                                <div style="width: 180px; height: 180px; border-radius: 50%; background: linear-gradient(135deg, #237A57, #093028); display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto;">
                                    <div style="display: flex; flex-direction: column; gap: 10px;">
                                        <span style="font-size: 14px; font-weight: 700; letter-spacing: 0.5px; font-family: 'Roboto Condensed', sans-serif; color: #fff;">LKR</span>
                                        <span style="font-size: 24px; font-weight: 700; letter-spacing: 0.5px; font-family: 'Roboto Condensed', sans-serif; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);" id="counter4-lkr">0</span>
                                        <span style="font-size: 14px; font-weight: 700; letter-spacing: 0.5px; font-family: 'Roboto Condensed', sans-serif; color: #fff;">USD</span>
                                        <span style="font-size: 24px; font-weight: 700; letter-spacing: 0.5px; font-family: 'Roboto Condensed', sans-serif; color: #fff; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);" id="counter4-usd">0</span>
                                    </div>
                                </div>
                                <p style="color: white; font-size: 18px; margin: 15px 0 0; font-weight: 600; font-family: 'Roboto Condensed', sans-serif;"><b>Total<br>Assets</b></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====================================================
                      STORY
======================================================-->
<section id="story">
    <div class="container">
        <div class="row title-bar">
            <div class="col-md-12">
                <h1 class="wow fadeInUp">About Us</h1>
                <div class="heading-border"></div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="story-himg">
                    <img style="border-radius: 15px;" src="images/uploads/image-4.jpg" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-md-6">
                <div class="story-desc">
                    <h3>How to grow world with Us</h3>
                    <div class="heading-border-light"></div>
                    <p style="font-size: 17px;">At AleX_BC, we deliver top-tier business finance consulting services, addressing our client's most critical challenges and opportunities Our expertise spans a wide range of areas, including Accounting and Finance, Cost and Management Accounting, Business Strategy, Marketing, Organizational Structure, Operations, Technology, Digital Transformation, Advanced Analytics, Corporate Finance, Mergers and acquisitions, and Sustainability, across all industries and geographies.</p>
                    <p style="font-size: 17px;">We pride ourselves not only on our deep functional expertise but also on our holistic, integrated approach. By breaking down silos and capturing value across organizational boundaries, we deliver solutions that optimize the whole, rather than focusing solely on individual components. This proven methodology results in a powerful multiplier effect that amplifies the value we bring to our clients.</p>
                    <p class="text-right" style="font-style: italic; font-weight: 700;"><a href="#">Alex Business Consultancy</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====================================================
                     WHAT WE DO
======================================================-->

<!--====================================================
                        ABOUT
======================================================-->

<!--====================================================
                        OFFER
======================================================-->
<section id="comp-offer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-sm-6 desc-comp-offer wow fadeInUp" data-wow-delay="0.2s">
                <h2>What We Offer</h2>
                <div class="heading-border-light"></div>
                <a href="business-finance-consultancy-&-solutions.php"><button style="border-radius:5px;" class="btn btn-general btn-green" role="button">See Our services</button></a>
                <a href="contact.php"><button style="border-radius:5px;" class="btn btn-general btn-white" role="button">Contact Us Today</button></a>
            </div>
            <div class="col-md-3 col-sm-6 desc-comp-offer wow fadeInUp" data-wow-delay="0.4s">
                <div style="border-radius: 15px;" class="desc-comp-offer-cont">
                    <div class="thumbnail-blogs">
                        <div class="caption">
                            <i class="fa fa-chain"></i>
                        </div>
                        <img style="border-top-left-radius: 15px; border-top-right-radius: 15px; width:100%;" src="images/uploads/service/finance.png" class="img-fluid" alt="...">
                    </div>
                    <h3 style="font-size: 20px;">Business Finance Consultancy & Solutions</h3>
                    <p style="font-size: 17px;" class="desc">AleX_BC helps organizations navigate finance transformation by offering a comprehensive suite of solutions. We provide a clear roadmap for organizations to transition from their current state to a future where they create and safeguard sustainable, long-term value for a diverse group of stakeholders.</p>
                    <a href="business-finance-consultancy-&-solutions.php"><i class="fa fa-arrow-circle-o-right"></i>More Details</a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 desc-comp-offer wow fadeInUp" data-wow-delay="0.6s">
                <div style="border-radius: 15px;" class="desc-comp-offer-cont">
                    <div class="thumbnail-blogs">
                        <div class="caption">
                            <i class="fa fa-chain"></i>
                        </div>
                        <img style="border-top-left-radius: 15px; border-top-right-radius: 15px; width:100%;" src="images/uploads/service/operational.png" class="img-fluid" alt="...">
                    </div>
                    <h3 style="font-size: 20px;">Administrative & Operational Consultancy & Solutions</h3>
                    <p style="font-size: 17px;" class="desc">Efficient operations are crucial to any business’s success. We assist companies in streamlining their operations departments to ensure that daily functions run smoothly. Our focus is on optimizing the production process and empowering teams to make informed, strategic decisions.</p>
                    <a href="administrative-&-operational-consultancy-&-solutions.php"><i class="fa fa-arrow-circle-o-right"></i>More Details</a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 desc-comp-offer wow fadeInUp" data-wow-delay="0.6s">
                <div style="border-radius: 15px;" class="desc-comp-offer-cont">
                    <div class="thumbnail-blogs">
                        <div class="caption">
                            <i class="fa fa-chain"></i>
                        </div>
                        <img style="border-top-left-radius: 15px; border-top-right-radius: 15px; width:100%;" src="images/uploads/service/educational.png" class="img-fluid" alt="...">
                    </div>
                    <h3 style="font-size: 20px;">Educational Consultancy & Solutions</h3>
                    <p style="font-size: 17px;" class="desc">Education is constantly evolving, responding to new contexts and shifting guidelines. AleX_BC offers expert consultancy to help educational institutions adapt by improving methods, materials, and overall delivery. Our solutions are designed to enhance the educational experience in a dynamic and ever-changing environment.</p>
                    <a href="educational-consultancy-&-solutions.php"><i class="fa fa-arrow-circle-o-right"></i>More Details</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====================================================
                      FOOTER
======================================================-->
<?php include 'footer.php';?>

<!-- Global JavaScript -->
<script src="js/jquery/jquery.min.js"></script>
<script src="js/popper/popper.min.js"></script>
<script src="js/bootstrap/bootstrap.min.js"></script>
<script src="js/wow/wow.min.js"></script>
<script src="js/owl-carousel/owl.carousel.min.js"></script>

<!-- Plugin JavaScript -->
<script src="js/jquery-easing/jquery.easing.min.js"></script>
<script>
    // ANIMATION
    $(function () {
        new WOW().init();
    });

    // NAVIGATION
    (function($) {
        "use strict";
        $('a.js-scroll-trigger[href*="#"]:not([href="#"])').click(function() {
            var target = $(this.hash);
            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
            if (target.length) {
                $('html, body').animate({
                    scrollTop: (target.offset().top - 0)
                }, 1000, "easeInOutExpo");
                return false;
            }
        });

        $('.js-scroll-trigger').click(function() {
            $('.navbar-collapse').collapse('hide');
        });

        $("a.smooth-scrolls").click(function (event) {
            var section = $(this).attr("href");
            $('html, body').animate({
                scrollTop: ($(section).offset().top - 2)
            }, 1000, "easeInOutExpo");
        });

        $('body').scrollspy({
            target: '#mainNav',
            offset: 62
        });

        jQuery('.search').on("click", function () {
            if(jQuery('.search-btn').hasClass('fa-search')){
                jQuery('.search-open').fadeIn(500);
                jQuery('.search-btn').removeClass('fa-search');
                jQuery('.search-btn').addClass('fa-times');
            } else {
                jQuery('.search-open').fadeOut(500);
                jQuery('.search-btn').addClass('fa-search');
                jQuery('.search-btn').removeClass('fa-times');
            }
        });

        var toggleAffix = function(affixElement, scrollElement, wrapper) {
            var height = affixElement.outerHeight(),
                top = wrapper.offset().top;
            if (scrollElement.scrollTop() >= top){
                wrapper.height(height);
                affixElement.addClass("affix");
            } else {
                affixElement.removeClass("affix");
                wrapper.height('auto');
            }
        };

        $('[data-toggle="affix"]').each(function() {
            var ele = $(this),
                wrapper = $('<div></div>');
            ele.before(wrapper);
            $(window).on('scroll resize', function() {
                toggleAffix(ele, $(this), wrapper);
            });
            toggleAffix(ele, $(window), wrapper);
        });

        $('ul.navbar-nav li.dropdown').hover(function() {
            $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
        }, function() {
            $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
        });
    })(jQuery);

    // LOGIN FORM
    (function($) {
        var $formLogin = $('#login-form');
        var $formRegister = $('#register-form');
        var $divForms = $('#div-forms');
        var $modalAnimateTime = 300;
        var $msgAnimateTime = 150;
        var $msgShowTime = 2000;

        $("form").submit(function () {
            switch(this.id) {
                case "login-form":
                    var $lg_username=$('#login_username').val();
                    var $lg_password=$('#login_password').val();
                    if ($lg_username == "ERROR") {
                        msgChange($('#div-login-msg'), $('#icon-login-msg'), $('#text-login-msg'), "error", "glyphicon-remove", "Login error");
                    } else {
                        msgChange($('#div-login-msg'), $('#icon-login-msg'), $('#text-login-msg'), "success", "glyphicon-ok", "Login OK");
                    }
                    return false;
                case "register-form":
                    var $rg_username=$('#register_username').val();
                    var $rg_email=$('#register_email').val();
                    var $rg_password=$('#register_password').val();
                    if ($rg_username == "ERROR") {
                        msgChange($('#div-register-msg'), $('#icon-register-msg'), $('#text-register-msg'), "error", "glyphicon-remove", "Register error");
                    } else {
                        msgChange($('#div-register-msg'), $('#icon-register-msg'), $('#text-register-msg'), "success", "glyphicon-ok", "Register OK");
                    }
                    return false;
                default:
                    return false;
            }
            return false;
        });

        $('#login_register_btn').click( function () { modalAnimate($formLogin, $formRegister) });
        $('#register_login_btn').click( function () { modalAnimate($formRegister, $formLogin); });

        function modalAnimate ($oldForm, $newForm) {
            var $oldH = $oldForm.height();
            var $newH = $newForm.height();
            $divForms.css("height",$oldH);
            $oldForm.fadeToggle($modalAnimateTime, function(){
                $divForms.animate({height: $newH}, $modalAnimateTime, function(){
                    $newForm.fadeToggle($modalAnimateTime);
                });
            });
        }

        function msgFade ($msgId, $msgText) {
            $msgId.fadeOut($msgAnimateTime, function() {
                $(this).text($msgText).fadeIn($msgAnimateTime);
            });
        }
    })(jQuery);

    // AUTO WRITER
    var TxtType = function(el, toRotate, period) {
        this.toRotate = toRotate;
        this.el = el;
        this.loopNum = 0;
        this.period = parseInt(period, 10) || 2000;
        this.txt = '';
        this.tick();
        this.isDeleting = false;
    };

    TxtType.prototype.tick = function() {
        var i = this.loopNum % this.toRotate.length;
        var fullTxt = this.toRotate[i];

        if (this.isDeleting) {
            this.txt = fullTxt.substring(0, this.txt.length - 1);
        } else {
            this.txt = fullTxt.substring(0, this.txt.length + 1);
        }

        this.el.innerHTML = '<span class="wrap">'+this.txt+'</span>';

        var that = this;
        var delta = 200 - Math.random() * 100;

        if (this.isDeleting) { delta /= 2; }

        if (!this.isDeleting && this.txt === fullTxt) {
            delta = this.period;
            this.isDeleting = true;
        } else if (this.isDeleting && this.txt === '') {
            this.isDeleting = false;
            this.loopNum++;
            delta = 500;
        }

        setTimeout(function() {
            that.tick();
        }, delta);
    };

    window.onload = function() {
        var elements = document.getElementsByClassName('typewrite');
        for (var i=0; i<elements.length; i++) {
            var toRotate = elements[i].getAttribute('data-type');
            var period = elements[i].getAttribute('data-period');
            if (toRotate) {
                new TxtType(elements[i], JSON.parse(toRotate), period);
            }
        }
        var css = document.createElement("style");
        css.type = "text/css";
        css.innerHTML = ".typewrite > .wrap { border-right: 0.08em solid #fff}";
        document.body.appendChild(css);
    };

    // HOME TEXT SCROLL
    (function($) {
        $('.carousel').carousel();
    })(jQuery);

    // BLOG
    $( document ).ready(function() {
        $('.thumbnail-blogs').hover(
            function(){
                $(this).find('.caption').slideDown(250);
            },
            function(){
                $(this).find('.caption').slideUp(205);
            }
        );
    });

    // THOUGHTS
    (function($) {
        $("#clients-list").owlCarousel({
            items: 6,
            autoplay: true,
            smartSpeed: 700,
            loop: true,
            dots:false,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1
                },
                480: {
                    items: 3
                },
                768: {
                    items: 5
                },
                992: {
                    items: 6
                }
            }
        });
    })(jQuery);
    $('#thought-desc').owlCarousel({
        items: 1,
        autoplay: true,
        smartSpeed: 700,
        loop: true,
        autoplayHoverPause: true
    });

    // BACK TO TOP
    (function($) {
        $(window).scroll(function () {
            if ($(this).scrollTop() < 50) {
                $("nav").removeClass("vesco-top-nav");
                $("#back-to-top").fadeOut();
            } else {
                $("nav").addClass("vesco-top-nav");
                $("#back-to-top").fadeIn();
            }
        });
    })(jQuery);

    // TESTIMONIALS
    $('#customers-testimonials').owlCarousel({
        items: 1,
        autoplay: true,
        smartSpeed: 700,
        loop: true,
        autoplayHoverPause: true
    });
</script>

<div class="wabtn" id="wabutton">
    <style>
        [wa-tooltip] {
            position: relative;
            cursor: default;
        }
        [wa-tooltip]:hover::before {
            content: attr(wa-tooltip);
            font-size: 16px;
            text-align: center;
            position: absolute;
            display: block;
            right: calc(0% - 100px);
            left: null;
            min-width: 200px;
            max-width: 200px;
            bottom: calc(100% + 10px);
            transform: translate(-50%);
            animation: fade-in 500ms ease;
            background: #0db3a4;
            border-radius: 4px;
            padding: 10px;
            color: #ffffff;
            z-index: 1;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
    <a wa-tooltip="Click here to chat with Us" target="_blank" href="https://wa.me/94768036368?text=Hey,%20Can%20i%20know%20about%20your%20consultancy%20services?" style="cursor: pointer; height: 62px; width: auto; padding: 10px 10px 10px 10px; position: fixed !important; color: #fff; bottom: 20px; right: 20px; display: flex; font-size: 18px; font-weight: 600; align-items: center; z-index: 999999999 !important; background-color: #04418c; box-shadow: 4px 5px 10px rgba(0, 0, 0, 0.4); border-radius: 100px; animation: pulse 2.5s ease infinite;">
        <svg width="42" height="42" style="padding: 5px;" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_1024_354)"><path d="M23.8759 4.06939C21.4959 1.68839 18.3316 0.253548 14.9723 0.0320463C11.613 -0.189455 8.28774 0.817483 5.61565 2.86535C2.94357 4.91323 1.10682 7.86244 0.447451 11.1638C-0.21192 14.4652 0.351026 17.8937 2.03146 20.8109L0.0625 28.0004L7.42006 26.0712C9.45505 27.1794 11.7353 27.7601 14.0524 27.7602H14.0583C16.8029 27.7599 19.4859 26.946 21.768 25.4212C24.0502 23.8965 25.829 21.7294 26.8798 19.1939C27.9305 16.6583 28.206 13.8682 27.6713 11.1761C27.1367 8.48406 25.8159 6.01095 23.8759 4.06939ZM14.0583 25.4169H14.0538C11.988 25.417 9.96008 24.8617 8.1825 23.8091L7.7611 23.5593L3.3945 24.704L4.56014 20.448L4.28546 20.0117C2.92594 17.8454 2.32491 15.2886 2.57684 12.7434C2.82877 10.1982 3.91938 7.80894 5.67722 5.95113C7.43506 4.09332 9.76045 2.87235 12.2878 2.48017C14.8152 2.08799 17.4013 2.54684 19.6395 3.78457C21.8776 5.02231 23.641 6.96875 24.6524 9.3179C25.6638 11.6671 25.8659 14.2857 25.2268 16.7622C24.5877 19.2387 23.1438 21.4326 21.122 22.999C19.1001 24.5655 16.6151 25.4156 14.0575 25.4157L14.0583 25.4169Z" fill="#E0E0E0"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M10.6291 7.98363C10.3723 7.41271 10.1019 7.40123 9.85771 7.39143C9.65779 7.38275 9.42903 7.38331 9.20083 7.38331C9.0271 7.3879 8.8562 7.42837 8.69887 7.5022C8.54154 7.57602 8.40119 7.68159 8.28663 7.81227C7.899 8.17929 7.59209 8.62305 7.38547 9.11526C7.17884 9.60747 7.07704 10.1373 7.08655 10.6711C7.08655 12.3578 8.31519 13.9877 8.48655 14.2164C8.65791 14.4452 10.8581 18.0169 14.3425 19.3908C17.2382 20.5327 17.8276 20.3056 18.4562 20.2485C19.0848 20.1913 20.4843 19.4194 20.7701 18.6189C21.056 17.8183 21.0557 17.1323 20.9701 16.989C20.8844 16.8456 20.6559 16.7605 20.3129 16.5889C19.9699 16.4172 18.2849 15.5879 17.9704 15.4736C17.656 15.3594 17.4275 15.3023 17.199 15.6455C16.9705 15.9888 16.3139 16.7602 16.1137 16.9895C15.9135 17.2189 15.7136 17.2471 15.3709 17.0758C14.3603 16.6729 13.4275 16.0972 12.6143 15.3745C11.8648 14.6818 11.2221 13.8819 10.7072 13.0007C10.5073 12.6579 10.6857 12.472 10.8579 12.3007C11.0119 12.1472 11.2006 11.9005 11.3722 11.7003C11.5129 11.5271 11.6282 11.3346 11.7147 11.1289C11.7603 11.0343 11.7817 10.9299 11.7768 10.825C11.7719 10.7201 11.7409 10.6182 11.6867 10.5283C11.6001 10.3566 10.9337 8.66151 10.6291 7.98363Z" fill="white"></path><path d="M23.7628 4.02445C21.4107 1.66917 18.2825 0.249336 14.9611 0.0294866C11.6397 -0.190363 8.35161 0.804769 5.70953 2.82947C3.06745 4.85417 1.25154 7.77034 0.600156 11.0346C-0.051233 14.299 0.506321 17.6888 2.16894 20.5724L0.222656 27.6808L7.49566 25.7737C9.50727 26.8692 11.7613 27.4432 14.0519 27.4434H14.0577C16.7711 27.4436 19.4235 26.6392 21.6798 25.1321C23.936 23.6249 25.6947 21.4825 26.7335 18.9759C27.7722 16.4693 28.0444 13.711 27.5157 11.0497C26.9869 8.38835 25.6809 5.94358 23.7628 4.02445ZM14.0577 25.1269H14.0547C12.0125 25.1271 10.0078 24.5782 8.25054 23.5377L7.8339 23.2907L3.51686 24.4222L4.66906 20.2143L4.39774 19.7831C3.05387 17.6415 2.4598 15.1141 2.70892 12.598C2.95804 10.082 4.03622 7.72013 5.77398 5.88366C7.51173 4.04719 9.81051 2.84028 12.3089 2.45266C14.8074 2.06505 17.3638 2.5187 19.5763 3.74232C21.7888 4.96593 23.5319 6.89011 24.5317 9.21238C25.5314 11.5346 25.7311 14.1233 25.0993 16.5714C24.4675 19.0195 23.0401 21.1883 21.0414 22.7367C19.0427 24.2851 16.5861 25.1254 14.0577 25.1255V25.1269Z" fill="white"></path></g><defs><clipPath id="clip0_1024_354"><rect width="27.8748" height="28" fill="white" transform="translate(0.0625)"></rect></clipPath></defs></svg>
        <span class="button-text">Chat with Us</span>
    </a>
    
        <!--Loading animation start-->
    
    <!-- Modern Preloader with Logo -->
<div class="preloader" id="preloader">
    <div class="loader-logo"></div>
    <div class="loader-text">Loading...</div>
</div>

<style>
    /* Brand Colors */
    :root {
        --primary-color: #0DB3A4;
        --secondary-color: #04418C;
        --text-light: #fff;
    }

    /* Preloader Styles with Logo */
    .preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.5s ease-out;
    }
    .preloader.hidden {
        opacity: 0;
        pointer-events: none;
    }
    .loader-logo {
        width: 100px;
        height: 100px;
        background: url('images/uploads/ABC.png') no-repeat center center;
        background-size: contain;
        animation: pulseLogo 1.5s ease-in-out infinite;
    }
    .loader-text {
        color: var(--text-light);
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        margin-top: 20px;
        animation: pulse 1.5s ease-in-out infinite;
    }
    @keyframes pulseLogo {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
</style>

<script>
    // Preloader Script
    window.addEventListener('load', function() {
        const preloader = document.getElementById('preloader');
        setTimeout(() => {
            preloader.classList.add('hidden');
        }, 1000);
    });
</script>
    
    <!--Loading animation end-->
    
</div>
</body>
</html>
