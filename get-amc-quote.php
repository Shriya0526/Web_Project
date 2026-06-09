<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* ==== your existing keyframes, hero, form, buttons, etc. (unchanged) ==== */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(60px)
        }

        to {
            opacity: 1;
            transform: translateY(0)
        }
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-80px)
        }

        to {
            opacity: 1;
            transform: translateX(0)
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(80px)
        }

        to {
            opacity: 1;
            transform: translateX(0)
        }
    }

    @keyframes floatSoft {

        0%,
        100% {
            transform: translateY(0)
        }

        50% {
            transform: translateY(-15px)
        }
    }

    @keyframes glowPulse {

        0%,
        100% {
            text-shadow: 0 0 10px rgba(19, 242, 157, .3)
        }

        50% {
            text-shadow: 0 0 20px rgba(19, 242, 157, .5)
        }
    }

    @keyframes scaleUpBounce {
        0% {
            opacity: 0;
            transform: scale(.7)
        }

        50% {
            transform: scale(1.05)
        }

        100% {
            opacity: 1;
            transform: scale(1)
        }
    }

    @keyframes heartbeat {

        0%,
        100% {
            transform: scale(1)
        }

        10% {
            transform: scale(1.1)
        }

        20% {
            transform: scale(1)
        }
    }

    @keyframes spinGlow {
        from {
            transform: rotate(0deg)
        }

        to {
            transform: rotate(360deg)
        }
    }

    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(.3) translateY(-100px)
        }

        50% {
            transform: scale(1.05)
        }

        100% {
            transform: scale(1) translateY(0)
        }
    }

    @keyframes particleFloat {
        0% {
            transform: translateY(0);
            opacity: 0
        }

        10% {
            opacity: 1
        }

        90% {
            opacity: 1
        }

        100% {
            transform: translateY(-100vh);
            opacity: 0
        }
    }

    @keyframes borderGlow {

        0%,
        100% {
            border-color: rgba(19, 242, 157, .2)
        }

        50% {
            border-color: rgba(19, 242, 157, .6)
        }
    }

    @keyframes checkmark {
        0% {
            stroke-dashoffset: 100
        }

        100% {
            stroke-dashoffset: 0
        }
    }

    @keyframes celebrate {

        0%,
        100% {
            transform: scale(1)
        }

        25% {
            transform: scale(1.1) rotate(-5deg)
        }

        75% {
            transform: scale(1.1) rotate(5deg)
        }
    }

    @keyframes slideInFromRight {
        from {
            opacity: 0;
            transform: translateX(100%)
        }

        to {
            opacity: 1;
            transform: translateX(0)
        }
    }

    @keyframes slideOutToLeft {
        from {
            opacity: 1;
            transform: translateX(0)
        }

        to {
            opacity: 0;
            transform: translateX(-100%)
        }
    }

    @keyframes progressBar {
        from {
            transform: scaleX(0)
        }

        to {
            transform: scaleX(1)
        }
    }

    .particles {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 1;
        pointer-events: none
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: #13f29d;
        border-radius: 50%;
        animation: particleFloat linear infinite;
        opacity: 0
    }

    .particle:nth-child(1) {
        left: 10%;
        animation-duration: 15s
    }

    .particle:nth-child(2) {
        left: 20%;
        animation-duration: 18s;
        animation-delay: 2s
    }

    .particle:nth-child(3) {
        left: 30%;
        animation-duration: 20s;
        animation-delay: 4s
    }

    .particle:nth-child(4) {
        left: 40%;
        animation-duration: 22s;
        animation-delay: 1s
    }

    .particle:nth-child(5) {
        left: 50%;
        animation-duration: 16s;
        animation-delay: 3s
    }

    .particle:nth-child(6) {
        left: 60%;
        animation-duration: 19s;
        animation-delay: 5s
    }

    .particle:nth-child(7) {
        left: 70%;
        animation-duration: 21s;
        animation-delay: 2s
    }

    .particle:nth-child(8) {
        left: 80%;
        animation-duration: 17s;
        animation-delay: 4s
    }

    .particle:nth-child(9) {
        left: 90%;
        animation-duration: 23s;
        animation-delay: 1s
    }

    .particle:nth-child(10) {
        left: 95%;
        animation-duration: 18s;
        animation-delay: 3s
    }

    .hero {
        min-height: 40vh;
        background: linear-gradient(135deg, #0a1520 0%, #0d1f2d 50%, #18181b 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        padding: 4rem 0
    }

    .hero::before {
        content: '';
        position: absolute;
        width: 300%;
        height: 300%;
        background: conic-gradient(from 0deg at 50% 50%, transparent, rgba(19, 242, 157, .08), transparent 30%);
        animation: spinGlow 25s linear infinite
    }

    .hero::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(19, 242, 157, .1) 0%, transparent 70%);
        animation: heartbeat 4s ease-in-out infinite
    }

    .hero-content {
        position: relative;
        z-index: 3;
        animation: fadeInUp 1.2s ease-out
    }

    .hero h1 {
        font-size: 3rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 1rem;
        animation: glowPulse 4s infinite, bounceIn 1s ease-out
    }

    .hero h1 span {
        color: #13f29d;
        display: inline-block;
        animation: floatSoft 3s ease-in-out infinite
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: #d8d8d8;
        max-width: 700px;
        margin: 0 auto;
        animation: fadeInUp 1.5s ease-out .3s backwards
    }

    .scroll-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0;
        height: 4px;
        background: linear-gradient(90deg, #13f29d, #0ec47d);
        z-index: 9999;
        transition: width .1s ease;
        box-shadow: 0 0 10px rgba(19, 242, 157, .5)
    }

    .form-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 4rem 2rem;
        position: relative;
        z-index: 2
    }

    .progress-tracker {
        display: flex;
        justify-content: space-between;
        margin-bottom: 4rem;
        position: relative
    }

    .progress-tracker::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 3px;
        background: rgba(19, 242, 157, .2);
        z-index: 0
    }

    .progress-line {
        position: absolute;
        top: 20px;
        left: 0;
        height: 3px;
        background: linear-gradient(90deg, #13f29d, #0ec47d);
        z-index: 0;
        transform-origin: left;
        transition: width .5s ease-out;
        box-shadow: 0 0 10px rgba(19, 242, 157, .5)
    }

    .progress-step {
        position: relative;
        z-index: 1;
        text-align: center;
        flex: 1
    }

    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(19, 242, 157, .2);
        border: 3px solid rgba(19, 242, 157, .3);
        margin: 0 auto .5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #b8b8b8;
        transition: all .4s cubic-bezier(.175, .885, .32, 1.275)
    }

    .step-circle i {
        font-size: 1rem
    }

    .progress-step.active .step-circle {
        background: linear-gradient(135deg, #13f29d, #0ec47d);
        border-color: #13f29d;
        color: #0a0a0a;
        transform: scale(1.2);
        box-shadow: 0 0 20px rgba(19, 242, 157, .6), 0 0 40px rgba(19, 242, 157, .3)
    }

    .progress-step.completed .step-circle {
        background: linear-gradient(135deg, #13f29d, #0ec47d);
        border-color: #13f29d;
        color: #0a0a0a
    }

    .step-label {
        font-size: .85rem;
        color: #b8b8b8;
        font-weight: 500
    }

    .progress-step.active .step-label {
        color: #13f29d;
        font-weight: 700
    }

    .progress-step.completed .step-label {
        color: #13f29d
    }

    .form-card {
        background: linear-gradient(135deg, #1a1a1d 0%, #18181b 100%);
        border: 2px solid rgba(19, 242, 157, .15);
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .3);
        position: relative;
        overflow: hidden
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(from 0deg, transparent, rgba(19, 242, 157, .05), transparent 30%);
        animation: spinGlow 15s linear infinite;
        pointer-events: none
    }

    .form-step {
        display: none;
        animation: slideInFromRight .5s ease-out
    }

    .form-step.active {
        display: block
    }

    .form-step.exiting {
        animation: slideOutToLeft .3s ease-out
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
        z-index: 2
    }

    .section-subtitle {
        font-size: 1rem;
        color: #b8b8b8;
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
        z-index: 2
    }

    .service-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem
    }

    .service-card {
        background: rgba(19, 242, 157, .05);
        border: 2px solid rgba(19, 242, 157, .15);
        border-radius: 15px;
        padding: 1.5rem;
        cursor: pointer;
        transition: all .4s cubic-bezier(.175, .885, .32, 1.275);
        position: relative;
        overflow: hidden
    }

    .service-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(19, 242, 157, .1), transparent);
        opacity: 0;
        transition: opacity .3s ease
    }

    .service-card:hover {
        transform: translateY(-8px) scale(1.03);
        border-color: #13f29d;
        box-shadow: 0 10px 30px rgba(19, 242, 157, .3)
    }

    .service-card:hover::before {
        opacity: 1
    }

    .service-card.selected {
        background: linear-gradient(135deg, rgba(19, 242, 157, .15), rgba(19, 242, 157, .05));
        border-color: #13f29d;
        box-shadow: 0 0 25px rgba(19, 242, 157, .4)
    }

    .service-icon {
        width: 50px;
        height: 50px;
        background: rgba(19, 242, 157, .15);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        transition: all .3s ease
    }

    .service-card:hover .service-icon,
    .service-card.selected .service-icon {
        background: linear-gradient(135deg, #13f29d, #0ec47d);
        transform: scale(1.1) rotate(5deg)
    }

    .service-icon i {
        font-size: 1.5rem;
        color: #13f29d;
        transition: all .3s ease
    }

    .service-card:hover .service-icon i,
    .service-card.selected .service-icon i {
        color: #0a0a0a
    }

    .service-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: .5rem
    }

    .service-desc {
        font-size: .85rem;
        color: #b8b8b8;
        line-height: 1.5;
        margin-bottom: .75rem;
        min-height: 40px
    }

    .checkmark {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 24px;
        height: 24px;
        background: #13f29d;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        animation: scaleUpBounce .4s ease-out
    }

    .checkmark i {
        color: #0a0a0a;
        font-size: .75rem
    }

    .service-card.selected .checkmark {
        display: flex
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 2
    }

    .form-label {
        display: block;
        color: #fff;
        font-weight: 600;
        margin-bottom: .75rem;
        font-size: .95rem
    }

    /* ===== main input styles ===== */
    .form-control {
        width: 100%;
        padding: .9rem 1.2rem;
        background: rgba(19, 242, 157, .08);
        border: 2px solid rgba(19, 242, 157, .25);
        border-radius: 10px;
        color: #ffffff; /* typed text: pure white */
        font-size: 1rem;
        transition: all .3s ease;
        font-family: inherit;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
        background: rgba(19, 242, 157, .08);
        border: 2px solid rgba(19, 242, 157, .25);
        color: #ffffff; /* typed text: pure white */
    }

    .form-control:focus,
    textarea.form-control:focus {
        outline: none;
        border-color: #13f29d;
        background: rgba(19, 242, 157, .12);
        box-shadow: 0 0 15px rgba(19, 242, 157, .2);
        color: #ffffff; /* keep white on focus */
    }

    /* Placeholder: slightly dimmer white for contrast while typing */
    .form-control::placeholder,
    textarea.form-control::placeholder {
        color: rgba(255, 255, 255, 0.55);
        opacity: 1; /* Firefox */
    }

    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2313f29d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px;
        padding-right: 3rem
    }

    select.form-control option {
        background: #1a1a1d;
        color: #ffffff
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        position: relative;
        z-index: 2
    }

    .btn {
        flex: 1;
        padding: 1rem 2rem;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
        position: relative;
        overflow: hidden
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, .2);
        transform: translate(-50%, -50%);
        transition: width .5s ease, height .5s ease
    }

    .btn:hover::before {
        width: 300px;
        height: 300px
    }

    .btn-primary {
        background: linear-gradient(135deg, #13f29d, #0ec47d);
        color: #0a0a0a;
        box-shadow: 0 4px 15px rgba(19, 242, 157, .3)
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(19, 242, 157, .5)
    }

    .btn-secondary {
        background: rgba(19, 242, 157, .1);
        color: #13f29d;
        border: 2px solid rgba(19, 242, 157, .3)
    }

    .btn-secondary:hover {
        background: rgba(19, 242, 157, .15);
        border-color: #13f29d;
        transform: translateY(-3px)
    }

    .price-summary {
        background: linear-gradient(135deg, rgba(19, 242, 157, .1), rgba(19, 242, 157, .03));
        border: 2px solid rgba(19, 242, 157, .3);
        border-radius: 15px;
        padding: 2rem;
        margin-top: 2rem;
        position: relative;
        z-index: 2
    }

    .summary-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 1.5rem;
        text-align: center
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: .75rem 0;
        border-bottom: 1px solid rgba(19, 242, 157, .1);
        color: #d8d8d8
    }

    .summary-item:last-child {
        border-bottom: none;
        font-size: 1.3rem;
        font-weight: 700;
        color: #13f29d;
        margin-top: .5rem
    }

    .summary-label {
        font-size: 1rem
    }

    .summary-value {
        font-size: 1rem;
        font-weight: 600
    }

    .success-animation {
        text-align: center;
        padding: 3rem 2rem
    }

    .success-checkmark {
        width: 100px;
        height: 100px;
        margin: 0 auto 2rem;
        position: relative;
        animation: scaleUpBounce .6s ease-out
    }

    .success-checkmark svg {
        width: 100%;
        height: 100%
    }

    .checkmark-circle {
        stroke: #13f29d;
        stroke-width: 3;
        fill: none;
        stroke-dasharray: 166;
        stroke-dashoffset: 166;
        animation: checkmark .8s .3s ease-out forwards
    }

    .checkmark-check {
        stroke: #13f29d;
        stroke-width: 3;
        fill: none;
        stroke-dasharray: 48;
        stroke-dashoffset: 48;
        animation: checkmark .5s .8s ease-out forwards
    }

    .success-title {
        font-size: 2.5rem;
        font-weight: 900;
        color: #13f29d;
        margin-bottom: 1rem;
        animation: celebrate 1s ease-in-out infinite
    }

    .success-message {
        font-size: 1.1rem;
        color: #d8d8d8;
        margin-bottom: 2rem
    }

    .success-details {
        background: rgba(19, 242, 157, .05);
        border: 2px solid rgba(19, 242, 157, .2);
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: left
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: .75rem 0;
        border-bottom: 1px solid rgba(19, 242, 157, .1);
        color: #d8d8d8
    }

    .detail-row:last-child {
        border-bottom: none
    }

    .detail-label {
        font-weight: 600;
        color: #fff
    }

    .detail-value {
        color: #13f29d;
        font-weight: 700
    }

    /* ===== MOBILE & TABLET FIXES ===== */
    @media (max-width:768px) {
        .hero h1 {
            font-size: 2rem
        }

        .hero-subtitle {
            font-size: .95rem;
            padding: 0 .5rem
        }

        .form-container {
            padding: 2.4rem 1.1rem 3rem 1.1rem
        }

        .progress-tracker {
            flex-direction: column;
            align-items: flex-start;
            gap: .9rem;
            margin-bottom: 2.2rem;
        }

        .progress-tracker::before,
        .progress-line {
            display: none;
        }

        .progress-step {
            display: flex;
            flex-direction: row;
            align-items: center;
            text-align: left;
            width: 100%;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            margin: 0;
        }

        .step-label {
            margin-top: 0;
            margin-left: .75rem;
            font-size: .9rem;
        }

        .form-card {
            padding: 1.6rem 1.2rem 1.8rem 1.2rem;
            border-radius: 18px;
        }

        .section-title {
            font-size: 1.4rem;
            text-align: left;
            margin-bottom: 1.2rem;
        }

        .section-subtitle {
            font-size: .92rem;
            text-align: left;
            margin-bottom: 1.6rem;
        }

        .service-grid {
            grid-template-columns: 1fr;
            gap: .95rem;
        }

        .service-card {
            padding: .95rem 1rem;
            border-radius: 14px;
        }

        .service-title {
            font-size: .98rem;
        }

        .service-desc {
            font-size: .86rem;
        }

        .form-group {
            margin-bottom: 1.1rem;
        }

        .form-label {
            font-size: .9rem;
        }

        .form-control,
        textarea.form-control {
            font-size: .96rem;
            padding: .65rem .9rem;
            border-radius: 10px;
        }

        textarea.form-control {
            min-height: 110px;
        }

        .btn-group {
            flex-direction: column;
            gap: .7rem;
            margin-top: 1.3rem;
        }

        .btn-group .btn {
            width: 100%;
            justify-content: center;
            font-size: .96rem;
            padding: .7rem .9rem;
        }

        .price-summary {
            margin-top: 1.6rem;
            width: 100%;
        }
    }
