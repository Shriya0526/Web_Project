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

  @keyframes slideUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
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

  .quote-container {
    max-width: 900px;
    margin: -80px auto 4rem auto;
    position: relative;
    z-index: 2;
  }

  .quote-form {
    background: #18181b;
    border-radius: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    border: 2px solid rgba(19, 242, 157, 0.12);
    padding: 36px 2vw 38px 2vw;
    animation: gentlePulse 4s infinite, scaleUpSoft 0.8s ease-out;
    position: relative;
    overflow: hidden;
  }

  .quote-form::before {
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
  .form-section:nth-child(5) { animation-delay: 0.5s; }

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

  /* Radio Group - Softer */
  .radio-group {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
  }

  @media (max-width: 768px) {
    .radio-group {
      grid-template-columns: 1fr;
    }
  }

  .radio-item {
    position: relative;
  }

  .radio-item input[type="radio"] {
    display: none;
  }

  .radio-item label {
    display: block;
    padding: 1.2rem;
    background: rgba(19, 242, 157, 0.02);
    border: 2px solid rgba(19, 242, 157, 0.15);
    border-radius: 12px;
    color: #c8c8c8;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .radio-item label::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(19, 242, 157, 0.1), transparent);
    transition: left 0.6s;
  }

  .radio-item label:hover::before {
    left: 100%;
  }

  .radio-item label i {
    font-size: 2rem;
    display: block;
    margin-bottom: 0.5rem;
    color: #13f29d;
    transition: all 0.3s ease;
    opacity: 0.8;
  }

  .radio-item input[type="radio"]:checked + label {
    background: rgba(19, 242, 157, 0.1);
    border-color: #13f29d;
    color: #13f29d;
    box-shadow: 0 0 20px rgba(19, 242, 157, 0.2);
    transform: scale(1.03);
  }

  .radio-item input[type="radio"]:checked + label i {
    transform: scale(1.15) rotate(5deg);
    opacity: 1;
  }

  .radio-item label:hover {
    background: rgba(19, 242, 157, 0.05);
    border-color: #13f29d;
    transform: translateY(-3px);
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

  /* Pricing Info - Softer */
  .pricing-info {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-top: 3rem;
  }

  @media (max-width: 768px) {
    .pricing-info {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  .pricing-card {
    padding: 1.2rem;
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

  .pricing-card:nth-child(1) { animation-delay: 0.6s; }
  .pricing-card:nth-child(2) { animation-delay: 0.7s; }
  .pricing-card:nth-child(3) { animation-delay: 0.8s; }
  .pricing-card:nth-child(4) { animation-delay: 0.9s; }

  .pricing-card::before {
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

  .pricing-card:hover::before {
    opacity: 1;
  }

  .pricing-card:hover {
    background: rgba(19, 242, 157, 0.06);
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 10px 25px rgba(19, 242, 157, 0.15);
    border-color: #13f29d;
  }

  .pricing-card i {
    font-size: 2rem;
    color: #13f29d;
    margin-bottom: 0.5rem;
    display: inline-block;
    transition: all 0.4s ease;
    opacity: 0.9;
  }

  .pricing-card:hover i {
    transform: scale(1.15) rotate(5deg);
    opacity: 1;
  }

  .pricing-card h4 {
    color: #13f29d;
    margin-bottom: 0.3rem;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
  }

  .pricing-card:hover h4 {
    text-shadow: 0 0 10px rgba(19, 242, 157, 0.3);
  }

  .pricing-card p {
    color: #a8a8a8;
    font-size: 0.85rem;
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
      <span><i class="fas fa-file-invoice-dollar" style="margin-right:8px;"></i>Get Quote</span>
    </div>
    <h1>Get a <span>Quote</span></h1>
    <p>Receive a detailed, customized quote for your IT and security needs</p>
  </div>
</section>

<!-- Form Container -->
<div class="quote-container container">
  <!-- Success Message -->
  <div class="success-message" id="successMessage">
    <i class="fas fa-check-circle"></i>
    <h3>Quote Request Submitted!</h3>
    <p>Thank you! We'll send you a detailed quote within 24 hours.</p>
  </div>

  <!-- Quote Form -->
  <form class="quote-form" id="quoteForm">
    
    <!-- Contact Information -->
    <div class="form-section">
      <h3><i class="fas fa-user"></i> Contact Information</h3>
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
          <label class="form-label">Company Name</label>
          <input type="text" name="company" class="form-input" placeholder="Your Company (Optional)">
        </div>
      </div>
    </div>

    <!-- Service Selection -->
    <div class="form-section">
      <h3><i class="fas fa-cogs"></i> Select Service</h3>
      <div class="form-group">
        <label class="form-label required">Primary Service</label>
        <select name="service_type" class="form-select" id="service-select" required>
          <option value="">-- Select Service --</option>
          <option value="Managed Services">Managed Services</option>
          <option value="One-time Projects">One-time Projects</option>
          <option value="Software Installation">Software Installation</option>
          <option value="Remote Desktop Support">Remote Desktop Support</option>
          <option value="Cloud Solutions">Cloud Solutions</option>
          <option value="Data Backup & Recovery">Data Backup & Recovery</option>
          <option value="Hardware Troubleshooting">Hardware Troubleshooting</option>
          <option value="Email & Communication Setup">Email & Communication Setup</option>
          <option value="Cybersecurity Solutions">Cybersecurity Solutions</option>
          <option value="CCTV & Surveillance">CCTV & Surveillance</option>
          <option value="Server Installation & Maintenance">Server Installation & Maintenance</option>
          <option value="IT Support (Helpdesk)">IT Support (Helpdesk)</option>
          <option value="Network Design & Admin Support">Network Design & Admin Support</option>
          <option value="Structured Cabling & Fiber">Structured Cabling & Fiber</option>
          <option value="Wi-Fi Surveys & Install">Wi-Fi Surveys & Install</option>
          <option value="Other">Other (Custom Service)</option>
        </select>
      </div>
      
      <!-- Custom Service Input -->
      <div class="form-group" id="custom-service-quote" style="display: none; margin-top: 1rem;">
        <label class="form-label required">Please specify your service requirement:</label>
        <input type="text" name="custom_service_quote" class="form-input" placeholder="Enter custom service details...">
      </div>
    </div>

    <!-- Project Size -->
    <div class="form-section">
      <h3><i class="fas fa-layer-group"></i> Project Size</h3>
      <div class="radio-group">
        <div class="radio-item">
          <input type="radio" name="project_size" value="small" id="small" required>
          <label for="small">
            <i class="fas fa-home"></i>
            <strong>Small</strong><br>
            <small>Home/Small Office</small>
          </label>
        </div>
        <div class="radio-item">
          <input type="radio" name="project_size" value="medium" id="medium">
          <label for="medium">
            <i class="fas fa-building"></i>
            <strong>Medium</strong><br>
            <small>Office/Branch</small>
          </label>
        </div>
        <div class="radio-item">
          <input type="radio" name="project_size" value="large" id="large">
          <label for="large">
            <i class="fas fa-city"></i>
            <strong>Large</strong><br>
            <small>Enterprise</small>
          </label>
        </div>
      </div>
    </div>

    <!-- Project Details -->
    <div class="form-section">
      <h3><i class="fas fa-info-circle"></i> Project Details</h3>
      <div class="form-group">
        <label class="form-label required">Project Requirements</label>
        <textarea name="requirements" class="form-textarea" required placeholder="Describe your project requirements, number of cameras/devices, location size, specific needs, etc."></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Timeline</label>
          <select name="timeline" class="form-select">
            <option value="">-- Select Timeline --</option>
            <option value="urgent">Urgent (Within 1 week)</option>
            <option value="soon">Soon (2-4 weeks)</option>
            <option value="flexible">Flexible (1-2 months)</option>
            <option value="planning">Just Planning</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">City</label>
          <input type="text" name="city" class="form-input" placeholder="Your City">
        </div>
      </div>
    </div>

    <button type="submit" class="submit-btn">
      <i class="fas fa-paper-plane"></i> Request Quote
    </button>
  </form>

  <!-- Pricing Info -->
  <div class="pricing-info">
    <div class="pricing-card">
      <i class="fas fa-percentage"></i>
      <h4>Competitive Rates</h4>
      <p>Best market prices</p>
    </div>
    <div class="pricing-card">
      <i class="fas fa-file-contract"></i>
      <h4>Detailed Quote</h4>
      <p>Itemized pricing</p>
    </div>
    <div class="pricing-card">
      <i class="fas fa-shield-alt"></i>
      <h4>No Hidden Costs</h4>
      <p>Transparent pricing</p>
    </div>
    <div class="pricing-card">
      <i class="fas fa-handshake"></i>
      <h4>Flexible Payment</h4>
      <p>EMI options available</p>
    </div>
  </div>
</div>

<script>
  // Show/Hide custom service input
  document.getElementById('service-select').addEventListener('change', function() {
    const customInput = document.getElementById('custom-service-quote');
    const customField = document.querySelector('input[name="custom_service_quote"]');
    
    if (this.value === 'Other') {
      customInput.style.display = 'block';
      customInput.style.animation = 'fadeInUp 0.4s ease-out';
      customField.setAttribute('required', 'required');
    } else {
      customInput.style.display = 'none';
      customField.removeAttribute('required');
      customField.value = '';
    }
  });

  // Form submission with AJAX
  document.getElementById('quoteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Show loading state
    const submitBtn = this.querySelector('.submit-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    submitBtn.disabled = true;
    
    // Send AJAX request - CORRECTED PATH
    fetch('includes/process-quote.php', {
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
          document.getElementById('quoteForm').reset();
          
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
