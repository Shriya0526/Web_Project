<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Haven IT Hub</title>

    <!-- Favicons -->
    <link rel="icon" href="/assets/Images/Logo4.png" type="image/png" />
    <link rel="icon" href="/assets/Images/Logo.webp" type="image/webp" />
    <link rel="shortcut icon" href="/assets/Images/Logo.ico" type="image/x-icon" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <meta name="description" content="Join Hackers Haven to learn affordable ethical hacking, cyber security and networking with video courses, ebooks and expert guidance." />

    <!-- Organization Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Haven IT Hub",
        "url": "https://havenITsupport.com",
        "logo": "https://havenITsupport.com/assets/Images/Logo4.png"
    }
    </script>

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-K6KFEF878E"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){ dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-K6KFEF878E');
    </script>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <!-- AOS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600;700&display=swap');

        :root {
            --primary-green: #00ff99;
            --secondary-green: #00cc77;
            --dark-bg: #05070c;
            --card-bg: #18181b;
            --text-light: #f5f7ff;
            --nav-text: #e5e9ff;
            --nav-text-hover: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #05070c 0%, #080c14 50%, #05070d 100%);
            color: var(--text-light);
            font-family: 'Rajdhani', sans-serif;
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
        }

        /* Matrix background */
        .matrix-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            opacity: .15;
        }

        .matrix-column {
            position: absolute;
            top: -100%;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: var(--primary-green);
            text-shadow: 0 0 8px var(--primary-green);
            animation: matrixFall linear infinite;
            white-space: nowrap;
        }

        @keyframes matrixFall {
            0%   { top: -100%; opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }

        .matrix-column:nth-child(1) { left: 5%;  animation: matrixFall 12s linear 0s infinite; }
        .matrix-column:nth-child(2) { left: 15%; animation: matrixFall 15s linear 2s infinite; }
        .matrix-column:nth-child(3) { left: 25%; animation: matrixFall 18s linear 4s infinite; }
        .matrix-column:nth-child(4) { left: 35%; animation: matrixFall 14s linear 1s infinite; }
        .matrix-column:nth-child(5) { left: 45%; animation: matrixFall 16s linear 3s infinite; }
        .matrix-column:nth-child(6) { left: 55%; animation: matrixFall 17s linear 5s infinite; }
        .matrix-column:nth-child(7) { left: 65%; animation: matrixFall 13s linear 2s infinite; }
        .matrix-column:nth-child(8) { left: 75%; animation: matrixFall 19s linear 4s infinite; }
        .matrix-column:nth-child(9) { left: 85%; animation: matrixFall 15s linear 1s infinite; }
        .matrix-column:nth-child(10){ left: 95%; animation: matrixFall 16s linear 3s infinite; }

        /* Grid overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0, 255, 153, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 153, 0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
            pointer-events: none;
        }

        /* Scroll progress */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-green), #00ffcc);
            z-index: 9999;
            transition: width .1s ease;
            box-shadow: 0 0 15px var(--primary-green), 0 0 30px rgba(0, 255, 153, .5);
        }

        /* NAVBAR */
        .navbar.haven-nav {
            background-color: #05070c;
            border-bottom: 2px solid var(--primary-green);
            box-shadow: 0 2px 34px rgba(0, 0, 0, 0.5);
            padding-top: 14px;
            padding-bottom: 14px;
            position: sticky;
            top: 0;
            z-index: 1040;
            overflow: visible;          /* do not clip dropdowns */
        }

        .navbar.haven-nav::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
              repeating-linear-gradient(120deg,
                rgba(0,255,153,.08) 0,
                rgba(0,255,153,.08) 8px,
                transparent 8px,
                transparent 16px);
            opacity: .12;
            mix-blend-mode: screen;
            animation: navSweep 14s linear infinite;
            pointer-events: none;       /* important so clicks go through */
            z-index: -1;                /* behind everything */
        }

        @keyframes navSweep {
            0%   { transform: translateX(-25%); }
            50%  { transform: translateX(25%); }
            100% { transform: translateX(-25%); }
        }

        .navbar.haven-nav .container {
            max-width: 1820px;
            position: relative;
            z-index: 1;                 /* above ::after */
        }

        .haven-nav .navbar-brand {
            display: flex;
            align-items: center;
            margin-right: 1rem;
        }

        .haven-nav .navbar-brand img.main-logo {
            height: 34px;
            filter: drop-shadow(0 0 14px rgba(0, 255, 153, .8));
            transition: transform .3s ease, filter .3s ease;
        }

        .haven-nav .navbar-brand:hover img.main-logo {
            transform: translateY(-1px) scale(1.04);
            filter: drop-shadow(0 0 18px rgba(0, 255, 153, 1));
        }

        .haven-nav .navbar-brand .brand-text {
            margin-left: 10px;
            font-family: 'Orbitron', sans-serif;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: .12em;
            color: #eaeaea;
            text-transform: uppercase;
        }

        .haven-nav .navbar-nav .nav-link {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: .95rem;
            padding: .6rem 1rem;
            color: var(--nav-text);
            white-space: nowrap;
            position: relative;
            transition: color .2s ease, transform .2s ease;
        }

        .haven-nav .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            left: 1rem;
            right: 1rem;
            bottom: 0.25rem;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--primary-green), #00e0ff);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform .25s ease-out;
            box-shadow: 0 0 12px rgba(0,255,153,.6);
        }

        .haven-nav .navbar-nav .nav-link:hover,
        .haven-nav .navbar-nav .nav-link:focus,
        .haven-nav .navbar-nav .nav-link.active {
            color: var(--primary-green);
            transform: translateY(-1px);
        }

        .haven-nav .navbar-nav .nav-link:hover::after,
        .haven-nav .navbar-nav .nav-link.active::after {
            transform: scaleX(1);
        }

        /* Dropdown base: always above navbar */
        .haven-nav .dropdown-menu {
            background: #0b0f1a;
            border: 1px solid rgba(0, 255, 153, 0.25);
            border-radius: .5rem;
            padding: .5rem 0;
            box-shadow: 0 16px 40px rgba(0,0,0,.85);
            z-index: 2000;          /* higher than navbar & glow */
            margin-top: 0.5rem;
        }

        .haven-nav .dropdown-item {
            color: var(--nav-text);
            font-size: .9rem;
            padding: .4rem 1.1rem;
        }

        .haven-nav .dropdown-item:hover {
            background: var(--primary-green);
            color: #05070c;
        }

        /* Desktop hover open only on hover-capable devices */
        @media (hover: hover) and (min-width: 992px) {
            .haven-nav { min-height: 60px; }

            .haven-nav .navbar-nav {
                align-items: center;
            }

            .haven-nav .nav-link {
                padding: 0.45rem 1rem;
                font-size: 0.9rem;
            }

            .haven-nav .nav-link i {
                font-size: 0.95rem;
                margin-right: 6px;
            }

            .haven-nav .nav-item.dropdown:hover > .dropdown-menu {
                display: block;
            }
        }

        /* CTA */
        .haven-cta-btn {
            background: var(--primary-green);
            border-color: var(--primary-green);
            color: #05070c;
            font-weight: 700;
            padding: .55rem 1.4rem;
            border-radius: 999px;
            box-shadow: 0 0 18px rgba(0,255,153,.5);
            transition: transform .2s, box-shadow .2s, background .2s;
        }

        .haven-cta-btn:hover {
            background: #0cf0a0;
            border-color: #0cf0a0;
            color: #05070c;
            transform: translateY(-1px);
            box-shadow: 0 0 26px rgba(0,255,153,.8);
        }

        /* Toggler */
        .haven-nav .navbar-toggler {
            border: none;
            padding: 0;
            position: relative;
            z-index: 3;
        }

        .burger-menu span {
            display: block;
            width: 22px;
            height: 2px;
            background: #686790;
            margin: 4px 0;
            transition: .3s;
        }

        .navbar-toggler[aria-expanded="true"] .top-bar {
            transform: translateY(6px) rotate(45deg);
        }
        .navbar-toggler[aria-expanded="true"] .middle-bar {
            opacity: 0;
        }
        .navbar-toggler[aria-expanded="true"] .bottom-bar {
            transform: translateY(-6px) rotate(-45deg);
        }

        /* Mobile / tablet – click only */
        @media (max-width: 991.98px) {
            .haven-nav .navbar-collapse {
                background: #05070c;
                padding: 0.4rem 0.6rem 0.8rem;
                border-top: 1px solid rgba(0,255,153,.3);
                box-shadow: 0 15px 40px rgba(0,0,0,.9);
                overflow: visible;         /* dropdown can extend */
                z-index: 1500;
            }

            .haven-nav .navbar-nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 0;
            }

            .haven-nav .nav-item {
                width: 100%;
            }

            .haven-nav .nav-link {
                width: 100%;
                padding: 0.55rem 0.6rem;
                font-size: 0.95rem;
                text-align: left;
            }

            .haven-nav .dropdown-menu {
                position: static;
                float: none;
                background: #05070f;
                border: none;
                padding: 0.25rem 0 0.4rem 1.7rem;
                box-shadow: none;
                margin-top: 0;          /* directly under parent */
            }

            .haven-nav .nav-link.dropdown-toggle::after {
                margin-left: .35rem;
            }
        }
    </style>
