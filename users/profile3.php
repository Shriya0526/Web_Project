<?php include '../includes/header.php'; ?>
<style>
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes glowPulseSlate {
    0%, 100% {
      box-shadow: 0 0 15px rgba(136, 160, 184, 0.2);
    }
    50% {
      box-shadow: 0 0 25px rgba(136, 160, 184, 0.35);
    }
  }

  @keyframes floatNafees {
    0%, 100% {
      transform: translateY(0);
    }
    50% {
      transform: translateY(-12px);
    }
  }

  @keyframes shimmerSlate {
    0% {
      background-position: -200% center;
    }
    100% {
      background-position: 200% center;
    }
  }

  @keyframes rotateGlowSlate {
    from {
      transform: rotate(0deg);
    }
    to {
      transform: rotate(360deg);
    }
  }

  @keyframes borderPulseSlate {
    0%, 100% {
      border-color: rgba(136, 160, 184, 0.2);
    }
    50% {
      border-color: rgba(136, 160, 184, 0.35);
    }
  }

  /* Modal style with soft slate blue theme */
  [data-modal] {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.85);
    z-index: 1050;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(8px);
  }
  
  [data-modal][aria-hidden="false"] {
    display: flex;
    animation: fadeInUp 0.4s ease-out;
  }
  
  .modal-content-nafees {
    background: linear-gradient(135deg, #1a1a1a 0%, #242424 50%, #1a1a1a 100%);
    padding: 2.5rem;
    border-radius: 20px;
    max-width: 680px;
    width: 90%;
    color: #d4d4d4;
    box-shadow: 0 0 30px rgba(136, 160, 184, 0.25);
    border: 2px solid rgba(136, 160, 184, 0.2);
    overflow-y: auto;
    max-height: 90vh;
    position: relative;
    animation: fadeInUp 0.5s ease-out;
  }

  .modal-content-nafees::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(136, 160, 184, 0.06) 0%, transparent 70%);
    animation: rotateGlowSlate 12s linear infinite;
    pointer-events: none;
  }

  .modal-content-nafees::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 30%, rgba(136, 160, 184, 0.04) 50%, transparent 70%);
    background-size: 200% 200%;
    animation: shimmerSlate 4s linear infinite;
    pointer-events: none;
  }
  
  [data-modal] button[data-modal-close] {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(136, 160, 184, 0.1);
    border: 2px solid rgba(136, 160, 184, 0.3);
    border-radius: 50%;
    width: 45px;
    height: 45px;
    font-size: 1.8rem;
    color: #a8bcd0;
    cursor: pointer;
    transition: all 0.4s ease;
    z-index: 10;
  }

  [data-modal] button[data-modal-close]:hover {
    background: rgba(136, 160, 184, 0.2);
    transform: rotate(180deg) scale(1.1);
    box-shadow: 0 0 15px rgba(136, 160, 184, 0.3);
  }
  
  #modal-nafees img {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center center;
    display: block;
    margin: 12px auto 16px auto;
    background: #1a1a1a;
    border: 4px solid #88a0b8;
    box-shadow: 0 0 20px rgba(136, 160, 184, 0.3);
    animation: glowPulseSlate 3s infinite;
    transition: transform 0.4s ease;
    position: relative;
    z-index: 1;
  }

  #modal-nafees img:hover {
    transform: scale(1.15) rotate(-5deg);
  }
  
  .modal-content-nafees h2 {
    color: #a8bcd0;
    margin-top: 0;
    text-align: center;
    font-size: 2.2rem;
    text-shadow: 0 0 15px rgba(136, 160, 184, 0.25);
    position: relative;
    z-index: 1;
  }

  .modal-content-nafees h4 {
    color: #88a0b8;
    margin-top: 1.5rem;
    border-left: 4px solid #88a0b8;
    padding-left: 1rem;
    position: relative;
    z-index: 1;
    transition: all 0.3s ease;
  }

  .modal-content-nafees h4:hover {
    padding-left: 1.5rem;
    text-shadow: 0 0 10px rgba(136, 160, 184, 0.2);
  }
  
  .modal-content-nafees a {
    color: #a8bcd0;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
  }
  
  .modal-content-nafees a:hover {
    color: #c4d4e4;
    text-decoration: underline;
    text-shadow: 0 0 8px rgba(136, 160, 184, 0.25);
  }

  .modal-content-nafees section {
    position: relative;
    z-index: 1;
    padding: 1.2rem;
    margin: 1rem 0;
    background: rgba(136, 160, 184, 0.04);
    border-radius: 12px;
    border-left: 3px solid rgba(136, 160, 184, 0.2);
    transition: all 0.4s ease;
    animation: borderPulseSlate 3s infinite;
  }

  .modal-content-nafees section:hover {
    background: rgba(136, 160, 184, 0.08);
    border-left-color: #88a0b8;
    border-left-width: 5px;
    transform: translateX(8px);
    box-shadow: 0 5px 15px rgba(136, 160, 184, 0.15);
  }

  .modal-content-nafees ul {
    list-style: none;
    padding-left: 0;
  }

  .modal-content-nafees ul li {
    padding: 0.6rem 0 0.6rem 1.8rem;
    position: relative;
    transition: all 0.3s ease;
    border-left: 2px solid transparent;
  }

  .modal-content-nafees ul li:before {
    content: '▸';
    position: absolute;
    left: 0;
    color: #a8bcd0;
    font-size: 1.2rem;
    transition: all 0.3s ease;
  }

  .modal-content-nafees ul li:hover {
    padding-left: 2.5rem;
    color: #a8bcd0;
    border-left-color: #88a0b8;
    background: rgba(136, 160, 184, 0.06);
  }

  .modal-content-nafees ul li:hover:before {
    transform: translateX(5px);
  }

  /* Profile Card with soft slate blue animations */
  .nafees-profile-card {
    width: 220px;
    margin: 2rem auto;
    cursor: pointer;
    text-align: center;
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    padding: 1.5rem;
    background: linear-gradient(135deg, rgba(136, 160, 184, 0.08) 0%, rgba(136, 160, 184, 0.04) 100%);
    border-radius: 20px;
    border: 2px solid rgba(136, 160, 184, 0.2);
    position: relative;
    overflow: hidden;
    animation: floatNafees 7s ease-in-out infinite;
  }

  .nafees-profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(136, 160, 184, 0.2), transparent);
    transition: left 0.9s;
  }

  .nafees-profile-card:hover::before {
    left: 100%;
  }

  .nafees-profile-card:hover {
    transform: translateY(-18px) scale(1.1);
    box-shadow: 0 30px 50px rgba(136, 160, 184, 0.25);
    border-color: #88a0b8;
  }
  
  .nafees-profile-card img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #88a0b8;
    box-shadow: 0 0 20px rgba(136, 160, 184, 0.3);
    transition: all 0.5s ease;
    animation: glowPulseSlate 3s infinite;
  }
  
  .nafees-profile-card:hover img {
    box-shadow: 0 0 35px rgba(136, 160, 184, 0.5);
    transform: scale(1.18) rotate(-8deg);
  }

  .nafees-profile-card h3 {
    color: #a8bcd0;
    margin-top: 1rem;
    font-size: 1.3rem;
    text-shadow: 0 0 12px rgba(136, 160, 184, 0.2);
    transition: all 0.3s ease;
  }

  .nafees-profile-card:hover h3 {
    transform: scale(1.12);
    text-shadow: 0 0 20px rgba(136, 160, 184, 0.35);
  }

  .nafees-profile-card p {
    color: #999;
    margin-top: 0.5rem;
    transition: color 0.3s ease;
  }

  .nafees-profile-card:hover p {
    color: #a8bcd0;
  }

  .section-divider-slate {
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(136, 160, 184, 0.3), transparent);
    margin: 1.5rem 0;
    animation: shimmerSlate 3s linear infinite;
    background-size: 200% 100%;
    position: relative;
    z-index: 1;
  }

  .pronoun-badge-nafees {
    display: inline-block;
    background: rgba(136, 160, 184, 0.1);
    color: #a8bcd0;
    padding: 5px 14px;
    border-radius: 15px;
    font-size: 0.9rem;
    margin-top: 0.5rem;
    border: 1px solid rgba(136, 160, 184, 0.25);
    position: relative;
    z-index: 1;
  }

  .experience-card {
    background: rgba(136, 160, 184, 0.05);
    padding: 1.2rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    border-left: 4px solid rgba(136, 160, 184, 0.3);
    position: relative;
    z-index: 1;
    transition: all 0.3s ease;
  }

  .experience-card:hover {
    background: rgba(136, 160, 184, 0.1);
    transform: translateX(8px);
    box-shadow: 0 5px 15px rgba(136, 160, 184, 0.15);
  }
