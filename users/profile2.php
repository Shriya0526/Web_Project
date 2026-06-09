<?php include '../includes/header.php'; ?>
<style>
  /* ============================================
     SAGE GREEN ULTRA-ANIMATED PROFILE STYLES
  ============================================ */

  :root {
    --sage-primary: #8ca896;
    --sage-light: #a0c4ac;
    --sage-lighter: #b4d4be;
    --sage-dark: #7a9684;
    --sage-bg-light: rgba(130, 160, 140, 0.08);
    --sage-bg-dark: rgba(130, 160, 140, 0.04);
    --sage-border: rgba(130, 160, 140, 0.2);
    --sage-border-light: rgba(130, 160, 140, 0.3);
    --sage-glow: rgba(130, 160, 140, 0.25);
  }

  /* ============================================
     KEYFRAME ANIMATIONS
  ============================================ */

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

  @keyframes glowPulseSage {
    0%, 100% {
      box-shadow: 0 0 15px rgba(130, 160, 140, 0.2);
    }
    50% {
      box-shadow: 0 0 25px rgba(130, 160, 140, 0.35);
    }
  }

  @keyframes floatShriya {
    0%, 100% {
      transform: translateY(0);
    }
    50% {
      transform: translateY(-12px);
    }
  }

  @keyframes shimmerSage {
    0% {
      background-position: -200% center;
    }
    100% {
      background-position: 200% center;
    }
  }

  @keyframes rotateGlowSage {
    from {
      transform: rotate(0deg);
    }
    to {
      transform: rotate(360deg);
    }
  }

  @keyframes borderPulseSage {
    0%, 100% {
      border-color: var(--sage-border);
    }
    50% {
      border-color: var(--sage-border-light);
    }
  }

  /* ============================================
     PROFILE CARD STYLING
  ============================================ */

  .profile-card-container {
    width: 260px;
    margin: 3rem auto;
    cursor: pointer;
    text-align: center;
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    padding: 2rem 1.5rem;
    background: linear-gradient(135deg, var(--sage-bg-light) 0%, var(--sage-bg-dark) 100%);
    border-radius: 20px;
    border: 2px solid var(--sage-border);
    position: relative;
    overflow: hidden;
    animation: floatShriya 7s ease-in-out infinite;
  }

  .profile-card-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, var(--sage-border-light), transparent);
    transition: left 0.9s;
  }

  .profile-card-container:hover::before {
    left: 100%;
  }

  .profile-card-container:hover {
    transform: translateY(-18px) scale(1.08);
    box-shadow: 0 30px 50px var(--sage-glow);
    border-color: var(--sage-primary);
  }
  
