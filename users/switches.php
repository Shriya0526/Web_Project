<?php
include '../includes/header.php';
$status = $_GET['status'] ?? '';
?>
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

  /* Grid BG */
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

  /* Particles */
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

  /* Status banner */
  .alert-banner {
    max-width: 780px;
    margin: 16px auto 0 auto;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: .9rem;
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
    z-index: 2;
  }

  .alert-success {
    background: rgba(0, 255, 153, .08);
    border: 1px solid rgba(0, 255, 153, .7);
    color: #c9ffe7;
  }

  .alert-error {
    background: rgba(255, 80, 80, .08);
    border: 1px solid rgba(255, 80, 80, .7);
    color: #ffd6d6;
  }

  .alert-banner i {
    font-size: .95rem;
  }

  /* Containers */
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
    max-width: 720px;
    margin: 8px auto 0 auto;
  }

  /* HERO */
  .hero-section {
    padding: 90px 0 40px 0;
    position: relative;
    z-index: 1;
    text-align: center;
  }

  .hero-pill {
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

  .hero-pill i {
    color: #00ff99;
  }

  .hero-title {
    font-size: 2.5rem;
    font-weight: 900;
    color: #00ff99;
    text-shadow: 0 0 40px #00ff9988, 0 0 2px #fff;
    font-family: 'Orbitron', sans-serif;
    margin-bottom: 14px;
    letter-spacing: 1px;
  }

  .hero-subtitle {
    color: #d0ffe6;
    font-size: 1.03rem;
    margin-bottom: 18px;
    text-shadow: 0 0 13px #00ff9970;
    max-width: 780px;
    margin-left: auto;
    margin-right: auto;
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

  .hero-cta {
    margin-top: 4px;
  }

  .btn-main {
    background: linear-gradient(90deg, #20e878, #00ff99 80%);
    color: #141f1b;
    font-weight: 700;
    padding: 11px 30px;
    border-radius: 28px;
    font-size: 1rem;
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

  /* 3-COL WHY BLOCK */
  .three-col {
    display: flex;
    flex-wrap: wrap;
    gap: 22px;
    justify-content: center;
  }

  .why-card {
    background: linear-gradient(135deg, rgba(15, 25, 21, .96), rgba(9, 15, 14, .96));
    border-radius: 18px;
    border: 2px solid rgba(0, 255, 153, .7);
    flex: 1 1 240px;
    max-width: 320px;
    padding: 1.2rem 1.1rem 1.25rem 1.1rem;
    box-shadow: 0 10px 30px #00ff9933;
    position: relative;
    overflow: hidden;
    transition: all .28s cubic-bezier(.38, .8, .58, 1.07);
    text-align: left;
  }

  .why-card::before {
    content: '';
    position: absolute;
    inset: -70px auto auto -70px;
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: radial-gradient(circle, #00ff99 9%, transparent 80%);
    opacity: .06;
  }

  .why-card:hover {
    transform: translateY(-6px) scale(1.03);
    box-shadow: 0 22px 48px #00ff99aa;
  }

  .why-icon {
    font-size: 1.7rem;
    color: #00ff99;
    margin-bottom: 8px;
    text-shadow: 0 0 16px #00ff99bb;
  }

  .why-title {
    font-weight: 700;
    font-size: 1.02rem;
    margin-bottom: 6px;
    color: #e5feff;
  }

  .why-text {
    font-size: .93rem;
    color: #e8ffff;
    line-height: 1.6;
  }

  /* METRICS STRIP */
  .metrics-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    justify-content: center;
    margin: 12px auto 30px auto;
    max-width: 820px;
  }

  .metric {
    flex: 1 1 160px;
    min-width: 150px;
    max-width: 210px;
    background: radial-gradient(circle at top, #00ff9920, rgba(5, 10, 10, .98));
    border-radius: 16px;
    border: 1px solid rgba(0, 255, 153, .55);
    padding: 10px 12px 12px 12px;
    text-align: center;
    box-shadow: 0 8px 22px rgba(0, 255, 153, .22);
  }

  .metric-label {
    font-size: .76rem;
    text-transform: uppercase;
    letter-spacing: .15em;
    color: #aefee3;
  }

  .metric-value {
    font-size: 1.3rem;
    font-weight: 800;
    margin-top: 4px;
    color: #ffffff;
  }

  .metric-note {
    font-size: .8rem;
    margin-top: 2px;
    color: #c9ffe7;
  }

  /* SWITCH GRID */
  .switch-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 26px;
    justify-content: center;
  }

  .switch-card {
    background: linear-gradient(135deg, rgba(15, 25, 21, .96), rgba(9, 15, 14, .96));
    border: 2px solid rgba(0, 255, 153, .7);
    border-radius: 18px;
    width: 270px;
    padding: 1.1rem 1.1rem 1.3rem;
    box-shadow: 0 10px 30px #00ff9933;
    position: relative;
    overflow: hidden;
    transition: all .28s cubic-bezier(.38, .8, .58, 1.07);
  }

  .switch-card::before {
    content: '';
    position: absolute;
    inset: -70px auto auto -70px;
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: radial-gradient(circle, #00ff99 9%, transparent 80%);
    opacity: .07;
  }

  .switch-card:hover {
    transform: translateY(-8px) scale(1.04);
    box-shadow: 0 22px 48px #00ff99aa;
    border-color: #00ff99;
  }

  .switch-image-wrap {
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 12px;
    border: 1px solid rgba(0, 255, 153, .35);
    background: #05080a;
  }

  .switch-image {
    width: 100%;
    height: 140px;
    object-fit: cover;
    display: block;
    filter: brightness(1.05) contrast(1.05);
    transition: transform .28s ease, filter .28s ease;
  }

  .switch-card:hover .switch-image {
    transform: scale(1.05);
    filter: brightness(1.15);
  }

  .switch-badge {
    font-size: .78rem;
    text-transform: uppercase;
    letter-spacing: .16em;
    color: #00ff99;
    margin-bottom: 4px;
  }

  .switch-name {
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 4px;
  }

  .switch-spec {
    font-size: .86rem;
    color: #c9ffe7;
    margin-bottom: 3px;
  }

  .switch-price {
    font-size: .9rem;
    color: #aefee3;
    font-weight: 600;
    margin-top: 4px;
  }

  .switch-cta {
    margin-top: 8px;
    font-size: .86rem;
    color: #00ff99;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    cursor: pointer;
  }

  /* PROCESS */
  .process-grid {
    max-width: 780px;
    margin: 0 auto;
  }

  .step {
    display: flex;
    gap: 14px;
    margin-bottom: 18px;
    align-items: flex-start;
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
    color: #e5feff;
  }

  .step-body p {
    font-size: .93rem;
    color: #d6f7ff;
    margin: 0;
  }

  /* FORM */
  .form-section {
    padding: 40px 0 40px 0;
  }

  .form-wrapper {
    max-width: 700px;
    margin: 0 auto;
    background: rgba(7, 12, 10, .96);
    border-radius: 20px;
    border: 2px solid rgba(0, 255, 153, .6);
    box-shadow: 0 0 34px #00ff9933;
    padding: 24px 18px 26px 18px;
  }

  .form-wrapper h3 {
    font-size: 1.4rem;
    font-weight: 800;
    margin-bottom: 10px;
    color: #00ff99;
  }

  .form-wrapper p {
    font-size: .95rem;
    color: #c9ffe7;
    margin-bottom: 18px;
  }

  .form-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
  }

  .form-group {
    flex: 1 1 210px;
    min-width: 210px;
  }

  label {
    font-size: .85rem;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: #9fffd6;
    margin-bottom: 4px;
    display: block;
  }

  input,
  select,
  textarea {
    width: 100%;
    border-radius: 10px;
    border: 1px solid rgba(0, 255, 153, .45);
    background: #05090a;
    color: #e9fff2;
    font-size: .95rem;
    padding: 8px 10px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
  }

  textarea {
    min-height: 90px;
    resize: vertical;
  }

  input:focus,
  select:focus,
  textarea:focus {
    border-color: #00ff99;
    box-shadow: 0 0 0 1px rgba(0, 255, 153, .6);
  }

  .form-submit {
    margin-top: 16px;
    display: flex;
    justify-content: flex-end;
  }

  .btn-submit {
    background: linear-gradient(90deg, #00ff99, #20e878);
    color: #041016;
    font-weight: 700;
    border: none;
    border-radius: 26px;
    padding: 10px 26px;
    font-size: .96rem;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: .12em;
    box-shadow: 0 0 18px #00ff9940;
    transition: all .22s;
  }

  .btn-submit:hover {
    background: linear-gradient(90deg, #20e878, #00ff99);
    box-shadow: 0 0 32px #00ff99cc;
    transform: translateY(-1px) scale(1.03);
  }

  /* SCHEDULE / CALENDAR CTA */
  .schedule-section {
    padding: 32px 0 44px 0;
    position: relative;
    z-index: 1;
  }

  .schedule-wrapper {
    max-width: 780px;
    margin: 0 auto;
    background: linear-gradient(120deg, #111822, #182433);
    border-radius: 24px;
    border: 3px solid #00ff99aa;
    box-shadow: 0 0 40px rgba(0, 255, 153, .45);
    padding: 22px 18px 24px 18px;
    position: relative;
    overflow: hidden;
  }

  .schedule-wrapper::before {
    content: '';
    position: absolute;
    width: 210px;
    height: 210px;
    border-radius: 50%;
    border: 2px dashed rgba(0, 255, 153, .4);
    top: -80px;
    right: -80px;
    box-shadow: 0 0 36px rgba(0, 255, 153, .35);
    animation: borderRotate 18s linear infinite;
  }

  @keyframes borderRotate {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }

  .schedule-inner {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    align-items: flex-start;
    position: relative;
    z-index: 1;
  }

  .schedule-copy {
    flex: 1 1 260px;
    min-width: 260px;
  }

  .schedule-title {
    font-size: 1.4rem;
    font-weight: 800;
    color: #00ff99;
    margin-bottom: 8px;
  }

  .schedule-text {
    font-size: .96rem;
    color: #c9fdf0;
    margin-bottom: 10px;
  }

  .schedule-points {
    list-style: none;
    padding: 0;
    margin: 0;
    font-size: .9rem;
    color: #defef7;
  }

  .schedule-points li {
    margin-bottom: 4px;
  }

  .schedule-points i {
    color: #00ff99;
    margin-right: 6px;
  }

  .schedule-calendar {
    flex: 1 1 260px;
    min-width: 260px;
    background: radial-gradient(circle at top, #00ff9925, #050810);
    border-radius: 18px;
    border: 1px solid rgba(0, 255, 153, .6);
    padding: 12px 12px 14px 12px;
    box-shadow: 0 0 24px rgba(0, 0, 0, .7);
  }

  .calendar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
  }

  .calendar-month {
    font-weight: 700;
    font-size: .96rem;
    color: #e5feff;
  }

  .calendar-nav {
    font-size: .86rem;
    color: #9fffd6;
  }

  .calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
    font-size: .76rem;
  }

  .calendar-cell {
    padding: 5px 0;
    border-radius: 8px;
    text-align: center;
    color: #bfffe6;
    background: rgba(10, 18, 16, .85);
  }

  .calendar-cell.header {
    font-weight: 700;
    font-size: .72rem;
    background: transparent;
    color: #9fffd6;
  }

  .calendar-cell.slot {
    cursor: pointer;
    border: 1px solid transparent;
  }

  .calendar-cell.slot.available {
    border-color: rgba(0, 255, 153, .55);
    background: rgba(0, 255, 153, .06);
  }

  .calendar-cell.slot.selected {
    background: #00ff99;
    color: #041210;
    font-weight: 700;
    box-shadow: 0 0 18px #00ff99aa;
  }

  .schedule-cta-btn {
    margin-top: 10px;
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: 9px 20px;
    border-radius: 20px;
    border: none;
    background: linear-gradient(90deg, #00ff99, #20e878);
    color: #041016;
    font-size: .9rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .12em;
    cursor: pointer;
    box-shadow: 0 0 20px #00ff9940;
    text-decoration: none;
  }

  .schedule-cta-btn:hover {
    background: linear-gradient(90deg, #20e878, #00ff99);
    box-shadow: 0 0 26px #00ff99bb;
    transform: translateY(-1px);
  }

  /* Scrolling reviews strip */
  .review-strip-section {
    padding: 32px 0 30px 0;
    position: relative;
    z-index: 1;
    overflow: hidden;
  }

  .review-strip-section .section-header {
    margin-bottom: 14px;
  }

  .review-strip-wrapper {
    position: relative;
    overflow: hidden;
  }

  .review-track {
    display: flex;
    gap: 18px;
    animation: reviewScroll 38s linear infinite;
    will-change: transform;
  }

  .review-track:hover {
    animation-play-state: paused;
  }

  @keyframes reviewScroll {
    0% {
      transform: translateX(0);
    }

    100% {
      transform: translateX(-50%);
    }
  }

  .review-pill {
    flex: 0 0 320px;
    background: linear-gradient(135deg, rgba(9, 15, 14, .96), rgba(5, 10, 9, .96));
    border-radius: 18px;
    border: 2px solid rgba(0, 255, 153, .55);
    padding: 0.95rem 1rem 1rem 1rem;
    box-shadow: 0 10px 26px rgba(0, 0, 0, .7);
    position: relative;
    overflow: hidden;
  }

  .review-pill::before {
    content: '“';
    position: absolute;
    top: -22px;
    left: 14px;
    font-size: 3.6rem;
    color: rgba(0, 255, 153, .18);
  }

  .review-stars {
    margin-bottom: 6px;
    color: #ffc94a;
    font-size: .78rem;
  }

  .review-stars i {
    margin-right: 1px;
  }

  .review-pill-text {
    font-size: .9rem;
    color: #e9fff7;
    line-height: 1.6;
    margin-bottom: 8px;
  }

  .review-pill-meta {
    font-size: .82rem;
    color: #9fffd6;
    font-weight: 600;
  }

  .review-pill-meta span {
    display: block;
    font-weight: 400;
    color: #bfffe6;
    font-size: .78rem;
  }

  @media(max-width:768px) {
    .hero-title {
      font-size: 1.9rem;
    }

    .review-pill {
      flex: 0 0 260px;
    }
  }
</style>

<body>
  <?php if ($status === 'sent'): ?>
    <div class="alert-banner alert-success">
      <i class="fas fa-check-circle"></i>
      <span>Your switch enquiry has been sent successfully. We’ll get back to you shortly.</span>
    </div>
  <?php elseif ($status === 'error'): ?>
    <div class="alert-banner alert-error">
      <i class="fas fa-exclamation-triangle"></i>
      <span>There was a problem sending your switch enquiry. Please check required fields and try again.</span>
    </div>
  <?php endif; ?>

  <!-- Particles -->
  <div class="particle pulse" style="top:16%;left:14%;width:26px;height:26px;"></div>
  <div class="particle pulse" style="top:44%;left:55%;width:38px;height:38px;"></div>
  <div class="particle pulse" style="bottom:18%;right:18%;width:20px;height:20px;"></div>
  <div class="particle pulse" style="bottom:30%;left:6%;width:32px;height:32px;"></div>

  <!-- HERO -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-pill">
        <i class="fas fa-plug"></i> Core, access & PoE switching designed and managed by Haven IT Hub
      </div>
      <h1 class="hero-title">
        <i class="fas fa-network-wired me-2"></i> Managed Network Switches
      </h1>
      <p class="hero-subtitle">
        Stable switches mean stable business. Haven IT Hub designs, supplies and manages
        enterprise‑grade switches so users, Wi‑Fi, phones and cameras run on a fast,
        segmented and resilient LAN.
      </p>
      <ul class="hero-bullets">
        <li><i class="fas fa-check-circle"></i> Access, aggregation and core switches tuned to your sites and applications.</li>
        <li><i class="fas fa-check-circle"></i> Clean VLAN design for guests, voice, Wi‑Fi, servers and critical systems. </li>
        <li><i class="fas fa-check-circle"></i> PoE sizing and monitoring so APs and cameras stay powered and secure.</li>
      </ul>
      <div class="hero-cta">
        <a href="#models" class="btn-main">
          <i class="fas fa-arrow-down"></i> Browse recommended models
        </a>
      </div>
    </div>
  </section>

  <!-- WHY MANAGED SWITCHING -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Why Your Switches Matter More Than You Think</h2>
        <p class="section-sub">
          A flat, daisy‑chained switch network is a hidden single point of failure.
          Managed switching adds VLANs, QoS, redundancy and monitoring so Wi‑Fi, VoIP and apps stay responsive.
        </p>
      </div>

      <div class="three-col">
        <div class="why-card">
          <div class="why-icon"><i class="fas fa-sitemap"></i></div>
          <div class="why-title">Segmentation & Security</div>
          <div class="why-text">
            Separate guests, staff, voice, IoT and servers into VLANs so one infected device
            cannot take down the entire office or see sensitive traffic.
          </div>
        </div>

        <div class="why-card">
          <div class="why-icon"><i class="fas fa-bolt"></i></div>
          <div class="why-title">Power For Everything</div>
          <div class="why-text">
            Correct PoE budgets keep access points, cameras and phones online without random
            reboots or overloaded low‑end switches.
          </div>
        </div>

        <div class="why-card">
          <div class="why-icon"><i class="fas fa-chart-line"></i></div>
          <div class="why-title">Performance & Visibility</div>
          <div class="why-text">
            Monitor port errors, uplink utilisation and PoE draw so you can fix bottlenecks
            and failing links before users complain.
          </div>
        </div>
      </div>

      <div class="metrics-strip">
        <div class="metric">
          <div class="metric-label">Switch Ports Managed</div>
          <div class="metric-value">3,000+</div>
          <div class="metric-note">Across offices, branches and server rooms.</div>
        </div>
        <div class="metric">
          <div class="metric-label">PoE Devices</div>
          <div class="metric-value">800+</div>
          <div class="metric-note">APs, cameras and phones powered reliably. </div>
        </div>
        <div class="metric">
          <div class="metric-label">LAN Uptime Target</div>
          <div class="metric-value">99.9%</div>
          <div class="metric-note">Designed with redundant links and stacks. </div>
        </div>
        <div class="metric">
          <div class="metric-label">Change Failure Rate</div>
          <div class="metric-value">&lt; 1%</div>
          <div class="metric-note">Standard configs and planned windows. </div>
        </div>
      </div>
    </div>
  </section>

  <!-- POPULAR MODELS -->
  <section id="models" class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Popular Switch Models We Deploy</h2>
        <p class="section-sub">
          These are example builds – when you share your ports, PoE and uplink needs, the exact
          SKUs and quantities are tuned to your environment.
        </p>
      </div>

      <div class="switch-grid">
        <!-- Switch 1 -->
        <div class="switch-card">
          <div class="switch-image-wrap">
            <img src="https://th.bing.com/th/id/OIP.b2tKrAcIO9TQDHJ78OF6UQHaEK?w=319&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="24‑Port Gigabit PoE Switch" class="switch-image">
          </div>
          <div class="switch-badge">Access switch</div>
          <div class="switch-name">24‑Port Gigabit PoE+</div>
          <div class="switch-spec">• 24 x 1G ports • 4 x SFP • 370W PoE budget </div>
          <div class="switch-spec">Ideal for powering APs, cameras and VoIP phones on each floor.</div>
          <div class="switch-price">From ₹ — / unit (ask for quote)</div>
          <a class="switch-cta"
            href="https://wa.me/917666349952?text=Hi%20Haven%20IT%20Hub%2C%20I%27d%20like%20help%20choosing%20the%20right%20network%20hardware%20(routers%2C%20switches%2C%20computers%2C%20servers%20etc.)%20for%20my%20setup.%20Can%20we%20review%20my%20requirements%20and%20next%20steps%3F"
            target="_blank" rel="noopener">
            <i class="fas fa-circle-plus"></i> Add to enquiry
          </a>


          <style>
            .switch-cta {
              display: inline-flex;
              align-items: center;
              gap: 6px;
              padding: 8px 16px;
              border-radius: 999px;
              border: 1px solid rgba(0, 255, 153, .7);
              background: rgba(4, 14, 12, .95);
              color: #e9fff2;
              font-size: .86rem;
              cursor: pointer;
              text-decoration: none;
              transition: all .18s;
            }

            .switch-cta i {
              color: #00ff99;
            }

            .switch-cta:hover {
              background: #00ff9922;
              box-shadow: 0 0 14px rgba(0, 255, 153, .6);
            }
          </style>

        </div>

        <!-- Switch 2 -->
        <div class="switch-card">
          <div class="switch-image-wrap">
            <img src="https://th.bing.com/th/id/OIP.NwsGHM2Pt-j_wdUWLtsYDgHaHa?w=181&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="48‑Port Gigabit Switch" class="switch-image">
          </div>
          <div class="switch-badge">High‑density</div>
          <div class="switch-name">48‑Port Gigabit Layer‑2</div>
          <div class="switch-spec">• 48 x 1G ports • 4 x 10G SFP+ uplinks</div>
          <div class="switch-spec">Great for wiring closets and large open offices. </div>
          <div class="switch-price">From ₹ — / unit (ask for quote)</div>
          <a class="switch-cta"
            href="https://wa.me/917666349952?text=Hi%20Haven%20IT%20Hub%2C%20I%27d%20like%20help%20choosing%20the%20right%20network%20hardware%20(routers%2C%20switches%2C%20computers%2C%20servers%20etc.)%20for%20my%20setup.%20Can%20we%20review%20my%20requirements%20and%20next%20steps%3F"
            target="_blank" rel="noopener">
            <i class="fas fa-circle-plus"></i> Add to enquiry
          </a>


        </div>

        <!-- Switch 3 -->
        <div class="switch-card">
          <div class="switch-image-wrap">
            <img src="https://th.bing.com/th/id/OIP.4d5H-nfHHBYC-yj25FMiOAHaGE?w=220&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="10G Aggregation Switch" class="switch-image">
          </div>
          <div class="switch-badge">Aggregation</div>
          <div class="switch-name">10G Uplink / Aggregation</div>
          <div class="switch-spec">• 24 x 1G • 4 x 10G SFP+</div>
          <div class="switch-spec">Used between access closets and core or server room.</div>
          <div class="switch-price">From ₹ — / unit (ask for quote)</div>
          <a class="switch-cta"
            href="https://wa.me/917666349952?text=Hi%20Haven%20IT%20Hub%2C%20I%27d%20like%20help%20choosing%20the%20right%20network%20hardware%20(routers%2C%20switches%2C%20computers%2C%20servers%20etc.)%20for%20my%20setup.%20Can%20we%20review%20my%20requirements%20and%20next%20steps%3F"
            target="_blank" rel="noopener">
            <i class="fas fa-circle-plus"></i> Add to enquiry
          </a>


        </div>

        <!-- Switch 4 -->
        <div class="switch-card">
          <div class="switch-image-wrap">
            <img src="https://th.bing.com/th/id/OIP.FtxWEfsMqHtNR13tnBc0sQHaHa?w=169&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" alt="8‑Port Compact Switch" class="switch-image">
          </div>
          <div class="switch-badge">Compact</div>
          <div class="switch-name">8‑Port Desktop PoE</div>
          <div class="switch-spec">• Fanless • Silent • For small rooms or edge devices</div>
          <div class="switch-spec">Runs APs or cameras without extra power injectors.</div>
          <div class="switch-price">From ₹ — / unit (ask for quote)</div>
          <a class="switch-cta"
            href="https://wa.me/917666349952?text=Hi%20Haven%20IT%20Hub%2C%20I%27d%20like%20help%20choosing%20the%20right%20network%20hardware%20(routers%2C%20switches%2C%20computers%2C%20servers%20etc.)%20for%20my%20setup.%20Can%20we%20review%20my%20requirements%20and%20next%20steps%3F"
            target="_blank" rel="noopener">
            <i class="fas fa-circle-plus"></i> Add to enquiry
          </a>

        </div>
      </div>
    </div>
  </section>

  <!-- PROCESS: HOW WE BUILD YOUR LAN FABRIC -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">How Haven IT Hub Designs Your Switching Layer</h2>
        <p class="section-sub">
          No more random switches under desks. The LAN is designed with clear core‑access roles,
          VLANs and change control to keep things stable as you grow.
        </p>
      </div>

      <div class="process-grid">
        <div class="step">
          <div class="step-number">01</div>
          <div class="step-body">
            <h4>Assess & Map</h4>
            <p>
              Review current switches, cabling, uplinks, VLANs, PoE devices and closets to
              find bottlenecks, loops and risks.
            </p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">02</div>
          <div class="step-body">
            <h4>Design VLANs & Topology</h4>
            <p>
              Plan core, access and aggregation, plus VLANs, trunks and redundancy that align
              with security, performance and growth.
            </p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">03</div>
          <div class="step-body">
            <h4>Deploy & Migrate Safely</h4>
            <p>
              Stage configs, schedule after‑hours cutovers, move cables in batches and validate
              Wi‑Fi, voice and apps before sign‑off.
            </p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">04</div>
          <div class="step-body">
            <h4>Monitor, Document & Improve</h4>
            <p>
              Monitor ports, PoE and uplinks, keep diagrams and inventories, and periodically
              review capacity as sites grow.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SCROLLING REVIEWS -->
  <section class="review-strip-section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Switching Results Clients Actually Feel</h2>
        <p class="section-sub">
          Typical comments after closets are cleaned up, VLANs redesigned and unmanaged
          switches replaced with monitored ones.
        </p>
      </div>

      <div class="review-strip-wrapper">
        <div class="review-track">
          <!-- Track A -->
          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="review-pill-text">
              “Helpdesk tickets about slow internet dropped once core and access switches
              were upgraded and traffic segmented with VLANs and QoS.”
            </div>
            <div class="review-pill-meta">
              Operations Head – 80‑user office
              <span>Core + access design with prioritised voice and business apps.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <div class="review-pill-text">
              “Unmanaged switches under desks were replaced with labelled, monitored racks,
              so tracing a problem port now takes minutes, not hours.”
            </div>
            <div class="review-pill-meta">
              IT Manager – multi‑site retail
              <span>Closet redesign, PoE consolidation and SNMP monitoring.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="review-pill-text">
              “Phones and cameras stopped randomly rebooting once PoE was sized correctly
              and alerts were set on over‑drawn switches.”
            </div>
            <div class="review-pill-meta">
              Security Lead – logistics company
              <span>Standardised PoE switches with proactive alerting.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <div class="review-pill-text">
              “New floors are simple now – a proven switch template with VLANs and QoS is
              reused, so everything comes up correctly.”
            </div>
            <div class="review-pill-meta">
              Director – growing architecture studio
              <span>Reusable config templates and documented topology.</span>
            </div>
          </div>

          <!-- Track B duplicate -->
          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="review-pill-text">
              “Helpdesk tickets about slow internet dropped once core and access switches
              were upgraded and traffic segmented with VLANs and QoS.”
            </div>
            <div class="review-pill-meta">
              Operations Head – 80‑user office
              <span>Core + access design with prioritised voice and business apps.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <div class="review-pill-text">
              “Unmanaged switches under desks were replaced with labelled, monitored racks,
              so tracing a problem port now takes minutes, not hours.” [web:354][web:368]
            </div>
            <div class="review-pill-meta">
              IT Manager – multi‑site retail
              <span>Closet redesign, PoE consolidation and SNMP monitoring.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="review-pill-text">
              “Phones and cameras stopped randomly rebooting once PoE was sized correctly
              and alerts were set on over‑drawn switches.”
            </div>
            <div class="review-pill-meta">
              Security Lead – logistics company
              <span>Standardised PoE switches with proactive alerting.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <div class="review-pill-text">
              “New floors are simple now – a proven switch template with VLANs and QoS is
              reused, so everything comes up correctly.”
            </div>
            <div class="review-pill-meta">
              Director – growing architecture studio
              <span>Reusable config templates and documented topology.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ENQUIRY FORM -->
  <section class="form-section">
    <div class="container">
      <div class="form-wrapper">
        <h3><i class="fas fa-clipboard-list me-2"></i> Switch Sizing & Quote Request</h3>
        <p>
          Share a few details about your network and which models you like. Haven IT Hub will
          respond with recommended switches, quantities and pricing.
        </p>

        <form action="/includes/switch-enquiry-handler.php" method="post">
          <div class="form-grid">
            <div class="form-group">
              <label for="name">Full name</label>
              <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
              <label for="email">Work email</label>
              <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
              <label for="company">Company</label>
              <input type="text" id="company" name="company">
            </div>

            <div class="form-group">
              <label for="phone">Phone / WhatsApp</label>
              <input type="text" id="phone" name="phone">
            </div>

            <div class="form-group">
              <label for="model">Preferred model</label>
              <select id="model" name="model">
                <option value="">Select a model</option>
                <option value="24-port-poe">24‑Port Gigabit PoE+</option>
                <option value="48-port">48‑Port Gigabit Layer‑2</option>
                <option value="10g-aggregation">10G Aggregation Switch</option>
                <option value="8-port-poe">8‑Port Desktop PoE</option>
                <option value="not-sure">Not sure – recommend for me</option>
              </select>
            </div>

            <div class="form-group">
              <label for="quantity">Approx. quantity</label>
              <input type="number" id="quantity" name="quantity" min="1" placeholder="e.g. 5">
            </div>

            <div class="form-group" style="flex:1 1 100%;">
              <label for="details">Network details / notes</label>
              <textarea id="details" name="details"
                placeholder="Number of users, floors/branches, PoE needs (cameras/APs/phones), existing brand, budget range etc."></textarea>
            </div>
          </div>

          <div class="form-submit">
            <button type="submit" class="btn-submit">
              <i class="fas fa-paper-plane me-1"></i> Send enquiry
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- SCHEDULE A LAN HEALTH CHECK -->
  <section class="schedule-section" id="schedule">
    <div class="container">
      <div class="schedule-wrapper">
        <div class="schedule-inner">
          <div class="schedule-copy">
            <div class="schedule-title">
              Schedule A LAN Health Check
            </div>
            <div class="schedule-text">
              In 30–45 minutes, Haven IT Hub will review your switches, closets and PoE loads and
              suggest a realistic clean‑up or upgrade path.
            </div>
            <ul class="schedule-points">
              <li><i class="fas fa-check-circle"></i> Quick review of switch models, cabling and uplinks. </li>
              <li><i class="fas fa-check-circle"></i> High‑level VLAN, PoE and monitoring recommendations. </li>
              <li><i class="fas fa-check-circle"></i> Next‑step plan: refresh, re‑cable or re‑configure with minimal downtime. </li>
            </ul>
            <a href="/Request-slot.php" class="schedule-cta-btn">
              <i class="fas fa-calendar-check"></i> Request a slot
            </a>
          </div>

          <div class="schedule-calendar">
            <div class="calendar-header">
              <div class="calendar-month">
                <i class="fas fa-calendar-days me-1"></i> Your Next 7 Days
              </div>
              <div class="calendar-nav">
                Indicative slots – final time confirmed over email.
              </div>
            </div>
            <div class="calendar-grid">
              <div class="calendar-cell header">Mon</div>
              <div class="calendar-cell header">Tue</div>
              <div class="calendar-cell header">Wed</div>
              <div class="calendar-cell header">Thu</div>
              <div class="calendar-cell header">Fri</div>
              <div class="calendar-cell header">Sat</div>
              <div class="calendar-cell header">Sun</div>

              <div class="calendar-cell slot available">11:00</div>
              <div class="calendar-cell slot available">15:00</div>
              <div class="calendar-cell slot available">16:30</div>
              <div class="calendar-cell slot available">11:30</div>
              <div class="calendar-cell slot available">14:30</div>
              <div class="calendar-cell slot">On request</div>
              <div class="calendar-cell slot">On request</div>
            </div>
            <p style="font-size:.78rem;color:#9fffd6;margin-top:8px;">
              Note a preferred day/time in your message and the team will confirm from the calendar.
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php include '../includes/footer.php'; ?>
</body>