</style>

<!-- MD Nafees Profile Card -->
<div tabindex="0" role="button" aria-haspopup="dialog" aria-controls="modal-nafees" 
     data-modal-open="modal-nafees" class="nafees-profile-card">
  <img src="https://ik.imagekit.io/jm2wcecir/Gemini_Generated_Image_io2pabio2pabio2p%20(1).png?updatedAt=1761849301504" 
       alt="MD Nafees">
  <h3>MD Nafees</h3>
  <span class="pronoun-badge-nafees">He/Him</span>
  <p>Networking Head</p>
</div>

<!-- MD Nafees Modal -->
<div id="modal-nafees" role="dialog" aria-modal="true" aria-labelledby="modal-nafees-title" 
     data-modal aria-hidden="true" tabindex="-1" style="display:none;">
  <div role="document" class="modal-content-nafees">
    <button aria-label="Close profile" data-modal-close>&times;</button>
    <img src="https://ik.imagekit.io/jm2wcecir/Gemini_Generated_Image_io2pabio2pabio2p%20(1).png?updatedAt=1761849301504"
         alt="MD Nafees" />

    <h2 id="modal-nafees-title">MD Nafees</h2>
    <p style="text-align:center; color:#999; margin-top:-10px; font-size:1.1rem;">
      Networking Engineer | IT Infrastructure & CCTV Specialist | Server & AMC Support | Network Security
    </p>
    
    <div class="section-divider-slate"></div>
    
    <div style="text-align:center; margin:1.5rem 0; position:relative; z-index:1;">
      <a href="mailto:nmdnafees79@gmail.com" style="font-size:1.1rem;">
        <i class="fas fa-envelope"></i> nmdnafees79@gmail.com
      </a>
      <br><br>
      <a href="https://www.linkedin.com/in/md-nafees" target="_blank" rel="noopener" aria-label="LinkedIn">
        <i class="fab fa-linkedin"></i> LinkedIn Profile
      </a>
    </div>
    
    <div class="section-divider-slate"></div>
    
    <section>
      <h4><i class="fas fa-user-circle"></i> About</h4>
      <p style="line-height:1.8; color:#d4d4d4;">I'm an IT and Networking professional specializing in CCTV installation, server maintenance, and network infrastructure management.</p>
      <p style="line-height:1.8; color:#d4d4d4;">With years of field experience in LAN/WAN configuration, router setup, cabling, and system troubleshooting, I ensure smooth, secure, and efficient IT environments for clients.</p>
      <p style="line-height:1.8; color:#d4d4d4;">At Hackers Haven, I lead the <strong style="color:#a8bcd0;">Networking & AMC Division</strong>, managing everything from structured cabling to full system maintenance and IT support.</p>
    </section>
    
    <section>
      <h4><i class="fas fa-eye"></i> Vision</h4>
      <p style="line-height:1.8; color:#d4d4d4;">To build a future where every business and individual can rely on secure, high-performance networks and well-maintained systems.</p>
      <p style="line-height:1.8; color:#d4d4d4;">I aim to make Hackers Haven the go-to platform for complete IT infrastructure — from setup to security to support.</p>
    </section>
    
    <section>
      <h4><i class="fas fa-tools"></i> Skills & Expertise</h4>
      <ul style="color:#d4d4d4;">
        <li><i class="fas fa-network-wired"></i> Networking (LAN/WAN, Router & Switch Configuration)</li>
        <li><i class="fas fa-video"></i> CCTV & Access Control Systems</li>
        <li><i class="fas fa-server"></i> Server Installation & AMC Maintenance</li>
        <li><i class="fas fa-wrench"></i> System Troubleshooting & Software Repair</li>
        <li><i class="fas fa-shield-alt"></i> Firewall (Cisco) & Security Setup</li>
        <li><i class="fas fa-wifi"></i> Wi-Fi & Access Point Configuration</li>
        <li><i class="fas fa-chart-line"></i> IT Infrastructure Optimization</li>
      </ul>
    </section>
    
    <div class="section-divider-slate"></div>
    
    <section>
      <h4><i class="fas fa-briefcase"></i> Experience</h4>
      <div class="experience-card">
        <p style="margin:0;"><strong style="color:#a8bcd0; font-size:1.1rem;">ELV Technician</strong></p>
        <p style="margin:0.5rem 0; color:#999;">Needz Security System Pvt. Ltd.</p>
        <p style="margin:0; color:#888; font-size:0.9rem;"><i class="far fa-calendar-alt"></i> 2021 – 2023</p>
        <p style="margin-top:0.5rem; line-height:1.6; color:#d4d4d4;">Handled CCTV and networking projects including installations, cabling, and troubleshooting.</p>
      </div>
      
      <div class="experience-card">
        <p style="margin:0;"><strong style="color:#a8bcd0; font-size:1.1rem;">Admin Support</strong></p>
        <p style="margin:0.5rem 0; color:#999;">Hyderabad</p>
        <p style="margin:0; color:#888; font-size:0.9rem;"><i class="far fa-calendar-alt"></i> 2024 – Present</p>
        <p style="margin-top:0.5rem; line-height:1.6; color:#d4d4d4;">Providing server AMC service, network maintenance, and security system support.</p>
      </div>
    </section>
    
    <div class="section-divider-slate"></div>
    
    <div style="margin-top:1.5rem; text-align:center; position:relative; z-index:1;">
      <a href="contact.php" title="Contact page">Contact</a> |
      <a href="https://www.linkedin.com/in/md-nafees" target="_blank" rel="noopener">View LinkedIn</a>
    </div>
    
    <small style="display:block; margin-top:2.5rem; text-align:center; color:#666; position:relative; z-index:1;">
      © 2025 Hackers Haven | NETWORKING HEAD: MD Nafees
    </small>
  </div>
