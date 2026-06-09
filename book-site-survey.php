<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  /* Advanced NEW Animations */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(40px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes floatSoft {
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

  @keyframes softGlow {
    0%, 100% {
      text-shadow: 0 0 10px rgba(19, 242, 157, 0.2), 0 0 20px rgba(19, 242, 157, 0.1);
    }
    50% {
      text-shadow: 0 0 15px rgba(19, 242, 157, 0.3), 0 0 30px rgba(19, 242, 157, 0.15);
    }
  }

  @keyframes gentlePulse {
    0%, 100% {
      box-shadow: 0 0 15px rgba(19, 242, 157, 0.1);
    }
    50% {
      box-shadow: 0 0 25px rgba(19, 242, 157, 0.2);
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

  @keyframes slideInSmooth {
    from {
      opacity: 0;
      transform: translateX(-30px);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes scaleUpSoft {
    from {
      opacity: 0;
      transform: scale(0.95);
    }
    to {
      opacity: 1;
      transform: scale(1);
    }
  }

  @keyframes rippleSoft {
    0% {
      transform: scale(0);
      opacity: 0.3;
    }
    100% {
      transform: scale(3);
      opacity: 0;
    }
  }

  @keyframes borderFlowSoft {
    0%, 100% {
      border-color: rgba(19, 242, 157, 0.15);
    }
    50% {
      border-color: rgba(19, 242, 157, 0.3);
    }
  }

  @keyframes breathe {
    0%, 100% {
      transform: scale(1);
      opacity: 0.8;
    }
    50% {
      transform: scale(1.05);
      opacity: 1;
    }
  }

  @keyframes waveSoft {
    0%, 100% {
      transform: translateY(0) translateX(0);
    }
    25% {
      transform: translateY(-5px) translateX(5px);
    }
    50% {
      transform: translateY(0) translateX(10px);
    }
    75% {
      transform: translateY(5px) translateX(5px);
    }
  }

  /* Hero Section - Softer */
  .hero {
    min-height: 50vh;
    background: linear-gradient(135deg, #0d1f2d 0%, #18181b 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
  }

  .hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 50% 50%, rgba(19, 242, 157, 0.02) 0%, transparent 70%);
  }

  .hero::before {
    content: '';
    position: absolute;
    width: 200%;
    height: 200%;
    top: -50%;
    left: -50%;
    background: conic-gradient(from 0deg, transparent, rgba(19, 242, 157, 0.05), transparent 30%);
    animation: rotateGlowSoft 12s linear infinite;
  }

  .hero-content {
    position: relative;
    z-index: 1;
    animation: fadeInUp 1s ease-out;
  }

  .hero-content h1 {
    color: #e8e8e8;
    font-size: 2.5rem;
    font-weight: 900;
    margin-bottom: 1rem;
    animation: softGlow 4s infinite;
  }

  .hero-content h1 span {
    color: #13f29d;
    display: inline-block;
    animation: floatSoft 4s ease-in-out infinite;
  }

  .hero-content p {
    color: #b8b8b8;
    font-size: 1.1rem;
  }

  .page-badge {
    display: inline-block;
    padding: 10px 25px;
    background: rgba(19, 242, 157, 0.08);
    border-radius: 30px;
    border: 2px solid rgba(19, 242, 157, 0.2);
    margin-bottom: 2rem;
    animation: shimmerSoft 4s infinite, floatSoft 5s ease-in-out infinite;
    background-image: linear-gradient(90deg, rgba(19, 242, 157, 0.08) 0%, rgba(19, 242, 157, 0.15) 50%, rgba(19, 242, 157, 0.08) 100%);
    background-size: 200% 100%;
    position: relative;
    overflow: hidden;
  }

  .page-badge::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(19, 242, 157, 0.15);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .page-badge:hover::before {
    width: 200px;
    height: 200px;
    animation: rippleSoft 1.5s ease-out infinite;
  }

  .page-badge span {
    color: #13f29d;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    z-index: 1;
  }

  .survey-container {
    max-width: 900px;
    margin: -80px auto 4rem auto;
    position: relative;
    z-index: 2;
  }

  .survey-form {
    background: #18181b;
    border-radius: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    border: 2px solid rgba(19, 242, 157, 0.12);
    padding: 36px 2vw 38px 2vw;
    animation: gentlePulse 4s infinite, scaleUpSoft 0.8s ease-out;
    position: relative;
    overflow: hidden;
  }

  .survey-form::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, rgba(19, 242, 157, 0.1), transparent, rgba(19, 242, 157, 0.1));
    border-radius: 30px;
    z-index: -1;
    animation: borderFlowSoft 4s linear infinite;
    opacity: 0.5;
  }

  .form-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(19, 242, 157, 0.02);
    border-radius: 12px;
    border-left: 3px solid rgba(19, 242, 157, 0.2);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    opacity: 0;
    animation: slideInSmooth 0.6s ease-out forwards;
  }

  .form-section:nth-child(1) { animation-delay: 0.1s; }
  .form-section:nth-child(2) { animation-delay: 0.2s; }
  .form-section:nth-child(3) { animation-delay: 0.3s; }
  .form-section:nth-child(4) { animation-delay: 0.4s; }

  .form-section:hover {
    background: rgba(19, 242, 157, 0.05);
    border-left-color: #13f29d;
    border-left-width: 4px;
    transform: translateX(8px);
    box-shadow: 0 3px 15px rgba(19, 242, 157, 0.1);
  }

  .form-section h3 {
    color: #13f29d;
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
  }

  .form-section:hover h3 {
    transform: translateX(3px);
    text-shadow: 0 0 10px rgba(19, 242, 157, 0.2);
  }

  .form-section h3 i {
    animation: waveSoft 3s ease-in-out infinite;
  }

  .form-label {
    display: block;
    color: #c8c8c8;
    margin-bottom: 0.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
  }

  .form-group:hover .form-label {
    color: #13f29d;
    transform: translateX(3px);
  }

  .form-label.required::after {
    content: ' *';
    color: #ff8585;
    animation: breathe 2s infinite;
  }

  .form-input,
  .form-textarea,
  .form-select {
    width: 100%;
    padding: 0.8rem 1rem;
    background: #0f0f0f;
    border: 1px solid rgba(19, 242, 157, 0.2);
    border-radius: 8px;
    color: #d8d8d8;
    font-size: 1rem;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }

  .form-input:focus,
  .form-textarea:focus,
  .form-select:focus {
    outline: none;
    border-color: #13f29d;
    box-shadow: 0 0 15px rgba(19, 242, 157, 0.15);
    background: #1a1a1a;
    transform: scale(1.01);
  }

  .form-textarea {
    min-height: 120px;
    resize: vertical;
    font-family: inherit;
  }

  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
  }

  @media (max-width: 768px) {
    .form-row {
      grid-template-columns: 1fr;
    }
  }

  .checkbox-group {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
  }

  @media (max-width: 1024px) {
    .checkbox-group {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 600px) {
    .checkbox-group {
      grid-template-columns: 1fr;
    }
  }

  .checkbox-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem;
    background: rgba(19, 242, 157, 0.02);
    border-radius: 8px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
  }

  .checkbox-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(19, 242, 157, 0.1), transparent);
    transition: left 0.6s;
  }

  .checkbox-item:hover::before {
    left: 100%;
  }

  .checkbox-item:hover {
    background: rgba(19, 242, 157, 0.06);
    transform: translateX(3px) scale(1.02);
    box-shadow: 0 2px 10px rgba(19, 242, 157, 0.1);
  }

  .checkbox-item input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: #13f29d;
    transition: all 0.3s ease;
  }

  .checkbox-item input[type="checkbox"]:checked {
    transform: scale(1.15);
  }

  .checkbox-item label {
    color: #c8c8c8;
    cursor: pointer;
    transition: color 0.3s ease;
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .checkbox-item:hover label {
    color: #13f29d;
  }

  .checkbox-item label i {
    color: #13f29d;
    font-size: 1rem;
    opacity: 0.8;
  }

  .submit-btn {
    width: 100%;
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #13f29d 0%, #0ec47d 100%);
    color: #0a0a0a;
    border: none;
    border-radius: 30px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(19, 242, 157, 0.2);
  }

  .submit-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.8s, height 0.8s;
  }

  .submit-btn:hover::before {
    width: 500px;
    height: 500px;
  }

  .submit-btn:hover {
    transform: translateY(-3px) scale(1.01);
    box-shadow: 0 10px 30px rgba(19, 242, 157, 0.3);
  }

  .submit-btn:active {
    transform: translateY(-1px) scale(0.99);
  }

  .submit-btn i {
    margin-right: 8px;
    animation: waveSoft 2s ease-in-out infinite;
  }

  .info-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin-top: 3rem;
  }

  @media (max-width: 768px) {
    .info-cards {
      grid-template-columns: 1fr;
    }
  }

  .info-card {
    padding: 1.5rem;
    background: rgba(19, 242, 157, 0.03);
    border-radius: 12px;
    border: 1px solid rgba(19, 242, 157, 0.12);
    text-align: center;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    opacity: 0;
    animation: scaleUpSoft 0.6s ease-out forwards;
  }

  .info-card:nth-child(1) { animation-delay: 0.5s; }
  .info-card:nth-child(2) { animation-delay: 0.6s; }
  .info-card:nth-child(3) { animation-delay: 0.7s; }

  .info-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: conic-gradient(from 0deg, transparent, rgba(19, 242, 157, 0.08), transparent 30%);
    animation: rotateGlowSoft 8s linear infinite;
    opacity: 0;
    transition: opacity 0.3s;
  }

  .info-card:hover::before {
    opacity: 1;
  }

  .info-card:hover {
    background: rgba(19, 242, 157, 0.06);
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 10px 25px rgba(19, 242, 157, 0.15);
    border-color: #13f29d;
  }

  .info-card i {
    font-size: 2.5rem;
    color: #13f29d;
    margin-bottom: 1rem;
    display: inline-block;
    transition: all 0.4s ease;
    opacity: 0.9;
  }

  .info-card:hover i {
    transform: scale(1.15) rotate(5deg);
    opacity: 1;
  }

  .info-card h4 {
    color: #13f29d;
    margin-bottom: 0.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
  }

  .info-card:hover h4 {
    text-shadow: 0 0 10px rgba(19, 242, 157, 0.3);
  }

  .info-card p {
    color: #a8a8a8;
    font-size: 0.9rem;
    position: relative;
    z-index: 1;
  }

  .success-message {
    display: none;
    padding: 1.5rem;
    background: rgba(19, 242, 157, 0.08);
    border: 2px solid rgba(19, 242, 157, 0.2);
    border-radius: 12px;
    color: #13f29d;
    margin-bottom: 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .success-message::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(19, 242, 157, 0.2), transparent);
    animation: shimmerSoft 3s linear infinite;
  }

  .success-message.show {
    display: block;
    animation: fadeInUp 0.5s ease-out, breathe 3s infinite;
  }

  .success-message i {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
    animation: scaleUpSoft 0.6s ease-out;
  }

  .success-message h3 {
    color: #13f29d;
    margin-bottom: 0.5rem;
    animation: softGlow 3s infinite;
  }
