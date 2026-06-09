<?php include '../includes/header.php'; ?>

<style>
  /* ---------- ANIMATIONS ---------- */
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes glowPulseHameed {
    0%,100% { box-shadow: 0 0 10px rgba(74,163,214,0.18); }
    50%     { box-shadow: 0 0 18px rgba(74,163,214,0.32); }
  }

  @keyframes floatHameed {
    0%,100% { transform: translateY(0); }
    50%     { transform: translateY(-10px); }
  }

  @keyframes shimmerHameed {
    0%   { background-position: -200% center; }
    100% { background-position:  200% center; }
  }

  @keyframes rotateGlowHameed {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
  }

  @keyframes borderPulseHameed {
    0%,100% { border-color: rgba(74,163,214,0.20); }
    50%     { border-color: rgba(74,163,214,0.32); }
  }

  :root {
    --hameed-main: #4aa3d6;
    --hameed-main-soft: #3a88b5;
  }

  /* ---------- MODAL WRAPPER ---------- */
  [data-modal-hameed] {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.85);
    z-index: 1050;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(8px);
  }

  [data-modal-hameed][aria-hidden="false"] {
    display: flex;
    animation: fadeInUp 0.4s ease-out;
  }

  /* ---------- MODAL CONTENT ---------- */
  .modal-content-hameed {
    background: radial-gradient(circle at top left,#0b1018 0%,#111822 45%,#0b1018 100%);
    padding: 2.3rem;
    border-radius: 20px;
    max-width: 680px;
    width: 90%;
    color: #cbd9ea;
    border: 1.5px solid rgba(74,163,214,0.30);
    box-shadow: 0 0 22px rgba(0,0,0,0.8);
    overflow-y: auto;
    max-height: 90vh;
    position: relative;
    animation: fadeInUp 0.5s ease-out;
  }

  .modal-content-hameed::before {
    content: '';
    position: absolute;
    inset: -60%;
    background: radial-gradient(circle, rgba(74,163,214,0.06) 0%, transparent 70%);
    animation: rotateGlowHameed 14s linear infinite;
    pointer-events: none;
  }

  .modal-content-hameed::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(45deg, transparent 30%, rgba(74,163,214,0.04) 50%, transparent 70%);
    background-size: 200% 200%;
    animation: shimmerHameed 4s linear infinite;
    pointer-events: none;
  }

  [data-modal-hameed] button[data-modal-close-hameed] {
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid rgba(74,163,214,0.45);
    background: rgba(10,16,26,0.95);
    color: var(--hameed-main-soft);
    font-size: 1.7rem;
    cursor: pointer;
    z-index: 10;
    transition: all 0.35s ease;
  }

  [data-modal-hameed] button[data-modal-close-hameed]:hover {
    background: rgba(74,163,214,0.16);
    transform: rotate(180deg) scale(1.06);
    box-shadow: 0 0 16px rgba(74,163,214,0.45);
  }

  #modal-hameed img {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 10px auto 18px auto;
    border: 3px solid var(--hameed-main-soft);
    background: #0b1018;
    animation: glowPulseHameed 3s infinite;
    position: relative;
    z-index: 1;
    transition: transform 0.4s ease;
  }

  #modal-hameed img:hover {
    transform: scale(1.10) rotate(-4deg);
  }

  .modal-content-hameed h2 {
    color: #d7e6f3;
    margin-top: 0;
    text-align: center;
    font-size: 2.05rem;
    text-shadow: 0 0 12px rgba(74,163,214,0.45);
    position: relative;
    z-index: 1;
  }

  .modal-content-hameed h4 {
    color: #9cc3df;
    margin-top: 1.4rem;
    border-left: 4px solid var(--hameed-main-soft);
    padding-left: 1rem;
    position: relative;
    z-index: 1;
    transition: all 0.3s ease;
  }

  .modal-content-hameed h4:hover {
    padding-left: 1.4rem;
    text-shadow: 0 0 10px rgba(74,163,214,0.35);
  }

  .modal-content-hameed a {
    color: #8ac4f0;
    position: relative;
    z-index: 1;
    transition: all 0.3s ease;
  }

  .modal-content-hameed a:hover {
    color: #e5f5ff;
    text-decoration: underline;
    text-shadow: 0 0 7px rgba(74,163,214,0.4);
  }

  .modal-content-hameed section {
    position: relative;
    z-index: 1;
    padding: 1.05rem 1.2rem;
    margin: 1rem 0;
    background: rgba(8,14,24,0.96);
    border-radius: 12px;
    border-left: 3px solid rgba(74,163,214,0.30);
    animation: borderPulseHameed 3.4s infinite;
    transition: all 0.4s ease;
  }

  .modal-content-hameed section:hover {
    background: rgba(13,22,36,0.97);
    border-left-color: var(--hameed-main-soft);
    border-left-width: 5px;
    transform: translateX(8px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.65);
  }

  .modal-content-hameed ul {
    list-style: none;
    padding-left: 0;
  }

  .modal-content-hameed ul li {
    padding: 0.55rem 0 0.55rem 1.8rem;
    position: relative;
    border-left: 2px solid transparent;
    transition: all 0.3s ease;
    color: #c0d2e6;
  }

  .modal-content-hameed ul li::before {
    content: '▸';
    position: absolute;
    left: 0;
    color: #8ac4f0;
    font-size: 1.1rem;
    transition: transform 0.3s ease;
  }

  .modal-content-hameed ul li:hover {
    padding-left: 2.4rem;
    border-left-color: var(--hameed-main-soft);
    background: rgba(74,163,214,0.07);
    color: #dbe9f8;
  }

  .modal-content-hameed ul li:hover::before {
    transform: translateX(5px);
  }

  .section-divider-hameed {
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(74,163,214,0.45), transparent);
    margin: 1.4rem 0;
    background-size: 200% 100%;
    animation: shimmerHameed 3s linear infinite;
    position: relative;
    z-index: 1;
  }

  .pronoun-badge-hameed {
    display: inline-block;
    background: rgba(74,163,214,0.10);
    color: #d7e6f3;
    padding: 4px 13px;
    border-radius: 14px;
    font-size: 0.9rem;
    margin-top: 0.4rem;
    border: 1px solid rgba(74,163,214,0.35);
    position: relative;
    z-index: 1;
  }

  /* ---------- PROFILE CARD ---------- */
  .hameed-profile-card {
    width: 220px;
    margin: 2rem auto;
    cursor: pointer;
    text-align: center;
    padding: 1.5rem;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(74,163,214,0.10) 0%, #0b141f 100%);
    border: 1.5px solid rgba(74,163,214,0.35);
    position: relative;
    overflow: hidden;
    transition: all 0.5s cubic-bezier(0.175,0.885,0.32,1.275);
    animation: floatHameed 7s ease-in-out infinite;
    box-shadow: 0 18px 32px rgba(0,0,0,0.7);
  }

  .hameed-profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -120%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(74,163,214,0.35), transparent);
    transition: left 0.9s;
  }

  .hameed-profile-card:hover::before {
    left: 120%;
  }

  .hameed-profile-card:hover {
    transform: translateY(-16px) scale(1.08);
    border-color: var(--hameed-main-soft);
  }

  .hameed-profile-card img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid var(--hameed-main-soft);
    box-shadow: 0 0 14px rgba(74,163,214,0.28);
    animation: glowPulseHameed 3s infinite;
    transition: all 0.45s ease;
  }

  .hameed-profile-card:hover img {
    transform: scale(1.16) rotate(-6deg);
  }

  .hameed-profile-card h3 {
    color: #d7e6f3;
    margin-top: 1rem;
    font-size: 1.25rem;
    text-shadow: 0 0 10px rgba(74,163,214,0.35);
    transition: transform 0.3s ease;
  }

  .hameed-profile-card:hover h3 {
    transform: scale(1.08);
  }

  .hameed-profile-card p {
    color: #9cb5d8;
    margin-top: 0.4rem;
  }

  @media (max-width: 600px) {
    .modal-content-hameed {
      padding: 1.7rem;
      max-width: 95%;
    }
  }
