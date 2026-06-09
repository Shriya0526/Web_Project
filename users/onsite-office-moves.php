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

  /* SCHEDULE SECTION + CALENDAR */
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
            <i class="fas fa-truck-loading"></i>
            Onsite Projects &amp; Office Moves
          </div>
          <h1 class="hero-title">Move Offices Without Breaking IT</h1>
          <p class="hero-subtitle">
            Haven IT Hub coordinates with your team, building management and ISPs so
            your relocation is fully planned – not a last‑minute scramble. 
          </p>
          <ul class="hero-bullets">
            <li><i class="fas fa-check-circle"></i> You focus on people and furniture; we handle everything with a cable, IP or login. </li>
            <li><i class="fas fa-check-circle"></i> Detailed cabling, rack and Wi‑Fi designs for the new office. </li>
            <li><i class="fas fa-check-circle"></i> Engineers onsite to shut down, move, rebuild and test before staff arrive.</li>
          </ul>
          <a href="#schedule" class="btn-main">
            <i class="fas fa-calendar-check"></i> Plan my office move
          </a>
        </div>
        <div class="hero-right">
          <img src="https://user-gen-media-assets.s3.amazonaws.com/seedream_images/7762da52-0a5c-4e1b-8352-3304de357efb.png"
            alt="IT equipment being prepared for office relocation"
            class="hero-image">
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES / CAPABILITIES -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Onsite &amp; Relocation Services</h2>
        <p class="section-sub">
          From a single floor reshuffle to a full building move, your IT
          infrastructure is planned like a project – not left to movers on the day. 
        </p>
      </div>

      <div class="three-col">
        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-clipboard-list"></i></div>
          <div class="card-title">Move Discovery &amp; Planning</div>
          <div class="card-text">
            Confirm timelines, locations, business‑critical systems and blackout
            periods with your team and vendors so nothing is missed. 
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-project-diagram"></i></div>
          <div class="card-title">Cabling &amp; Rack Design</div>
          <div class="card-text">
            Build patching, rack layouts, power and Wi‑Fi plans for the new space,
            making sure ISPs and facilities are aligned. 
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-hands-helping"></i></div>
          <div class="card-title">Coordination With Landlords &amp; ISPs</div>
          <div class="card-text">
            Work directly with building management, internet providers and other
            vendors so services are live when you walk in. 
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-dolly"></i></div>
          <div class="card-title">Shutdown, Move &amp; Rebuild</div>
          <div class="card-text">
            Our engineers power down servers, network gear and critical devices,
            transport them safely and rebuild them in the new location. 
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-check-double"></i></div>
          <div class="card-title">Validation &amp; Go‑Live Testing</div>
          <div class="card-text">
            Connectivity, phones, Wi‑Fi, authentication and line‑of‑business apps
            are tested and documented before staff are back. 
          </div>
        </div>

        <div class="card-feature">
          <div class="card-icon"><i class="fas fa-user-shield"></i></div>
          <div class="card-title">Onsite Hyper‑Care &amp; Handover</div>
          <div class="card-text">
            Provide on‑site support during the first days, then hand over updated
            diagrams, passwords and recommendations. 
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- METRICS -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Moves Without Lost Days</h2>
        <p class="section-sub">
          What well‑planned onsite projects and office moves look like in numbers.
        </p>
      </div>

      <div class="metrics-grid">
        <div class="metric-card">
          <div class="metric-label">Office Moves Delivered</div>
          <div class="metric-value">80+</div>
          <div class="metric-note">From small suites to multi‑floor sites.</div>
        </div>
        <div class="metric-card">
          <div class="metric-label">Planned Downtime</div>
          <div class="metric-value">&lt; 1 day</div>
          <div class="metric-note">For core systems in most moves.</div>
        </div>
        <div class="metric-card">
          <div class="metric-label">Go‑Live Success</div>
          <div class="metric-value">99%</div>
          <div class="metric-note">Offices fully operational on day one.</div>
        </div>
        <div class="metric-card">
          <div class="metric-label">User Issues</div>
          <div class="metric-value">&lt; 5%</div>
          <div class="metric-note">Of staff raising tickets in first week.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- HOW PROJECTS RUN -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">How Haven IT Hub Runs Your Move</h2>
        <p class="section-sub">
          A clear, low‑stress project flow from first walkthrough to post‑move
          support. [attached_file:217]
        </p>
      </div>

      <div class="process-grid">
        <div class="step">
          <div class="step-number">01</div>
          <div class="step-body">
            <h4>Assess Sites &amp; Timelines</h4>
            <p>Visit current and new locations, review dates, dependencies,
              business‑critical systems and change‑freeze windows. </p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">02</div>
          <div class="step-body">
            <h4>Design Infrastructure For The New Space</h4>
            <p>Create cabling, rack, Wi‑Fi and ISP change plans, plus a detailed
              move checklist signed off by your team. </p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">03</div>
          <div class="step-body">
            <h4>Prepare &amp; Communicate</h4>
            <p>Label equipment, brief staff and coordinate with movers,
              facilities and vendors so everyone knows the plan.</p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">04</div>
          <div class="step-body">
            <h4>Execute Move &amp; Rebuild</h4>
            <p>Shut down, move and rebuild servers, network and devices, then
              validate everything ahead of go‑live. </p>
          </div>
        </div>

        <div class="step">
          <div class="step-number">05</div>
          <div class="step-body">
            <h4>Hyper‑Care &amp; Handover</h4>
            <p>Provide onsite support in the first days, then hand over updated
              documentation and improvement ideas. </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CUSTOMER REVIEWS -->
  <section class="reviews-section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Moves Our Customers Still Talk About</h2>
        <p class="section-sub">
          Feedback from teams that changed address without losing productivity.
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
              “We moved two floors overnight. Staff came in Monday, plugged in and
              everything just worked – Wi‑Fi, phones, printers, apps.”
            </p>
            <div class="review-name">Office Manager</div>
            <div class="review-role">Legal Firm</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="review-text">
              “They handled ISPs and landlords directly, so our team didn’t spend
              weeks chasing tickets and emails.”
            </p>
            <div class="review-name">Operations Lead</div>
            <div class="review-role">Coworking Space</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Our server room looked like a spaghetti mess before. After the move,
              racks, cabling and labeling finally make sense.”
            </p>
            <div class="review-name">IT Coordinator</div>
            <div class="review-role">Manufacturing</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Having Haven onsite the first week meant issues were fixed in
              minutes, not days of back‑and‑forth emails.”
            </p>
            <div class="review-name">HR Manager</div>
            <div class="review-role">Finance Company</div>
          </div>

          <!-- duplicate set for infinite scroll -->
          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “We moved two floors overnight. Staff came in Monday, plugged in and
              everything just worked – Wi‑Fi, phones, printers, apps.”
            </p>
            <div class="review-name">Office Manager</div>
            <div class="review-role">Legal Firm</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="review-text">
              “They handled ISPs and landlords directly, so our team didn’t spend
              weeks chasing tickets and emails.”
            </p>
            <div class="review-name">Operations Lead</div>
            <div class="review-role">Coworking Space</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Our server room looked like a spaghetti mess before. After the move,
              racks, cabling and labeling finally make sense.”
            </p>
            <div class="review-name">IT Coordinator</div>
            <div class="review-role">Manufacturing</div>
          </div>

          <div class="review-card">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="review-text">
              “Having Haven onsite the first week meant issues were fixed in
              minutes, not days of back‑and‑forth emails.”
            </p>
            <div class="review-name">HR Manager</div>
            <div class="review-role">Finance Company</div>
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
          <h2 class="schedule-title">Turn Your Move Into A Project Plan.</h2>
          <p class="schedule-subtitle">
            Book a planning session to map locations, dates, vendors and risks so
            your move runs on rails instead of panic. 
          </p>

          <div class="step-container">
            <div class="step-box">
              <div class="step-number">1</div>
              <h5 class="step-title">Choose your move window.</h5>
              <p class="step-description">
                Use the calendar to pick dates that align with lease, fit‑out and
                business timelines.
              </p>
            </div>

            <div class="step-box">
              <div class="step-number">2</div>
              <h5 class="step-title">Walk through both sites.</h5>
              <p class="step-description">
                Share floor plans, key systems and dependencies for the current and
                new office.
              </p>
            </div>

            <div class="step-box">
              <div class="step-number">3</div>
              <h5 class="step-title">Get a move playbook.</h5>
              <p class="step-description">
                Receive a detailed checklist, responsibilities and timeline that
                everyone can follow.
              </p>
            </div>
          </div>

          <a href="/office-move.php" class="cta-button">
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