</style>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-overlay"></div>
  <div class="container hero-content text-center">
    <div class="page-badge">
      <span><i class="fas fa-clipboard-check" style="margin-right:8px;"></i>Site Survey</span>
    </div>
    <h1>Book <span>Site Survey</span></h1>
    <p>Get a professional assessment of your IT infrastructure and security needs</p>
  </div>
</section>

<!-- Form Container -->
<div class="survey-container container">
  <!-- Success Message -->
  <div class="success-message" id="successMessage">
    <i class="fas fa-check-circle"></i>
    <h3>Survey Request Submitted!</h3>
    <p>Thank you for your interest. Our team will contact you within 24 hours to schedule your site survey.</p>
  </div>

  <!-- Survey Form -->
  <form class="survey-form" id="surveyForm">
    
    <!-- Personal Information -->
    <div class="form-section">
      <h3><i class="fas fa-user"></i> Personal Information</h3>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label required">Full Name</label>
          <input type="text" name="full_name" class="form-input" required placeholder="Enter your full name">
        </div>
        <div class="form-group">
          <label class="form-label required">Email Address</label>
          <input type="email" name="email" class="form-input" required placeholder="your@email.com">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label required">Phone Number</label>
          <input type="tel" name="phone" class="form-input" required placeholder="+91 XXXXXXXXXX">
        </div>
        <div class="form-group">
          <label class="form-label required">Company Name</label>
          <input type="text" name="company" class="form-input" required placeholder="Your Company">
        </div>
      </div>
    </div>

    <!-- Location Details -->
    <div class="form-section">
      <h3><i class="fas fa-map-marker-alt"></i> Location Details</h3>
      <div class="form-group">
        <label class="form-label required">Survey Location Address</label>
        <textarea name="address" class="form-textarea" required placeholder="Enter complete address"></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label required">City</label>
          <input type="text" name="city" class="form-input" required placeholder="City">
        </div>
        <div class="form-group">
          <label class="form-label required">State</label>
          <input type="text" name="state" class="form-input" required placeholder="State">
        </div>
      </div>
    </div>

    <!-- Services Required -->
    <div class="form-section">
      <h3><i class="fas fa-tasks"></i> Services Required (Select All That Apply)</h3>
      <div class="checkbox-group">
        <!-- Row 1 -->
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Managed Services" id="managed_services">
          <label for="managed_services"><i class="fas fa-shield-alt"></i> Managed Services</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="One-time Projects" id="onetime_projects">
          <label for="onetime_projects"><i class="fas fa-list-check"></i> One-time Projects</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Software Installation" id="software_install">
          <label for="software_install"><i class="fas fa-download"></i> Software Installation</label>
        </div>
        
        <!-- Row 2 -->
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Remote Desktop Support" id="remote_support">
          <label for="remote_support"><i class="fas fa-desktop"></i> Remote Desktop Support</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Cloud Solutions" id="cloud_solutions">
          <label for="cloud_solutions"><i class="fas fa-cloud"></i> Cloud Solutions</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Data Backup & Recovery" id="data_backup">
          <label for="data_backup"><i class="fas fa-database"></i> Data Backup & Recovery</label>
        </div>
        
        <!-- Row 3 -->
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Hardware Troubleshooting" id="hardware_trouble">
          <label for="hardware_trouble"><i class="fas fa-wrench"></i> Hardware Troubleshooting</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Email & Communication Setup" id="email_setup">
          <label for="email_setup"><i class="fas fa-envelope"></i> Email & Communication</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Cybersecurity Solutions" id="cybersecurity">
          <label for="cybersecurity"><i class="fas fa-lock"></i> Cybersecurity Solutions</label>
        </div>
        
        <!-- Row 4 -->
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="CCTV & Surveillance" id="cctv">
          <label for="cctv"><i class="fas fa-video"></i> CCTV & Surveillance</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Server Installation & Maintenance" id="server">
          <label for="server"><i class="fas fa-server"></i> Server Installation</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="IT Support (Helpdesk)" id="it_support">
          <label for="it_support"><i class="fas fa-headset"></i> IT Support (Helpdesk)</label>
        </div>
        
        <!-- Row 5 -->
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Network Design & Admin Support" id="network_design">
          <label for="network_design"><i class="fas fa-network-wired"></i> Network Design</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Structured Cabling & Fiber" id="cabling">
          <label for="cabling"><i class="fas fa-ethernet"></i> Structured Cabling</label>
        </div>
        <div class="checkbox-item">
          <input type="checkbox" name="services[]" value="Wi-Fi Surveys & Install" id="wifi">
          <label for="wifi"><i class="fas fa-wifi"></i> Wi-Fi Surveys</label>
        </div>
        
        <!-- Custom Service -->
        <div class="checkbox-item" style="grid-column: 1 / -1;">
          <input type="checkbox" name="custom_service_check" id="other_service">
          <label for="other_service"><i class="fas fa-plus-circle"></i> Other Service (Specify Below)</label>
        </div>
      </div>
      
      <!-- Custom Service Input -->
      <div class="form-group" id="custom-service-input" style="display: none; margin-top: 1rem;">
        <label class="form-label">Please specify your custom service requirement:</label>
        <input type="text" name="custom_service" class="form-input" placeholder="Enter custom service details...">
      </div>
    </div>

    <!-- Additional Details -->
    <div class="form-section">
      <h3><i class="fas fa-info-circle"></i> Additional Details</h3>
      <div class="form-group">
        <label class="form-label">Preferred Date for Survey</label>
        <input type="date" name="preferred_date" class="form-input" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Project Description / Special Requirements</label>
        <textarea name="project_description" class="form-textarea" placeholder="Tell us about your project requirements, budget, timeline, etc."></textarea>
      </div>
    </div>

    <button type="submit" class="submit-btn">
      <i class="fas fa-paper-plane"></i> Submit Survey Request
    </button>
  </form>

  <!-- Info Cards -->
  <div class="info-cards">
    <div class="info-card">
      <i class="fas fa-clock"></i>
      <h4>24-Hour Response</h4>
      <p>We'll contact you within 24 hours</p>
    </div>
    <div class="info-card">
      <i class="fas fa-user-shield"></i>
      <h4>Expert Team</h4>
      <p>Certified professionals with years of experience</p>
    </div>
    <div class="info-card">
      <i class="fas fa-file-invoice"></i>
      <h4>Free Quote</h4>
      <p>Detailed quotation after survey</p>
    </div>
  </div>
