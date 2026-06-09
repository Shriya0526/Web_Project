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

  @keyframes glowPulseSoft {
    0%, 100% {
      box-shadow: 0 0 15px rgba(180, 140, 120, 0.2);
    }
    50% {
      box-shadow: 0 0 25px rgba(180, 140, 120, 0.35);
    }
  }

  @keyframes floatLilesh {
    0%, 100% {
      transform: translateY(0);
    }
    50% {
      transform: translateY(-12px);
    }
  }

  @keyframes shimmerSoft {
    0% {
      background-position: -200% center;
    }
    100% {
      background-position: 200% center;
    }
  }

  @keyframes rotateGlowSoft {
    from {
      transform: rotate(0deg);
    }
    to {
      transform: rotate(360deg);
    }
  }

  @keyframes borderPulseSoft {
    0%, 100% {
      border-color: rgba(180, 140, 120, 0.2);
    }
    50% {
      border-color: rgba(180, 140, 120, 0.35);
    }
  }

  /* Modal style with soft muted theme */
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
  
  .modal-content-lilesh {
    background: linear-gradient(135deg, #1a1a1a 0%, #242424 50%, #1a1a1a 100%);
    padding: 2.5rem;
    border-radius: 20px;
    max-width: 680px;
    width: 90%;
    color: #d4d4d4;
    box-shadow: 0 0 30px rgba(180, 140, 120, 0.25);
    border: 2px solid rgba(180, 140, 120, 0.2);
    overflow-y: auto;
    max-height: 90vh;
    position: relative;
    animation: fadeInUp 0.5s ease-out;
  }

  .modal-content-lilesh::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(180, 140, 120, 0.06) 0%, transparent 70%);
    animation: rotateGlowSoft 12s linear infinite;
    pointer-events: none;
  }

  .modal-content-lilesh::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 30%, rgba(180, 140, 120, 0.04) 50%, transparent 70%);
    background-size: 200% 200%;
    animation: shimmerSoft 4s linear infinite;
    pointer-events: none;
  }
  
  [data-modal] button[data-modal-close] {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(180, 140, 120, 0.1);
    border: 2px solid rgba(180, 140, 120, 0.3);
    border-radius: 50%;
    width: 45px;
    height: 45px;
    font-size: 1.8rem;
    color: #b48c78;
    cursor: pointer;
    transition: all 0.4s ease;
    z-index: 10;
  }

  [data-modal] button[data-modal-close]:hover {
    background: rgba(180, 140, 120, 0.2);
    transform: rotate(180deg) scale(1.1);
    box-shadow: 0 0 15px rgba(180, 140, 120, 0.3);
  }
  
  #modal-lilesh img {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center center;
    display: block;
    margin: 12px auto 16px auto;
    background: #1a1a1a;
    border: 4px solid #b48c78;
    box-shadow: 0 0 20px rgba(180, 140, 120, 0.3);
    animation: glowPulseSoft 3s infinite;
    transition: transform 0.4s ease;
    position: relative;
    z-index: 1;
  }

  #modal-lilesh img:hover {
    transform: scale(1.15) rotate(-5deg);
  }
  
  .modal-content-lilesh h2 {
    color: #c9a68b;
    margin-top: 0;
    text-align: center;
    font-size: 2.2rem;
    text-shadow: 0 0 15px rgba(180, 140, 120, 0.25);
    position: relative;
    z-index: 1;
  }

  .modal-content-lilesh h4 {
    color: #b48c78;
    margin-top: 1.5rem;
    border-left: 4px solid #b48c78;
    padding-left: 1rem;
    position: relative;
    z-index: 1;
    transition: all 0.3s ease;
  }

  .modal-content-lilesh h4:hover {
    padding-left: 1.5rem;
    text-shadow: 0 0 10px rgba(180, 140, 120, 0.2);
  }
  
  .modal-content-lilesh a {
    color: #c9a68b;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
  }
  
  .modal-content-lilesh a:hover {
    color: #d4b89e;
    text-decoration: underline;
    text-shadow: 0 0 8px rgba(180, 140, 120, 0.25);
  }

  .modal-content-lilesh section {
    position: relative;
    z-index: 1;
    padding: 1.2rem;
    margin: 1rem 0;
    background: rgba(180, 140, 120, 0.04);
    border-radius: 12px;
    border-left: 3px solid rgba(180, 140, 120, 0.2);
    transition: all 0.4s ease;
    animation: borderPulseSoft 3s infinite;
  }

  .modal-content-lilesh section:hover {
    background: rgba(180, 140, 120, 0.08);
    border-left-color: #b48c78;
    border-left-width: 5px;
    transform: translateX(8px);
    box-shadow: 0 5px 15px rgba(180, 140, 120, 0.15);
  }

  .modal-content-lilesh ul {
    list-style: none;
    padding-left: 0;
  }

  .modal-content-lilesh ul li {
    padding: 0.6rem 0 0.6rem 1.8rem;
    position: relative;
    transition: all 0.3s ease;
    border-left: 2px solid transparent;
  }

  .modal-content-lilesh ul li:before {
    content: '▸';
    position: absolute;
    left: 0;
    color: #c9a68b;
    font-size: 1.2rem;
    transition: all 0.3s ease;
  }

  .modal-content-lilesh ul li:hover {
    padding-left: 2.5rem;
    color: #c9a68b;
    border-left-color: #b48c78;
    background: rgba(180, 140, 120, 0.06);
  }

  .modal-content-lilesh ul li:hover:before {
    transform: translateX(5px);
  }

  /* Profile Card with soft muted animations */
  .lilesh-profile-card {
    width: 220px;
    margin: 2rem auto;
    cursor: pointer;
    text-align: center;
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    padding: 1.5rem;
    background: linear-gradient(135deg, rgba(180, 140, 120, 0.08) 0%, rgba(180, 140, 120, 0.04) 100%);
    border-radius: 20px;
    border: 2px solid rgba(180, 140, 120, 0.2);
    position: relative;
    overflow: hidden;
    animation: floatLilesh 7s ease-in-out infinite;
  }

  .lilesh-profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(180, 140, 120, 0.2), transparent);
    transition: left 0.9s;
  }

  .lilesh-profile-card:hover::before {
    left: 100%;
  }

  .lilesh-profile-card:hover {
    transform: translateY(-18px) scale(1.1);
    box-shadow: 0 30px 50px rgba(180, 140, 120, 0.25);
    border-color: #b48c78;
  }
  
  .lilesh-profile-card img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #b48c78;
    box-shadow: 0 0 20px rgba(180, 140, 120, 0.3);
    transition: all 0.5s ease;
    animation: glowPulseSoft 3s infinite;
  }
  
  .lilesh-profile-card:hover img {
    box-shadow: 0 0 35px rgba(180, 140, 120, 0.5);
    transform: scale(1.18) rotate(-8deg);
  }

  .lilesh-profile-card h3 {
    color: #c9a68b;
    margin-top: 1rem;
    font-size: 1.3rem;
    text-shadow: 0 0 12px rgba(180, 140, 120, 0.2);
    transition: all 0.3s ease;
  }

  .lilesh-profile-card:hover h3 {
    transform: scale(1.12);
    text-shadow: 0 0 20px rgba(180, 140, 120, 0.35);
  }

  .lilesh-profile-card p {
    color: #999;
    margin-top: 0.5rem;
    transition: color 0.3s ease;
  }

  .lilesh-profile-card:hover p {
    color: #c9a68b;
  }

  .section-divider-soft {
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(180, 140, 120, 0.3), transparent);
    margin: 1.5rem 0;
    animation: shimmerSoft 3s linear infinite;
    background-size: 200% 100%;
    position: relative;
    z-index: 1;
  }

  .pronoun-badge-lilesh {
    display: inline-block;
    background: rgba(180, 140, 120, 0.1);
    color: #c9a68b;
    padding: 5px 14px;
    border-radius: 15px;
    font-size: 0.9rem;
    margin-top: 0.5rem;
    border: 1px solid rgba(180, 140, 120, 0.25);
    position: relative;
    z-index: 1;
  }
