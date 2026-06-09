<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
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
            text-shadow: 0 0 10px rgba(19, 242, 157, 0.3)
        }

        50% {
            text-shadow: 0 0 20px rgba(19, 242, 157, 0.5)
        }
    }

    @keyframes scaleUpBounce {
        0% {
            opacity: 0;
            transform: scale(0.7)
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
            transform: scale(0.3) translateY(-100px)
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
            border-color: rgba(19, 242, 157, 0.2)
        }

        50% {
            border-color: rgba(19, 242, 157, 0.6)
        }
    }

    @keyframes scrollIdealFor {
        0% {
            transform: translateX(0)
        }

        100% {
            transform: translateX(-50%)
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
        min-height: 70vh;
        background: linear-gradient(135deg, #0a1520 0%, #0d1f2d 50%, #18181b 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center
    }

    .hero::before {
        content: '';
        position: absolute;
        width: 300%;
        height: 300%;
        background: conic-gradient(from 0deg at 50% 50%, transparent, rgba(19, 242, 157, 0.08), transparent 30%);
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
        background: radial-gradient(circle, rgba(19, 242, 157, 0.1) 0%, transparent 70%);
        animation: heartbeat 4s ease-in-out infinite
    }

    .hero-content {
        position: relative;
        z-index: 3;
        animation: fadeInUp 1.2s ease-out
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 1.5rem;
        animation: glowPulse 4s infinite, bounceIn 1s ease-out
    }

    .hero h1 span {
        color: #13f29d;
        display: inline-block;
        animation: floatSoft 3s ease-in-out infinite
    }

    .hero-subtitle {
        font-size: 1.4rem;
        color: #d8d8d8;
        max-width: 850px;
        margin: 0 auto 2rem;
        animation: fadeInUp 1.5s ease-out 0.3s backwards
    }

    .hero-stats {
        display: flex;
        gap: 4rem;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 3rem
    }

    .stat-item {
        text-align: center;
        animation: scaleUpBounce 1s ease-out;
        position: relative
    }

    .stat-item::before {
        content: '';
        position: absolute;
        top: -10px;
        left: -10px;
        right: -10px;
        bottom: -10px;
        border: 2px solid rgba(19, 242, 157, 0.2);
        border-radius: 12px;
        animation: borderGlow 3s infinite
    }

    .stat-item:nth-child(1) {
        animation-delay: 0.2s;
        opacity: 0;
        animation-fill-mode: forwards
    }

    .stat-item:nth-child(2) {
        animation-delay: 0.5s;
        opacity: 0;
        animation-fill-mode: forwards
    }

    .stat-item:nth-child(3) {
        animation-delay: 0.8s;
        opacity: 0;
        animation-fill-mode: forwards
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 900;
        color: #13f29d;
        display: block;
        text-shadow: 0 0 20px rgba(19, 242, 157, 0.5)
    }

    .stat-label {
        color: #b8b8b8;
        font-size: 1rem;
        margin-top: 0.5rem;
        font-weight: 500
    }

    .content-section {
        padding: 6rem 0;
        position: relative;
        overflow: hidden
    }

    .section-header {
        text-align: center;
        margin-bottom: 5rem
    }

    .section-title {
        font-size: 3rem;
        font-weight: 900;
        color: #13f29d;
        margin-bottom: 1.5rem;
        text-shadow: 0 0 20px rgba(19, 242, 157, 0.3);
        animation: glowPulse 4s infinite
    }

    .section-subtitle {
        font-size: 1.2rem;
        color: #b8b8b8;
        max-width: 800px;
        margin: 0 auto
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2.5rem;
        margin-top: 3rem
    }

    .feature-card {
        background: linear-gradient(135deg, #1a1a1d 0%, #18181b 100%);
        padding: 2.5rem;
        border-radius: 20px;
        border: 2px solid rgba(19, 242, 157, 0.15);
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        animation: slideInLeft 0.8s ease-out;
        position: relative;
        overflow: hidden;
        cursor: pointer
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(from 0deg, transparent, rgba(19, 242, 157, 0.15), transparent 30%);
        animation: spinGlow 8s linear infinite;
        opacity: 0;
        transition: opacity 0.5s
    }

    .feature-card:hover::before {
        opacity: 1
    }

    .feature-card:hover {
        transform: translateY(-15px) scale(1.02);
        border-color: #13f29d;
        box-shadow: 0 15px 40px rgba(19, 242, 157, 0.3)
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, rgba(19, 242, 157, 0.2), rgba(19, 242, 157, 0.05));
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        transition: all 0.4s ease;
        position: relative;
        z-index: 2
    }

    .feature-card:hover .feature-icon {
        background: linear-gradient(135deg, #13f29d, #0ec47d);
        transform: scale(1.15) rotate(10deg);
        box-shadow: 0 10px 30px rgba(19, 242, 157, 0.4)
    }

    .feature-icon i {
        font-size: 2rem;
        color: #13f29d;
        transition: all 0.3s ease
    }

    .feature-card:hover .feature-icon i {
        color: #0a0a0a;
        transform: scale(1.1)
    }

    .feature-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 1rem;
        position: relative;
        z-index: 2;
        transition: all 0.3s ease
    }

    .feature-card:hover .feature-title {
        color: #13f29d
    }

    .feature-description {
        color: #b8b8b8;
        line-height: 1.7;
        position: relative;
        z-index: 2
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 4rem
    }

    .benefit-item {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        padding: 2rem;
        background: linear-gradient(135deg, #1a1a1d, #18181b);
        border-radius: 16px;
        border: 2px solid rgba(19, 242, 157, 0.1);
        transition: all 0.4s ease;
        animation: scaleUpBounce 0.6s ease-out
    }

    .benefit-item:hover {
        border-color: #13f29d;
        transform: translateX(15px);
        box-shadow: 0 8px 25px rgba(19, 242, 157, 0.2);
        background: linear-gradient(135deg, rgba(19, 242, 157, 0.05), rgba(19, 242, 157, 0.02))
    }

    .benefit-icon {
        color: #13f29d;
        font-size: 1.8rem;
        min-width: 35px
    }

    .benefit-text {
        color: #d8d8d8;
        font-size: 1.05rem
    }

    .scroll-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0;
        height: 4px;
        background: linear-gradient(90deg, #13f29d, #0ec47d);
        z-index: 9999;
        transition: width 0.1s ease;
        box-shadow: 0 0 10px rgba(19, 242, 157, 0.5)
    }

    .hardware-section-wrapper {
        display: flex;
        align-items: stretch;
        gap: 3rem;
        max-width: 1400px;
        margin: 0 auto
    }

    .hardware-image-left {
        flex: 1;
        min-width: 340px;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: slideInLeft 1s cubic-bezier(.23, 1.26, .62, 1) backwards
    }

    .hardware-image-container {
        background: linear-gradient(135deg, rgba(19, 242, 157, 0.12), rgba(19, 242, 157, 0.03));
        border: 2.5px solid rgba(19, 242, 157, 0.35);
        box-shadow: 0 12px 50px rgba(19, 242, 157, 0.25);
        border-radius: 2rem;
        overflow: hidden;
        width: 100%;
        max-width: 550px;
        aspect-ratio: 16/10;
        animation: floatSoft 6s ease-in-out infinite
    }

    .hardware-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(1.08) contrast(1.05)
    }

    .hardware-content-right {
        flex: 1;
        min-width: 340px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        animation: slideInRight 1s cubic-bezier(.23, 1.26, .62, 1) backwards
    }

    .hardware-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: linear-gradient(90deg, #13f29d 0%, #0a9e6f 100%);
        color: #0a0a0a;
        border-radius: 30px;
        padding: 0.5rem 1.5rem;
        margin-bottom: 1.5rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        font-size: 0.95rem;
        width: fit-content;
        box-shadow: 0 4px 15px rgba(19, 242, 157, 0.3)
    }

    .hardware-title {
        font-size: 2.8rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 1.5rem;
        line-height: 1.2
    }

    .hardware-description {
        color: #d0d0d0;
        font-size: 1.1rem;
        line-height: 1.75;
        margin-bottom: 2rem
    }

    .hardware-points {
        display: flex;
        flex-direction: column;
        gap: 1rem
    }

    .hardware-point {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #fff;
        font-size: 1.1rem;
        font-weight: 500;
        animation: fadeInUp 0.8s both
    }

    .hardware-point:nth-child(1) {
        animation-delay: 0.2s
    }

    .hardware-point:nth-child(2) {
        animation-delay: 0.3s
    }

    .hardware-point:nth-child(3) {
        animation-delay: 0.4s
    }

    .hardware-point:nth-child(4) {
        animation-delay: 0.5s
    }

    .hardware-point:nth-child(5) {
        animation-delay: 0.6s
    }

    .hardware-icon {
        width: 40px;
        height: 40px;
        background: rgba(19, 242, 157, 0.15);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #13f29d;
        font-size: 1.3rem;
        flex-shrink: 0
    }

    .idealfor-marquee-container {
        overflow: hidden;
        position: relative;
        width: 100%;
        margin: 3rem 0
    }

    .idealfor-marquee-content {
        display: flex;
        gap: 2.5rem;
        animation: scrollIdealFor 30s linear infinite;
        width: max-content
    }

    .idealfor-marquee-container:hover .idealfor-marquee-content {
        animation-play-state: paused
    }

    .idealfor-card {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        padding: 2rem 2.5rem;
        background: linear-gradient(135deg, rgba(19, 242, 157, 0.08), rgba(19, 242, 157, 0.02));
        border-radius: 20px;
        border: 2px solid rgba(19, 242, 157, 0.15);
        min-width: 350px;
        white-space: nowrap;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        flex-shrink: 0
    }

    .idealfor-card:hover {
        background: linear-gradient(135deg, rgba(19, 242, 157, 0.15), rgba(19, 242, 157, 0.05));
        border-color: #13f29d;
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 12px 35px rgba(19, 242, 157, 0.3)
    }

    .idealfor-icon-wrapper {
        width: 60px;
        height: 60px;
        background: rgba(19, 242, 157, 0.15);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.4s ease
    }

    .idealfor-card:hover .idealfor-icon-wrapper {
        background: linear-gradient(135deg, #13f29d, #0ec47d);
        transform: scale(1.15) rotate(10deg)
    }

    .idealfor-icon {
        font-size: 1.8rem;
        color: #13f29d;
        transition: all 0.3s ease
    }

    .idealfor-card:hover .idealfor-icon {
        color: #0a0a0a
    }

    .idealfor-text {
        color: #e8e8e8;
        font-size: 1.15rem;
        font-weight: 600;
        position: relative;
        z-index: 2
    }

    .idealfor-card:hover .idealfor-text {
        color: #fff
    }

    @media (max-width:768px) {
        .hero h1 {
            font-size: 2.2rem
        }

        .section-title {
            font-size: 2rem
        }

        .hardware-section-wrapper {
            flex-direction: column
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
        <h1>🛠️ Hardware <span>Troubleshooting</span></h1>
        <p class="hero-subtitle">Expert diagnostics and repair services for desktops, laptops, servers, and network equipment to restore full productivity</p>
        <div class="hero-stats">
            <div class="stat-item"><span class="stat-number">&lt;2</span><span class="stat-label">Hour Resolution</span></div>
            <div class="stat-item"><span class="stat-number" data-target="5000">0</span><span class="stat-label">+ Devices Fixed</span></div>
            <div class="stat-item"><span class="stat-number">95%</span><span class="stat-label">First-Time Fix</span></div>
        </div>
    </div>
</section>

<section class="content-section" style="background:#0a0a0a;padding:4rem 2rem;">
    <div class="hardware-section-wrapper">
        <div class="hardware-image-left">
            <div class="hardware-image-container">
                <img src="https://media.istockphoto.com/id/1199145131/photo/technical-support-concept-maintenance-sign-wrench-and-srewdriver-tools-tech-issues-fix-service.jpg?s=612x612&w=0&k=20&c=VdrYSzbn6cg8GtCauYmzxfsKqxLdAErHf26g7p_xAY0=" alt="Hardware Repair">
            </div>
        </div>
        <div class="hardware-content-right">
            <div class="hardware-badge"><i class="fas fa-tools"></i><span>Hardware Troubleshooting</span></div>
            <h2 class="hardware-title">Why Professional Hardware Support?</h2>
            <p class="hardware-description">Quickly resolve device issues with expert diagnostics and repair. Our technicians identify, diagnose, and fix hardware faults for desktops, laptops, servers, and network equipment—on-site or remotely.</p>
            <div class="hardware-points">
                <div class="hardware-point">
                    <div class="hardware-icon"><i class="fas fa-search"></i></div><span>Comprehensive Device Diagnostics</span>
                </div>
                <div class="hardware-point">
                    <div class="hardware-icon"><i class="fas fa-wrench"></i></div><span>Component Repair & Replacement</span>
                </div>
                <div class="hardware-point">
                    <div class="hardware-icon"><i class="fas fa-thermometer-half"></i></div><span>Overheating & Performance Issues</span>
                </div>
                <div class="hardware-point">
                    <div class="hardware-icon"><i class="fas fa-network-wired"></i></div><span>Network Equipment Troubleshooting</span>
                </div>
                <div class="hardware-point">
                    <div class="hardware-icon"><i class="fas fa-shield-alt"></i></div><span>Warranty Claims & Certified Repairs</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">⚙️ Our Hardware Services</h2>
            <p class="section-subtitle">Complete diagnostics and repair solutions for all devices</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-laptop-medical"></i></div>
                <h3 class="feature-title">Device Diagnostics</h3>
                <p class="feature-description">Systematic problem identification for computers, peripherals, and networking gear. Thorough hardware health assessments with diagnostic reports.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-tools"></i></div>
                <h3 class="feature-title">Repairs & Component Replacement</h3>
                <p class="feature-description">Fixing or replacing faulty RAM, hard drives, motherboards, power supplies, graphics cards. Warranty claims and authorized replacements.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-tachometer-alt"></i></div>
                <h3 class="feature-title">Performance Issues Resolution</h3>
                <p class="feature-description">Slow systems, overheating, random shutdowns, boot failures. Thermal paste replacement, fan cleaning, BIOS optimization.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-network-wired"></i></div>
                <h3 class="feature-title">Network Equipment Troubleshooting</h3>
                <p class="feature-description">Resolving router, switch, WiFi, and cabling issues. Port diagnostics, firmware updates, signal optimization.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-server"></i></div>
                <h3 class="feature-title">Server & Storage Repair</h3>
                <p class="feature-description">Server hardware failures, RAID recovery, storage expansion. Data center equipment maintenance and replacement.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-clipboard-check"></i></div>
                <h3 class="feature-title">Preventive Maintenance</h3>
                <p class="feature-description">Regular hardware health checks, cleaning, and optimization. Proactive monitoring to prevent failures before they occur.</p>
            </div>
        </div>
    </div>
</section>

<section class="content-section" style="background:#0f0f0f;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">🚀 Why Choose Us?</h2>
        </div>
        <div class="benefits-grid">
            <div class="benefit-item"><i class="benefit-icon fas fa-certificate"></i><span class="benefit-text">Certified technicians (A+, Dell, HP, Cisco)</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-clock"></i><span class="benefit-text">Rapid response & same-day repairs</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-tools"></i><span class="benefit-text">Genuine OEM parts & components</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-map-marker-alt"></i><span class="benefit-text">Onsite & remote support options</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-shield-alt"></i><span class="benefit-text">Warranty & insurance support</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-award"></i><span class="benefit-text">95% first-time fix rate</span></div>
        </div>
    </div>
</section>

<section class="content-section" style="background:linear-gradient(180deg,#0a0a0a,#0f0f0f);padding:6rem 0;overflow:hidden;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">💼 Ideal For</h2>
            <p class="section-subtitle">Our hardware services support all types of organizations</p>
        </div>
        <div class="idealfor-marquee-container">
            <div class="idealfor-marquee-content">
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-building"></i></div><span class="idealfor-text">Corporate Offices & Enterprises</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-school"></i></div><span class="idealfor-text">Educational Institutions</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-hospital"></i></div><span class="idealfor-text">Healthcare Facilities</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-store"></i></div><span class="idealfor-text">Retail & E-commerce</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-industry"></i></div><span class="idealfor-text">Manufacturing & Industrial</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-users"></i></div><span class="idealfor-text">SMBs & Startups</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-building"></i></div><span class="idealfor-text">Corporate Offices & Enterprises</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-school"></i></div><span class="idealfor-text">Educational Institutions</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-hospital"></i></div><span class="idealfor-text">Healthcare Facilities</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-store"></i></div><span class="idealfor-text">Retail & E-commerce</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-industry"></i></div><span class="idealfor-text">Manufacturing & Industrial</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-users"></i></div><span class="idealfor-text">SMBs & Startups</span>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    window.addEventListener('scroll', () => {
        const e = document.getElementById('scrollProgress'),
            t = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
        e.style.width = t + '%'
    });
    const animateCounter = e => {
            const t = parseInt(e.getAttribute('data-target'));
            let n = 0;
            const a = setInterval(() => {
                n += t / 125, n >= t ? (e.textContent = t, clearInterval(a)) : e.textContent = Math.floor(n)
            }, 16)
        },
        observer = new IntersectionObserver(e => {
            e.forEach(e => {
                e.isIntersecting && (e.target.style.opacity = '1', e.target.style.transform = 'translateY(0) translateX(0) scale(1)', e.target.hasAttribute('data-target') && animateCounter(e.target))
            })
        }, {
            threshold: .2,
            rootMargin: '0px 0px -50px 0px'
        });
    document.querySelectorAll('.feature-card,.benefit-item,.stat-number[data-target]').forEach(e => observer.observe(e));
</script>

<?php include 'includes/footer.php'; ?>