</div>

<script>
  // Show/Hide custom service input
  document.getElementById('other_service').addEventListener('change', function() {
    const customInput = document.getElementById('custom-service-input');
    if (this.checked) {
      customInput.style.display = 'block';
      customInput.style.animation = 'fadeInUp 0.4s ease-out';
    } else {
      customInput.style.display = 'none';
      document.querySelector('input[name="custom_service"]').value = '';
    }
  });

  // Form submission with AJAX
  document.getElementById('surveyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Show loading state
    const submitBtn = this.querySelector('.submit-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    submitBtn.disabled = true;
    
    // Send AJAX request - CORRECTED PATH
    fetch('includes/process-survey.php', {
      method: 'POST',
      body: formData
    })
    .then(response => {
      // Check if response is ok
      if (!response.ok) {
        throw new Error('Server error: ' + response.status);
      }
      return response.text(); // First get as text to see what we receive
    })
    .then(text => {
      try {
        const data = JSON.parse(text); // Try to parse JSON
        if (data.success) {
          // Show success message
          document.getElementById('successMessage').classList.add('show');
          
          // Scroll to top smoothly
          window.scrollTo({ top: 0, behavior: 'smooth' });
          
          // Reset form
          document.getElementById('surveyForm').reset();
          
          // Hide success message after 5 seconds
          setTimeout(() => {
            document.getElementById('successMessage').classList.remove('show');
          }, 5000);
        } else {
          alert('Error: ' + data.message);
        }
      } catch (e) {
        console.error('Invalid JSON response:', text);
        alert('Server returned invalid response. Check console for details.');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Failed to submit form: ' + error.message);
    })
    .finally(() => {
      // Restore button
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
    });
  });

  // Add smooth effect on input focus
  document.querySelectorAll('.form-input, .form-textarea, .form-select').forEach(input => {
    input.addEventListener('focus', function() {
      this.style.transform = 'scale(1.01)';
    });
    
    input.addEventListener('blur', function() {
      this.style.transform = 'scale(1)';
    });
  });
</script>

<?php include 'includes/footer.php'; ?>
