<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  /* ========================================
     ADVANCED KEYFRAME ANIMATIONS
     ======================================== */
  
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

  @keyframes waveMotion {
    0%, 100% { transform: translateY(0) translateX(0); }
    25% { transform: translateY(-8px) translateX(8px); }
    50% { transform: translateY(0) translateX(16px); }
    75% { transform: translateY(8px) translateX(8px); }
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

  /* ========================================
     PARTICLE SYSTEM
     ======================================== */
  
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

  /* ========================================
     HERO SECTION WITH PARTICLES
     ======================================== */
  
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
    max-width: 750px;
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

  /* ========================================
     CCTV GALLERY WITH ADVANCED ANIMATIONS
     ======================================== */

  .gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2.5rem;
    margin-top: 3rem;
  }

  .gallery-item {
    background: linear-gradient(135deg, #1a1a1d, #18181b);
    border-radius: 20px;
    overflow: hidden;
    border: 2px solid rgba(19, 242, 157, 0.15);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    animation: scaleUpBounce 0.8s ease-out;
    position: relative;
    cursor: pointer;
  }

  .gallery-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(19, 242, 157, 0.1), transparent);
    opacity: 0;
    transition: opacity 0.5s;
    z-index: 1;
  }

  .gallery-item:hover::before {
    opacity: 1;
  }

  .gallery-item:hover {
    transform: translateY(-15px) scale(1.03) rotate(-1deg);
    box-shadow: 0 20px 50px rgba(19, 242, 157, 0.25);
    border-color: #13f29d;
  }

  .gallery-item img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    display: block;
    transition: all 0.5s ease;
  }

  .gallery-item:hover img {
    transform: scale(1.1);
    filter: brightness(1.15) contrast(1.1) saturate(1.3);
  }

  /* ========================================
     ANIMATED SECTIONS
     ======================================== */
  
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

  /* ========================================
     FEATURE CARDS WITH ADVANCED ANIMATIONS
     ======================================== */
  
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

  /* ========================================
     BRANDS SECTION WITH PULSE ANIMATION
     ======================================== */
  
  .brands-section {
    background: linear-gradient(180deg, #0a0a0a 0%, #0f0f0f 100%);
    padding: 4rem 0;
    border-top: 2px solid rgba(19, 242, 157, 0.15);
    border-bottom: 2px solid rgba(19, 242, 157, 0.15);
  }

  .brands-grid {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 3rem;
    flex-wrap: wrap;
    padding: 3rem 0;
  }

  .brand-item {
    padding: 1.2rem 2.5rem;
    background: linear-gradient(135deg, rgba(19, 242, 157, 0.05), rgba(19, 242, 157, 0.02));
    border-radius: 16px;
    border: 2px solid rgba(19, 242, 157, 0.15);
    font-weight: 700;
    font-size: 1.1rem;
    color: #b8b8b8;
    transition: all 0.4s ease;
    animation: scaleUpBounce 0.8s ease-out;
    position: relative;
    overflow: hidden;
  }

  .brand-item::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: radial-gradient(circle, rgba(19, 242, 157, 0.2), transparent);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .brand-item:hover::before {
    width: 300px;
    height: 300px;
  }

  .brand-item:hover {
    background: linear-gradient(135deg, #13f29d, #0ec47d);
    color: #0a0a0a;
    border-color: #13f29d;
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 10px 30px rgba(19, 242, 157, 0.4);
  }

  /* ========================================
     PROCESS STEPS WITH NUMBER ROTATION
     ======================================== */
  
  .process-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2.5rem;
    margin-top: 4rem;
  }

  .step-card {
    text-align: center;
    padding: 3rem 2rem;
    background: linear-gradient(135deg, #1a1a1d 0%, #18181b 100%);
    border-radius: 20px;
    border: 2px solid rgba(19, 242, 157, 0.15);
    transition: all 0.5s ease;
    animation: slideInRight 0.8s ease-out;
    position: relative;
    overflow: hidden;
  }

  .step-card::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(19, 242, 157, 0.05), transparent);
    opacity: 0;
    transition: opacity 0.5s;
  }

  .step-card:hover::after {
    opacity: 1;
    animation: spinGlow 4s linear infinite;
  }

  .step-card:nth-child(1) { animation-delay: 0.1s; }
  .step-card:nth-child(2) { animation-delay: 0.2s; }
  .step-card:nth-child(3) { animation-delay: 0.3s; }
  .step-card:nth-child(4) { animation-delay: 0.4s; }
  .step-card:nth-child(5) { animation-delay: 0.5s; }

  .step-card:hover {
    border-color: #13f29d;
    transform: translateY(-12px) scale(1.03);
    box-shadow: 0 15px 40px rgba(19, 242, 157, 0.3);
  }

  .step-number {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, rgba(19, 242, 157, 0.2), rgba(19, 242, 157, 0.05));
    border: 3px solid #13f29d;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    font-size: 2rem;
    font-weight: 900;
    color: #13f29d;
    transition: all 0.5s ease;
    position: relative;
    z-index: 2;
  }

  .step-card:hover .step-number {
    background: linear-gradient(135deg, #13f29d, #0ec47d);
    color: #0a0a0a;
    transform: scale(1.3) rotate(720deg);
    box-shadow: 0 0 30px rgba(19, 242, 157, 0.6);
  }

  .step-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 1rem;
    position: relative;
    z-index: 2;
  }

  .step-description {
    color: #b8b8b8;
    line-height: 1.7;
    position: relative;
    z-index: 2;
  }

  /* ========================================
     BENEFITS WITH ICON WAVE ANIMATION
     ======================================== */
  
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
    animation: waveMotion 3s ease-in-out infinite;
  }

  .benefit-item:hover .benefit-icon {
    animation: heartbeat 1s ease-in-out infinite;
    color: #0ec47d;
  }

  .benefit-text {
    color: #d8d8d8;
    font-size: 1.05rem;
  }

  /* ========================================
     FAQ WITH SMOOTH EXPAND ANIMATION
     ======================================== */
  
  .faq-container {
    max-width: 900px;
    margin: 4rem auto 0;
  }

  .faq-item {
    background: linear-gradient(135deg, #1a1a1d, #18181b);
    margin-bottom: 1.5rem;
    border-radius: 16px;
    border: 2px solid rgba(19, 242, 157, 0.1);
    overflow: hidden;
    animation: fadeInUp 0.6s ease-out;
    transition: all 0.4s ease;
  }

  .faq-item:hover {
    border-color: rgba(19, 242, 157, 0.3);
  }

  .faq-question {
    padding: 2rem;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
    font-size: 1.1rem;
    color: #fff;
    transition: all 0.3s ease;
  }

  .faq-question:hover {
    background: rgba(19, 242, 157, 0.08);
    color: #13f29d;
  }

  .faq-icon {
    transition: transform 0.4s ease;
    color: #13f29d;
    font-size: 1.2rem;
  }

  .faq-item.active .faq-icon {
    transform: rotate(180deg);
  }

  .faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.5s ease, padding 0.5s ease;
    color: #b8b8b8;
    line-height: 1.8;
    font-size: 1.05rem;
  }

  .faq-item.active .faq-answer {
    max-height: 500px;
    padding: 0 2rem 2rem 2rem;
  }

  /* ========================================
     CTA SECTION WITH GRADIENT ANIMATION
     ======================================== */
  
  .cta-section {
    background: linear-gradient(135deg, #0a1520 0%, #0d1f2d 50%, #18181b 100%);
    padding: 6rem 2rem;
    text-align: center;
    margin-top: 6rem;
    border-top: 2px solid rgba(19, 242, 157, 0.2);
    position: relative;
    overflow: hidden;
  }

  .cta-section::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: conic-gradient(
      from 0deg,
      transparent,
      rgba(19, 242, 157, 0.08),
      transparent 30%
    );
    animation: spinGlow 20s linear infinite;
  }

  .cta-section h2 {
    font-size: 3rem;
    font-weight: 900;
    color: #fff;
    margin-bottom: 1.5rem;
    animation: glowPulse 3s infinite;
    position: relative;
    z-index: 2;
  }

  .cta-section p {
    font-size: 1.3rem;
    color: #c8c8c8;
    margin-bottom: 3rem;
    position: relative;
    z-index: 2;
  }

  .cta-buttons {
    display: flex;
    gap: 2rem;
    justify-content: center;
    flex-wrap: wrap;
    position: relative;
    z-index: 2;
  }

  .btn-cta {
    padding: 1.2rem 3rem;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.4s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.8rem;
    position: relative;
    overflow: hidden;
  }

  .btn-cta::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .btn-cta:hover::before {
    width: 400px;
    height: 400px;
  }

  .btn-primary-cta {
    background: linear-gradient(135deg, #13f29d 0%, #0ec47d 100%);
    color: #0a0a0a;
    border: 2px solid transparent;
  }

  .btn-primary-cta:hover {
    background: linear-gradient(135deg, #0ec47d 0%, #13f29d 100%);
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 40px rgba(19, 242, 157, 0.4);
  }

  .btn-secondary-cta {
    background: transparent;
    color: #13f29d;
    border: 2px solid #13f29d;
  }

  .btn-secondary-cta:hover {
    background: linear-gradient(135deg, #13f29d 0%, #0ec47d 100%);
    color: #0a0a0a;
    border-color: transparent;
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 40px rgba(19, 242, 157, 0.4);
  }

  /* ========================================
     RESPONSIVE DESIGN
     ======================================== */
  
  @media (max-width: 768px) {
    .hero h1 { font-size: 2.2rem; }
    .section-title { font-size: 2rem; }
    .hero-stats { gap: 2rem; }
    .stat-number { font-size: 2.2rem; }
    .cta-section h2 { font-size: 2rem; }
  }

  /* ========================================
     SCROLL PROGRESS BAR
     ======================================== */
  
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
</style>

<!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- Hero Section with Particles -->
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
    <h1>📹 CCTV & <span>Surveillance Solutions</span></h1>
    <p class="hero-subtitle">
      Complete security visibility with 24/7 smart monitoring using latest technologies and reliable hardware
    </p>
    
    <div class="hero-stats">
      <div class="stat-item">
        <span class="stat-number" data-target="500">0</span>
        <span class="stat-label">+ Installations</span>
      </div>
      <div class="stat-item">
        <span class="stat-number">24/7</span>
        <span class="stat-label">Remote Monitoring</span>
      </div>
      <div class="stat-item">
        <span class="stat-number" data-target="100">0</span>
        <span class="stat-label">% Satisfaction</span>
      </div>
    </div>
  </div>
</section>

<section class="content-section" style="background:#0a0a0a;padding:4rem 2rem;border-radius:0;">
  <style>
    .cctv-section-wrapper {
      display: flex;
      align-items: stretch;
      gap: 3rem;
      max-width: 1400px;
      margin: 0 auto;
    }
    .cctv-image-left {
      flex: 1;
      min-width: 340px;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: slideInLeft 1s cubic-bezier(.23,1.26,.62,1) backwards;
    }
    @keyframes slideInLeft {
      from { opacity:0; transform:translateX(-90px);}
      to { opacity:1; transform:translateX(0);}
    }
    .cctv-image-container {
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
    @keyframes floatSoft {
      0%,100% { transform:translateY(0);}
      50% { transform:translateY(-15px);}
    }
    .cctv-image-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(1.08) contrast(1.05) saturate(1.12);
      mix-blend-mode: screen;
    }
    .cctv-content-right {
      flex: 1;
      min-width: 340px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      animation: slideInRight 1s cubic-bezier(.23,1.26,.62,1) backwards;
    }
    @keyframes slideInRight {
      from { opacity:0; transform:translateX(90px);}
      to { opacity:1; transform:translateX(0);}
    }
    .cctv-badge {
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
    .cctv-title {
      font-size: 2.8rem;
      font-weight: 900;
      color: #fff;
      margin-bottom: 1.5rem;
      line-height: 1.2;
      text-shadow: 0 2px 20px rgba(19,242,157,0.2);
    }
    .cctv-description {
      color: #d0d0d0;
      font-size: 1.1rem;
      line-height: 1.75;
      margin-bottom: 2rem;
    }
    .cctv-points {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .cctv-point {
      display: flex;
      align-items: center;
      gap: 1rem;
      color: #fff;
      font-size: 1.1rem;
      font-weight: 500;
      animation: fadeInUp 0.8s both;
    }
    .cctv-point:nth-child(1) { animation-delay: 0.2s; }
    .cctv-point:nth-child(2) { animation-delay: 0.3s; }
    .cctv-point:nth-child(3) { animation-delay: 0.4s; }
    .cctv-point:nth-child(4) { animation-delay: 0.5s; }
    .cctv-point:nth-child(5) { animation-delay: 0.6s; }
    @keyframes fadeInUp {
      from { opacity:0; transform:translateY(20px);}
      to { opacity:1; transform:translateY(0);}
    }
    .cctv-icon {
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
      .cctv-section-wrapper {
        flex-direction: column;
      }
      .cctv-title {
        font-size: 2rem;
      }
    }
  </style>

  <div class="cctv-section-wrapper">
    <!-- LEFT: Image -->
    <div class="cctv-image-left">
      <div class="cctv-image-container">
        <img src="https://cdn.pixabay.com/photo/2022/06/17/09/43/cctv-7267534_1280.jpg" alt="CCTV Security Camera">
      </div>
    </div>

    <!-- RIGHT: Content -->
    <div class="cctv-content-right">
      <div class="cctv-badge">
        <i class="fas fa-video"></i>
        <span>CCTV & Surveillance</span>
      </div>

      <h2 class="cctv-title">Why CCTV & Surveillance?</h2>

      <p class="cctv-description">
        CCTV and surveillance systems protect your property, offer real-time monitoring, and deter theft and vandalism. 
        They provide crucial evidence, improve safety for people and premises, and enable secure remote monitoring from anywhere.
      </p>

      <div class="cctv-points">
        <div class="cctv-point">
          <div class="cctv-icon"><i class="fas fa-shield-alt"></i></div>
          <span>24/7 Monitoring and Security Coverage</span>
        </div>

        <div class="cctv-point">
          <div class="cctv-icon"><i class="fas fa-cloud-upload-alt"></i></div>
          <span>Remote Access Via Mobile & PC</span>
        </div>

        <div class="cctv-point">
          <div class="cctv-icon"><i class="fas fa-eye"></i></div>
          <span>Prevent, Detect, and Record All Activities</span>
        </div>

        <div class="cctv-point">
          <div class="cctv-icon"><i class="fas fa-database"></i></div>
          <span>Secure Evidence Storage</span>
        </div>

        <div class="cctv-point">
          <div class="cctv-icon"><i class="fas fa-bell"></i></div>
          <span>Smarter Alerts With AI/Analytics</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- What We Offer Section -->
<section class="content-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">🧰 What We Offer</h2>
      <p class="section-subtitle">Comprehensive CCTV solutions from planning to maintenance</p>
    </div>

    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-map-marked-alt"></i>
        </div>
        <h3 class="feature-title">Site Survey & Planning</h3>
        <p class="feature-description">
          We analyze your premises, lighting, and coverage blind spots to design a layout ensuring no area goes unmonitored.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-video"></i>
        </div>
        <h3 class="feature-title">Camera Selection</h3>
        <p class="feature-description">
          Choose from HD, IP, PTZ, and night-vision cameras based on range and quality requirements.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-tools"></i>
        </div>
        <h3 class="feature-title">Professional Installation</h3>
        <p class="feature-description">
          Proper PoE/fiber wiring, junction box fitting, and NVR/DVR rack mounting done neatly and securely.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-mobile-alt"></i>
        </div>
        <h3 class="feature-title">Remote Viewing Setup</h3>
        <p class="feature-description">
          Access live footage anytime on your mobile, tablet, or PC through secure cloud configuration.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-wrench"></i>
        </div>
        <h3 class="feature-title">Maintenance & AMC</h3>
        <p class="feature-description">
          Regular health checks, cleaning, firmware updates, and performance optimization under annual contracts.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-link"></i>
        </div>
        <h3 class="feature-title">Integration Services</h3>
        <p class="feature-description">
          Connect your CCTV with alarm systems, biometric access, or motion detection for smarter alerts.
        </p>
      </div>

      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-database"></i>
        </div>
        <h3 class="feature-title">Data Storage & Backup</h3>
        <p class="feature-description">
          Reliable HDD/NAS configuration for long-term video archiving with automatic backup policies.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Brands Section with Infinite Scroll -->
<section class="brands-section">
  <style>
    .brands-section {
      background: linear-gradient(180deg, #0a0a0a 0%, #0f0f0f 100%);
      padding: 4rem 0;
      border-top: 2px solid rgba(19, 242, 157, 0.15);
      border-bottom: 2px solid rgba(19, 242, 157, 0.15);
      overflow: hidden;
    }

    .marquee-container {
      overflow: hidden;
      position: relative;
      width: 100%;
      margin: 3rem 0;
    }

    .marquee-content {
      display: flex;
      gap: 3rem;
      animation: scrollRightToLeft 25s linear infinite;
      width: max-content;
    }

    /* Pause animation on hover */
    .marquee-container:hover .marquee-content {
      animation-play-state: paused;
    }

    @keyframes scrollRightToLeft {
      0% {
        transform: translateX(0);
      }
      100% {
        transform: translateX(-50%);
      }
    }

    .brand-item {
      padding: 1.2rem 2.5rem;
      background: linear-gradient(135deg, rgba(19, 242, 157, 0.05), rgba(19, 242, 157, 0.02));
      border-radius: 16px;
      border: 2px solid rgba(19, 242, 157, 0.15);
      font-weight: 700;
      font-size: 1.1rem;
      color: #b8b8b8;
      white-space: nowrap;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      flex-shrink: 0;
    }

    .brand-item::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: radial-gradient(circle, rgba(19, 242, 157, 0.2), transparent);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .brand-item:hover::before {
      width: 300px;
      height: 300px;
    }

    .brand-item:hover {
      background: linear-gradient(135deg, #13f29d, #0ec47d);
      color: #0a0a0a;
      border-color: #13f29d;
      transform: translateY(-8px) scale(1.05);
      box-shadow: 0 10px 30px rgba(19, 242, 157, 0.4);
    }

    .tech-info {
      text-align: center;
      margin-top: 3rem;
      color: #a8a8a8;
    }

    .tech-info p {
      margin-bottom: 1rem;
      font-size: 1.05rem;
      line-height: 1.8;
    }

    .tech-info strong {
      color: #13f29d;
      font-weight: 600;
    }
  </style>

  <div class="container">
    <div class="section-header">
      <h2 class="section-title">⚙️ Technology & Brands We Use</h2>
    </div>

    <!-- Infinite Scrolling Marquee -->
    <div class="marquee-container">
      <div class="marquee-content">
        <!-- First Set of Brands -->
        <div class="brand-item">Hikvision</div>
        <div class="brand-item">CP Plus</div>
        <div class="brand-item">Dahua</div>
        <div class="brand-item">Reolink</div>
        <div class="brand-item">TP-Link</div>
        <div class="brand-item">ZKTeco</div>
        
        <!-- Duplicate Set for Seamless Loop -->
        <div class="brand-item">Hikvision</div>
        <div class="brand-item">CP Plus</div>
        <div class="brand-item">Dahua</div>
        <div class="brand-item">Reolink</div>
        <div class="brand-item">TP-Link</div>
        <div class="brand-item">ZKTeco</div>
      </div>
    </div>

    <!-- Technical Information -->
    <div class="tech-info">
      <p><strong>Network Equipment:</strong> PoE switches, managed routers, structured cabling</p>
      <p><strong>Software:</strong> iVMS, EZView, Hik-Connect, NVR cloud solutions</p>
      <p><strong>Hardware Standards:</strong> Cat6 cabling, high-resolution IP cameras, UPS-backed power setups</p>
    </div>
  </div>
</section>

<!-- Our Process Section -->
<section class="content-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">🛠️ Our Process</h2>
      <p class="section-subtitle">5-step systematic approach to perfect CCTV installation</p>
    </div>

    <div class="process-steps">
      <div class="step-card">
        <div class="step-number">1</div>
        <h3 class="step-title">Requirement Analysis</h3>
        <p class="step-description">
          We understand your security goals and location layout.
        </p>
      </div>

      <div class="step-card">
        <div class="step-number">2</div>
        <h3 class="step-title">Design & Proposal</h3>
        <p class="step-description">
          A customized plan with camera positions, storage size, and estimated cost.
        </p>
      </div>

      <div class="step-card">
        <div class="step-number">3</div>
        <h3 class="step-title">Installation & Testing</h3>
        <p class="step-description">
          Cabling, mounting, configuration, and live testing.
        </p>
      </div>

      <div class="step-card">
        <div class="step-number">4</div>
        <h3 class="step-title">Training & Handover</h3>
        <p class="step-description">
          We guide you on system usage and remote access.
        </p>
      </div>

      <div class="step-card">
        <div class="step-number">5</div>
        <h3 class="step-title">AMC Support</h3>
        <p class="step-description">
          Regular visits, system health monitoring, and instant replacements.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Benefits Section -->
<section class="content-section" style="background: #0f0f0f;">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">📈 Benefits of Our CCTV Solutions</h2>
    </div>

    <div class="benefits-grid">
      <div class="benefit-item">
        <i class="benefit-icon fas fa-eye"></i>
        <span class="benefit-text">Real-time monitoring and deterrence of theft or vandalism</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-video"></i>
        <span class="benefit-text">Evidence collection in case of incidents</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-shield-alt"></i>
        <span class="benefit-text">Employee and visitor safety</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-chart-line"></i>
        <span class="benefit-text">Operational transparency for businesses</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-globe"></i>
        <span class="benefit-text">Remote access to monitor multiple sites</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-lock"></i>
        <span class="benefit-text">Industry-standard encryption for privacy</span>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us Section -->
<section class="content-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">💡 Why Choose Hackers Haven</h2>
    </div>

    <div class="benefits-grid">
      <div class="benefit-item">
        <i class="benefit-icon fas fa-certificate"></i>
        <span class="benefit-text">Certified CCTV engineers & networking specialists</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-tags"></i>
        <span class="benefit-text">Transparent pricing — no hidden charges</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-bolt"></i>
        <span class="benefit-text">Fast installation and after-sales support</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-headset"></i>
        <span class="benefit-text">Remote monitoring & 24/7 assistance</span>
      </div>

      <div class="benefit-item">
        <i class="benefit-icon fas fa-box"></i>
        <span class="benefit-text">Custom packages for homes, offices & industries</span>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="content-section" style="background: #0f0f0f;">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">💬 Frequently Asked Questions</h2>
    </div>

    <div class="faq-container">
      <div class="faq-item">
        <div class="faq-question">
          <span>Do you provide both wired and wireless CCTV solutions?</span>
          <i class="faq-icon fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Yes, we install both depending on site size and connectivity requirements.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>Can I view my cameras remotely?</span>
          <i class="faq-icon fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Absolutely! We configure secure mobile & PC access for real-time viewing from anywhere.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>Do you offer maintenance contracts?</span>
          <i class="faq-icon fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          Yes, through our AMC (Annual Maintenance Contract) plans including regular inspection, firmware updates, and emergency support.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>Which cities do you currently serve?</span>
          <i class="faq-icon fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
          We operate across Hyderabad and PAN India projects on request.
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
  <div class="container">
    <h2>Ready to Secure Your Property?</h2>
    <p>Get a free site survey and customized quotation today!</p>
    <div class="cta-buttons">
      <a href="book-site-survey.php" class="btn-cta btn-primary-cta">
        <i class="fas fa-calendar-check"></i> Book Site Survey
      </a>
      <a href="get-quote.php" class="btn-cta btn-secondary-cta">
        <i class="fas fa-file-invoice-dollar"></i> Get Quote
      </a>
    </div>
  </div>
</section>

<script>
  // ========== SCROLL PROGRESS BAR ==========
  window.addEventListener('scroll', () => {
    const scrollProgress = document.getElementById('scrollProgress');
    const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrolled = (window.scrollY / scrollHeight) * 100;
    scrollProgress.style.width = scrolled + '%';
  });

  // ========== COUNTER ANIMATION ==========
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

  // ========== INTERSECTION OBSERVER ==========
  const observerOptions = {
    threshold: 0.2,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0) translateX(0) scale(1)';
        
        // Trigger counter animation
        if (entry.target.hasAttribute('data-target')) {
          animateCounter(entry.target);
        }
      }
    });
  }, observerOptions);

  // Observe all animated elements
  document.querySelectorAll('.feature-card, .step-card, .benefit-item, .stat-number[data-target], .gallery-item').forEach(el => {
    observer.observe(el);
  });

  // ========== FAQ ACCORDION ==========
  document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
      const faqItem = question.parentElement;
      const isActive = faqItem.classList.contains('active');
      
      document.querySelectorAll('.faq-item').forEach(item => {
        item.classList.remove('active');
      });
      
      if (!isActive) {
        faqItem.classList.add('active');
      }
    });
  });

  // ========== PARALLAX EFFECT ==========
  window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const parallaxElements = document.querySelectorAll('.hero::before, .hero::after');
    
    parallaxElements.forEach(el => {
      el.style.transform = `translateY(${scrolled * 0.5}px)`;
    });
  });

  // ========== SMOOTH SCROLL ==========
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
</script>

<?php include 'includes/footer.php'; ?>
