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

    .cyber-section-wrapper {
        display: flex;
        align-items: stretch;
        gap: 3rem;
        max-width: 1400px;
        margin: 0 auto
    }

    .cyber-image-left {
        flex: 1;
        min-width: 340px;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: slideInLeft 1s cubic-bezier(.23, 1.26, .62, 1) backwards
    }

    .cyber-image-container {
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

    .cyber-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(1.08) contrast(1.05)
    }

    .cyber-content-right {
        flex: 1;
        min-width: 340px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        animation: slideInRight 1s cubic-bezier(.23, 1.26, .62, 1) backwards
    }

    .cyber-badge {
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

    .cyber-title {
        font-size: 2.8rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 1.5rem;
        line-height: 1.2
    }

    .cyber-description {
        color: #d0d0d0;
        font-size: 1.1rem;
        line-height: 1.75;
        margin-bottom: 2rem
    }

    .cyber-points {
        display: flex;
        flex-direction: column;
        gap: 1rem
    }

    .cyber-point {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #fff;
        font-size: 1.1rem;
        font-weight: 500;
        animation: fadeInUp 0.8s both
    }

    .cyber-point:nth-child(1) {
        animation-delay: 0.2s
    }

    .cyber-point:nth-child(2) {
        animation-delay: 0.3s
    }

    .cyber-point:nth-child(3) {
        animation-delay: 0.4s
    }

    .cyber-point:nth-child(4) {
        animation-delay: 0.5s
    }

    .cyber-point:nth-child(5) {
        animation-delay: 0.6s
    }

    .cyber-icon {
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

        .cyber-section-wrapper {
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
        <h1>🛡️ Cybersecurity <span>Solutions</span></h1>
        <p class="hero-subtitle">
            Comprehensive protection against malware, ransomware, phishing, and zero-day threats with proactive defense strategies
        </p>
        <div class="hero-stats">
            <div class="stat-item"><span class="stat-number">99.9%</span><span class="stat-label">Threat Detection</span></div>
            <div class="stat-item"><span class="stat-number">24/7</span><span class="stat-label">Monitoring</span></div>
            <div class="stat-item"><span class="stat-number" data-target="500">0</span><span class="stat-label">+ Threats Blocked</span></div>
        </div>
    </div>
</section>

<section class="content-section" style="background:#0a0a0a;padding:4rem 2rem;">
    <div class="cyber-section-wrapper">
        <div class="cyber-image-left">
            <div class="cyber-image-container">
                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&q=90" alt="Cybersecurity">
            </div>
        </div>
        <div class="cyber-content-right">
            <div class="cyber-badge"><i class="fas fa-shield-alt"></i><span>Cybersecurity Solutions</span></div>
            <h2 class="cyber-title">Why Cybersecurity Matters?</h2>
            <p class="cyber-description">
                Cyber threats are constant in today's digital landscape. Professional cybersecurity ensures your business, data, and people remain protected with multi-layered defense, compliance standards, and proactive threat monitoring.
            </p>
            <div class="cyber-points">
                <div class="cyber-point">
                    <div class="cyber-icon"><i class="fas fa-search"></i></div><span>Risk Assessment & Penetration Testing</span>
                </div>
                <div class="cyber-point">
                    <div class="cyber-icon"><i class="fas fa-shield-virus"></i></div><span>Advanced Endpoint Protection & Antivirus</span>
                </div>
                <div class="cyber-point">
                    <div class="cyber-icon"><i class="fas fa-fire"></i></div><span>Next-Gen Firewall & IDS/IPS</span>
                </div>
                <div class="cyber-point">
                    <div class="cyber-icon"><i class="fas fa-envelope-open-text"></i></div><span>Email & Web Security Filtering</span>
                </div>
                <div class="cyber-point">
                    <div class="cyber-icon"><i class="fas fa-user-secret"></i></div><span>Dark Web Monitoring & Threat Intelligence</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">⚙️ Our Cybersecurity Services</h2>
            <p class="section-subtitle">Comprehensive security solutions to protect your digital assets</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-search"></i></div>
                <h3 class="feature-title">Risk Assessment & Security Audits</h3>
                <p class="feature-description">Detailed evaluation of vulnerabilities across networks, systems, and data. Penetration testing and compliance gap analysis with actionable remediation plans.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-virus"></i></div>
                <h3 class="feature-title">Endpoint Protection & Antivirus</h3>
                <p class="feature-description">Deployment of advanced malware protection for all devices. Regular updates, real-time monitoring, behavioral analysis, and threat isolation capabilities.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-fire"></i></div>
                <h3 class="feature-title">Firewall & Network Security</h3>
                <p class="feature-description">Installation and configuration of robust next-gen firewalls. Intrusion detection/prevention systems (IDS/IPS) with traffic analysis and policy enforcement.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-envelope-open-text"></i></div>
                <h3 class="feature-title">Email & Web Security</h3>
                <p class="feature-description">Anti-phishing filters, spam protection, malicious link blocking. DNS filtering, web content control, and SSL inspection for secure browsing.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-user-lock"></i></div>
                <h3 class="feature-title">Identity & Access Management</h3>
                <p class="feature-description">Multi-factor authentication (MFA), single sign-on (SSO), privileged access management. Role-based access control and user behavior analytics.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-database"></i></div>
                <h3 class="feature-title">Data Encryption & DLP</h3>
                <p class="feature-description">End-to-end encryption for data at rest and in transit. Data Loss Prevention (DLP) to prevent unauthorized data exfiltration and leaks.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-bell"></i></div>
                <h3 class="feature-title">Incident Response & SIEM</h3>
                <p class="feature-description">Security Information & Event Management (SIEM) for real-time threat detection. Rapid incident response, forensics, and recovery planning.</p>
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
            <div class="benefit-item"><i class="benefit-icon fas fa-certificate"></i><span class="benefit-text">Certified security professionals (CEH, CISSP, CompTIA Security+)</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-chart-line"></i><span class="benefit-text">Proactive threat hunting & intelligence</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-shield-alt"></i><span class="benefit-text">Multi-layered defense strategies</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-headset"></i><span class="benefit-text">24/7 SOC monitoring & rapid response</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-file-contract"></i><span class="benefit-text">Compliance with GDPR, HIPAA, ISO standards</span></div>
            <div class="benefit-item"><i class="benefit-icon fas fa-rocket"></i><span class="benefit-text">Zero-trust security architecture</span></div>
        </div>
    </div>
</section>

<section class="content-section" style="background:linear-gradient(180deg,#0a0a0a,#0f0f0f);padding:6rem 0;overflow:hidden;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">💼 Ideal For</h2>
            <p class="section-subtitle">Our cybersecurity solutions protect organizations across all sectors</p>
        </div>
        <div class="idealfor-marquee-container">
            <div class="idealfor-marquee-content">
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-building"></i></div><span class="idealfor-text">Financial Services & Banking</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-hospital"></i></div><span class="idealfor-text">Healthcare & Medical Facilities</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-shopping-cart"></i></div><span class="idealfor-text">E-commerce & Retail</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-school"></i></div><span class="idealfor-text">Education & Research Institutions</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-landmark"></i></div><span class="idealfor-text">Government & Legal Firms</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-industry"></i></div><span class="idealfor-text">Manufacturing & Industrial</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-building"></i></div><span class="idealfor-text">Financial Services & Banking</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-hospital"></i></div><span class="idealfor-text">Healthcare & Medical Facilities</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-shopping-cart"></i></div><span class="idealfor-text">E-commerce & Retail</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-school"></i></div><span class="idealfor-text">Education & Research Institutions</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-landmark"></i></div><span class="idealfor-text">Government & Legal Firms</span>
                </div>
                <div class="idealfor-card">
                    <div class="idealfor-icon-wrapper"><i class="idealfor-icon fas fa-industry"></i></div><span class="idealfor-text">Manufacturing & Industrial</span>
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