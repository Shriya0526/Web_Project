<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  /* Reuse all animations */
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(60px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-60px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes floatSoft {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
  }

  @keyframes glowPulse {
    0%, 100% { 
      text-shadow: 0 0 10px rgba(19, 242, 157, 0.3),
                   0 0 20px rgba(19, 242, 157, 0.2),
                   0 0 30px rgba(19, 242, 157, 0.1);
    }
    50% { 
      text-shadow: 0 0 20px rgba(19, 242, 157, 0.5),
                   0 0 30px rgba(19, 242, 157, 0.3),
                   0 0 40px rgba(19, 242, 157, 0.2);
    }
  }

  @keyframes slideInLeft {
    from { opacity: 0; transform: translateX(-80px); }
    to { opacity: 1; transform: translateX(0); }
  }

  @keyframes slideInRight {
    from { opacity: 0; transform: translateX(80px); }
    to { opacity: 1; transform: translateX(0); }
  }

  @keyframes scaleUpBounce {
    0% { opacity: 0; transform: scale(0.7); }
    50% { transform: scale(1.05); }
    100% { opacity: 1; transform: scale(1); }
  }

  @keyframes heartbeat {
    0%, 100% { transform: scale(1); }
    10% { transform: scale(1.1); }
    20% { transform: scale(1); }
    30% { transform: scale(1.1); }
    40% { transform: scale(1); }
  }

  @keyframes spinGlow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  @keyframes bounceIn {
    0% { opacity: 0; transform: scale(0.3) translateY(-100px); }
    50% { opacity: 1; transform: scale(1.05); }
    70% { transform: scale(0.9); }
    100% { transform: scale(1) translateY(0); }
  }

  @keyframes particleFloat {
    0% { transform: translateY(0) rotate(0deg); opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 1; }
    100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
  }

  @keyframes borderGlow {
    0%, 100% { border-color: rgba(19, 242, 157, 0.2); box-shadow: 0 0 10px rgba(19, 242, 157, 0.1); }
    50% { border-color: rgba(19, 242, 157, 0.6); box-shadow: 0 0 25px rgba(19, 242, 157, 0.3); }
  }

  @keyframes waveSignal {
    0% { 
      transform: scale(1);
      opacity: 1;
    }
    100% {
      transform: scale(2.5);
      opacity: 0;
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
    pointer-events: none;
  }

  .particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: #13f29d;
    border-radius: 50%;
    animation: particleFloat linear infinite;
    opacity: 0;
  }

  .particle:nth-child(1) { left: 10%; animation-duration: 15s; animation-delay: 0s; }
  .particle:nth-child(2) { left: 20%; animation-duration: 18s; animation-delay: 2s; }
  .particle:nth-child(3) { left: 30%; animation-duration: 20s; animation-delay: 4s; }
  .particle:nth-child(4) { left: 40%; animation-duration: 22s; animation-delay: 1s; }
  .particle:nth-child(5) { left: 50%; animation-duration: 16s; animation-delay: 3s; }
  .particle:nth-child(6) { left: 60%; animation-duration: 19s; animation-delay: 5s; }
  .particle:nth-child(7) { left: 70%; animation-duration: 21s; animation-delay: 2s; }
  .particle:nth-child(8) { left: 80%; animation-duration: 17s; animation-delay: 4s; }
  .particle:nth-child(9) { left: 90%; animation-duration: 23s; animation-delay: 1s; }
  .particle:nth-child(10) { left: 95%; animation-duration: 18s; animation-delay: 3s; }

  .hero {
    min-height: 70vh;
    background: linear-gradient(135deg, #0a1520 0%, #0d1f2d 50%, #18181b 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
  }

  .hero::before {
    content: '';
    position: absolute;
    width: 300%;
    height: 300%;
    background: conic-gradient(
      from 0deg at 50% 50%,
      transparent,
      rgba(19, 242, 157, 0.08),
      transparent 30%
    );
    animation: spinGlow 25s linear infinite;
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
    animation: heartbeat 4s ease-in-out infinite;
  }

  .wifi-signal {
    position: absolute;
    top: 20%;
    right: 10%;
    width: 100px;
    height: 100px;
    z-index: 2;
  }

  .wifi-signal::before,
  .wifi-signal::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
    border: 3px solid rgba(19, 242, 157, 0.4);
    border-radius: 50%;
    animation: waveSignal 3s ease-out infinite;
  }

  .wifi-signal::after {
    animation-delay: 1.5s;
  }

  .hero-content {
    position: relative;
    z-index: 3;
    animation: fadeInUp 1.2s ease-out;
  }

  .hero h1 {
    font-size: 3.5rem;
    font-weight: 900;
    color: #fff;
    margin-bottom: 1.5rem;
    animation: glowPulse 4s infinite, bounceIn 1s ease-out;
  }

  .hero h1 span {
    color: #13f29d;
    display: inline-block;
    animation: floatSoft 3s ease-in-out infinite;
  }

  .hero-subtitle {
    font-size: 1.4rem;
    color: #d8d8d8;
    max-width: 850px;
    margin: 0 auto 2rem;
    animation: fadeInUp 1.5s ease-out 0.3s backwards;
  }

  .hero-stats {
    display: flex;
    gap: 4rem;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 3rem;
  }

  .stat-item {
    text-align: center;
    animation: scaleUpBounce 1s ease-out;
    position: relative;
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
    animation: borderGlow 3s infinite;
  }

  .stat-item:nth-child(1) { animation-delay: 0.2s; opacity: 0; animation-fill-mode: forwards; }
  .stat-item:nth-child(2) { animation-delay: 0.5s; opacity: 0; animation-fill-mode: forwards; }
  .stat-item:nth-child(3) { animation-delay: 0.8s; opacity: 0; animation-fill-mode: forwards; }

  .stat-number {
    font-size: 3rem;
    font-weight: 900;
    color: #13f29d;
    display: block;
    text-shadow: 0 0 20px rgba(19, 242, 157, 0.5);
  }

  .stat-label {
    color: #b8b8b8;
    font-size: 1rem;
    margin-top: 0.5rem;
    font-weight: 500;
  }

  .content-section {
    padding: 6rem 0;
    position: relative;
    overflow: hidden;
  }

  .section-header {
    text-align: center;
    margin-bottom: 5rem;
    animation: fadeInDown 1s ease-out;
  }

  .section-title {
    font-size: 3rem;
    font-weight: 900;
    color: #13f29d;
    margin-bottom: 1.5rem;
    text-shadow: 0 0 20px rgba(19, 242, 157, 0.3);
    animation: glowPulse 4s infinite;
  }

  .section-subtitle {
    font-size: 1.2rem;
    color: #b8b8b8;
    max-width: 800px;
    margin: 0 auto;
  }

  .features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2.5rem;
    margin-top: 3rem;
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
    cursor: pointer;
  }

  .feature-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: conic-gradient(
      from 0deg,
      transparent,
      rgba(19, 242, 157, 0.15),
      transparent 30%
    );
    animation: spinGlow 8s linear infinite;
    opacity: 0;
    transition: opacity 0.5s;
  }

  .feature-card:hover::before {
    opacity: 1;
  }

  .feature-card:hover {
    transform: translateY(-15px) scale(1.02);
    border-color: #13f29d;
    box-shadow: 0 15px 40px rgba(19, 242, 157, 0.3);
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
    z-index: 2;
  }

  .feature-card:hover .feature-icon {
    background: linear-gradient(135deg, #13f29d, #0ec47d);
    transform: scale(1.15) rotate(10deg);
    box-shadow: 0 10px 30px rgba(19, 242, 157, 0.4);
  }

  .feature-icon i {
    font-size: 2rem;
    color: #13f29d;
    transition: all 0.3s ease;
  }

  .feature-card:hover .feature-icon i {
    color: #0a0a0a;
    transform: scale(1.1);
  }

  .feature-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 1rem;
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
  }

  .feature-card:hover .feature-title {
    color: #13f29d;
  }

  .feature-description {
    color: #b8b8b8;
    line-height: 1.7;
    position: relative;
    z-index: 2;
  }

  .benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 4rem;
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
    animation: scaleUpBounce 0.6s ease-out;
  }

  .benefit-item:hover {
    border-color: #13f29d;
    transform: translateX(15px);
    box-shadow: 0 8px 25px rgba(19, 242, 157, 0.2);
    background: linear-gradient(135deg, rgba(19, 242, 157, 0.05), rgba(19, 242, 157, 0.02));
  }

  .benefit-icon {
    color: #13f29d;
    font-size: 1.8rem;
    min-width: 35px;
  }

  .benefit-text {
    color: #d8d8d8;
    font-size: 1.05rem;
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
    box-shadow: 0 0 10px rgba(19, 242, 157, 0.5);
  }

  @media (max-width: 768px) {
    .hero h1 { font-size: 2.2rem; }
    .section-title { font-size: 2rem; }
    .hero-stats { gap: 2rem; }
    .stat-number { font-size: 2.2rem; }
  }
