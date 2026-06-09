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
  }

  .hero-right {
    flex: 1 1 260px;
    text-align: center;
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
    transition: all .28s cubic-bezier(.38, .8, .58, 1.07);
    text-align: left;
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
    transform: translateY(-6px) scale(1.03);
    box-shadow: 0 22px 48px #00ff99aa;
    border-color: #00ff99;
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
  }

  .step-body p {
    font-size: .93rem;
    color: #d6f7ff;
    margin: 0;
  }

  /* REVIEWS (scrolling) */
  .reviews-section {
    padding: 40px 0 10px 0;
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
    .review-card {
      min-width: 220px;
      max-width: 220px;
    }
  }

  /* SCHEDULE SECTION + CALENDAR (same pattern as IT Support) */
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

  .step-number {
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

  .cta-button {
    background: linear-gradient(135deg, #00ff99, #00bfff);
    color: #0a0a0a;
    padding: 16px 40px;
    border-radius: 50px;
    font-size: 1.02rem;
    font-weight: 700;
    border: none;
    cursor: pointer;
    width: 100%;
    max-width: 320px;
    margin-top: 26px;
    box-shadow: 0 8px 25px rgba(0, 255, 153, .45);
    transition: all .3s cubic-bezier(.68, -.55, .265, 1.55);
    animation: fadeInUp 1s ease-out .5s;
    opacity: 0;
    animation-fill-mode: forwards;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
  }

  .cta-button i {
    margin-right: 8px;
  }

  .cta-button:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 12px 35px rgba(0, 255, 153, .65);
  }

  .cta-button:active {
    transform: scale(.97);
    box-shadow: 0 5px 15px rgba(0, 255, 153, .5);
  }

  @media(max-width:768px) {
    .hero-inner {
      flex-direction: column;
    }

    .hero-title {
      font-size: 2rem;
    }
  }
</style>

<body>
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
            <i class="fas fa-cloud"></i>
            Managed Cloud Services
          </div>
          <h1 class="hero-title">Cloud Built Around Your Business, Not The Other Way Around</h1>
          <p class="hero-subtitle">
            From the first virtual machine to fully hybrid architectures, Haven IT Hub
            designs, deploys and manages cloud platforms that balance performance,
            security and cost.
          </p>
          <ul class="hero-bullets">
            <li><i class="fas fa-check-circle"></i> Start small with a few workloads or move your entire stack.</li>
            <li><i class="fas fa-check-circle"></i> Clear migration plan with rollback and testing at every stage.</li>
            <li><i class="fas fa-check-circle"></i> Ongoing optimisation so bills drop while reliability improves.</li>
          </ul>
          <a href="#schedule" class="btn-main">
            <i class="fas fa-calendar-check"></i> Plan your cloud journey
          </a>
        </div>
        <div class="hero-right">
          <img src="https://media.istockphoto.com/id/1646501089/photo/closeup-group-of-asian-people-software-developers-using-computer-to-write-code-sitting-at.jpg?b=1&s=612x612&w=0&k=20&c=iolUNkXvp4Cxy72kB5mbt_mX0SRtN_JHYVBC_ghBn0k="
            alt="Cloud infrastructure dashboard and servers"
            class="hero-image">
        </div>
      </div>
    </div>
  </section>

  <!-- CLOUD CAPABILITIES -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Cloud Services From First VM To Hybrid</h2>
        <p class="section-sub">
          Cloud shouldn’t be one big leap. Services are packaged so you can adopt at
          your own pace, with the right guardrails from day one. [attached_file:215]
        </p>
      </div>

      <div class="three-col">
        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-route"></i></div>
          <div class="card-title">Cloud Readiness &amp; Roadmap</div>
          <div class="card-text">
            Review current infrastructure, apps and goals, then define which
            workloads belong on‑prem, in IaaS, PaaS or SaaS and in what order. [attached_file:215]
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-server"></i></div>
          <div class="card-title">Infrastructure &amp; VM Hosting</div>
          <div class="card-text">
            Design and build secure virtual networks, compute and storage with
            high availability, backups and monitoring built in.
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-exchange-alt"></i></div>
          <div class="card-title">Migration &amp; Modernisation</div>
          <div class="card-text">
            Move low‑risk workloads first, validate performance, then migrate
            production with rollback plans and minimal downtime. [attached_file:215]
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-lock"></i></div>
          <div class="card-title">Security &amp; Governance</div>
          <div class="card-text">
            Implement identity, access, encryption, policies and guardrails so
            every resource meets your security baseline.
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-chart-line"></i></div>
          <div class="card-title">Monitoring &amp; Reliability</div>
          <div class="card-text">
            End‑to‑end monitoring, alerting and automated healing to keep
            applications stable as usage grows or spikes.
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-wallet"></i></div>
          <div class="card-title">Cost Optimisation</div>
          <div class="card-text">
            Continuous right‑sizing, reserved instances, storage tiering and
            clean‑up of idle resources so you only pay for what you use. [attached_file:215]
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- METRICS -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Cloud Impact In Numbers</h2>
        <p class="section-sub">
          Typical results from clients who migrated to managed cloud with Haven IT Hub.
        </p>
      </div>

      <div class="metrics-grid">
        <div class="metric-card">
          <div class="metric-label">Cloud Cost Reduction</div>
          <div class="metric-value">25–40%</div>
          <div class="metric-note">Average reduction after 3–6 months of tuning.</div>
        </div>
        <div class="metric-card">
          <div class="metric-label">Migration Success</div>
          <div class="metric-value">100%</div>
          <div class="metric-note">Production cut‑overs completed with rollback plans.</div>
        </div>
        <div class="metric-card">
          <div class="metric-label">Recovery Objectives</div>
          <div class="metric-value">&lt; 15m</div>
          <div class="metric-note">Typical RPO/RTO for key cloud workloads.</div>
        </div>
        <div class="metric-card">
          <div class="metric-label">Availability</div>
          <div class="metric-value">99.95%</div>
          <div class="metric-note">Target uptime for critical cloud apps.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- HOW CLOUD PROJECTS RUN -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">How Haven IT Hub Delivers Cloud Projects</h2>
        <p class="section-sub">
          A clear, low‑risk project flow that gives you confidence at every stage of
          your move to the cloud. [attached_file:215]
        </p>
      </div>

      <div class="process-grid">
        <div class="step">
          <div class="step-number">01</div>
          <div class="step-body">
            <h4>Assess &amp; Design</h4>
            <p>Review infrastructure, apps, data and compliance, then design a
              target cloud architecture and cost model.</p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">02</div>
          <div class="step-body">
            <h4>Pilot &amp; Prove</h4>
            <p>Move low‑risk or non‑production workloads first, measure performance
              and refine the approach. [attached_file:215]</p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">03</div>
          <div class="step-body">
            <h4>Migrate Production</h4>
            <p>Execute phased migrations with rehearsed runbooks, rollback
              options and communication plans for your users.</p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">04</div>
          <div class="step-body">
            <h4>Secure &amp; Automate</h4>
            <p>Apply baselines for security, backups, monitoring and automation
              so the environment stays stable. [attached_file:215]</p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">05</div>
          <div class="step-body">
            <h4>Optimise &amp; Evolve</h4>
            <p>Hold regular reviews, cost tuning and roadmap sessions to keep
              cloud aligned with changing business needs. [attached_file:215]</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CUSTOMER REVIEWS -->
  <section class="reviews-section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Cloud Clients On Haven IT Hub</h2>
        <p class="section-sub">
          Teams that moved to the cloud with Haven share how it changed their
          reliability, speed and bills.
        </p>
      </div>

      <div class="reviews-track-wrapper">
        <div class="reviews-track">
          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Our first migration weekend felt risky, but Haven had rehearsed every
              step. Monday morning users logged in like nothing had changed.”
            </p>
            <div class="review-name">IT Manager</div>
            <div class="review-role">Professional Services</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="review-text">
              “We finally understand our monthly cloud bill. Their reports show what
              each department is using and where we can save.”
            </p>
            <div class="review-name">Finance Controller</div>
            <div class="review-role">Manufacturing</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Our remote branches now log into the same apps with consistent speed,
              and DR drills are done in hours instead of days.”
            </p>
            <div class="review-name">Operations Lead</div>
            <div class="review-role">Logistics</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Haven gave us a clear hybrid strategy instead of forcing everything
              into one cloud. It matches how our business actually works.”
            </p>
            <div class="review-name">CTO</div>
            <div class="review-role">SaaS Company</div>
          </div>

          <!-- second set for infinite loop -->
          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Our first migration weekend felt risky, but Haven had rehearsed every
              step. Monday morning users logged in like nothing had changed.”
            </p>
            <div class="review-name">IT Manager</div>
            <div class="review-role">Professional Services</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="review-text">
              “We finally understand our monthly cloud bill. Their reports show what
              each department is using and where we can save.”
            </p>
            <div class="review-name">Finance Controller</div>
            <div class="review-role">Manufacturing</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Our remote branches now log into the same apps with consistent speed,
              and DR drills are done in hours instead of days.”
            </p>
            <div class="review-name">Operations Lead</div>
            <div class="review-role">Logistics</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Haven gave us a clear hybrid strategy instead of forcing everything
              into one cloud. It matches how our business actually works.”
            </p>
            <div class="review-name">CTO</div>
            <div class="review-role">SaaS Company</div>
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
        <div class="col-lg-6 mb-4 mb-lg-0">
          <span class="schedule-badge">
            <i class="fas fa-phone-alt"></i> Schedule a call
          </span>
          <h2 class="schedule-title">Design Your Next Cloud Step.</h2>
          <p class="schedule-subtitle">
            Book a short strategy call to discuss where you are today and the
            safest, most impactful next cloud move.
          </p>

          <div class="step-container">
            <div class="step-box">
              <div class="step-number">1</div>
              <h5 class="step-title">Choose a slot.</h5>
              <p class="step-description">
                Use the calendar to pick a convenient date and time for your team.
              </p>
            </div>

            <div class="step-box">
              <div class="step-number">2</div>
              <h5 class="step-title">Share your landscape.</h5>
              <p class="step-description">
                Walk through current infrastructure, apps, pain points and
                upcoming projects.
              </p>
            </div>

            <div class="step-box">
              <div class="step-number">3</div>
              <h5 class="step-title">Receive a cloud game plan.</h5>
              <p class="step-description">
                Get clear options and a phased roadmap you can execute with or
                without Haven IT Hub.
              </p>
            </div>
          </div>

          <a href="/call-service-schedule.php" class="cta-button">
            <i class="fas fa-calendar-check"></i> Book your schedule
          </a>
        </div>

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

  <script>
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

    document.addEventListener('DOMContentLoaded', () => new Calendar());
  </script>

  <?php include '../includes/footer.php'; ?>
</body>