</style>

<!-- Profile Card -->
<div tabindex="0" role="button" aria-haspopup="dialog" aria-controls="modal-lilesh" 
     data-modal-open="modal-lilesh" class="lilesh-profile-card">
  <img src="https://ik.imagekit.io/jm2wcecir/WhatsApp%20Image%202024-11-14%20at%2013.00.45_f17ae3e9.jpg?updatedAt=1750934507595" 
       alt="Lilesh Nimkar">
  <h3>Lilesh Purushottam Nimkar</h3>
  <span class="pronoun-badge-lilesh">He/Him</span>
  <p>Founder • Ethical Hacker</p>
</div>

<!-- Modal -->
<div id="modal-lilesh" role="dialog" aria-modal="true" aria-labelledby="modal-lilesh-title" 
     data-modal aria-hidden="true" tabindex="-1" style="display:none;">
  <div role="document" class="modal-content-lilesh">
    <button aria-label="Close profile" data-modal-close>&times;</button>
    <img src="https://ik.imagekit.io/jm2wcecir/WhatsApp%20Image%202024-11-14%20at%2013.00.45_f17ae3e9.jpg?updatedAt=1750934507595" 
         alt="Lilesh Nimkar" />

    <h2 id="modal-lilesh-title">Lilesh Purushottam Nimkar</h2>
    <p style="text-align:center; color:#999; margin-top:-10px; font-size:1.1rem;">
      Ethical Hacker | CEH Certified | Cybersecurity & Network Security | Bug Bounty Hunter
    </p>
    
    <div class="section-divider-soft"></div>
    
    <div style="text-align:center; margin:1.5rem 0; position:relative; z-index:1;">
      <a href="mailto:lileshnimkar22@gmail.com" style="font-size:1.1rem;">
        <i class="fas fa-envelope"></i> lileshnimkar22@gmail.com
      </a>
      <br><br>
      <a href="https://www.instagram.com/lxr_emperor" target="_blank" rel="noopener" aria-label="Instagram" style="margin-right:1rem;">
        <i class="fab fa-instagram"></i> Instagram
      </a>
      <a href="https://www.linkedin.com/in/lilesh-nimkar-b027b9313" target="_blank" rel="noopener" aria-label="LinkedIn">
        <i class="fab fa-linkedin"></i> LinkedIn
      </a>
    </div>
    
    <div class="section-divider-soft"></div>
    
    <section>
      <h4><i class="fas fa-user-secret"></i> About</h4>
      <p style="line-height:1.8; color:#d4d4d4;">I'm an ethical hacker and bug bounty hunter focused on network & web security. I hold CEH certification and work on vulnerability discovery, penetration testing, and responsible disclosure. I build tutorials and courses to help beginners learn real-world hacking skills the right way.</p>
    </section>
    
    <section>
      <h4><i class="fas fa-bullseye"></i> Vision</h4>
      <p style="line-height:1.8; color:#d4d4d4;">To build a community of ethical hackers who secure critical systems, teach hands-on defensive/offensive techniques, and make cybersecurity accessible for students across India.</p>
    </section>
    
    <section>
      <h4><i class="fas fa-award"></i> Skills & Certifications</h4>
      <ul style="color:#d4d4d4;">
        <li><i class="fas fa-certificate"></i> CEH (Certified Ethical Hacker)</li>
        <li><i class="fas fa-bug"></i> Penetration Testing (Web & Network)</li>
        <li><i class="fas fa-shield-alt"></i> Bug Bounty Hunting</li>
        <li><i class="fab fa-linux"></i> Linux, Networking, Nmap, Metasploit</li>
      </ul>
    </section>
    
    <div class="section-divider-soft"></div>
    
    <div style="margin-top:1.5rem; text-align:center; position:relative; z-index:1;">
      <a href="contact.php" title="Contact page">Contact</a> |
      <a href="https://www.linkedin.com/in/lilesh-nimkar-b027b9313" target="_blank" rel="noopener">View LinkedIn</a>
    </div>
    
    <small style="display:block; margin-top:2.5rem; text-align:center; color:#666; position:relative; z-index:1;">
      © 2025 Hackers Haven | CEO / FOUNDER: LILESH PURUSHOTTAM NIMKAR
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