</style>

<!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- Hero Section -->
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
  
  <div class="wifi-signal"></div>
  
  <div class="container hero-content text-center">
    <h1>📡 Wi-Fi Surveys & <span>Install</span></h1>
    <p class="hero-subtitle">
      Professional wireless network design and installation for maximum coverage, performance, and security across your entire premises
    </p>
    
    <div class="hero-stats">
      <div class="stat-item">
        <span class="stat-number">100%</span>
        <span class="stat-label">Coverage</span>
      </div>
      <div class="stat-item">
        <span class="stat-number" data-target="500">0</span>
        <span class="stat-label">+ APs Deployed</span>
      </div>
      <div class="stat-item">
        <span class="stat-number">24/7</span>
        <span class="stat-label">Monitoring</span>
      </div>
    </div>
  </div>
</section>

<!-- Why Wi-Fi Section (Image Left + Content Right) -->
<section class="content-section" style="background:#0a0a0a;padding:4rem 2rem;border-radius:0;">
  <style>
    .wifi-section-wrapper {
      display: flex;
      align-items: stretch;
      gap: 3rem;
      max-width: 1400px;
      margin: 0 auto;
    }
    .wifi-image-left {
      flex: 1;
      min-width: 340px;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: slideInLeft 1s cubic-bezier(.23,1.26,.62,1) backwards;
    }
    .wifi-image-container {
      background: linear-gradient(135deg, rgba(19,242,157,0.12), rgba(19,242,157,0.03));
      border: 2.5px solid rgba(19,242,157,0.35);
      box-shadow: 0 12px 50px rgba(19,242,157,0.25), inset 0 2px 20px rgba(19,242,157,0.08);
      border-radius: 2rem;
      overflow: hidden;
      position: relative;
      width: 100%;
      max-width: 550px;
      aspect-ratio: 16/10;
      animation: floatSoft 6s ease-in-out infinite;
    }
    .wifi-image-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(1.08) contrast(1.05) saturate(1.12);
      mix-blend-mode: screen;
    }
    .wifi-content-right {
      flex: 1;
      min-width: 340px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      animation: slideInRight 1s cubic-bezier(.23,1.26,.62,1) backwards;
    }
    .wifi-badge {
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
      box-shadow: 0 4px 15px rgba(19,242,157,0.3);
    }
    .wifi-title {
      font-size: 2.8rem;
      font-weight: 900;
      color: #fff;
      margin-bottom: 1.5rem;
      line-height: 1.2;
      text-shadow: 0 2px 20px rgba(19,242,157,0.2);
    }
    .wifi-description {
      color: #d0d0d0;
      font-size: 1.1rem;
      line-height: 1.75;
      margin-bottom: 2rem;
    }
    .wifi-points {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .wifi-point {
      display: flex;
      align-items: center;
      gap: 1rem;
      color: #fff;
      font-size: 1.1rem;
      font-weight: 500;
      animation: fadeInUp 0.8s both;
    }
    .wifi-point:nth-child(1) { animation-delay: 0.2s; }
    .wifi-point:nth-child(2) { animation-delay: 0.3s; }
    .wifi-point:nth-child(3) { animation-delay: 0.4s; }
    .wifi-point:nth-child(4) { animation-delay: 0.5s; }
    .wifi-point:nth-child(5) { animation-delay: 0.6s; }
    .wifi-icon {
      width: 40px;
      height: 40px;
      background: rgba(19,242,157,0.15);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #13f29d;
      font-size: 1.3rem;
      flex-shrink: 0;
      box-shadow: 0 4px 15px rgba(19,242,157,0.2);
    }
    @media (max-width: 768px) {
      .wifi-section-wrapper {
        flex-direction: column;
      }
      .wifi-title {
        font-size: 2rem;
      }
    }
  </style>

  <div class="wifi-section-wrapper">
    <!-- LEFT: Image -->
    <div class="wifi-image-left">
      <div class="wifi-image-container">
        <img src="https://images.unsplash.com/photo-1606904825846-647eb07f5be2?auto=format&fit=crop&w=800&q=90" alt="Wi-Fi Network Installation">
      </div>
    </div>

    <!-- RIGHT: Content -->
    <div class="wifi-content-right">
      <div class="wifi-badge">
        <i class="fas fa-wifi"></i>
        <span>Wi-Fi Surveys & Install</span>
      </div>

      <h2 class="wifi-title">Why Professional Wi-Fi?</h2>

      <p class="wifi-description">
        Reliable wireless connectivity isn't a luxury—it's a necessity. Professional Wi-Fi installations ensure maximum coverage, 
        optimal performance, and enterprise-grade security for seamless connectivity across your entire organization.
      </p>

      <div class="wifi-points">
        <div class="wifi-point">
          <div class="wifi-icon"><i class="fas fa-map-marked-alt"></i></div>
          <span>Professional Site Survey & Heat Mapping</span>
        </div>

        <div class="wifi-point">
          <div class="wifi-icon"><i class="fas fa-signal"></i></div>
          <span>Zero Dead Zones & Complete Coverage</span>
        </div>

        <div class="wifi-point">
          <div class="wifi-icon"><i class="fas fa-shield-alt"></i></div>
          <span>WPA3 Security & Guest Network Isolation</span>
        </div>

        <div class="wifi-point">
          <div class="wifi-icon"><i class="fas fa-tachometer-alt"></i></div>
          <span>High-Speed Performance (2.4GHz & 5GHz)</span>
        </div>

        <div class="wifi-point">
          <div class="wifi-icon"><i class="fas fa-chart-line"></i></div>
          <span>Centralized Management & Monitoring</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Services Section -->
<section class="content-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">⚙️ Our Wi-Fi Services</h2>
      <p class="section-subtitle">Comprehensive wireless network design, installation, and management</p>
    </div>

    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-search-location"></i>
        </div>
        <h3 class="feature-title">Comprehensive Site Survey</h3>
        <p class="feature-description">
          Professional site inspection using Ekahau, NetSpot tools. Coverage analysis, heat mapping, bandwidth assessment, and identification of dead zones for optimized planning.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-broadcast-tower"></i>
        </div>
        <h3 class="feature-title">Access Point Planning & Placement</h3>
        <p class="feature-description">
          Strategic indoor/outdoor AP placement. Enterprise-grade equipment (Ubiquiti UniFi, Cisco, TP-Link Omada, Aruba). 2.4GHz & 5GHz configuration with PoE setup.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-network-wired"></i>
        </div>
        <h3 class="feature-title">Wi-Fi Controller & Network Setup</h3>
        <p class="feature-description">
          Centralized management dashboards. SSID creation, VLAN integration, channel optimization, load balancing, and seamless roaming for uninterrupted connectivity.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-users"></i>
        </div>
        <h3 class="feature-title">Captive Portal & Guest Wi-Fi</h3>
        <p class="feature-description">
          Custom login pages with OTP/voucher authentication. Bandwidth control, session limits, CRM integration, and legal compliance with data logging.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-lock"></i>
        </div>
        <h3 class="feature-title">Wi-Fi Security & Encryption</h3>
        <p class="feature-description">
          WPA3 encryption, RADIUS authentication, MAC filtering. Network isolation, rogue AP detection, intrusion prevention, and regular security audits.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-wrench"></i>
        </div>
        <h3 class="feature-title">Testing, Optimization & Maintenance</h3>
        <p class="feature-description">
          Post-installation testing for signal strength and speed. Channel optimization, troubleshooting, AMC services, firmware updates, and 24/7 monitoring.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us Section -->
<section class="content-section" style="background: #0f0f0f;">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">🚀 Why Choose Hackers Haven?</h2>
    </div>

    <div class="benefits-grid">
      <div class="benefit-item">
        <i class="benefit-icon fas fa-certificate"></i>
        <span class="benefit-text">Certified experts in enterprise wireless networking</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-tools"></i>
        <span class="benefit-text">Advanced survey tools (Ekahau, NetSpot) for precision</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-building"></i>
        <span class="benefit-text">Customized design for offices, schools, hotels, warehouses</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-headset"></i>
        <span class="benefit-text">24/7 remote monitoring and onsite support</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-file-contract"></i>
        <span class="benefit-text">AMC packages for complete Wi-Fi management</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-rocket"></i>
        <span class="benefit-text">Fast deployment with minimal disruption</span>
      </div>
    </div>
  </div>
</section>

<!-- Ideal For Section with Infinite Scroll -->
<section class="content-section" style="background: linear-gradient(180deg, #0a0a0a 0%, #0f0f0f 100%); padding: 6rem 0; overflow: hidden;">
  <style>
    .idealfor-marquee-container {
      overflow: hidden;
      position: relative;
      width: 100%;
      margin: 3rem 0;
    }

    .idealfor-marquee-content {
      display: flex;
      gap: 2.5rem;
      animation: scrollIdealFor 30s linear infinite;
      width: max-content;
    }

    .idealfor-marquee-container:hover .idealfor-marquee-content {
      animation-play-state: paused;
    }

    @keyframes scrollIdealFor {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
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
      flex-shrink: 0;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .idealfor-card::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: radial-gradient(circle, rgba(19, 242, 157, 0.25), transparent);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .idealfor-card:hover::before {
      width: 400px;
      height: 400px;
    }

    .idealfor-card:hover {
      background: linear-gradient(135deg, rgba(19, 242, 157, 0.15), rgba(19, 242, 157, 0.05));
      border-color: #13f29d;
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 12px 35px rgba(19, 242, 157, 0.3);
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
      transition: all 0.4s ease;
      box-shadow: 0 4px 15px rgba(19, 242, 157, 0.2);
    }

    .idealfor-card:hover .idealfor-icon-wrapper {
      background: linear-gradient(135deg, #13f29d, #0ec47d);
      transform: scale(1.15) rotate(10deg);
      box-shadow: 0 8px 25px rgba(19, 242, 157, 0.4);
    }

    .idealfor-icon {
      font-size: 1.8rem;
      color: #13f29d;
      transition: all 0.3s ease;
    }

    .idealfor-card:hover .idealfor-icon {
      color: #0a0a0a;
      transform: scale(1.1);
    }

    .idealfor-text {
      color: #e8e8e8;
      font-size: 1.15rem;
      font-weight: 600;
      position: relative;
      z-index: 2;
      transition: color 0.3s ease;
    }

    .idealfor-card:hover .idealfor-text {
      color: #fff;
    }
  </style>

  <div class="container">
    <div class="section-header">
      <h2 class="section-title">💼 Ideal For</h2>
      <p class="section-subtitle">Our Wi-Fi solutions serve diverse industries and environments</p>
    </div>

    <div class="idealfor-marquee-container">
      <div class="idealfor-marquee-content">
        <!-- First Set -->
        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-building"></i>
          </div>
          <span class="idealfor-text">Corporate Offices & Co-Working Spaces</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-school"></i>
          </div>
          <span class="idealfor-text">Educational Institutions & Campuses</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-hotel"></i>
          </div>
          <span class="idealfor-text">Hotels, Cafes & Restaurants</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-warehouse"></i>
          </div>
          <span class="idealfor-text">Warehouses & Manufacturing Units</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-hospital"></i>
          </div>
          <span class="idealfor-text">Hospitals, Clinics & Retail Outlets</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-store"></i>
          </div>
          <span class="idealfor-text">Shopping Malls & Commercial Complexes</span>
        </div>

        <!-- Duplicate Set for Seamless Loop -->
        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-building"></i>
          </div>
          <span class="idealfor-text">Corporate Offices & Co-Working Spaces</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-school"></i>
          </div>
          <span class="idealfor-text">Educational Institutions & Campuses</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-hotel"></i>
          </div>
          <span class="idealfor-text">Hotels, Cafes & Restaurants</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-warehouse"></i>
          </div>
          <span class="idealfor-text">Warehouses & Manufacturing Units</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-hospital"></i>
          </div>
          <span class="idealfor-text">Hospitals, Clinics & Retail Outlets</span>
        </div>

        <div class="idealfor-card">
          <div class="idealfor-icon-wrapper">
            <i class="idealfor-icon fas fa-store"></i>
          </div>
          <span class="idealfor-text">Shopping Malls & Commercial Complexes</span>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  // Scroll Progress Bar
  window.addEventListener('scroll', () => {
    const scrollProgress = document.getElementById('scrollProgress');
    const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrolled = (window.scrollY / scrollHeight) * 100;
    scrollProgress.style.width = scrolled + '%';
  });

  // Counter Animation
  const animateCounter = (element) => {
    const target = parseInt(element.getAttribute('data-target'));
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    
    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        element.textContent = target;
        clearInterval(timer);
      } else {
        element.textContent = Math.floor(current);
      }
    }, 16);
  };

  // Intersection Observer
  const observerOptions = {
    threshold: 0.2,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0) translateX(0) scale(1)';
        
        if (entry.target.hasAttribute('data-target')) {
          animateCounter(entry.target);
        }
      }
    });
  }, observerOptions);

  document.querySelectorAll('.feature-card, .benefit-item, .stat-number[data-target]').forEach(el => {
    observer.observe(el);
  });
</script>

<?php include 'includes/footer.php'; ?>