</div>

<script>
  // Modal open functionality
  document.querySelectorAll('[data-modal-open]').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const modalId = trigger.getAttribute('data-modal-open');
      const modal = document.getElementById(modalId);
      if (modal) {
        modal.setAttribute('aria-hidden', 'false');
        modal.style.display = 'flex';
        modal.focus();
      }
    });
  });

  // Modal close functionality
  document.querySelectorAll('[data-modal-close]').forEach(button => {
    button.addEventListener('click', () => {
      const modal = button.closest('[role="dialog"]');
      if (modal) {
        modal.setAttribute('aria-hidden', 'true');
        modal.style.display = 'none';
      }
    });
  });

  // Close on Escape key
  document.addEventListener('keydown', e => {
    if (e.key === "Escape") {
      document.querySelectorAll('[role="dialog"]').forEach(modal => {
        if (modal.getAttribute('aria-hidden') === 'false') {
          modal.setAttribute('aria-hidden', 'true');
          modal.style.display = 'none';
        }
      });
    }
  });

  // Close modal when clicking outside
  document.querySelectorAll('[data-modal]').forEach(modal => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.setAttribute('aria-hidden', 'true');
        modal.style.display = 'none';
      }
    });
  });
</script>

<?php include '../includes/footer.php'; ?>