</style>

<div class="scroll-progress" id="scrollProgress"></div>

<section class="hero">
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>
    <div class="container hero-content text-center">
        <h1>💼 Get Your <span>AMC Quote</span></h1>
        <p class="hero-subtitle">Choose services from our Elite IT & Networking AMC Plan and get an instant customized quote</p>
    </div>
</section>

<section class="form-container">
    <div class="progress-tracker" id="progressTracker">
        <div class="progress-line" id="progressLine" style="width:0%"></div>
        <div class="progress-step active" data-step="1">
            <div class="step-circle"><i class="fas fa-th-large"></i></div>
            <div class="step-label">Select Services</div>
        </div>
        <div class="progress-step" data-step="2">
            <div class="step-circle"><i class="fas fa-building"></i></div>
            <div class="step-label">Company Info</div>
        </div>
        <div class="progress-step" data-step="3">
            <div class="step-circle"><i class="fas fa-clipboard-list"></i></div>
            <div class="step-label">Requirements</div>
        </div>
        <div class="progress-step" data-step="4">
            <div class="step-circle"><i class="fas fa-check"></i></div>
            <div class="step-label">Review</div>
        </div>
    </div>

    <div class="form-card">
        <!-- Step 1: Select Services from Elite AMC Plan -->
        <div class="form-step active" id="step1">
            <h2 class="section-title">📦 Elite IT & Networking AMC Services</h2>
            <p class="section-subtitle">Select the service categories you need from our ₹50,000/month Elite AMC Plan</p>

            <div class="service-grid">
                <!-- IT Support & Maintenance -->
                <div class="service-card" data-service="it-support" data-category="IT Support & Maintenance">
                    <div class="checkmark"><i class="fas fa-check"></i></div>
                    <div class="service-icon"><i class="fas fa-laptop-code"></i></div>
                    <div class="service-title">IT Support & Maintenance</div>
                    <div class="service-desc">Unlimited troubleshooting, OS updates, backup assistance, antivirus setup, performance optimization</div>
                </div>

                <!-- Networking & Server Support -->
                <div class="service-card" data-service="networking" data-category="Networking & Server Support">
                    <div class="checkmark"><i class="fas fa-check"></i></div>
                    <div class="service-icon"><i class="fas fa-network-wired"></i></div>
                    <div class="service-title">Networking & Server Support</div>
                    <div class="service-desc">LAN/WAN/VLAN setup, router/switch maintenance, server monitoring, network security audits</div>
                </div>

                <!-- CCTV & Surveillance -->
                <div class="service-card" data-service="cctv" data-category="CCTV & Surveillance Solutions">
                    <div class="checkmark"><i class="fas fa-check"></i></div>
                    <div class="service-icon"><i class="fas fa-video"></i></div>
                    <div class="service-title">CCTV & Surveillance</div>
                    <div class="service-desc">CCTV installation, DVR/NVR configuration, camera health checks, 24/7 monitoring support</div>
                </div>

                <!-- Hardware & AMC Services -->
                <div class="service-card" data-service="hardware" data-category="Hardware & AMC Services">
                    <div class="checkmark"><i class="fas fa-check"></i></div>
                    <div class="service-icon"><i class="fas fa-tools"></i></div>
                    <div class="service-title">Hardware & AMC Services</div>
                    <div class="service-desc">Preventive maintenance, dedicated engineer, hardware repair/replacement, IT asset tracking</div>
                </div>
            </div>

            <div class="btn-group">
                <button class="btn btn-primary" onclick="nextStep(1)">Continue <i class="fas fa-arrow-right" style="margin-left:0.5rem"></i></button>
            </div>
        </div>

        <!-- Step 2: Company Info -->
        <div class="form-step" id="step2">
            <h2 class="section-title">🏢 Company Information</h2>
            <p class="section-subtitle">Tell us about your organization</p>

            <div class="form-group">
                <label class="form-label">Company Name *</label>
                <input type="text" class="form-control" placeholder="Enter your company name" id="companyName" required>
            </div>

            <div class="form-group">
                <label class="form-label">Industry Type *</label>
                <select class="form-control" id="industryType" required>
                    <option value="">Select your industry</option>
                    <option value="IT">IT & Technology</option>
                    <option value="Healthcare">Healthcare</option>
                    <option value="Education">Education</option>
                    <option value="Manufacturing">Manufacturing</option>
                    <option value="Retail">Retail & E-commerce</option>
                    <option value="Finance">Finance & Banking</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Number of Employees *</label>
                <select class="form-control" id="employeeCount" required>
                    <option value="">Select range</option>
                    <option value="1-10">1-10</option>
                    <option value="11-50">11-50</option>
                    <option value="51-200">51-200</option>
                    <option value="201-500">201-500</option>
                    <option value="500+">500+</option>
                </select>
            </div>

            <div class="btn-group">
                <button class="btn btn-secondary" onclick="prevStep(2)"><i class="fas fa-arrow-left" style="margin-right:0.5rem"></i> Back</button>
                <button class="btn btn-primary" onclick="nextStep(2)">Continue <i class="fas fa-arrow-right" style="margin-left:0.5rem"></i></button>
            </div>
        </div>

        <!-- Step 3: Requirements -->
        <div class="form-step" id="step3">
            <h2 class="section-title">📋 Technical Requirements</h2>
            <p class="section-subtitle">Provide details about your IT infrastructure</p>

            <div class="form-group">
                <label class="form-label">Number of Workstations/PCs *</label>
                <input type="number" class="form-control" placeholder="e.g., 50" id="workstations" required>
            </div>

            <div class="form-group">
                <label class="form-label">Number of Servers *</label>
                <input type="number" class="form-control" placeholder="e.g., 5" id="servers" required>
            </div>

            <div class="form-group">
                <label class="form-label">Contact Person Name *</label>
                <input type="text" class="form-control" placeholder="Enter full name" id="contactName" required>
            </div>

            <div class="form-group">
                <label class="form-label">Contact Email *</label>
                <input type="email" class="form-control" placeholder="email@company.com" id="contactEmail" required>
            </div>

            <div class="form-group">
                <label class="form-label">Contact Phone *</label>
                <input type="tel" class="form-control" placeholder="+91 XXXXX XXXXX" id="contactPhone" required>
            </div>

            <div class="form-group">
                <label class="form-label">Special Requirements (Optional)</label>
                <textarea class="form-control" placeholder="Any specific requirements or concerns..." id="requirements"></textarea>
            </div>

            <div class="btn-group">
                <button class="btn btn-secondary" onclick="prevStep(3)"><i class="fas fa-arrow-left" style="margin-right:0.5rem"></i> Back</button>
                <button class="btn btn-primary" onclick="nextStep(3)">Review Quote <i class="fas fa-arrow-right" style="margin-left:0.5rem"></i></button>
            </div>
        </div>

        <!-- Step 4: Review & Submit -->
        <div class="form-step" id="step4">
            <h2 class="section-title">✅ Review Your AMC Quote</h2>
            <p class="section-subtitle">Please review your selection before submitting</p>

            <div id="reviewContent"></div>

            <div class="price-summary" id="priceSummary"></div>

            <div class="btn-group">
                <button class="btn btn-secondary" onclick="prevStep(4)"><i class="fas fa-arrow-left" style="margin-right:0.5rem"></i> Back</button>
                <button class="btn btn-primary" onclick="submitQuote()">Submit Quote Request <i class="fas fa-paper-plane" style="margin-left:0.5rem"></i></button>
            </div>
        </div>

        <!-- Success Message -->
        <div class="form-step" id="stepSuccess">
            <div class="success-animation">
                <div class="success-checkmark">
                    <svg viewBox="0 0 52 52">
                        <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none" />
                        <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                    </svg>
                </div>
                <h2 class="success-title">🎉 Quote Request Submitted!</h2>
                <p class="success-message">Thank you for choosing HackersHaven! Our team will review your requirements and send you a detailed AMC proposal within 24 hours.</p>

                <div class="success-details" id="successDetails"></div>

                <div class="btn-group">
                    <button class="btn btn-primary" onclick="window.location.href='index.php'">Back to Home</button>
                    <button class="btn btn-secondary" onclick="resetForm()">Request Another Quote</button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    let currentStep = 1;
    const selectedServices = [];
    const formData = {};

    function updateProgress() {
        const steps = document.querySelectorAll('.progress-step'),
            progressLine = document.getElementById('progressLine'),
            percentage = ((currentStep - 1) / (steps.length - 1) * 100);
        progressLine.style.width = percentage + '%';
        steps.forEach((step, index) => {
            const stepNum = index + 1;
            step.classList.remove('active', 'completed');
            if (stepNum < currentStep) {
                step.classList.add('completed')
            } else if (stepNum === currentStep) {
                step.classList.add('active')
            }
        })
    }

    function nextStep(step) {
        console.log('nextStep called with step:', step);
        if (!validateStep(step)) {
            console.log('Validation failed');
            return
        }
        const currentStepEl = document.getElementById(`step${step}`),
            nextStepEl = document.getElementById(`step${step+1}`);
        currentStepEl.classList.add('exiting');
        setTimeout(() => {
            currentStepEl.classList.remove('active', 'exiting');
            nextStepEl.classList.add('active');
            currentStep = step + 1;
            updateProgress();
            if (currentStep === 4) {
                showReview()
            }
        }, 300)
    }

    function prevStep(step) {
        const currentStepEl = document.getElementById(`step${step}`),
            prevStepEl = document.getElementById(`step${step-1}`);
        currentStepEl.classList.add('exiting');
        setTimeout(() => {
            currentStepEl.classList.remove('active', 'exiting');
            prevStepEl.classList.add('active');
            currentStep = step - 1;
            updateProgress()
        }, 300)
    }

    function validateStep(step) {
        console.log('validateStep called with step:', step);
        if (step === 1) {
            if (selectedServices.length === 0) {
                alert('Please select at least one service category');
                return false
            }
            console.log('Step 1 validated, selected services:', selectedServices);
            return true
        }
        if (step === 2) {
            const companyName = document.getElementById('companyName').value.trim(),
                industryType = document.getElementById('industryType').value,
                employeeCount = document.getElementById('employeeCount').value;
            if (!companyName || !industryType || !employeeCount) {
                alert('Please fill all required fields');
                return false
            }
            formData.companyName = companyName;
            formData.industryType = industryType;
            formData.employeeCount = employeeCount;
            return true
        }
        if (step === 3) {
            const workstations = document.getElementById('workstations').value.trim(),
                servers = document.getElementById('servers').value.trim(),
                contactName = document.getElementById('contactName').value.trim(),
                contactEmail = document.getElementById('contactEmail').value.trim(),
                contactPhone = document.getElementById('contactPhone').value.trim(),
                requirements = document.getElementById('requirements').value.trim();
            if (!workstations || !servers || !contactName || !contactEmail || !contactPhone) {
                alert('Please fill all required fields');
                return false
            }
            formData.workstations = workstations;
            formData.servers = servers;
            formData.contactName = contactName;
            formData.contactEmail = contactEmail;
            formData.contactPhone = contactPhone;
            formData.requirements = requirements;
            return true
        }
        return true
    }
    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('click', function() {
            const service = this.dataset.service,
                category = this.dataset.category,
                index = selectedServices.findIndex(s => s.service === service);
            this.classList.toggle('selected');
            if (index === -1) {
                selectedServices.push({
                    service: service,
                    category: category,
                    name: this.querySelector('.service-title').textContent
                })
            } else {
                selectedServices.splice(index, 1)
            }
            console.log('Selected services:', selectedServices)
        })
    });

    function showReview() {
        const reviewContent = document.getElementById('reviewContent');
        let html = '<div style="margin-bottom:2rem"><h3 style="color:#13f29d;margin-bottom:1rem;font-size:1.2rem">📦 Selected Service Categories</h3><div style="display:grid;gap:0.75rem">';
        selectedServices.forEach(service => {
            html += `<div style="display:flex;align-items:center;gap:1rem;padding:1rem;background:rgba(19,242,157,0.05);border:2px solid rgba(19,242,157,0.15);border-radius:10px"><i class="fas fa-check-circle" style="color:#13f29d;font-size:1.2rem"></i><div><div style="color:#fff;font-weight:700">${service.name}</div><div style="color:#b8b8b8;font-size:0.85rem">${service.category}</div></div></div>`
        });
        html += '</div></div>';
        html += `<div><h3 style="color:#13f29d;margin-bottom:1rem;font-size:1.2rem">🏢 Company Details</h3><div style="display:grid;gap:0.5rem;color:#d8d8d8"><p><strong style="color:#fff">Company:</strong> ${formData.companyName}</p><p><strong style="color:#fff">Industry:</strong> ${formData.industryType}</p><p><strong style="color:#fff">Employees:</strong> ${formData.employeeCount}</p><p><strong style="color:#fff">Workstations:</strong> ${formData.workstations}</p><p><strong style="color:#fff">Servers:</strong> ${formData.servers}</p><p><strong style="color:#fff">Contact:</strong> ${formData.contactName}</p><p><strong style="color:#fff">Email:</strong> ${formData.contactEmail}</p><p><strong style="color:#fff">Phone:</strong> ${formData.contactPhone}</p>${formData.requirements?`<p><strong style="color:#fff">Special Requirements:</strong> ${formData.requirements}</p>`:''}</div></div>`;
        reviewContent.innerHTML = html;
        const basePricePerCategory = 12500,
            subtotal = selectedServices.length * basePricePerCategory,
            gst = subtotal * 0.18,
            total = subtotal + gst,
            priceSummary = document.getElementById('priceSummary');
        priceSummary.innerHTML = `<div class="summary-title">💰 Monthly AMC Price Estimate</div><div class="summary-item"><span class="summary-label">Selected Categories:</span><span class="summary-value">${selectedServices.length} x ₹${basePricePerCategory.toLocaleString()}</span></div><div class="summary-item"><span class="summary-label">Subtotal:</span><span class="summary-value">₹${subtotal.toLocaleString()}</span></div><div class="summary-item"><span class="summary-label">GST (18%):</span><span class="summary-value">₹${gst.toLocaleString()}</span></div><div class="summary-item"><span class="summary-label">Estimated Monthly Cost:</span><span class="summary-value">₹${total.toLocaleString()}</span></div><div style="margin-top:1rem;padding-top:1rem;border-top:1px solid rgba(19,242,157,0.2);color:#b8b8b8;font-size:0.85rem;text-align:center"><i class="fas fa-info-circle" style="color:#13f29d"></i> Full Elite Plan (all 4 categories) = ₹50,000/month</div>`
    }

    function submitQuote() {
        const currentStepEl = document.getElementById('step4'),
            successStepEl = document.getElementById('stepSuccess'),
            basePricePerCategory = 12500,
            subtotal = selectedServices.length * basePricePerCategory,
            gst = subtotal * 0.18,
            total = subtotal + gst,
            referenceNumber = 'AMC-' + Date.now();

        // Prepare data for submission
        const submissionData = {
            selectedServices: selectedServices,
            formData: formData,
            pricing: {
                categories: selectedServices.length,
                pricePerCategory: basePricePerCategory.toLocaleString(),
                subtotal: subtotal.toLocaleString(),
                gst: gst.toLocaleString(),
                total: total.toLocaleString()
            },
            referenceNumber: referenceNumber
        };

        // Show loading state
        const submitBtn = document.querySelector('#step4 .btn-primary');
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;

        // Send AJAX request
        fetch('/includes/submit-amc-quote.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(submissionData)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    // Success - show success page
                    currentStepEl.classList.add('exiting');
                    setTimeout(() => {
                        currentStepEl.classList.remove('active', 'exiting');
                        successStepEl.classList.add('active');

                        let html = '<h3 style="color:#13f29d;margin-bottom:1.5rem;text-align:center">Selected Service Categories</h3>';
                        selectedServices.forEach(service => {
                            html += `<div class="detail-row"><span class="detail-label">${service.name}</span><span class="detail-value"><i class="fas fa-check-circle"></i></span></div>`;
                        });
                        html += `<div class="detail-row" style="margin-top:1rem;padding-top:1rem;border-top:2px solid rgba(19,242,157,0.2)"><span class="detail-label">Subtotal</span><span class="detail-value">₹${subtotal.toLocaleString()}</span></div><div class="detail-row"><span class="detail-label">GST (18%)</span><span class="detail-value">₹${gst.toLocaleString()}</span></div><div class="detail-row" style="font-size:1.2rem;margin-top:1rem;padding-top:1rem;border-top:2px solid rgba(19,242,157,0.3)"><span class="detail-label">Estimated Monthly Cost</span><span class="detail-value">₹${total.toLocaleString()}</span></div><div style="margin-top:2rem;padding-top:2rem;border-top:1px solid rgba(19,242,157,0.1);color:#b8b8b8;text-align:center"><p><strong style="color:#fff">Reference Number:</strong> ${referenceNumber}</p><p><strong style="color:#fff">Submitted:</strong> ${new Date().toLocaleString()}</p><p style="margin-top:1rem;color:#13f29d;font-size:0.9rem"><i class="fas fa-envelope-circle-check"></i> Email sent to Shriya & Lilesh successfully!</p><p style="margin-top:1rem;color:#13f29d;font-size:0.9rem"><i class="fas fa-star"></i> Upgrade to Full Elite Plan (4 categories) at ₹50,000/month for maximum value!</p></div>`;
                        document.getElementById('successDetails').innerHTML = html;
                    }, 300);
                } else {
                    // Error
                    alert('Error: ' + result.message + '\n\nPlease try again or contact us directly.');
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while submitting your request. Please try again or contact us directly.');
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
            });
    }


    function resetForm() {
        document.getElementById('stepSuccess').classList.remove('active');
        document.getElementById('step1').classList.add('active');
        currentStep = 1;
        selectedServices.length = 0;
        Object.keys(formData).forEach(key => delete formData[key]);
        document.querySelectorAll('.service-card').forEach(card => card.classList.remove('selected'));
        document.querySelectorAll('.form-control').forEach(input => input.value = '');
        updateProgress()
    }
    window.addEventListener('scroll', () => {
        const progressBar = document.getElementById('scrollProgress'),
            scrollPercentage = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
        progressBar.style.width = scrollPercentage + '%'
    });
    updateProgress();
</script>

<?php include 'includes/footer.php'; ?>