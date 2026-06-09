<?php
include '../includes/header.php';
$status = $_GET['status'] ?? '';
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

<style>
  body{
    background:linear-gradient(120deg,#181a24 90%,#23273a 120%);
    color:#e9fff2;
    font-family:'Montserrat',Arial,sans-serif;
    min-height:100vh;margin:0;position:relative;overflow-x:hidden;
  }
  body::before{
    content:'';position:fixed;inset:0;z-index:0;
    background-image:
      linear-gradient(rgba(0,255,153,.04)1px,transparent 1px),
      linear-gradient(90deg,rgba(0,255,153,.04)1px,transparent 1px);
    background-size:54px 54px;pointer-events:none;animation:gridMove 22s linear infinite;
  }
  @keyframes gridMove{0%{transform:translate(0,0);}100%{transform:translate(54px,54px);}}

  .particle{position:absolute;border-radius:50%;pointer-events:none;opacity:.35;
    background:#00ff9955;box-shadow:0 0 30px #00ff99aa,0 0 2px #fff;z-index:0;}
  .particle.pulse{animation:pulseGlow 2.7s infinite alternate;}
  @keyframes pulseGlow{0%{opacity:.18;box-shadow:0 0 10px #00ff9977;}
    100%{opacity:.6;box-shadow:0 0 32px #00ff99ee,0 0 3px #fff;}}

  .hero-section{padding:90px 0 35px 0;text-align:center;position:relative;z-index:1;}
  .hero-title{
    font-size:2.5rem;font-weight:900;color:#00ff99;
    text-shadow:0 0 40px #00ff9988,0 0 2px #fff;
    font-family:'Orbitron',sans-serif;margin-bottom:17px;letter-spacing:1px;
  }
  .hero-subtitle{
    color:#d0ffe6;font-size:1.06rem;margin-bottom:24px;text-shadow:0 0 13px #00ff9970;
  }
  .hero-cta{margin-top:10px;}
  .btn-main{
    background:linear-gradient(90deg,#20e878,#00ff99 80%);
    color:#141f1b;font-weight:700;padding:11px 30px;border-radius:28px;
    font-size:1rem;box-shadow:0 0 18px #00ff9940;border:none;cursor:pointer;
    text-transform:uppercase;letter-spacing:1px;transition:all .25s;
    text-decoration:none;display:inline-flex;align-items:center;gap:.5rem;
  }
  .btn-main:hover{
    background:linear-gradient(90deg,#00ff99,#20e878);color:#0a1812;
    box-shadow:0 0 46px #00ff99bb,0 0 18px #fff;transform:translateY(-2px) scale(1.05);
  }
  .comp-pill{
    display:inline-flex;align-items:center;gap:.35rem;padding:6px 14px;
    border-radius:999px;border:1px solid rgba(0,255,153,.6);
    background:rgba(2,10,8,.8);font-size:.9rem;color:#aefee3;margin-top:10px;
  }
  .comp-pill i{color:#00ff99;}

  .section{padding:40px 0 30px 0;position:relative;z-index:1;}
  .section-header{text-align:center;margin-bottom:26px;}
  .section-title{
    font-size:1.9rem;font-weight:700;color:#00ff99;text-shadow:0 0 18px #00ff9966;
  }
  .section-sub{
    color:#bfffe6;font-size:.98rem;max-width:640px;margin:8px auto 0 auto;
  }

  .comp-grid{
    display:flex;flex-wrap:wrap;gap:26px;justify-content:center;
  }
  .comp-card{
    background:linear-gradient(135deg,rgba(15,25,21,.96),rgba(9,15,14,.96));
    border:2px solid rgba(0,255,153,.7);border-radius:18px;
    width:270px;padding:1.1rem 1.1rem 1.3rem;
    box-shadow:0 10px 30px #00ff9933;position:relative;overflow:hidden;
    transition:all .28s cubic-bezier(.38,.8,.58,1.07);
  }
  .comp-card::before{
    content:'';position:absolute;inset:-70px auto auto -70px;width:140px;height:140px;
    border-radius:50%;background:radial-gradient(circle,#00ff99 9%,transparent 80%);
    opacity:.07;
  }
  .comp-card:hover{
    transform:translateY(-8px) scale(1.04);
    box-shadow:0 22px 48px #00ff99aa;border-color:#00ff99;
  }
  .comp-image-wrap{
    border-radius:12px;overflow:hidden;margin-bottom:12px;
    border:1px solid rgba(0,255,153,.35);background:#05080a;
  }
  .comp-image{
    width:100%;height:140px;object-fit:cover;display:block;
    filter:brightness(1.05) contrast(1.05);
    transition:transform .28s ease,filter .28s ease;
  }
  .comp-card:hover .comp-image{transform:scale(1.05);filter:brightness(1.15);}
  .comp-badge{
    font-size:.78rem;text-transform:uppercase;letter-spacing:.16em;
    color:#00ff99;margin-bottom:4px;
  }
  .comp-name{font-weight:700;font-size:1rem;margin-bottom:4px;}
  .comp-spec{font-size:.86rem;color:#c9ffe7;margin-bottom:3px;}
  .comp-price{font-size:.9rem;color:#aefee3;font-weight:600;margin-top:4px;}
  .comp-cta{
    margin-top:8px;font-size:.86rem;color:#00ff99;display:inline-flex;align-items:center;gap:4px;
  }

  .form-section{padding:40px 0 50px 0;}
  .form-wrapper{
    max-width:780px;margin:0 auto;background:rgba(7,12,10,.96);
    border-radius:20px;border:2px solid rgba(0,255,153,.6);
    box-shadow:0 0 34px #00ff9933;padding:24px 18px 26px 18px;
  }
  .form-wrapper h3{font-size:1.4rem;font-weight:800;margin-bottom:10px;color:#00ff99;}
  .form-wrapper p{font-size:.95rem;color:#c9ffe7;margin-bottom:18px;}
  .form-grid{display:flex;flex-wrap:wrap;gap:16px;}
  .form-group{flex:1 1 230px;min-width:210px;}
  label{
    font-size:.85rem;text-transform:uppercase;letter-spacing:.12em;
    color:#9fffd6;margin-bottom:4px;display:block;
  }
  input,select,textarea{
    width:100%;border-radius:10px;border:1px solid rgba(0,255,153,.45);
    background:#05090a;color:#e9fff2;font-size:.95rem;
    padding:8px 10px;outline:none;transition:border-color .2s,box-shadow .2s;
  }
  textarea{min-height:90px;resize:vertical;}
  input:focus,select:focus,textarea:focus{
    border-color:#00ff99;box-shadow:0 0 0 1px rgba(0,255,153,.6);
  }
  .form-submit{margin-top:16px;display:flex;justify-content:flex-end;}
  .btn-submit{
    background:linear-gradient(90deg,#00ff99,#20e878);
    color:#041016;font-weight:700;border:none;border-radius:26px;
    padding:10px 26px;font-size:.96rem;cursor:pointer;
    text-transform:uppercase;letter-spacing:.12em;
    box-shadow:0 0 18px #00ff9940;transition:all .22s;
  }
  .btn-submit:hover{
    background:linear-gradient(90deg,#20e878,#00ff99);
    box-shadow:0 0 32px #00ff99cc;transform:translateY(-1px) scale(1.03);
  }

  /* Status banner */
  .alert-banner{
    max-width:780px;margin:16px auto 0 auto;padding:10px 14px;
    border-radius:10px;font-size:.9rem;display:flex;align-items:center;gap:8px;
    position:relative;z-index:2;
  }
  .alert-success{
    background:rgba(0,255,153,.08);border:1px solid rgba(0,255,153,.7);color:#c9ffe7;
  }
  .alert-error{
    background:rgba(255,80,80,.08);border:1px solid rgba(255,80,80,.7);color:#ffd6d6;
  }
  .alert-banner i{font-size:.95rem;}

  /* Scrolling reviews */
  .review-strip-section{
    padding:32px 0 30px 0;position:relative;z-index:1;overflow:hidden;
  }
  .review-strip-section .section-header{margin-bottom:14px;}
  .review-strip-wrapper{position:relative;overflow:hidden;}
  .review-track{
    display:flex;
    gap:18px;
    animation:reviewScroll 38s linear infinite;
    will-change:transform;
  }
  .review-track:hover{animation-play-state:paused;}
  @keyframes reviewScroll{
    0%{transform:translateX(0);}
    100%{transform:translateX(-50%);}
  }
  .review-pill{
    flex:0 0 320px;
    background:linear-gradient(135deg,rgba(9,15,14,.96),rgba(5,10,9,.96));
    border-radius:18px;
    border:2px solid rgba(0,255,153,.55);
    padding:0.95rem 1rem 1rem 1rem;
    box-shadow:0 10px 26px rgba(0,0,0,.7);
    position:relative;
    overflow:hidden;
  }
  .review-pill::before{
    content:'“';
    position:absolute;
    top:-22px;left:14px;
    font-size:3.6rem;
    color:rgba(0,255,153,.18);
  }
  .review-stars{
    margin-bottom:6px;
    color:#ffc94a;
    font-size:.78rem;
  }
  .review-stars i{margin-right:1px;}
  .review-pill-text{
    font-size:.9rem;
    color:#e9fff7;
    line-height:1.6;
    margin-bottom:8px;
  }
  .review-pill-meta{
    font-size:.82rem;
    color:#9fffd6;
    font-weight:600;
  }
  .review-pill-meta span{
    display:block;
    font-weight:400;
    color:#bfffe6;
    font-size:.78rem;
  }

  /* Schedule / calendar CTA */
  .schedule-section{
    padding:32px 0 44px 0;position:relative;z-index:1;
  }
  .schedule-wrapper{
    max-width:780px;margin:0 auto;
    background:linear-gradient(120deg,#111822,#182433);
    border-radius:24px;border:3px solid #00ff99aa;
    box-shadow:0 0 40px rgba(0,255,153,.45);
    padding:22px 18px 24px 18px;position:relative;overflow:hidden;
  }
  .schedule-wrapper::before{
    content:'';position:absolute;width:210px;height:210px;border-radius:50%;
    border:2px dashed rgba(0,255,153,.4);top:-80px;right:-80px;
    box-shadow:0 0 36px rgba(0,255,153,.35);
    animation:borderRotate 18s linear infinite;
  }
  @keyframes borderRotate{0%{transform:rotate(0deg);}100%{transform:rotate(360deg);}}
  .schedule-inner{
    display:flex;flex-wrap:wrap;gap:20px;align-items:flex-start;position:relative;z-index:1;
  }
  .schedule-copy{flex:1 1 260px;min-width:260px;}
  .schedule-title{
    font-size:1.4rem;font-weight:800;color:#00ff99;margin-bottom:8px;
  }
  .schedule-text{
    font-size:.96rem;color:#c9fdf0;margin-bottom:10px;
  }
  .schedule-points{
    list-style:none;padding:0;margin:0;font-size:.9rem;color:#defef7;
  }
  .schedule-points li{margin-bottom:4px;}
  .schedule-points i{color:#00ff99;margin-right:6px;}

  .schedule-calendar{
    flex:1 1 260px;min-width:260px;
    background:radial-gradient(circle at top,#00ff9925,#050810);
    border-radius:18px;border:1px solid rgba(0,255,153,.6);
    padding:12px 12px 14px 12px;
    box-shadow:0 0 24px rgba(0,0,0,.7);
  }
  .calendar-header{
    display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;
  }
  .calendar-month{font-weight:700;font-size:.96rem;color:#e5feff;}
  .calendar-nav{font-size:.86rem;color:#9fffd6;}
  .calendar-grid{
    display:grid;grid-template-columns:repeat(7,1fr);
    gap:4px;font-size:.76rem;
  }
  .calendar-cell{
    padding:5px 0;border-radius:8px;text-align:center;color:#bfffe6;
    background:rgba(10,18,16,.85);
  }
  .calendar-cell.header{
    font-weight:700;font-size:.72rem;background:transparent;color:#9fffd6;
  }
  .calendar-cell.slot{
    cursor:pointer;border:1px solid transparent;
  }
  .calendar-cell.slot.available{
    border-color:rgba(0,255,153,.55);background:rgba(0,255,153,.06);
  }
  .calendar-cell.slot.selected{
    background:#00ff99;color:#041210;font-weight:700;box-shadow:0 0 18px #00ff99aa;
  }
  .schedule-cta-btn{
    margin-top:10px;display:inline-flex;align-items:center;gap:.5rem;
    padding:9px 20px;border-radius:20px;border:none;
    background:linear-gradient(90deg,#00ff99,#20e878);
    color:#041016;font-size:.9rem;font-weight:700;text-transform:uppercase;
    letter-spacing:.12em;cursor:pointer;box-shadow:0 0 20px #00ff9940;
    text-decoration:none;
  }
  .schedule-cta-btn:hover{
    background:linear-gradient(90deg,#20e878,#00ff99);
    box-shadow:0 0 26px #00ff99bb;transform:translateY(-1px);
  }

  @media(max-width:600px){
    .hero-title{font-size:1.7rem;}
    .review-pill{flex:0 0 260px;}
  }
</style>

<body>
  <?php if ($status === 'sent'): ?>
    <div class="alert-banner alert-success">
      <i class="fas fa-check-circle"></i>
      <span>Your enquiry has been sent successfully. We’ll get back to you shortly.</span>
    </div>
  <?php elseif ($status === 'error'): ?>
    <div class="alert-banner alert-error">
      <i class="fas fa-exclamation-triangle"></i>
      <span>There was a problem sending your enquiry. Please check required fields and try again.</span>
    </div>
  <?php endif; ?>

  <!-- Particles -->
  <div class="particle pulse" style="top:16%;left:14%;width:26px;height:26px;"></div>
  <div class="particle pulse" style="top:44%;left:55%;width:38px;height:38px;"></div>
  <div class="particle pulse" style="bottom:18%;right:18%;width:20px;height:20px;"></div>
  <div class="particle pulse" style="bottom:30%;left:6%;width:32px;height:32px;"></div>

  <!-- HERO -->
  <section class="hero-section">
    <div class="container text-center">
      <h1 class="hero-title">
        <i class="fas fa-desktop me-2"></i> Business Computers
      </h1>
      <div class="hero-subtitle">
        Desktops, laptops and all‑in‑ones tuned for real business workloads – selected,
        supplied and configured by Haven IT Hub. 
      </div>
      <div class="hero-cta">
        <a href="#computers" class="btn-main">
          <i class="fas fa-arrow-down"></i> Browse options
        </a>
      </div>
      <div class="comp-pill">
        <i class="fas fa-laptop"></i>
        Desktops • laptops • all‑in‑one PCs 
      </div>
    </div>
  </section>

  <!-- COMPUTER GRID -->
  <section id="computers" class="section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Popular Business Form Factors</h2>
        <p class="section-sub">
          Mix and match desktops for power, laptops for mobility and sleek AIOs for
          space‑constrained desks. 
        </p>
      </div>

      <div class="comp-grid">
        <!-- Business desktop -->
        <div class="comp-card">
          <div class="comp-image-wrap">
            <img src="https://th.bing.com/th/id/OIP.aP9_SJDpwzdbXr0R6ajvGQHaG0?w=234&h=215&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                 alt="Business Desktop PC" class="comp-image">
          </div>
          <div class="comp-badge">Desktop</div>
          <div class="comp-name">Business Desktop Tower</div>
          <div class="comp-spec">• Intel i5 / Ryzen 5 • 16 GB RAM • 512 GB SSD</div>
          <div class="comp-spec">Best for office apps, CRM and browsers.</div>
          <div class="comp-price">From ₹ — / PC (ask for quote)</div>
          <div class="comp-cta"><i class="fas fa-circle-plus"></i> Add to enquiry</div>
        </div>

        <!-- Business laptop -->
        <div class="comp-card">
          <div class="comp-image-wrap">
            <img src="https://th.bing.com/th/id/OIP.az--tGTLHi6cz0gqcbMXcgHaHa?w=210&h=210&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                 alt="Business Laptop" class="comp-image">
          </div>
          <div class="comp-badge">Laptop</div>
          <div class="comp-name">14&quot; Business Laptop</div>
          <div class="comp-spec">• Long battery • light weight • Wi‑Fi 6 </div>
          <div class="comp-spec">Perfect for managers and remote staff. </div>
          <div class="comp-price">From ₹ — / laptop (ask for quote)</div>
          <div class="comp-cta"><i class="fas fa-circle-plus"></i> Add to enquiry</div>
        </div>

        <!-- All‑in‑one PC -->
        <div class="comp-card">
          <div class="comp-image-wrap">
            <img src="https://th.bing.com/th/id/OIP.X-XDWnCRozaTJNnFW8cNvQHaHa?w=186&h=186&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                 alt="All in One PC" class="comp-image">
          </div>
          <div class="comp-badge">All‑in‑one</div>
          <div class="comp-name">24&quot;/27&quot; All‑in‑One PC</div>
          <div class="comp-spec">• Space‑saving • big display • tidy cables</div>
          <div class="comp-spec">Ideal for reception and front‑office desks.</div>
          <div class="comp-price">From ₹ — / PC (ask for quote)</div>
          <div class="comp-cta"><i class="fas fa-circle-plus"></i> Add to enquiry</div>
        </div>

        <!-- Mobile workstation -->
        <div class="comp-card">
          <div class="comp-image-wrap">
            <img src="https://th.bing.com/th/id/OIP.NplY_aiMZnOJTk-10Qg1_wHaHa?w=218&h=218&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                 alt="Mobile Workstation" class="comp-image">
          </div>
          <div class="comp-badge">Workstation</div>
          <div class="comp-name">Mobile / Desktop Workstation</div>
          <div class="comp-spec">• i7 / Ryzen 7 • 32+ GB RAM • dedicated GPU </div>
          <div class="comp-spec">For creators, engineers and power users.</div>
          <div class="comp-price">From ₹ — / config (ask for quote)</div>
          <div class="comp-cta"><i class="fas fa-circle-plus"></i> Add to enquiry</div>
        </div>
      </div>
    </div>
  </section>

  <!-- SCROLLING REVIEWS -->
  <section class="review-strip-section">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">What Teams Say After Standardising PCs</h2>
        <p class="section-sub">
          Typical feedback once desktops, laptops and AIOs are sized properly for real
          business workloads instead of random specs. 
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
              “Once everyone got 16 GB RAM and SSD desktops, login times dropped and
              people stopped complaining about slow systems.” 
            </div>
            <div class="review-pill-meta">
              Operations Head – 40‑user office
              <span>Standardised office PCs with a clear minimum spec baseline.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <div class="review-pill-text">
              “Managers can move between office, home and client sites without juggling
              multiple machines now that we’re on business laptops.”
            </div>
            <div class="review-pill-meta">
              CEO – consulting firm
              <span>Rollout of a single business‑laptop standard across teams.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="review-pill-text">
              “Designers finally have workstations that render fast instead of tying up
              shared machines for hours.” 
            </div>
            <div class="review-pill-meta">
              Creative Director – agency
              <span>Dedicated GPU workstations for design, 3D and video work.</span>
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
              “Once everyone got 16 GB RAM and SSD desktops, login times dropped and
              people stopped complaining about slow systems.” 
            </div>
            <div class="review-pill-meta">
              Operations Head – 40‑user office
              <span>Standardised office PCs with a clear minimum spec baseline.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <div class="review-pill-text">
              “Managers can move between office, home and client sites without juggling
              multiple machines now that we’re on business laptops.” 
            </div>
            <div class="review-pill-meta">
              CEO – consulting firm
              <span>Rollout of a single business‑laptop standard across teams.</span>
            </div>
          </div>

          <div class="review-pill">
            <div class="review-stars">
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star"></i><i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <div class="review-pill-text">
              “Designers finally have workstations that render fast instead of tying up
              shared machines for hours.” 
            </div>
            <div class="review-pill-meta">
              Creative Director – agency
              <span>Dedicated GPU workstations for design, 3D and video work.</span>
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
        <h3><i class="fas fa-clipboard-list me-2"></i> Computer Sizing & Quote Request</h3>
        <p>
          Share how your team works – in office, hybrid or remote – and the apps they
          rely on. Haven IT Hub will suggest the right desktop / laptop mix. 
        </p>

        <form action="/shop/computer-enquiry-handler.php" method="post">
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
              <label for="formfactor">Preferred type</label>
              <select id="formfactor" name="formfactor">
                <option value="">Select</option>
                <option value="desktop">Desktop PCs</option>
                <option value="laptop">Laptops</option>
                <option value="aio">All‑in‑one PCs</option>
                <option value="mixed">Mixed – recommend for me</option>
              </select>
            </div>

            <div class="form-group">
              <label for="count">Approx. quantity</label>
              <input type="number" id="count" name="count" min="1" placeholder="e.g. 15">
            </div>

            <div class="form-group">
              <label for="usage">Main usage</label>
              <select id="usage" name="usage">
                <option value="">Select</option>
                <option value="office">Office / web / email</option>
                <option value="dev">Development / IT</option>
                <option value="design">Design / video / 3D</option>
                <option value="mixed">Mixed workloads</option>
              </select>
            </div>

            <div class="form-group">
              <label for="budget">Budget per device (approx.)</label>
              <input type="text" id="budget" name="budget" placeholder="e.g. ₹40k–₹60k">
            </div>

            <div class="form-group" style="flex:1 1 100%;">
              <label for="details">Notes / software list</label>
              <textarea id="details" name="details"
                placeholder="Key apps (Office, Adobe, IDEs, CAD), required OS (Windows/macOS), docking/monitor needs, any brand preference (HP, Dell, Lenovo, etc.)."></textarea>
            </div>
          </div>

          <div class="form-submit">
            <button type="submit" class="btn-submit">
              <i class="fas fa-paper-plane me-1"></i> Send computer enquiry
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- SCHEDULE A PLANNING CALL -->
  <section class="schedule-section" id="schedule">
    <div class="container">
      <div class="schedule-wrapper">
        <div class="schedule-inner">
          <div class="schedule-copy">
            <div class="schedule-title">
              Book a Device Planning Call
            </div>
            <div class="schedule-text">
              In 20–30 minutes, Haven IT Hub will review who needs desktops, who needs
              laptops and where workstations make sense, then suggest a clear rollout plan. 
            </div>
            <ul class="schedule-points">
              <li><i class="fas fa-check-circle"></i> Map roles to desktop, laptop or workstation requirements.</li>
              <li><i class="fas fa-check-circle"></i> Agree on minimum specs so machines last 3–5 years.</li>
              <li><i class="fas fa-check-circle"></i> Get a phased replacement plan that fits your cash flow. </li>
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
                Indicative slots – we’ll confirm by email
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

              <div class="calendar-cell slot available">10:30</div>
              <div class="calendar-cell slot available">15:00</div>
              <div class="calendar-cell slot available">16:30</div>
              <div class="calendar-cell slot available">11:30</div>
              <div class="calendar-cell slot available">14:30</div>
              <div class="calendar-cell slot">On request</div>
              <div class="calendar-cell slot">On request</div>
            </div>
            <p style="font-size:.78rem;color:#9fffd6;margin-top:8px;">
              Note a preferred day/time in your enquiry and we’ll confirm from our calendar. 
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php include '../includes/footer.php'; ?>
</body>
