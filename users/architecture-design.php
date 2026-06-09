<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

<style>
    body {
        background: linear-gradient(120deg, #181a24 90%, #23273a 120%);
        color: #e9fff2;
        font-family: 'Montserrat', Arial, sans-serif;
        min-height: 100vh;
        margin: 0;
        position: relative;
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: fixed;
        inset: 0;
        z-index: 0;
        background-image:
            linear-gradient(rgba(0, 255, 153, .04)1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 153, .04)1px, transparent 1px);
        background-size: 54px 54px;
        pointer-events: none;
        animation: gridMove 22s linear infinite;
    }

    @keyframes gridMove {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(54px, 54px);
        }
    }

    .particle {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        opacity: .35;
        background: #00ff9955;
        box-shadow: 0 0 30px #00ff99aa, 0 0 2px #fff;
        z-index: 0;
    }

    .particle.pulse {
        animation: pulseGlow 2.7s infinite alternate;
    }

    @keyframes pulseGlow {
        0% {
            opacity: .18;
            box-shadow: 0 0 10px #00ff9977;
        }

        100% {
            opacity: .6;
            box-shadow: 0 0 32px #00ff99ee, 0 0 3px #fff;
        }
    }

    /* SCROLL PROGRESS BAR */
    .scroll-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0%;
        background: linear-gradient(90deg, #00ff99, #00bfff);
        z-index: 9999;
        box-shadow: 0 0 12px rgba(0, 255, 153, .7);
        transform-origin: left center;
    }

    /* GLOBAL BLOB BACKGROUND */
    .page-blob-wrap {
        position: fixed;
        inset: 0;
        overflow: hidden;
        z-index: 0;
        pointer-events: none;
    }

    .page-blob {
        position: absolute;
        width: 520px;
        height: 520px;
        background: radial-gradient(circle at 30% 20%, #00ff99, #00bfff 65%, transparent 80%);
        filter: blur(26px);
        opacity: 0.55;
        top: -10%;
        right: -12%;
        mix-blend-mode: screen;
        animation: blobMorph 26s ease-in-out infinite;
    }

    @keyframes blobMorph {
        0% {
            transform: translate(0%, 0%) scale(1) rotate(0deg);
            border-radius: 60% 40% 30% 70% / 100% 85% 92% 74%;
        }

        33% {
            transform: translate(-20%, 18%) scale(1.1) rotate(18deg);
            border-radius: 40% 60% 70% 30% / 60% 80% 30% 70%;
        }

        66% {
            transform: translate(-45%, -5%) scale(1.05) rotate(-22deg);
            border-radius: 72% 28% 45% 55% / 68% 32% 58% 42%;
        }

        100% {
            transform: translate(0%, 0%) scale(1) rotate(0deg);
            border-radius: 60% 40% 30% 70% / 100% 85% 92% 74%;
        }
    }

    /* HERO */
    .hero-section {
        padding: 90px 0 40px 0;
        position: relative;
        z-index: 1;
    }

    .hero-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 32px;
    }

    .hero-left {
        flex: 1 1 320px;
        position: relative;
        z-index: 2;
    }

    .hero-right {
        flex: 1 1 260px;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 2.6rem;
        font-weight: 900;
        color: #00ff99;
        text-shadow: 0 0 40px #00ff9988, 0 0 2px #fff;
        font-family: 'Orbitron', sans-serif;
        margin-bottom: 14px;
        letter-spacing: 1px;
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: 6px 14px;
        border-radius: 999px;
        border: 1px solid rgba(0, 255, 153, .6);
        background: rgba(2, 10, 8, .8);
        font-size: .85rem;
        color: #aefee3;
        margin-bottom: 10px;
    }

    .hero-tag i {
        color: #00ff99;
    }

    .hero-subtitle {
        color: #d0ffe6;
        font-size: 1.03rem;
        margin-bottom: 18px;
    }

    .hero-bullets {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
        font-size: .95rem;
    }

    .hero-bullets li {
        margin-bottom: 6px;
    }

    .hero-bullets i {
        color: #00ff99;
        margin-right: 6px;
    }

    .btn-main {
        background: linear-gradient(90deg, #20e878, #00ff99 80%);
        color: #141f1b;
        font-weight: 700;
        padding: 11px 30px;
        border-radius: 28px;
        font-size: .98rem;
        box-shadow: 0 0 18px #00ff9940;
        border: none;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all .25s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
    }

    .btn-main:hover {
        background: linear-gradient(90deg, #00ff99, #20e878);
        color: #0a1812;
        box-shadow: 0 0 46px #00ff99bb, 0 0 18px #fff;
        transform: translateY(-2px) scale(1.05);
    }

    .hero-image {
        max-width: 380px;
        border-radius: 22px;
        border: 2px solid rgba(0, 255, 153, .7);
        box-shadow: 0 0 40px #00ff9944;
    }

    .azure-pill {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: 6px 14px;
        border-radius: 999px;
        border: 1px solid rgba(0, 255, 153, .7);
        background: rgba(3, 10, 8, .85);
        font-size: .85rem;
        color: #c8ffe8;
        margin-top: 10px;
    }

    .azure-pill i {
        color: #00ff99;
    }

    /* GENERIC SECTIONS */
    .section {
        padding: 40px 0 30px 0;
        position: relative;
        z-index: 1;
    }

    .section-header {
        text-align: center;
        margin-bottom: 26px;
    }

    .section-title {
        font-size: 1.9rem;
        font-weight: 700;
        color: #00ff99;
        text-shadow: 0 0 18px #00ff9966;
    }

    .section-sub {
        color: #bfffe6;
        font-size: .98rem;
        max-width: 780px;
        margin: 8px auto 0 auto;
    }

    .three-col {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        justify-content: center;
    }

    /* 3D TILT FEATURES */
    .features-wrapper {
        perspective: 1200px;
    }

    .card-feature {
        background: linear-gradient(135deg, rgba(15, 25, 21, .96), rgba(9, 15, 14, .96));
        border: 2px solid rgba(0, 255, 153, .7);
        border-radius: 18px;
        flex: 1 1 250px;
        max-width: 320px;
        padding: 1.2rem 1.1rem 1.3rem;
        box-shadow: 0 10px 30px #00ff9933;
        position: relative;
        overflow: hidden;
        text-align: left;
        transform-style: preserve-3d;
        transform: translateY(0) rotateX(0deg) rotateY(0deg);
        transition:
            transform .35s cubic-bezier(.22, .61, .36, 1),
            box-shadow .35s,
            border-color .35s,
            background .35s;
    }

    .card-feature::before {
        content: '';
        position: absolute;
        inset: -70px auto auto -70px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: radial-gradient(circle, #00ff99 9%, transparent 80%);
        opacity: .07;
    }

    .card-feature:hover {
        transform: translateY(-10px) rotateX(6deg) rotateY(-6deg);
        box-shadow: 0 26px 60px rgba(0, 255, 153, .4);
        border-color: #00ffea;
        background: radial-gradient(circle at top left, rgba(0, 255, 153, .18), rgba(5, 10, 10, .98));
    }

    .card-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        color: #00ff99;
        text-shadow: 0 0 16px #00ff99bb;
    }

    .card-title {
        font-weight: 700;
        font-size: 1.03rem;
        margin-bottom: 6px;
        color: #e5feff;
    }

    .card-text {
        font-size: .93rem;
        color: #e8ffff;
        line-height: 1.6;
    }

    /* METRICS */
    .metrics-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        margin-top: 20px;
    }

    .metric-card {
        flex: 1 1 180px;
        max-width: 220px;
        background: radial-gradient(circle at top, #00ff9920, rgba(5, 10, 10, .98));
        border-radius: 18px;
        border: 1.5px solid rgba(0, 255, 153, .5);
        padding: 14px 14px 16px 14px;
        text-align: center;
        box-shadow: 0 10px 28px #00ff9925;
    }

    .metric-label {
        font-size: .8rem;
        text-transform: uppercase;
        letter-spacing: .16em;
        color: #aefee3;
    }

    .metric-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: #fff;
        margin-top: 4px;
    }

    .metric-note {
        font-size: .8rem;
        color: #c9ffe7;
        margin-top: 3px;
    }

    /* PROCESS – STAGGER ANIMATION */
    .process-grid {
        max-width: 780px;
        margin: 0 auto;
    }

    @keyframes stepSlideUp {
        0% {
            opacity: 0;
            transform: translateY(24px) scale(.96);
        }

        60% {
            opacity: 1;
            transform: translateY(-3px) scale(1.02);
        }

        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .step {
        display: flex;
        gap: 14px;
        margin-bottom: 18px;
        align-items: flex-start;
        opacity: 0;
        transform: translateY(24px);
        animation: stepSlideUp .7s ease-out forwards;
    }

    .step:nth-child(1) {
        animation-delay: .12s;
    }

    .step:nth-child(2) {
        animation-delay: .24s;
    }

    .step:nth-child(3) {
        animation-delay: .36s;
    }

    .step:nth-child(4) {
        animation-delay: .48s;
    }

    .step-number {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #00ff99;
        color: #111;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 18px #00ff99aa;
        flex-shrink: 0;
    }

    .step-body h4 {
        font-size: 1.02rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .step-body p {
        font-size: .93rem;
        color: #d6f7ff;
        margin: 0;
    }

    /* SCHEDULE + CALENDAR */
    @keyframes floatOrb {

        0%,
        100% {
            transform: translate(0, 0) scale(1);
        }

        50% {
            transform: translate(15px, -15px) scale(1.05);
        }
    }

    @keyframes shimmerMove {
        0% {
            background-position: -200% center;
        }

        100% {
            background-position: 200% center;
        }
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes numberPulse {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 0 15px rgba(0, 255, 153, .4);
        }

        50% {
            transform: scale(1.08);
            box-shadow: 0 0 25px rgba(0, 255, 153, .7);
        }
    }

    .schedule-section {
        background: linear-gradient(135deg, #05070b 0%, #101622 50%, #05080d 100%);
        position: relative;
        overflow: hidden;
        padding: 70px 0;
        margin-top: 20px;
    }

    .geo-shape {
        position: absolute;
        opacity: .18;
        animation: floatOrb 12s infinite ease-in-out;
        border-radius: 50%;
    }

    .geo-shape-1 {
        top: 5%;
        left: -10%;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(0, 255, 153, .45)0%, transparent 70%);
    }

    .geo-shape-2 {
        bottom: 5%;
        right: -15%;
        width: 260px;
        height: 260px;
        background: radial-gradient(circle, rgba(0, 191, 255, .4)0%, transparent 70%);
        animation-delay: 1.5s;
    }

    .grid-overlay {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(0, 255, 153, .03)1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 153, .03)1px, transparent 1px);
        background-size: 40px 40px;
        opacity: .6;
    }

    .schedule-badge {
        display: inline-block;
        background: linear-gradient(90deg, #00ff99 0%, #00bfff 50%, #00ff99 100%);
        background-size: 200% 100%;
        padding: 9px 22px;
        border-radius: 50px;
        color: #0a0a0a;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: .75rem;
        animation: shimmerMove 3s linear infinite;
        box-shadow: 0 4px 15px rgba(0, 255, 153, .4);
    }

    .schedule-title {
        font-size: 2.2rem;
        font-weight: 900;
        background: linear-gradient(90deg, #fff 0%, #00ff99 50%, #00bfff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 22px 0 12px 0;
        line-height: 1.2;
    }

    .schedule-subtitle {
        color: rgba(255, 255, 255, .8);
        font-size: 1rem;
        margin-bottom: 24px;
    }

    .step-container {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin: 20px 0;
    }

    .step-box {
        background: linear-gradient(135deg, rgba(0, 255, 153, .06), rgba(0, 191, 255, .06));
        border-radius: 18px;
        padding: 18px 18px 16px;
        border: 1.5px solid rgba(0, 255, 153, .2);
        transition: all .3s cubic-bezier(.68, -.55, .265, 1.55);
        animation: fadeInUp .6s ease-out;
        animation-fill-mode: forwards;
        opacity: 0;
    }

    .step-box:nth-child(1) {
        animation-delay: .1s;
    }

    .step-box:nth-child(2) {
        animation-delay: .2s;
    }

    .step-box:nth-child(3) {
        animation-delay: .3s;
    }

    .step-box .step-number {
        width: 46px;
        height: 46px;
        background: linear-gradient(135deg, #00ff99, #00bfff);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 900;
        color: #0a0a0a;
        margin-bottom: 10px;
        animation: numberPulse 2s infinite;
        box-shadow: none;
    }

    .step-title {
        color: #fff;
        font-size: .98rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .step-description {
        color: rgba(255, 255, 255, .7);
        font-size: .86rem;
    }

    .calendar-widget {
        background: linear-gradient(145deg, rgba(18, 35, 40, .95), rgba(20, 40, 45, .98));
        border-radius: 26px;
        padding: 25px 22px;
        border: 2px solid rgba(0, 255, 153, .3);
        box-shadow: 0 15px 40px rgba(0, 0, 0, .6);
        animation: fadeInUp .8s ease-out .4s;
        opacity: 0;
        animation-fill-mode: forwards;
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding: 0 6px;
    }

    .calendar-month {
        color: #fff;
        font-size: 1.2rem;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .calendar-nav {
        background: rgba(0, 255, 153, .15);
        border: 1.5px solid rgba(0, 255, 153, .35);
        color: #00ff99;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        cursor: pointer;
        transition: all .3s;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .calendar-nav:active {
        transform: scale(.95);
        background: #00ff99;
        color: #0a0a0a;
    }

    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
    }

    .calendar-day {
        color: #00ff99;
        font-size: .75rem;
        font-weight: 600;
        text-align: center;
        padding: 6px 0;
    }

    .calendar-date {
        background: rgba(0, 255, 153, .08);
        color: rgba(255, 255, 255, .85);
        padding: 10px 6px;
        text-align: center;
        border-radius: 12px;
        font-weight: 600;
        font-size: .9rem;
        cursor: pointer;
        transition: all .3s;
        border: 1px solid transparent;
    }

    .calendar-date:active {
        transform: scale(.95);
    }

    .calendar-date.active,
    .calendar-date.today {
        background: linear-gradient(135deg, #00ff99, #00bfff);
        color: #0a0a0a;
        font-weight: 800;
        box-shadow: 0 5px 20px rgba(0, 255, 153, .5);
        border-color: #00ff99;
    }

    /* MAGNETIC CTA BUTTON */
    .magnet-cta {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 14px 38px;
        border-radius: 999px;
        border: 1.5px solid rgba(0, 255, 153, .9);
        background: radial-gradient(circle at 20% 0%, #00ff99, #00bfff);
        color: #050909;
        font-weight: 800;
        font-size: 1rem;
        letter-spacing: .08em;
        text-transform: uppercase;
        box-shadow: 0 12px 30px rgba(0, 255, 153, .45);
        cursor: pointer;
        text-decoration: none;
        overflow: hidden;
        transform-style: preserve-3d;
        transition:
            box-shadow .25s ease-out,
            background .25s ease-out,
            transform .25s ease-out;
        margin-top: 26px;
    }

    .magnet-cta i {
        margin-right: 8px;
    }

    .magnet-cta-glow {
        position: absolute;
        inset: -40%;
        background: radial-gradient(circle, rgba(255, 255, 255, .35), transparent 70%);
        opacity: 0;
        transition: opacity .25s ease-out, transform .25s ease-out;
        pointer-events: none;
    }

    .magnet-cta:hover {
        box-shadow: 0 18px 40px rgba(0, 255, 153, .7);
    }

    .magnet-cta:hover .magnet-cta-glow {
        opacity: 1;
    }

    /* REVIEWS – GLOW BACKGROUND */
    .reviews-section {
        padding: 40px 0 10px 0;
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    .reviews-bg-glow {
        position: absolute;
        inset: -40%;
        background: conic-gradient(from 140deg,
                rgba(0, 255, 153, .12),
                transparent,
                rgba(0, 191, 255, .1),
                transparent,
                rgba(0, 255, 153, .12));
        filter: blur(40px);
        opacity: .6;
        mix-blend-mode: screen;
        animation: reviewsGlowSpin 40s linear infinite;
        z-index: 0;
    }

    @keyframes reviewsGlowSpin {
        0% {
            transform: rotate(0deg) translate3d(0, 0, 0);
        }

        100% {
            transform: rotate(360deg) translate3d(0, 0, 0);
        }
    }

    .reviews-section .container {
        position: relative;
        z-index: 1;
    }

    .reviews-track-wrapper {
        overflow: hidden;
        position: relative;
        margin-top: 20px;
    }

    .reviews-track {
        display: flex;
        gap: 20px;
        animation: reviewsScroll 30s linear infinite;
    }

    .review-card {
        min-width: 260px;
        max-width: 260px;
        background: linear-gradient(135deg, rgba(15, 25, 21, .96), rgba(9, 15, 14, .96));
        border-radius: 18px;
        border: 1.5px solid rgba(0, 255, 153, .55);
        padding: 16px 18px;
        box-shadow: 0 10px 26px rgba(0, 255, 153, .2);
    }

    .review-text {
        font-size: .9rem;
        color: #e9ffff;
        margin-bottom: 10px;
        line-height: 1.6;
    }

    .review-name {
        font-weight: 700;
        font-size: .9rem;
        color: #00ff99;
    }

    .review-role {
        font-size: .8rem;
        color: #bfffe6;
    }

    .review-stars {
        color: #ffd866;
        font-size: .8rem;
        margin-bottom: 6px;
    }

    @keyframes reviewsScroll {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    @media(max-width:768px) {
        .hero-inner {
            flex-direction: column;
        }

        .hero-title {
            font-size: 2rem;
        }

        .review-card {
            min-width: 220px;
            max-width: 220px;
        }
    }
</style>

<body>
    <!-- Scroll progress -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Global morphing blob -->
    <div class="page-blob-wrap">
        <div class="page-blob"></div>
    </div>

    <!-- Particles -->
    <div class="particle pulse" style="top:16%;left:14%;width:26px;height:26px;"></div>
    <div class="particle pulse" style="top:44%;left:55%;width:38px;height:38px;"></div>
    <div class="particle pulse" style="bottom:18%;right:18%;width:20px;height:20px;"></div>
    <div class="particle pulse" style="bottom:30%;left:6%;width:32px;height:32px;"></div>

    <!-- HERO -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-inner">
                <div class="hero-left">
                    <div class="hero-tag">
                        <i class="fas fa-drafting-compass"></i>
                        Security Architecture & Design
                    </div>
                    <h1 class="hero-title">Design Infrastructure That Is Secure By Default, Not Patched Later</h1>
                    <p class="hero-subtitle">
                        Haven IT Hub helps you design network, cloud and security architecture that is aligned to best practices, compliance needs and how your business actually works.
                    <ul class="hero-bullets">
                        <li><i class="fas fa-check-circle"></i> End‑to‑end view across on‑prem, cloud, identity, data and networks.</li>
                        <li><i class="fas fa-check-circle"></i> Secure‑by‑design patterns instead of ad‑hoc point solutions. </li>
                        <li><i class="fas fa-check-circle"></i> Documentation and roadmaps that engineers can actually implement. </li>
                    </ul>
                    <a href="#schedule" class="btn-main">
                        <i class="fas fa-calendar-check"></i> Review my architecture
                    </a>
                    <div class="azure-pill">
                        <i class="fas fa-project-diagram"></i>
                        Network • Cloud • Zero Trust • Identity • Data Protection • App & API Security
                    </div>
                </div>
                <div class="hero-right">
                    <img src="https://media.istockphoto.com/id/2148222693/photo/top-down-view-of-civil-engineer-planning-and-writing-at-blueprint-symposium.jpg?b=1&s=612x612&w=0&k=20&c=MODC_H7sSQCMUvAWsLE1okqXH-bUHoFvPwzRWmGbDWY="
                        alt="Architects designing secure network and cloud diagrams"
                        class="hero-image">
                </div>
            </div>
        </div>
    </section>

    <!-- CAPABILITIES -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What Haven Designs With You</h2>
                <p class="section-sub">
                    Architecture work covers core building blocks like identity, networks, data, apps and monitoring so security is built in at every layer. 
                </p>
            </div>

            <div class="features-wrapper">
                <div class="three-col">
                    <div class="card-feature">
                        <div class="card-icon"><i class="fas fa-network-wired"></i></div>
                        <div class="card-title">Network & Zero Trust Architecture</div>
                        <div class="card-text">
                            Segment networks, define zones, secure cloud VPCs/VNets and apply zero‑trust principles to limit lateral movement and lock down access paths. 
                        </div>
                    </div>

                    <div class="card-feature">
                        <div class="card-icon"><i class="fas fa-cloud"></i></div>
                        <div class="card-title">Cloud Security Architecture</div>
                        <div class="card-text">
                            Design secure patterns for IaaS, PaaS and SaaS including IAM, encryption, logging, WAF, and configuration baselines for major cloud platforms. 
                        </div>
                    </div>

                    <div class="card-feature">
                        <div class="card-icon"><i class="fas fa-id-card-alt"></i></div>
                        <div class="card-title">Identity & Access Design</div>
                        <div class="card-text">
                            Role models, least‑privilege access, MFA, SSO and federation between directories and apps to centralise and harden identity. 
                        </div>
                    </div>

                    <div class="card-feature">
                        <div class="card-icon"><i class="fas fa-database"></i></div>
                        <div class="card-title">Data Protection & Encryption</div>
                        <div class="card-text">
                            Classify data, define protection patterns and design encryption, key management and DLP controls across storage and flows. 
                        </div>
                    </div>

                    <div class="card-feature">
                        <div class="card-icon"><i class="fas fa-shield-virus"></i></div>
                        <div class="card-title">Application & API Security Patterns</div>
                        <div class="card-text">
                            Reference designs for app and API gateways, WAF, secrets management and secure SDLC integration so dev teams have clear guardrails. 
                    </div>

                    <div class="card-feature">
                        <div class="card-icon"><i class="fas fa-eye"></i></div>
                        <div class="card-title">Monitoring, Logging & SOC Integration</div>
                        <div class="card-text">
                            Standardise logging, telemetry, SIEM/SOC integration and alert flows so detections line up with the architecture from day one. 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- METRICS -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Why Security Architecture Work Pays Off</h2>
                <p class="section-sub">
                    Good architecture reduces incidents, speeds up projects and makes audits less painful compared with bolting on tools later. 
                </p>
            </div>

            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-label">Design‑Time Risk Reduction</div>
                    <div class="metric-value">50%+</div>
                    <div class="metric-note">Fewer high‑impact gaps when threats and controls are considered up front. </div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Change Speed</div>
                    <div class="metric-value">2× faster</div>
                    <div class="metric-note">Projects move faster when engineers follow clear reference patterns. </div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Tool Spend Efficiency</div>
                    <div class="metric-value">20–30%</div>
                    <div class="metric-note">Less overlap and shelf‑ware by mapping tools to an overall design. </div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Audit & Compliance Effort</div>
                    <div class="metric-value">Reduced</div>
                    <div class="metric-note">Architecture and design docs become evidence for multiple frameworks. </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW WE WORK -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">How Haven IT Hub Delivers Architecture & Design</h2>
                <p class="section-sub">
                    Engagements follow a clear flow from understanding your environment to handing over patterns and roadmaps your team can adopt. 
                </p>
            </div>

            <div class="process-grid">
                <div class="step">
                    <div class="step-number">01</div>
                    <div class="step-body">
                        <h4>Assess & Model The Current State</h4>
                        <p>Map existing infrastructure, cloud, identities, data flows and controls to understand risks, constraints and quick wins. </p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">02</div>
                    <div class="step-body">
                        <h4>Define Target Architecture & Principles</h4>
                        <p>Agree security principles, patterns and target architectures for network, cloud, identity and data that align with business goals. </p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">03</div>
                    <div class="step-body">
                        <h4>Design Blueprints & Reference Patterns</h4>
                        <p>Create diagrams, standards and build‑ready patterns engineers can reuse across projects and platforms. </p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">04</div>
                    <div class="step-body">
                        <h4>Guide Implementation & Roadmap</h4>
                        <p>Support implementation, review designs, and define a multi‑phase roadmap to move from current to target state. </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SCHEDULE A CALL -->
    <section id="schedule" class="schedule-section">
        <div class="geo-shape geo-shape-1"></div>
        <div class="geo-shape geo-shape-2"></div>
        <div class="grid-overlay"></div>

        <div class="container" style="position:relative;z-index:10;">
            <div class="row align-items-center">
                <!-- LEFT: TEXT -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="schedule-badge">
                        <i class="fas fa-phone-alt"></i> Schedule an architecture review
                    </span>
                    <h2 class="schedule-title">Stop stacking tools on shaky foundations.</h2>
                    <p class="schedule-subtitle">
                        Use this session to review your current design, highlight key risks and get a practical architecture roadmap your teams can follow. 
                    </p>

                    <div class="step-container">
                        <div class="step-box">
                            <div class="step-number">1</div>
                            <h5 class="step-title">Pick a date &amp; time.</h5>
                            <p class="step-description">
                                Choose a slot that works for IT, security and platform leads using the calendar.
                            </p>
                        </div>

                        <div class="step-box">
                            <div class="step-number">2</div>
                            <h5 class="step-title">Walk through your environment.</h5>
                            <p class="step-description">
                                Share diagrams, cloud accounts, critical apps and where outages or security issues keep happening. 
                            </p>
                        </div>

                        <div class="step-box">
                            <div class="step-number">3</div>
                            <h5 class="step-title">Get an architecture game plan.</h5>
                            <p class="step-description">
                                Receive target patterns, priorities and next steps to harden and simplify your environment.
                            </p>
                        </div>
                    </div>

                    <a href="/architecture-review.php"
                        class="magnet-cta" id="magnetCta">
                        <span class="magnet-cta-glow"></span>
                        <i class="fas fa-magnet"></i> Request my architecture review
                    </a>
                </div>

                <!-- RIGHT: CALENDAR -->
                <div class="col-lg-6">
                    <div class="calendar-widget" id="calendarWidget">
                        <div class="calendar-header">
                            <button class="calendar-nav" id="prevMonth">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <div class="calendar-month" id="currentMonth">DECEMBER 2025</div>
                            <button class="calendar-nav" id="nextMonth">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>

                        <div class="calendar-days">
                            <div class="calendar-day">Sun</div>
                            <div class="calendar-day">Mon</div>
                            <div class="calendar-day">Tue</div>
                            <div class="calendar-day">Wed</div>
                            <div class="calendar-day">Thu</div>
                            <div class="calendar-day">Fri</div>
                            <div class="calendar-day">Sat</div>
                        </div>

                        <div class="calendar-days" id="calendarDates" style="margin-top:12px;">
                            <!-- JS generates dates -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CALENDAR + SCROLL + MAGNETIC BTN SCRIPTS -->
    <script>
        // Scroll progress bar
        (function() {
            const bar = document.getElementById('scrollProgress');
            if (!bar) return;

            function updateScrollBar() {
                const scrollTop = window.scrollY || document.documentElement.scrollTop;
                const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
                bar.style.width = progress + '%';
            }

            window.addEventListener('scroll', updateScrollBar, {
                passive: true
            });
            window.addEventListener('resize', updateScrollBar);
            updateScrollBar();
        })();

        // Calendar
        class Calendar {
            constructor() {
                this.currentDate = new Date();
                this.today = new Date();
                this.selectedDate = null;
                this.monthNames = [
                    'JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE',
                    'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER'
                ];
                this.init();
            }

            init() {
                this.monthDisplay = document.getElementById('currentMonth');
                this.datesContainer = document.getElementById('calendarDates');
                this.prevBtn = document.getElementById('prevMonth');
                this.nextBtn = document.getElementById('nextMonth');

                this.prevBtn.addEventListener('click', () => this.previousMonth());
                this.nextBtn.addEventListener('click', () => this.nextMonth());

                this.render();
            }

            previousMonth() {
                this.currentDate.setMonth(this.currentDate.getMonth() - 1);
                this.render();
            }

            nextMonth() {
                this.currentDate.setMonth(this.currentDate.getMonth() + 1);
                this.render();
            }

            render() {
                const month = this.currentDate.getMonth();
                const year = this.currentDate.getFullYear();
                this.monthDisplay.textContent = `${this.monthNames[month]} ${year}`;

                this.datesContainer.innerHTML = '';

                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const daysInPrevMonth = new Date(year, month, 0).getDate();

                for (let i = firstDay - 1; i >= 0; i--) {
                    const date = daysInPrevMonth - i;
                    this.createDateElement(date, 'prev-month');
                }

                for (let d = 1; d <= daysInMonth; d++) {
                    const isToday = this.isToday(d, month, year);
                    this.createDateElement(d, 'current-month', isToday);
                }

                const totalCells = this.datesContainer.children.length;
                const remainingCells = 42 - totalCells;
                for (let d = 1; d <= remainingCells; d++) {
                    this.createDateElement(d, 'next-month');
                }
            }

            createDateElement(date, type, isToday = false) {
                const el = document.createElement('div');
                el.className = 'calendar-date';
                el.textContent = date;

                if (type === 'prev-month' || type === 'next-month') {
                    el.style.opacity = '0.25';
                    el.style.cursor = 'default';
                }

                if (isToday) {
                    el.classList.add('today');
                }

                if (type === 'current-month') {
                    el.addEventListener('click', () => this.selectDate(date, el));
                }

                this.datesContainer.appendChild(el);
            }

            selectDate(date, el) {
                const prev = this.datesContainer.querySelector('.calendar-date.active');
                if (prev) prev.classList.remove('active');

                el.classList.add('active');

                this.selectedDate = new Date(
                    this.currentDate.getFullYear(),
                    this.currentDate.getMonth(),
                    date
                );

                console.log('Selected date:', this.selectedDate.toDateString());
            }

            isToday(date, month, year) {
                return date === this.today.getDate() &&
                    month === this.today.getMonth() &&
                    year === this.today.getFullYear();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            new Calendar();

            // Magnetic CTA
            const btn = document.getElementById('magnetCta');
            if (btn) {
                const strength = 18; // px shift

                function handleMove(e) {
                    const rect = btn.getBoundingClientRect();
                    const x = e.clientX - (rect.left + rect.width / 2);
                    const y = e.clientY - (rect.top + rect.height / 2);
                    const moveX = (x / (rect.width / 2)) * strength;
                    const moveY = (y / (rect.height / 2)) * strength;

                    btn.style.transform =
                        `translate3d(${moveX}px, ${moveY}px, 0) rotateX(${-moveY / 6}deg) rotateY(${moveX / 6}deg)`;
                }

                function reset() {
                    btn.style.transform = 'translate3d(0,0,0) rotateX(0deg) rotateY(0deg)';
                }

                btn.addEventListener('mousemove', handleMove);
                btn.addEventListener('mouseleave', reset);
            }
        });
    </script>

    <!-- REVIEWS -->
    <section class="reviews-section">
        <div class="reviews-bg-glow"></div>

        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What Customers Say About Haven Architecture Work</h2>
                <p class="section-sub">
                    Feedback from teams that used Haven IT Hub to design secure, scalable infrastructure and security architectures. 
                </p>
            </div>

            <div class="reviews-track-wrapper">
                <div class="reviews-track">
                    <!-- first loop -->
                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">
                            “We finally have a single architecture view that development, ops and security all agree on.”
                        </p>
                        <div class="review-name">CTO</div>
                        <div class="review-role">SaaS Company</div>
                    </div>

                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="review-text">
                            “Audits are smoother because our controls map cleanly to documented patterns and diagrams.”
                        </p>
                        <div class="review-name">CISO</div>
                        <div class="review-role">Financial Services</div>
                    </div>

                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">
                            “Haven’s patterns gave our engineers a clear starting point instead of reinventing the wheel each project.”
                        </p>
                        <div class="review-name">Platform Lead</div>
                        <div class="review-role">Manufacturing Group</div>
                    </div>

                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">
                            “We cut overlapping tools and used the savings to fund the implementation roadmap.”
                        </p>
                        <div class="review-name">Head of IT</div>
                        <div class="review-role">Multi‑site Retail</div>
                    </div>

                    <!-- duplicate loop for smooth scroll -->
                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">
                            “We finally have a single architecture view that development, ops and security all agree on.”
                        </p>
                        <div class="review-name">CTO</div>
                        <div class="review-role">SaaS Company</div>
                    </div>

                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="review-text">
                            “Audits are smoother because our controls map cleanly to documented patterns and diagrams.”
                        </p>
                        <div class="review-name">CISO</div>
                        <div class="review-role">Financial Services</div>
                    </div>

                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">
                            “Haven’s patterns gave our engineers a clear starting point instead of reinventing the wheel each project.”
                        </p>
                        <div class="review-name">Platform Lead</div>
                        <div class="review-role">Manufacturing Group</div>
                    </div>

                    <div class="review-card">
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">
                            “We cut overlapping tools and used the savings to fund the implementation roadmap.”
                        </p>
                        <div class="review-name">Head of IT</div>
                        <div class="review-role">Multi‑site Retail</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
</body>