</style>

<!-- ========== HAMEED PROFILE CARD ========== -->
<div tabindex="0"
     role="button"
     aria-haspopup="dialog"
     aria-controls="modal-hameed"
     data-modal-open-hameed="modal-hameed"
     class="hameed-profile-card">
  <img src="https://ik.imagekit.io/jm2wcecir/hamid%20profile.png"
       alt="Syed Abdul Hameed">
  <h3>Syed Abdul Hameed</h3>
  <span class="pronoun-badge-hameed">He/Him</span>
  <p>Technical Head</p>
</div>

<!-- ========== HAMEED MODAL ========== -->
<div id="modal-hameed"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-hameed-title"
     data-modal-hameed
     aria-hidden="true"
     tabindex="-1"
     style="display:none;">
  <div role="document" class="modal-content-hameed">
    <button aria-label="Close profile" data-modal-close-hameed>&times;</button>

    <img src="https://ik.imagekit.io/jm2wcecir/hamid%20profile.png"
         alt="Syed Abdul Hameed">

    <h2 id="modal-hameed-title">Syed Abdul Hameed</h2>
    <p style="text-align:center; color:#9cb5d8; margin-top:-8px; font-size:1.05rem;">
      IT Support Engineer • Laptop/Desktop Hardware & Networking • HHNA Certified
    </p>

    <div class="section-divider-hameed"></div>

    <div style="text-align:center; margin:1.4rem 0; position:relative; z-index:1;">
      <a href="mailto:itsyed04@gmail.com" style="font-size:1.02rem;">
        <i class="fas fa-envelope"></i> itsyed04@gmail.com
      </a>
    </div>

    <div class="section-divider-hameed"></div>

    <section>
      <h4><i class="fas fa-user-cog"></i> Professional Summary</h4>
      <p style="line-height:1.7; color:#cbd9ea;">
        Experienced IT Support Engineer with around 3 years of hands-on work in
        laptop and desktop servicing, operating system installation and end‑user
        support.[attached_file:33] Skilled in troubleshooting hardware faults, configuring
        networks and keeping systems stable for day‑to‑day operations.[attached_file:33]
      </p>
    </section>

    <section>
      <h4><i class="fas fa-network-wired"></i> Technical Skills</h4>
      <ul>
        <li>Laptop & desktop hardware diagnostics and part replacement.[attached_file:33]</li>
        <li>Windows / Ubuntu installation, driver and software configuration.[attached_file:33]</li>
        <li>Router & switch configuration, LAN/WAN setup and troubleshooting.[attached_file:33]</li>
        <li>IP addressing, DHCP, DNS and basic network monitoring.[attached_file:33]</li>
        <li>System performance optimisation and virus / malware cleanup.[attached_file:33]</li>
      </ul>
    </section>

    <section>
      <h4><i class="fas fa-building"></i> Experience</h4>
      <ul>
        <li>IT Support Engineer – Jaguar Byte Pvt Ltd (3 years) handling hardware service, OS setup and user support.[attached_file:33]</li>
        <li>Managed routers, switches and access points while resolving LAN/WAN issues for users.[attached_file:33]</li>
      </ul>
    </section>

    <section>
      <h4><i class="fas fa-graduation-cap"></i> Education & Certification</h4>
      <ul>
        <li>Intermediate – APOSS (2023).[attached_file:33]</li>
        <li>ITI (COPE) – Govt ITI Rajampet, NCVT (2021).[attached_file:33]</li>
        <li>SSC – ZPHS Chitvel (2020).[attached_file:33]</li>
        <li>HHNA – Hackers Haven Network Associate (network fundamentals & security basics).[attached_file:33]</li>
      </ul>
    </section>

    <div class="section-divider-hameed"></div>

    <div style="margin-top:1.4rem; text-align:center; position:relative; z-index:1;">
      <a href="contact.php" title="Contact page">Contact</a>
    </div>

    <small style="display:block; margin-top:2.2rem; text-align:center; color:#7183a5; position:relative; z-index:1;">
      © 2025 Hackers Haven | TECHNICAL HEAD: SYED ABDUL HAMEED
    </small>
  </div>