</head>

<body>
    <!-- Matrix Rain Background -->
    <div class="matrix-bg">
        <div class="matrix-column">10101010</div>
        <div class="matrix-column">01010101</div>
        <div class="matrix-column">11001100</div>
        <div class="matrix-column">00110011</div>
        <div class="matrix-column">10011001</div>
        <div class="matrix-column">01100110</div>
        <div class="matrix-column">11110000</div>
        <div class="matrix-column">00001111</div>
        <div class="matrix-column">10101010</div>
        <div class="matrix-column">01010101</div>
    </div>

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg haven-nav">
        <div class="container">

            <!-- Brand -->
            <a class="navbar-brand" href="/index.php">
                <img class="main-logo" src="/assets/Images/Logo4.png" alt="Haven IT Hub Logo">
                <span class="brand-text">HAVEN IT HUB</span>
            </a>

            <!-- Toggler -->
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMain"
                    aria-controls="navbarMain"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="burger-menu">
                    <span class="top-bar"></span>
                    <span class="middle-bar"></span>
                    <span class="bottom-bar"></span>
                </span>
            </button>

            <!-- Menu + CTA -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav m-auto" id="menu-header-menu">
                    <!-- Home -->
                    <li class="nav-item level-1">
                        <a class="nav-link" href="/index.php">
                            <i class="fas fa-home me-2"></i> Home
                        </a>
                    </li>

                    <!-- Managed Services -->
                    <li class="nav-item dropdown level-1">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="nav-managed"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <i class="fas fa-cogs me-2"></i> Managed Services
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="nav-managed">
                            <li><a class="dropdown-item" href="/users/it-support.php">IT Support</a></li>
                            <li><a class="dropdown-item" href="/users/co-managed-it.php">Co-Managed IT</a></li>
                            <li><a class="dropdown-item" href="/users/cloud-services.php">Cloud Services</a></li>
                            <li><a class="dropdown-item" href="/users/microsoft-azure.php">Microsoft Azure</a></li>
                            <li><a class="dropdown-item" href="/users/voip-telecom.php">VoIP & Telecom</a></li>
                            <li><a class="dropdown-item" href="/users/onsite-office-moves.php">Onsite Office Moves</a></li>
                        </ul>
                    </li>

                    <!-- Cyber Security -->
                    <li class="nav-item dropdown level-1">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="nav-cyber"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <i class="fas fa-shield-alt me-2"></i> Cyber Security
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="nav-cyber">
                            <li><a class="dropdown-item" href="/users/network.php">Network Security</a></li>
                            <li><a class="dropdown-item" href="/users/endpoint.php">Endpoint Protection</a></li>
                            <li><a class="dropdown-item" href="/users/training.php">Awareness Training</a></li>
                            <li><a class="dropdown-item" href="/users/backup-continuity.php">Backup &amp; Business Continuity</a></li>
                        </ul>
                    </li>

                    <!-- Blog -->
                    <li class="nav-item level-1">
                        <a class="nav-link" href="/users/blog.php">
                            <i class="fas fa-blog me-2"></i> Blog
                        </a>
                    </li>

                    <!-- Who We Help -->
                    <li class="nav-item level-1 dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="nav-who-we-help"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <i class="fas fa-users me-2"></i> Who We Help
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="nav-who-we-help">
                            <li><a class="dropdown-item" href="/users/architecture-design.php">Architecture &amp; Design</a></li>
                            <li><a class="dropdown-item" href="/users/automotive.php">Automotive</a></li>
                            <li><a class="dropdown-item" href="/users/biotechnology.php">Biotechnology</a></li>
                            <li><a class="dropdown-item" href="/users/construction.php">Construction</a></li>
                            <li><a class="dropdown-item" href="/users/finance-insurance.php">Finance &amp; Insurance</a></li>
                            <li><a class="dropdown-item" href="/users/healthcare.php">Healthcare</a></li>
                            <li><a class="dropdown-item" href="/users/law-office-firms.php">Law Offices &amp; Law Firms</a></li>
                            <li><a class="dropdown-item" href="/users/logistic-distribution.php">Logistics &amp; Distribution</a></li>
                            <li><a class="dropdown-item" href="/users/manufacturing.php">Manufacturing</a></li>
                            <li><a class="dropdown-item" href="/users/non-profit.php">Non Profit</a></li>
                            <li><a class="dropdown-item" href="/users/retail.php">Retail</a></li>
                        </ul>
                    </li>

                    <!-- Shop -->
                    <li class="nav-item dropdown level-1">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="nav-shop"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <i class="fas fa-shopping-cart me-2"></i> Shop
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="nav-shop">
                            <li><a class="dropdown-item" href="/users/switches.php">Switches</a></li>
                            <li><a class="dropdown-item" href="/users/routers.php">Routers</a></li>
                            <li><a class="dropdown-item" href="/users/servers.php">Servers</a></li>
                            <li><a class="dropdown-item" href="/users/computers.php">Computers</a></li>
                        </ul>
                    </li>

                    <!-- Contact -->
                    <li class="nav-item level-1">
                        <a class="nav-link" href="/includes/pages/contact.php">
                            <i class="fas fa-envelope me-2"></i> Contact
                        </a>
                    </li>

                    <!-- News -->
                    <li class="nav-item level-1">
                        <a class="nav-link" href="/users/news.php">
                            <i class="fas fa-newspaper me-2"></i> News
                        </a>
                    </li>

                    <!-- Get Support CTA -->
                    <li class="nav-item mt-2 mt-lg-0">
                        <a href="/includes/pages/Get-Support.php" class="btn btn-primary haven-cta-btn w-100 w-lg-auto text-center">
                            <span class="d-inline">Get Support</span>
                            <i class="fa-solid fa-headset ms-1"></i>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <script>
        // Scroll progress + navbar state
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.haven-nav');
            if (navbar) {
                if (window.scrollY > 50) navbar.classList.add('scrolled');
                else navbar.classList.remove('scrolled');
            }
            const scrollProgress = document.getElementById('scrollProgress');
            if (scrollProgress) {
                const scrollPercentage =
                    (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
                scrollProgress.style.width = scrollPercentage + '%';
            }
        });

        // Active link highlight
        const currentPath = window.location.pathname;
        document.querySelectorAll('.haven-nav .nav-link').forEach(link => {
            const href = link.getAttribute('href');
            if (href && href !== '#' && currentPath.startsWith(href)) {
                link.classList.add('active');
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            easing: 'ease-out-cubic',
            once: true
        });
    </script>
</body>
</html>