.profile-card-container img {
  width: 170px;
  height: 170px;
  object-fit: cover;
  object-position: center 10%; /* ← FIXED: Shows more of upper body/face */
  border-radius: 50%;
  border: 4px solid var(--sage-primary);
  box-shadow: 0 0 20px var(--sage-glow);
  transition: all 0.5s ease;
  animation: glowPulseSage 3s infinite;
  display: block;
  margin: 0 auto;
}
  
  .profile-card-container:hover img {
    box-shadow: 0 0 35px rgba(130, 160, 140, 0.5);
    transform: scale(1.15) rotate(5deg);
  }

  .profile-card-container h3 {
    color: var(--sage-light);
    margin-top: 1.2rem;
    font-size: 1.4rem;
    font-weight: 700;
    text-shadow: 0 0 12px rgba(130, 160, 140, 0.2);
    transition: all 0.3s ease;
  }

  .profile-card-container:hover h3 {
    transform: scale(1.1);
    text-shadow: 0 0 20px rgba(130, 160, 140, 0.35);
  }

  .profile-card-container p {
    color: #999;
    margin-top: 0.5rem;
    font-size: 1rem;
    transition: color 0.3s ease;
  }

  .profile-card-container:hover p {
    color: var(--sage-light);
  }

  .pronoun-badge-shriya {
    display: inline-block;
    background: rgba(130, 160, 140, 0.1);
    color: var(--sage-light);
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-top: 0.7rem;
    border: 1px solid var(--sage-border-light);
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  /* ============================================
     MODAL STYLING
  ============================================ */

  [data-modal] {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.85);
    z-index: 1050;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
  }
  
  [data-modal][aria-hidden="false"] {
    display: flex;
    animation: fadeInUp 0.4s ease-out;
  }
  
  .modal-content {
    background: linear-gradient(135deg, #1a1a1a 0%, #242424 50%, #1a1a1a 100%);
    padding: 2.5rem;
    border-radius: 20px;
    max-width: 680px;
    width: 90%;
    color: #d4d4d4;
    box-shadow: 0 0 30px var(--sage-glow);
    border: 2px solid var(--sage-border);
    overflow-y: auto;
    max-height: 90vh;
    position: relative;
    animation: fadeInUp 0.5s ease-out;
  }

  .modal-content::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(130, 160, 140, 0.06) 0%, transparent 70%);
    animation: rotateGlowSage 12s linear infinite;
    pointer-events: none;
  }

  .modal-content::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 30%, rgba(130, 160, 140, 0.04) 50%, transparent 70%);
    background-size: 200% 200%;
    animation: shimmerSage 4s linear infinite;
    pointer-events: none;
  }
  
  [data-modal] button[data-modal-close] {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(130, 160, 140, 0.1);
    border: 2px solid var(--sage-border-light);
    border-radius: 50%;
    width: 45px;
    height: 45px;
    font-size: 1.8rem;
    color: var(--sage-light);
    cursor: pointer;
    transition: all 0.4s ease;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  [data-modal] button[data-modal-close]:hover {
    background: rgba(130, 160, 140, 0.2);
    transform: rotate(180deg) scale(1.1);
    box-shadow: 0 0 15px var(--sage-glow);
  }
  
 .modal-content img {
  width: 160px;
  height: 160px;
  border-radius: 50%;
  object-fit: cover;
  object-position: center 10%; /* ← FIXED: Shows more of upper body/face */
  display: block;
  margin: 0 auto 1.5rem auto;
  border: 4px solid var(--sage-primary);
  box-shadow: 0 0 20px var(--sage-glow);
  animation: glowPulseSage 3s infinite;
  transition: transform 0.4s ease;
  position: relative;
  z-index: 1;
}

  .modal-content img:hover {
    transform: scale(1.12) rotate(-3deg);
  }
  
  .modal-content h2 {
    color: var(--sage-light);
    margin: 0 0 0.5rem;
    text-align: center;
    font-size: 2.2rem;
    font-weight: 700;
    text-shadow: 0 0 15px rgba(130, 160, 140, 0.25);
    position: relative;
    z-index: 1;
  }

  .modal-content h4 {
    color: var(--sage-primary);
    margin-top: 1.5rem;
    font-size: 1.3rem;
    font-weight: 600;
    border-left: 4px solid var(--sage-primary);
    padding-left: 1rem;
    position: relative;
    z-index: 1;
    transition: all 0.3s ease;
  }

  .modal-content h4:hover {
    padding-left: 1.5rem;
    text-shadow: 0 0 10px rgba(130, 160, 140, 0.2);
  }

  .modal-content h4 i {
    margin-right: 0.5rem;
  }
  
  .modal-content a {
    color: var(--sage-light);
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
  }
  
  .modal-content a:hover {
    color: var(--sage-lighter);
    text-decoration: underline;
    text-shadow: 0 0 8px rgba(130, 160, 140, 0.25);
  }

  .modal-content section {
    position: relative;
    z-index: 1;
    padding: 1.2rem;
    margin: 1rem 0;
    background: var(--sage-bg-dark);
    border-radius: 12px;
    border-left: 3px solid var(--sage-border);
    transition: all 0.4s ease;
    animation: borderPulseSage 3s infinite;
  }

  .modal-content section:hover {
    background: var(--sage-bg-light);
    border-left-color: var(--sage-primary);
    border-left-width: 5px;
    transform: translateX(8px);
    box-shadow: 0 5px 15px rgba(130, 160, 140, 0.15);
  }

  .modal-content ul {
    list-style: none;
    padding-left: 0;
  }

  .modal-content ul li {
    padding: 0.6rem 0 0.6rem 1.8rem;
    position: relative;
    transition: all 0.3s ease;
    border-left: 2px solid transparent;
  }

  .modal-content ul li:before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--sage-light);
    font-size: 1.2rem;
    font-weight: bold;
    transition: all 0.3s ease;
  }

  .modal-content ul li:hover {
    padding-left: 2.5rem;
    color: var(--sage-light);
    border-left-color: var(--sage-primary);
    background: rgba(130, 160, 140, 0.06);
  }

  .modal-content ul li:hover:before {
    transform: translateX(5px);
  }

  .section-divider {
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--sage-border-light), transparent);
    margin: 1.5rem 0;
    animation: shimmerSage 3s linear infinite;
    background-size: 200% 100%;
    position: relative;
    z-index: 1;
  }

  /* ============================================
     RESPONSIVE DESIGN
  ============================================ */

  @media (max-width: 768px) {
    .profile-card-container {
      width: 90%;
      max-width: 280px;
      padding: 1.5rem 1rem;
    }

    .profile-card-container img {
      width: 140px;
      height: 140px;
    }

    .modal-content {
      padding: 2rem 1.5rem;
      width: 95%;
    }

    .modal-content img {
      width: 130px;
      height: 130px;
    }

    .modal-content h2 {
      font-size: 1.7rem;
    }

    .modal-content h4 {
      font-size: 1.1rem;
    }
  }