</div>

<script>
  // OPEN
  document.querySelectorAll('[data-modal-open-hameed]').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const id = trigger.getAttribute('data-modal-open-hameed');
      const modal = document.getElementById(id);
      if (modal) {
        modal.setAttribute('aria-hidden', 'false');
        modal.style.display = 'flex';
        modal.focus();
      }
    });
  });

  // CLOSE BY BUTTON
  document.querySelectorAll('[data-modal-close-hameed]').forEach(btn => {
    btn.addEventListener('click', () => {
      const modal = btn.closest('[data-modal-hameed]');
      if (modal) {
        modal.setAttribute('aria-hidden', 'true');
        modal.style.display = 'none';
      }
    });
  });

  // ESC KEY
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      document.querySelectorAll('[data-modal-hameed]').forEach(modal => {
        if (modal.getAttribute('aria-hidden') === 'false') {
          modal.setAttribute('aria-hidden', 'true');
          modal.style.display = 'none';
        }
      });
    }
  });

  // CLICK OUTSIDE
  document.querySelectorAll('[data-modal-hameed]').forEach(modal => {
    modal.addEventListener('click', e => {
      if (e.target === modal) {
        modal.setAttribute('aria-hidden', 'true');
        modal.style.display = 'none';
      }
    });
  });
</script>

<?php include '../includes/footer.php'; ?>