</style>

<!-- Profile Card -->
<div tabindex="0" role="button" aria-haspopup="dialog" aria-controls="modal-shriya" 
     data-modal-open="modal-shriya" class="profile-card-container">
  <img src="https://ik.imagekit.io/jm2wcecir/IMG_20251031_021250.jpg?updatedAt=1761857008199" 
       alt="Shriya Dixit" loading="lazy">
  <h3>Shriya Nitin Dixit</h3>
  <span class="pronoun-badge-shriya">She/Her</span>
  <p>Operation Head • Developer</p>
</div>

<!-- Modal -->
<div id="modal-shriya" role="dialog" aria-modal="true" aria-labelledby="modal-shriya-title" 
     data-modal aria-hidden="true" tabindex="-1" style="display:none;">
  <div role="document" class="modal-content">
    <button aria-label="Close profile" data-modal-close>&times;</button>
    
    <img src="https://ik.imagekit.io/jm2wcecir/IMG_20251031_021250.jpg?updatedAt=1761857008199"
         alt="Shriya Dixit" loading="lazy">

    <h2 id="modal-shriya-title">Shriya Nitin Dixit</h2>
    <p style="text-align:center; color:#999; margin-top:-10px; font-size:1.1rem;">
      Web Developer | Full Stack Developer | Java Developer | Python Developer
    </p>
    
    <div class="section-divider"></div>
    
    <div style="text-align:center; margin:1.5rem 0; position:relative; z-index:1;">
      <a href="mailto:shriyadixit56@gmail.com" style="font-size:1.1rem;">
        <i class="fas fa-envelope"></i> shriyadixit56@gmail.com
      </a>
      <br><br>
      <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Instagram" style="margin-right:1.5rem;">
        <i class="fab fa-instagram"></i> Instagram
      </a>
      <a href="https://www.linkedin.com/in/shriya-dixit-992178283" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
        <i class="fab fa-linkedin"></i> LinkedIn
      </a>
    </div>
    
    <div class="section-divider"></div>
    
    <section>
      <h4><i class="fas fa-user-circle"></i> About</h4>
      <p style="line-height:1.8; color:#d4d4d4;">I'm a web developer passionate about building innovative solutions and crafting high-quality code. I focus on delivering efficient and scalable web solutions.</p>
    </section>
    
    <section>
      <h4><i class="fas fa-eye"></i> Vision</h4>
      <p style="line-height:1.8; color:#d4d4d4;">To grow as a developer by contributing to innovative software solutions, mastering new technologies, and gaining hands-on experience in a forward-thinking IT environment.</p>
    </section>
    
    <section>
      <h4><i class="fas fa-certificate"></i> Skills & Certifications</h4>
      <ul style="color:#d4d4d4;">
        <li>Full Stack Java Development</li>
        <li>Python in AI & Machine Learning</li>
        <li>Web Development (HTML, CSS, JavaScript)</li>
        <li>Database Management</li>
      </ul>
    </section>
    
    <div class="section-divider"></div>
    
    <div style="margin-top:1.5rem; text-align:center; position:relative; z-index:1;">
      <a href="contact.php" title="Contact page">Contact / Hire</a> |
      <a href="https://www.linkedin.com/in/shriya-dixit-992178283" target="_blank" rel="noopener noreferrer">View LinkedIn</a>
    </div>
    
    <small style="display:block; margin-top:2.5rem; text-align:center; color:#666; position:relative; z-index:1;">
      © 2025 Hackers Haven | OERATION HEAD: Shriya Dixit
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
        document.body.style.overflow = 'hidden';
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
        document.body.style.overflow = '';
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
          document.body.style.overflow = '';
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
        document.body.style.overflow = '';
      }
    });
  });
</script>

<?php include '../includes/footer.php'; ?>
