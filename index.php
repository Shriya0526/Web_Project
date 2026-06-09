<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="style.css">
<style>
  .sample-content-row {
    display: flex;
    gap: 4vw;
    justify-content: center;
    align-items: flex-start;
    flex-wrap: wrap;
    margin-top: 48px;
  }

  .sample-side-card {
    background: #18181b;
    border-radius: 30px;
    box-shadow: 0 4px 20px #ecfbff91;
    border: 3.5px solid #ffffff;
    padding: 32px 14px 28px 14px;
    width: 440px;
    max-width: 98vw;
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 330px;
  }

  @media (max-width: 1000px) {
    .sample-content-row {
      flex-direction: column;
      align-items: center;
      gap: 30px;
    }

    .sample-side-card {
      width: 98vw;
    }
  }

  .sample-content-title {
    color: #00ff89;
    font-weight: 900;
    font-size: 1.5rem;
    margin-bottom: 21px;
    letter-spacing: 1px;
    text-align: center;
    text-shadow: 0 0 22px #00ff8933, 0 0 8px #00ff9955;
  }

  .sample-ebook-title {
    color: #13ff9d;
    font-weight: 900;
    font-size: 1.2rem;
    margin: 14px 0 6px 0;
    letter-spacing: 1px;
    text-align: center;
  }

  .demo-content-flex-row {
    justify-content: center;
    margin-top: 48px;
  }

  .demo-sidebyside-row {
    display: flex;
    gap: 4vw;
    justify-content: center;
    align-items: flex-start;
    flex-wrap: wrap;
    width: 100%;
  }

  @media (max-width: 1000px) {
    .demo-sidebyside-row {
      flex-direction: column;
      align-items: center;
      gap: 30px;
    }
  }

  .big-glow-card {
    background: #18181b;
    border-radius: 36px;
    box-shadow: 0 4px 20px #ecfbff91;
    border: 3.5px solid #ffffff;
    padding: 36px 2vw 38px 2vw;
    max-width: 680px;
    min-width: 350px;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .big-glow-title {
    color: #00ff89;
    font-weight: 900;
    font-size: 2.2rem;
    letter-spacing: 2px;
    text-shadow: 0 0 30px #00ff8933, 0 0 12px #00ff9955;
    text-align: center;
    margin-bottom: 24px;
  }

  .big-glow-thumb {
    width: 97%;
    border-radius: 24px;
    box-shadow: 0 0 32px #f2fbfbbb;
    cursor: pointer;
  }

  @media (max-width: 900px) {
    .big-glow-card {
      max-width: 98vw;
      padding: 18px 1vw 24px 1vw;
    }
  }
</style>

<!-- Hero Section -->
<style>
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

  @keyframes slideInLeft {
    from {
      opacity: 0;
      transform: translateX(-60px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes slideInRight {
    from {
      opacity: 0;
      transform: translateX(60px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes glow {

    0%,
    100% {
      text-shadow: 0 0 20px rgba(0, 255, 153, 0.5), 0 0 40px rgba(0, 255, 153, 0.3);
    }

    50% {
      text-shadow: 0 0 30px rgba(0, 255, 153, 0.8), 0 0 60px rgba(0, 255, 153, 0.5), 0 0 80px rgba(0, 255, 153, 0.3);
    }
  }

  @keyframes float {

    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-15px);
    }
  }

  @keyframes shimmer {
    0% {
      background-position: -200% center;
    }

    100% {
      background-position: 200% center;
    }
  }

  .hero-content h1 span {
    animation: glow 3s infinite;
  }

  .hero-btn {
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
  }

  .hero-btn:before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .hero-btn:hover:before {
    width: 400px;
    height: 400px;
  }

  .hero-btn:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 40px rgba(0, 255, 153, 0.5);
  }

  .feature-item {
    transition: all 0.3s ease;
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 10px;
    border-left: 3px solid transparent;
  }

  .feature-item:hover {
    background: rgba(0, 255, 153, 0.05);
    border-left-color: #00ff99;
    transform: translateX(10px);
    box-shadow: 0 5px 20px rgba(0, 255, 153, 0.2);
  }

  .image-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    transition: all 0.5s ease;
  }

  .image-wrapper:after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(0, 255, 153, 0.3), transparent);
    opacity: 0;
    transition: opacity 0.5s ease;
  }

  .image-wrapper:hover:after {
    opacity: 1;
  }

  .image-wrapper img {
    transition: transform 0.5s ease;
  }

  .image-wrapper:hover img {
    transform: scale(1.1) rotate(2deg);
  }
</style>
<!-- IT & Networking Services Section -->
<section id="networking-hero" class="py-5" style="background: linear-gradient(135deg, #0a2540 0%, #18181b 100%); position: relative; overflow: hidden; min-height:100vh; display:flex; align-items:center;">

  <!-- Animated Background Particles -->
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; overflow:hidden; pointer-events:none;">
    <div class="particle" style="position:absolute; width:3px; height:3px; background:#00ff99; border-radius:50%; top:20%; left:10%; animation:float 8s infinite ease-in-out;"></div>
    <div class="particle" style="position:absolute; width:4px; height:4px; background:#00ff99; border-radius:50%; top:60%; left:80%; animation:float 10s infinite ease-in-out 1s;"></div>
    <div class="particle" style="position:absolute; width:2px; height:2px; background:#00bfff; border-radius:50%; top:30%; left:50%; animation:float 12s infinite ease-in-out 2s;"></div>
    <div class="particle" style="position:absolute; width:3px; height:3px; background:#00bfff; border-radius:50%; top:70%; left:20%; animation:float 9s infinite ease-in-out 3s;"></div>
    <div class="particle" style="position:absolute; width:5px; height:5px; background:#00ff99; border-radius:50%; top:15%; left:70%; animation:float 11s infinite ease-in-out 1.5s;"></div>
  </div>

  <!-- Animated Grid Lines -->
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; background-image: linear-gradient(rgba(0,255,153,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(0,255,153,0.03) 1px, transparent 1px); background-size: 50px 50px; animation:gridMove 20s linear infinite; pointer-events:none;"></div>

  <style>
    @keyframes float {

      0%,
      100% {
        transform: translateY(0) translateX(0);
        opacity: 0.3;
      }

      50% {
        transform: translateY(-30px) translateX(20px);
        opacity: 1;
      }
    }

    @keyframes gridMove {
      0% {
        transform: translateY(0);
      }

      100% {
        transform: translateY(50px);
      }
    }

    @keyframes pulse {

      0%,
      100% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.05);
      }
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }

      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(50px);
      }

      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes countUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .stat-box {
      transition: all 0.3s ease;
    }

    .stat-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0, 255, 153, 0.3);
    }

    .hero-btn {
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .hero-btn:before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .hero-btn:hover:before {
      width: 300px;
      height: 300px;
    }

    .hero-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(0, 255, 153, 0.4);
    }

    .hero-image-wrapper {
      position: relative;
      animation: float 6s infinite ease-in-out;
    }

    .hero-image-wrapper:before {
      content: '';
      position: absolute;
      top: -10px;
      left: -10px;
      right: -10px;
      bottom: -10px;
      background: linear-gradient(45deg, #00ff99, #00bfff, #00ff99);
      border-radius: 20px;
      opacity: 0.3;
      z-index: -1;
      animation: rotate 10s linear infinite;
    }

    @keyframes rotate {
      from {
        transform: rotate(0deg);
      }

      to {
        transform: rotate(360deg);
      }
    }
  </style>

  <!-- Hero Section (HIGHLY ANIMATED) -->

  <div class="container" style="position:relative; z-index:1;">
    <div class="row align-items-center">
      <div class="col-md-6" style="animation: slideInLeft 1s ease-out;">
        <span style="color:#00ff99; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 16px; background:rgba(0,255,153,0.1); border-radius:20px; margin-bottom:1rem; animation: pulse 2s infinite;">
          <i class="fas fa-server" style="margin-right:8px;"></i>IT Solutions
        </span>
        <h1 class="display-4 fw-bold mb-4" style="color:#fff; line-height:1.2; text-shadow:0 0 30px rgba(0,255,153,0.3);">
          Networking solutions for businesses — <span style="color:#00ff99;">IT & Admin Support</span>
        </h1>
        <p class="lead mb-4" style="color:#ddd; font-size:1.3rem; animation: slideInLeft 1s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
          <span style="color:#00ff99;">Fast</span>, <span style="color:#00bfff;">Reliable</span>, <span style="color:#00ff99;">Affordable</span>
        </p>
        <p style="color:#bbb; font-size:1rem; margin-bottom:2rem; animation: slideInLeft 1s ease-out 0.4s; opacity:0; animation-fill-mode:forwards;">
          We provide complete IT solutions for your business - from installation to ongoing support.
        </p>

        <!-- CTA Buttons -->
        <div class="d-flex gap-3 flex-wrap mb-4" style="animation: slideInLeft 1s ease-out 0.6s; opacity:0; animation-fill-mode:forwards;">
          <a href="get-quote.php" class="btn btn-success btn-lg hero-btn" style="position:relative; z-index:1; border-radius:30px; padding:12px 30px; font-weight:600;">
            <i class="fas fa-file-invoice"></i> Get a Quote
          </a>
          <a href="book-site-survey.php" class="btn btn-outline-light btn-lg hero-btn" style="position:relative; z-index:1; border-radius:30px; padding:12px 30px; font-weight:600;">
            <i class="fas fa-calendar-check"></i> Book Site Survey
          </a>
          <a href="https://wa.me/917666349952?text=Hi, I need IT services" target="_blank" class="btn btn-success btn-lg hero-btn" style="position:relative; z-index:1; border-radius:30px; padding:12px 30px; font-weight:600; background:#25d366;">
            <i class="fab fa-whatsapp"></i> WhatsApp Now
          </a>
        </div>

        <!-- Stats Boxes -->
        <div class="mt-4 d-flex gap-4 flex-wrap" style="animation: countUp 1s ease-out 0.8s; opacity:0; animation-fill-mode:forwards;">
          <div class="stat-box" style="background:rgba(0,255,153,0.1); padding:20px 30px; border-radius:15px; border:2px solid rgba(0,255,153,0.3); cursor:pointer;">
            <h3 class="fw-bold mb-0" style="color:#00ff99; font-size:2.5rem; text-shadow:0 0 20px rgba(0,255,153,0.5);">500+</h3>
            <p style="color:#ddd; font-size:0.9rem; margin:0;">Projects Completed</p>
          </div>
          <div class="stat-box" style="background:rgba(0,191,255,0.1); padding:20px 30px; border-radius:15px; border:2px solid rgba(0,191,255,0.3); cursor:pointer;">
            <h3 class="fw-bold mb-0" style="color:#00bfff; font-size:2.5rem; text-shadow:0 0 20px rgba(0,191,255,0.5);">24/7</h3>
            <p style="color:#ddd; font-size:0.9rem; margin:0;">Support Available</p>
          </div>
          <div class="stat-box" style="background:rgba(0,255,153,0.1); padding:20px 30px; border-radius:15px; border:2px solid rgba(0,255,153,0.3); cursor:pointer;">
            <h3 class="fw-bold mb-0" style="color:#00ff99; font-size:2.5rem; text-shadow:0 0 20px rgba(0,255,153,0.5);">98%</h3>
            <p style="color:#ddd; font-size:0.9rem; margin:0;">Client Satisfaction</p>
          </div>
        </div>
      </div>

      <div class="col-md-6" style="animation: slideInRight 1s ease-out 0.5s; opacity:0; animation-fill-mode:forwards;">
        <div class="hero-image-wrapper" style="position:relative;">
          <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800" alt="IT Services" class="img-fluid rounded shadow-lg" style="border-radius:20px; position:relative; z-index:1;">
          <!-- Floating Icons -->
          <div style="position:absolute; top:10%; right:-5%; background:#00ff99; width:60px; height:60px; border-radius:50%; display:flex; align-items:center; justify-content:center; animation:float 4s infinite ease-in-out; box-shadow:0 0 30px rgba(0,255,153,0.6);">
            <i class="fas fa-shield-alt" style="color:#0a2540; font-size:1.5rem;"></i>
          </div>
          <div style="position:absolute; bottom:15%; left:-5%; background:#00bfff; width:50px; height:50px; border-radius:50%; display:flex; align-items:center; justify-content:center; animation:float 5s infinite ease-in-out 1s; box-shadow:0 0 30px rgba(0,191,255,0.6);">
            <i class="fas fa-network-wired" style="color:#fff; font-size:1.2rem;"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section id="whyjoin" class="py-5" style="position:relative; overflow:hidden;">
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:radial-gradient(circle at 30% 50%, rgba(0,255,153,0.03) 0%, transparent 60%); pointer-events:none;"></div>

  <div class="container" style="position:relative; z-index:1;">
    <div class="row align-items-center">

      <div class="col-md-6" style="animation: slideInLeft 0.8s ease-out;">
        <div class="image-wrapper">
          <img src="https://user-gen-media-assets.s3.amazonaws.com/seedream_images/1c5c76ac-a85f-4ea2-8ce0-32427ba61fad.png" alt="IT Services" class="img-fluid rounded shadow" style="border-radius:20px;">

        </div>
      </div>

      <div class="col-md-6" style="animation: slideInRight 0.8s ease-out;">
        <span style="color:#00ff99; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 20px; background:rgba(0,255,153,0.1); border-radius:25px; margin-bottom:1.5rem;">
          <i class="fas fa-star" style="margin-right:8px;"></i>Why Choose Us
        </span>

        <h2 class="section-title mb-4" style="font-size:2.5rem; color:#fff;">
          Why Choose <span style="color:#00ff99;">Haven IT Hub</span>?
        </h2>

        <p style="color:#ccc; font-size:1rem; margin-bottom:1.2rem;">
          Haven IT Hub provides complete IT Infrastructure solutions for businesses.
          We help companies build, maintain, and secure their technology systems
          with high-quality services and reliable support.
        </p>

        <ul class="list-group list-group-flush mb-3" style="background:transparent;">
          <li class="feature-item list-group-item" style="background:transparent; border:none; color:#ddd; padding-left:0;">
            <i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px; font-size:1.2rem;"></i>
            🖥️ System Installation & IT Infrastructure Setup
          </li>

          <li class="feature-item list-group-item" style="background:transparent; border:none; color:#ddd; padding-left:0;">
            <i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px; font-size:1.2rem;"></i>
            🌐 Networking Solutions – LAN, WiFi, Firewall, VPN Setup
          </li>

          <li class="feature-item list-group-item" style="background:transparent; border:none; color:#ddd; padding-left:0;">
            <i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px; font-size:1.2rem;"></i>
            📡 CCTV & Surveillance System Deployment
          </li>

          <li class="feature-item list-group-item" style="background:transparent; border:none; color:#ddd; padding-left:0;">
            <i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px; font-size:1.2rem;"></i>
            🛠️ AMC – Annual IT Maintenance & Health Checkups
          </li>

          <li class="feature-item list-group-item" style="background:transparent; border:none; color:#ddd; padding-left:0;">
            <i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px; font-size:1.2rem;"></i>
            ☁️ Cloud Solutions & Data Backup Services
          </li>

          <li class="feature-item list-group-item" style="background:transparent; border:none; color:#ddd; padding-left:0;">
            <i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px; font-size:1.2rem;"></i>
            🔧 Quick IT Support – On-site & Remote Assistance
          </li>

          <li class="feature-item list-group-item" style="background:transparent; border:none; color:#ddd; padding-left:0;">
            <i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px; font-size:1.2rem;"></i>
            💼 Trusted by schools, startups, and corporate offices
          </li>

          <li class="feature-item list-group-item" style="background:transparent; border:none; color:#ddd; padding-left:0;">
            <i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px; font-size:1.2rem;"></i>
            🧑‍💼 Expert IT Consultants & Experienced Engineers
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Our Mission Section (ANIMATED) -->
<section id="mission" class="py-5" style="background:#18181b; position:relative; overflow:hidden;">
  <div style="position:absolute; top:0; right:0; width:100%; height:100%; background:radial-gradient(circle at 70% 50%, rgba(0,191,255,0.03) 0%, transparent 60%); pointer-events:none;"></div>

  <div class="container" style="position:relative; z-index:1;">
    <div class="row align-items-center">
      <div class="col-md-6" style="animation: slideInLeft 0.8s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
        <span style="color:#00bfff; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 20px; background:rgba(0,191,255,0.1); border-radius:25px; margin-bottom:1.5rem;">
          <i class="fas fa-bullseye" style="margin-right:8px;"></i>Our Mission
        </span>
        <h2 class="section-title mb-3" style="font-size:2.5rem; color:#fff;">Our Mission</h2>
        <p style="color:#ddd; font-size:1.05rem; line-height:1.8; margin-bottom:1.5rem;">
          At Haven IT Hub, our mission is to provide advanced and reliable IT infrastructure solutions to businesses of all sizes.
          We focus on delivering strong network connectivity, secure business environments, and seamless IT operations — enabling companies to grow without limitations.
        </p>
        <ul style="list-style:none; padding:0;">
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-network-wired" style="color:#00bfff; margin-right:10px; font-size:1.2rem;"></i>
            Build smart and scalable IT infrastructure
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-server" style="color:#00bfff; margin-right:10px; font-size:1.2rem;"></i>
            Provide secure server and cloud deployment
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-video" style="color:#00bfff; margin-right:10px; font-size:1.2rem;"></i>
            Strengthen business security with surveillance & monitoring
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-headset" style="color:#00bfff; margin-right:10px; font-size:1.2rem;"></i>
            Deliver fast & reliable IT support services 24/7
          </li>
        </ul>
      </div>
      <div class="col-md-6" style="animation: slideInRight 0.8s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
        <div class="image-wrapper">
          <img src="https://user-gen-media-assets.s3.amazonaws.com/seedream_images/8eae823a-3664-45cb-a12e-03038fd4d4a1.png" alt="Mission" class="img-fluid rounded shadow" style="border-radius:20px;">  
        </div>
      </div>
    </div>
  </div>
</section>

<!-- About Section (ANIMATED) -->
<section id="about" class="py-5" style="position:relative; overflow:hidden;">
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:radial-gradient(circle at 30% 50%, rgba(255,0,110,0.03) 0%, transparent 60%); pointer-events:none;"></div>

  <div class="container" style="position:relative; z-index:1;">
    <div class="row align-items-center">
      <div class="col-md-6" style="animation: slideInLeft 0.8s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
        <div class="image-wrapper">
          <img src="/assets/Images/Logo4.png" alt="About" class="img-fluid rounded shadow" style="border-radius:20px;">
        </div>
      </div>
      <div class="col-md-6" style="animation: slideInRight 0.8s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
        <span style="color:#ff006e; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 20px; background:rgba(255,0,110,0.1); border-radius:25px; margin-bottom:1.5rem;">
          <i class="fas fa-info-circle" style="margin-right:8px;"></i>About Us
        </span>
        <h2 class="section-title" style="font-size:2.5rem; color:#fff; margin-bottom:1.5rem;">
          About <span style="color:#00ff99;">Haven IT Hub</span>
        </h2>
        <p style="color:#ddd; font-size:1.05rem; line-height:1.8; margin-bottom:1.5rem;">
          Founded by <strong style="color:#00ff99;">Lilesh Purushottam Nimkar</strong>, Haven IT Hub is a trusted IT service provider delivering complete networking, security, and infrastructure solutions for businesses, offices, schools, and organizations.
        </p>
        <ul style="list-style:none; padding:0;">
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-network-wired" style="color:#ff006e; margin-right:10px; font-size:1.2rem;"></i>
            🛰️ IT Infrastructure Setup (LAN, WAN, Fiber Networks)
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-shield-alt" style="color:#ff006e; margin-right:10px; font-size:1.2rem;"></i>
            🔐 Cybersecurity Services (Pen-Testing, Firewalls, Secure Configurations)
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-video" style="color:#ff006e; margin-right:10px; font-size:1.2rem;"></i>
            📹 CCTV Installation & Monitoring Solutions
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-server" style="color:#ff006e; margin-right:10px; font-size:1.2rem;"></i>
            🖥️ Server Deployment & Data Center Support
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0;">
            <i class="fas fa-tools" style="color:#ff006e; margin-right:10px; font-size:1.2rem;"></i>
            🔧 AMC & On-Site Technical Support (PC, Network, Devices)
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0%;">
            <i class="fas fa-sync-alt" style="color:#ff006e; margin-right:10px; font-size:1.2rem;"></i>
            ☁️ Cloud Backup & Disaster Recovery Services
          </li>
          <li class="feature-item" style="color:#ddd; padding-left:0%;">
            <i class="fas fa-code" style="color:#ff006e; margin-right:10px; font-size:1.2rem;"></i>
            🌍 Web Hosting & IT Solutions for Businesses
          </li>
        </ul>

        <p style="color:#00ff99; font-weight:600; margin-top:1.5rem; padding:15px; background:rgba(0,255,153,0.1); border-radius:10px; border-left:4px solid #00ff99;">
          With Operation Head <strong>Shriya Dixit</strong> , Networking Head <strong>MD Nafees</strong> , Technical Head <strong>Syed Abdul Hameed</strong> , we ensure seamless IT operations and long-lasting business trust.
        </p>
      </div>
    </div>
  </div>
</section>


<!-- Services Grid Section -->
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

  @keyframes iconPulse {

    0%,
    100% {
      transform: scale(1);
      box-shadow: 0 0 0 0 rgba(0, 255, 153, 0.7);
    }

    50% {
      transform: scale(1.1);
      box-shadow: 0 0 0 15px rgba(0, 255, 153, 0);
    }
  }

  @keyframes shimmer {
    0% {
      background-position: -1000px 0;
    }

    100% {
      background-position: 1000px 0;
    }
  }

  @keyframes float {

    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-10px);
    }
  }

  .service-card {
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    background: linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%);
    border: 1px solid rgba(0, 255, 153, 0.1);
  }

  .service-card:before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(0, 255, 153, 0.1), transparent);
    transition: left 0.5s;
  }

  .service-card:hover:before {
    left: 100%;
  }

  .service-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 255, 153, 0.3);
    border-color: rgba(0, 255, 153, 0.5);
  }

  .service-icon-wrapper {
    transition: all 0.4s ease;
    position: relative;
  }

  .service-card:hover .service-icon-wrapper {
    animation: iconPulse 1.5s infinite;
  }

  .service-card:hover .service-icon-wrapper i {
    transform: rotate(360deg);
    transition: transform 0.6s ease;
  }

  .step-card {
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .step-card:hover {
    transform: translateX(10px);
  }

  .step-bar {
    transition: all 0.3s ease;
  }

  .step-card:hover .step-bar {
    width: 8px;
    box-shadow: 0 0 15px currentColor;
  }

  .schedule-btn {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
  }

  .schedule-btn:before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .schedule-btn:hover:before {
    width: 300px;
    height: 300px;
  }

  .schedule-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(0, 255, 153, 0.5);
  }

  .service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 255, 153, 0.3) !important;
    background: linear-gradient(135deg, rgba(0, 255, 153, 0.05), rgba(0, 255, 153, 0.02)) !important;
  }

  .service-card:hover .service-icon-wrapper {
    background: linear-gradient(135deg, #00ff99, #00cc7a) !important;
    border-color: #00ff99 !important;
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 8px 25px rgba(0, 255, 153, 0.4);
  }

  .service-card:hover .service-icon-wrapper i {
    color: #0a0a0a !important;
    transform: scale(1.15);
  }

  .service-card:hover h5 {
    color: #00ff99 !important;
  }
</style>

<!-- Services Section (FULL ANIMATED) -->
<section id="networking-services" class="py-5" style="background:#23272f; position:relative; overflow:hidden;">

  <!-- Animated Background -->
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; opacity:0.05; background-image: repeating-linear-gradient(0deg, #00ff99 0px, transparent 2px, transparent 40px), repeating-linear-gradient(90deg, #00ff99 0px, transparent 2px, transparent 40px); animation:float 20s infinite ease-in-out;"></div>

  <div class="container" style="position:relative; z-index:1;">
    <div class="text-center mb-5" style="animation: fadeInUp 0.8s ease-out;">
      <span style="color:#00ff99; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 20px; background:rgba(0,255,153,0.1); border-radius:25px; margin-bottom:1rem; animation: shimmer 3s infinite; background-image: linear-gradient(90deg, rgba(0,255,153,0.1) 0%, rgba(0,255,153,0.2) 50%, rgba(0,255,153,0.1) 100%); background-size: 1000px 100%;">
        <i class="fas fa-cogs" style="margin-right:8px;"></i>Our Services
      </span>
      <h2 class="fw-bold mt-3" style="color:#fff; font-size:2.5rem; text-shadow: 0 0 30px rgba(0,255,153,0.3);">Complete IT Solutions</h2>
      <div style="width:80px; height:4px; background:linear-gradient(90deg, transparent, #00ff99, transparent); margin:1rem auto;"></div>
    </div>

    <div class="row g-4">

      <!-- Card 1: Server Installation -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
        <a href="server-installation.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-server" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Server Installation & Maintenance</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Windows/Linux server setup, virtualization (Proxmox/VMware), RAID, backup, remote monitoring, AMC.</p>
            </div>
          </div>
        </a>
      </div>

      <style>
        .service-card:hover {
          transform: translateY(-10px);
          box-shadow: 0 15px 40px rgba(0, 255, 153, 0.3) !important;
          background: linear-gradient(135deg, rgba(0, 255, 153, 0.05), rgba(0, 255, 153, 0.02)) !important;
        }

        .service-card:hover .service-icon-wrapper {
          background: linear-gradient(135deg, #00ff99, #00cc7a) !important;
          border-color: #00ff99 !important;
          transform: scale(1.1) rotate(5deg);
          box-shadow: 0 8px 25px rgba(0, 255, 153, 0.4);
        }

        .service-card:hover .service-icon-wrapper i {
          color: #0a0a0a !important;
          transform: scale(1.15);
        }

        .service-card:hover h5 {
          color: #00ff99 !important;
        }
      </style>


      <!-- Card 2: IT Support -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.6s; opacity:0; animation-fill-mode:forwards;">
        <a href="it-support-helpdesk.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-headset" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">IT Support & Helpdesk</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">24/7 onsite/remote support, ticketing system, user management, patching, antivirus, email support, asset tracking.</p>
            </div>
          </div>
        </a>
      </div>

      <style>
        .service-card:hover {
          transform: translateY(-10px);
          box-shadow: 0 15px 40px rgba(0, 255, 153, 0.3) !important;
          background: linear-gradient(135deg, rgba(0, 255, 153, 0.05), rgba(0, 255, 153, 0.02)) !important;
        }

        .service-card:hover .service-icon-wrapper {
          background: linear-gradient(135deg, #00ff99, #00cc7a) !important;
          border-color: #00ff99 !important;
          transform: scale(1.1) rotate(5deg);
          box-shadow: 0 8px 25px rgba(0, 255, 153, 0.4);
        }

        .service-card:hover .service-icon-wrapper i {
          color: #0a0a0a !important;
          transform: scale(1.15);
        }

        .service-card:hover h5 {
          color: #00ff99 !important;
        }
      </style>


      <!-- Card 3: Network Design -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.5s; opacity:0; animation-fill-mode:forwards;">
        <a href="network-design-admin.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-network-wired" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Network Design & Admin Support</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">LAN/WAN design, router/switch config, VLAN setup, firewall, VPN, network monitoring, admin support.</p>
            </div>
          </div>
        </a>
      </div>

      <style>
        .service-card:hover {
          transform: translateY(-10px);
          box-shadow: 0 15px 40px rgba(0, 255, 153, 0.3) !important;
          background: linear-gradient(135deg, rgba(0, 255, 153, 0.05), rgba(0, 255, 153, 0.02)) !important;
        }

        .service-card:hover .service-icon-wrapper {
          background: linear-gradient(135deg, #00ff99, #00cc7a) !important;
          border-color: #00ff99 !important;
          transform: scale(1.1) rotate(5deg);
          box-shadow: 0 8px 25px rgba(0, 255, 153, 0.4);
        }

        .service-card:hover .service-icon-wrapper i {
          color: #0a0a0a !important;
          transform: scale(1.15);
        }

        .service-card:hover h5 {
          color: #00ff99 !important;
        }
      </style>


      <!-- Card 4: Cybersecurity Solutions -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.8s; opacity:0; animation-fill-mode:forwards;">
        <a href="cybersecurity-solutions.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-shield-alt" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Cybersecurity Solutions</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Risk assessment, endpoint protection, firewall, IDS/IPS, email security, incident response, compliance.</p>
            </div>
          </div>
        </a>
      </div>


      <!-- Card 5: Structured Cabling -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.3s; opacity:0; animation-fill-mode:forwards;">
        <a href="structured-cabling.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-network-wired" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Structured Cabling & Fiber</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Cat6/Cat6A/Cat7, fiber optic, patch panels, cable management, Fluke testing, TIA/EIA certification.</p>
            </div>
          </div>
        </a>
      </div>

      <style>
        .service-card:hover {
          transform: translateY(-10px);
          box-shadow: 0 15px 40px rgba(0, 255, 153, 0.3) !important;
          background: linear-gradient(135deg, rgba(0, 255, 153, 0.05), rgba(0, 255, 153, 0.02)) !important;
        }

        .service-card:hover .service-icon-wrapper {
          background: linear-gradient(135deg, #00ff99, #00cc7a) !important;
          border-color: #00ff99 !important;
          transform: scale(1.1) rotate(5deg);
          box-shadow: 0 8px 25px rgba(0, 255, 153, 0.4);
        }

        .service-card:hover .service-icon-wrapper i {
          color: #0a0a0a !important;
          transform: scale(1.15);
        }

        .service-card:hover h5 {
          color: #00ff99 !important;
        }
      </style>


      <!-- Card 6: CCTV & Surveillance -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.1s; opacity:0; animation-fill-mode:forwards;">
        <a href="cctv-surveillance.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-video" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">CCTV & Surveillance</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Camera selection, site survey, PoE wiring, NVR setup, remote viewing setup (mobile/PC), maintenance contracts.</p>
            </div>
          </div>
        </a>
      </div>

      <!-- Card 7: Wi-Fi Surveys -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.4s; opacity:0; animation-fill-mode:forwards;">
        <a href="wifi-surveys-install.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-wifi" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Wi-Fi Surveys & Install</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Site survey, access point placement, UniFi/Omada setup, captive portal, guest Wi-Fi, heat mapping.</p>
            </div>
          </div>
        </a>
      </div>

      <style>
        .service-card:hover {
          transform: translateY(-10px);
          box-shadow: 0 15px 40px rgba(0, 255, 153, 0.3) !important;
          background: linear-gradient(135deg, rgba(0, 255, 153, 0.05), rgba(0, 255, 153, 0.02)) !important;
        }

        .service-card:hover .service-icon-wrapper {
          background: linear-gradient(135deg, #00ff99, #00cc7a) !important;
          border-color: #00ff99 !important;
          transform: scale(1.1) rotate(5deg);
          box-shadow: 0 8px 25px rgba(0, 255, 153, 0.4);
        }

        .service-card:hover .service-icon-wrapper i {
          color: #0a0a0a !important;
          transform: scale(1.15);
        }

        .service-card:hover h5 {
          color: #00ff99 !important;
        }
      </style>


      <!-- Card 8: Managed Services -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 1.4s; opacity:0; animation-fill-mode:forwards;">
        <a href="managed-services.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-cogs" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Managed Services</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">24/7 IT monitoring, patch management, asset management, helpdesk, proactive maintenance, SLA-driven.</p>
            </div>
          </div>
        </a>
      </div>


      <!-- Card 9: One-time Projects -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 1.5s; opacity:0; animation-fill-mode:forwards;">
        <a href="one-time-projects.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-project-diagram" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">One-Time Projects</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">System setup, migrations, network upgrades, security remediation, emergency recovery, audits.</p>
            </div>
          </div>
        </a>
      </div>


      <!-- Card 10: Software Installation -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 1.3s; opacity:0; animation-fill-mode:forwards;">
        <a href="software-installation.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-download" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Software Installation</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Business apps setup, OS upgrades, security software, remote deployment, license management.</p>
            </div>
          </div>
        </a>
      </div>


      <!-- Card 11: Remote Desktop Support -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 1.2s; opacity:0; animation-fill-mode:forwards;">
        <a href="remote-desktop-support.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-desktop" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Remote Desktop Support</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">On-demand troubleshooting, performance optimization, application assistance, multi-platform coverage.</p>
            </div>
          </div>
        </a>
      </div>


      <!-- Card 12: Cloud Solutions -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.7s; opacity:0; animation-fill-mode:forwards;">
        <a href="cloud-solutions.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-cloud" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Cloud Solutions</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Cloud migration, IaaS, SaaS integration, security, backup, disaster recovery, hybrid cloud configurations.</p>
            </div>
          </div>
        </a>
      </div>


      <!-- Card 13: Data Backup & Recovery -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 0.9s; opacity:0; animation-fill-mode:forwards;">
        <a href="data-backup-recovery.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-database" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Data Backup & Recovery</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Automated backups, disaster recovery, versioning, encryption, cloud/local storage, rapid restoration.</p>
            </div>
          </div>
        </a>
      </div>


      <!-- Card 14: Hardware Troubleshooting -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 1.1s; opacity:0; animation-fill-mode:forwards;">
        <a href="hardware-troubleshooting.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-tools" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Hardware Troubleshooting</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Device diagnostics, repairs, component replacement, performance issues, network equipment troubleshooting.</p>
            </div>
          </div>
        </a>
      </div>


      <!-- Card 15: Email & Communication Setup -->
      <div class="col-md-4" style="animation: fadeInUp 0.6s ease-out 1.0s; opacity:0; animation-fill-mode:forwards;">
        <a href="email-communication.php" style="text-decoration:none; display:block; height:100%;">
          <div class="service-card h-100 border-0 shadow-sm" style="border-radius:15px; cursor:pointer; transition: all 0.4s ease; background:#1a1a1d;">
            <div class="card-body text-center p-4">
              <div class="service-icon-wrapper" style="width:80px; height:80px; background:rgba(0,255,153,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:2px solid rgba(0,255,153,0.3); transition: all 0.4s ease;">
                <i class="fas fa-envelope" style="font-size:2rem; color:#00ff99; transition:transform 0.3s;"></i>
              </div>
              <h5 class="fw-bold mb-3" style="color:#fff; transition: color 0.3s;">Email & Communication</h5>
              <p style="color:#bbb; line-height:1.7; font-size:0.95rem;">Business email setup, Microsoft 365, Google Workspace, migration, spam protection, collaboration tools.</p>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- Schedule a Call Section (FULL ANIMATED) -->
<style>
  /* ============================================
   MOBILE-FIRST ULTRA-ANIMATED SCHEDULE SECTION
============================================ */

  @keyframes floatOrb {

    0%,
    100% {
      transform: translate(0, 0) scale(1);
    }

    50% {
      transform: translate(15px, -15px) scale(1.05);
    }
  }

  @keyframes pulseGlow {

    0%,
    100% {
      opacity: 0.2;
    }

    50% {
      opacity: 0.4;
    }
  }

  @keyframes borderRotate {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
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

  @keyframes bounceIn {
    0% {
      opacity: 0;
      transform: scale(0.3) translateY(30px);
    }

    50% {
      transform: scale(1.05) translateY(-5px);
    }

    100% {
      opacity: 1;
      transform: scale(1) translateY(0);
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
      box-shadow: 0 0 15px rgba(0, 255, 153, 0.4);
    }

    50% {
      transform: scale(1.08);
      box-shadow: 0 0 25px rgba(0, 255, 153, 0.7);
    }
  }

  .schedule-section {
    background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0f0f0f 100%);
    position: relative;
    overflow: hidden;
    padding: 60px 0;
  }

  /* Animated Background Elements */
  .geo-shape {
    position: absolute;
    opacity: 0.12;
    animation: floatOrb 12s infinite ease-in-out;
    border-radius: 50%;
  }

  .geo-shape-1 {
    top: 5%;
    left: -10%;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(0, 255, 153, 0.3) 0%, transparent 70%);
  }

  .geo-shape-2 {
    bottom: 10%;
    right: -15%;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(0, 191, 255, 0.3) 0%, transparent 70%);
    animation-delay: 1.5s;
  }

  .grid-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image:
      linear-gradient(rgba(0, 255, 153, 0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0, 255, 153, 0.03) 1px, transparent 1px);
    background-size: 40px 40px;
    animation: pulseGlow 4s infinite;
  }

  /* Main Card Container */
  .schedule-card {
    background: linear-gradient(145deg, rgba(24, 24, 27, 0.95), rgba(35, 39, 47, 0.92));
    border-radius: 25px;
    padding: 30px 20px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0, 255, 153, 0.15);
    animation: bounceIn 0.8s ease-out;
  }

  /* Rotating Border Effect */
  .schedule-card::before {
    content: '';
    position: absolute;
    top: -3px;
    left: -3px;
    right: -3px;
    bottom: -3px;
    background: conic-gradient(from 0deg, #00ff99, #00bfff, #00ff99);
    border-radius: 25px;
    z-index: -1;
    animation: borderRotate 6s linear infinite;
    filter: blur(8px);
  }

  .schedule-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(145deg, rgba(24, 24, 27, 0.98), rgba(35, 39, 47, 0.95));
    border-radius: 25px;
    z-index: -1;
  }

  /* Badge */
  .schedule-badge {
    display: inline-block;
    background: linear-gradient(90deg, #00ff99 0%, #00bfff 50%, #00ff99 100%);
    background-size: 200% 100%;
    padding: 10px 24px;
    border-radius: 50px;
    color: #0a0a0a;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-size: 0.75rem;
    animation: shimmerMove 3s linear infinite;
    box-shadow: 0 4px 15px rgba(0, 255, 153, 0.4);
  }

  /* Title */
  .schedule-title {
    font-size: 2rem;
    font-weight: 900;
    background: linear-gradient(90deg, #fff 0%, #00ff99 50%, #00bfff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 25px 0 15px 0;
    line-height: 1.2;
  }

  .schedule-subtitle {
    color: rgba(255, 255, 255, 0.75);
    font-size: 1rem;
    margin-bottom: 30px;
    line-height: 1.5;
  }

  /* Steps Container */
  .step-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin: 30px 0;
  }

  .step-box {
    background: linear-gradient(135deg, rgba(0, 255, 153, 0.06), rgba(0, 191, 255, 0.06));
    border-radius: 18px;
    padding: 20px;
    border: 1.5px solid rgba(0, 255, 153, 0.2);
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    animation: fadeInUp 0.6s ease-out;
    animation-fill-mode: forwards;
  }

  .step-box:nth-child(1) {
    animation-delay: 0.1s;
    opacity: 0;
  }

  .step-box:nth-child(2) {
    animation-delay: 0.2s;
    opacity: 0;
  }

  .step-box:nth-child(3) {
    animation-delay: 0.3s;
    opacity: 0;
  }

  .step-box:active {
    transform: scale(0.98);
  }

  .step-number {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #00ff99, #00bfff);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 900;
    color: #0a0a0a;
    margin-bottom: 15px;
    animation: numberPulse 2s infinite;
    box-shadow: 0 0 25px rgba(0, 255, 153, 0.5);
  }

  .step-title {
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 8px;
    line-height: 1.4;
  }

  .step-description {
    color: rgba(255, 255, 255, 0.65);
    font-size: 0.875rem;
    line-height: 1.5;
  }

  /* Mobile Calendar Widget */
  .calendar-widget {
    background: linear-gradient(145deg, rgba(18, 35, 40, 0.9), rgba(20, 40, 45, 0.95));
    border-radius: 25px;
    padding: 25px 20px;
    border: 2px solid rgba(0, 255, 153, 0.25);
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.4);
    margin-top: 30px;
    animation: fadeInUp 0.8s ease-out 0.4s;
    opacity: 0;
    animation-fill-mode: forwards;
  }

  .calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding: 0 10px;
  }

  .calendar-month {
    color: #00ff99;
    font-size: 1.3rem;
    font-weight: 800;
    text-shadow: 0 0 15px rgba(0, 255, 153, 0.5);
    letter-spacing: 1px;
  }

  .calendar-nav {
    background: rgba(0, 255, 153, 0.12);
    border: 1.5px solid rgba(0, 255, 153, 0.3);
    color: #00ff99;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
  }

  .calendar-nav:active {
    transform: scale(0.95);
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
    font-size: 0.75rem;
    font-weight: 600;
    text-align: center;
    padding: 8px 0;
  }

  .calendar-date {
    background: rgba(0, 255, 153, 0.08);
    color: rgba(255, 255, 255, 0.8);
    padding: 12px 8px;
    text-align: center;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s;
    border: 1px solid transparent;
  }

  .calendar-date:active {
    transform: scale(0.95);
  }

  .calendar-date.active {
    background: linear-gradient(135deg, #00ff99, #00bfff);
    color: #0a0a0a;
    font-weight: 800;
    box-shadow: 0 5px 20px rgba(0, 255, 153, 0.5);
    border-color: #00ff99;
  }

  .calendar-date.today {
    background: linear-gradient(135deg, #00ff99, #00bfff);
    color: #0a0a0a;
    font-weight: 800;
    box-shadow: 0 0 20px rgba(0, 255, 153, 0.6);
  }

  /* CTA Button */
  .cta-button {
    background: linear-gradient(135deg, #00ff99, #00bfff);
    color: #0a0a0a;
    padding: 16px 40px;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 700;
    border: none;
    cursor: pointer;
    width: 100%;
    margin-top: 30px;
    box-shadow: 0 8px 25px rgba(0, 255, 153, 0.4);
    transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    animation: fadeInUp 1s ease-out 0.5s;
    opacity: 0;
    animation-fill-mode: forwards;
  }

  .cta-button:active {
    transform: scale(0.97);
    box-shadow: 0 5px 15px rgba(0, 255, 153, 0.5);
  }

  .cta-button i {
    margin-right: 8px;
  }

  /* Tablet Responsive (768px - 1024px) */
  @media (min-width: 768px) {
    .schedule-section {
      padding: 70px 0;
    }

    .schedule-card {
      padding: 40px 30px;
    }

    .schedule-title {
      font-size: 2.5rem;
    }

    .step-container {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .calendar-widget {
      max-width: 500px;
      margin: 30px auto 0;
    }
  }

  /* Desktop Responsive (1024px+) */
  @media (min-width: 1024px) {
    .schedule-section {
      padding: 80px 0;
    }

    .schedule-card {
      padding: 50px;
    }

    .schedule-title {
      font-size: 3.5rem;
    }

    .step-box:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 20px 40px rgba(0, 255, 153, 0.25);
      border-color: #00ff99;
      background: linear-gradient(135deg, rgba(0, 255, 153, 0.12), rgba(0, 191, 255, 0.12));
    }

    .calendar-date:hover {
      background: linear-gradient(135deg, #00ff99, #00bfff);
      color: #0a0a0a;
      transform: scale(1.08);
      box-shadow: 0 5px 15px rgba(0, 255, 153, 0.4);
    }

    .cta-button:hover {
      transform: translateY(-3px) scale(1.03);
      box-shadow: 0 12px 35px rgba(0, 255, 153, 0.6);
    }
  }

  /* Extra Small Screens (< 375px) */
  @media (max-width: 374px) {
    .schedule-title {
      font-size: 1.75rem;
    }

    .calendar-date {
      padding: 10px 6px;
      font-size: 0.85rem;
    }

    .step-number {
      width: 45px;
      height: 45px;
      font-size: 20px;
    }
  }
</style>

<section class="schedule-section">
  <!-- Animated Background Elements -->
  <div class="geo-shape geo-shape-1"></div>
  <div class="geo-shape geo-shape-2"></div>
  <div class="grid-overlay"></div>

  <div class="container" style="position:relative; z-index:10;">
    <div class="schedule-card">
      <!-- Badge -->
      <span class="schedule-badge">
        <i class="fas fa-phone-alt"></i> SCHEDULE A CALL
      </span>

      <!-- Title -->
      <h2 class="schedule-title">Schedule A Call Today</h2>
      <p class="schedule-subtitle">
        Fix your meeting with us in 3 easy steps.
      </p>

      <!-- Steps -->
      <div class="step-container">
        <div class="step-box">
          <div class="step-number">1</div>
          <h5 class="step-title">Choose your preferred meeting schedule.</h5>
          <p class="step-description">Pick a date and time that works best for you.</p>
        </div>

        <div class="step-box">
          <div class="step-number">2</div>
          <h5 class="step-title">Dig deep into your unique challenges.</h5>
          <p class="step-description">Discuss your specific needs with our experts.</p>
        </div>

        <div class="step-box">
          <div class="step-number">3</div>
          <h5 class="step-title">Get IT recommendations for your business.</h5>
          <p class="step-description">Receive professional advice tailored to you.</p>
        </div>
      </div>

      <!-- ✅ INTERACTIVE CALENDAR WIDGET -->
      <div class="calendar-widget" id="calendarWidget">
        <div class="calendar-header">
          <button class="calendar-nav" id="prevMonth">
            <i class="fas fa-chevron-left"></i>
          </button>
          <div class="calendar-month" id="currentMonth">NOVEMBER 2025</div>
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
          <!-- Dates will be dynamically generated here -->
        </div>
      </div>

      <!-- CTA Button -->
      <a href="book-schedule.php" class="cta-button" style="display: block; text-align: center; text-decoration: none;">
        <i class="fas fa-calendar-check"></i> Book Your Schedule
      </a>
    </div>
  </div>
</section>

<script>
  // ============================================
  // INTERACTIVE CALENDAR WITH MONTH NAVIGATION
  // ============================================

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
      // Get DOM elements
      this.monthDisplay = document.getElementById('currentMonth');
      this.datesContainer = document.getElementById('calendarDates');
      this.prevBtn = document.getElementById('prevMonth');
      this.nextBtn = document.getElementById('nextMonth');

      // Add event listeners
      this.prevBtn.addEventListener('click', () => this.previousMonth());
      this.nextBtn.addEventListener('click', () => this.nextMonth());

      // Render initial calendar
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
      // Update month/year display
      const month = this.currentDate.getMonth();
      const year = this.currentDate.getFullYear();
      this.monthDisplay.textContent = `${this.monthNames[month]} ${year}`;

      // Clear previous dates
      this.datesContainer.innerHTML = '';

      // Get first day of month and total days
      const firstDay = new Date(year, month, 1).getDay();
      const daysInMonth = new Date(year, month + 1, 0).getDate();
      const daysInPrevMonth = new Date(year, month, 0).getDate();

      // Add previous month's trailing dates
      for (let i = firstDay - 1; i >= 0; i--) {
        const date = daysInPrevMonth - i;
        this.createDateElement(date, 'prev-month');
      }

      // Add current month's dates
      for (let date = 1; date <= daysInMonth; date++) {
        const isToday = this.isToday(date, month, year);
        this.createDateElement(date, 'current-month', isToday);
      }

      // Add next month's leading dates
      const totalCells = this.datesContainer.children.length;
      const remainingCells = 42 - totalCells; // 6 rows × 7 days
      for (let date = 1; date <= remainingCells; date++) {
        this.createDateElement(date, 'next-month');
      }
    }

    createDateElement(date, type, isToday = false) {
      const dateEl = document.createElement('div');
      dateEl.className = 'calendar-date';
      dateEl.textContent = date;

      if (type === 'prev-month' || type === 'next-month') {
        dateEl.style.opacity = '0.3';
        dateEl.style.cursor = 'default';
      }

      if (isToday) {
        dateEl.classList.add('today');
      }

      if (type === 'current-month') {
        dateEl.addEventListener('click', () => this.selectDate(date, dateEl));
      }

      this.datesContainer.appendChild(dateEl);
    }

    selectDate(date, element) {
      // Remove previous selection
      const prevSelected = this.datesContainer.querySelector('.calendar-date.active');
      if (prevSelected) {
        prevSelected.classList.remove('active');
      }

      // Add selection to clicked date
      element.classList.add('active');
      this.selectedDate = new Date(
        this.currentDate.getFullYear(),
        this.currentDate.getMonth(),
        date
      );

      console.log('Selected date:', this.selectedDate.toDateString());

      // You can add your booking logic here
      // For example: redirect to booking page with selected date
      // window.location.href = `/booking.php?date=${this.selectedDate.toISOString().split('T')[0]}`;
    }

    isToday(date, month, year) {
      return date === this.today.getDate() &&
        month === this.today.getMonth() &&
        year === this.today.getFullYear();
    }
  }

  // Initialize calendar when DOM is ready
  document.addEventListener('DOMContentLoaded', function() {
    new Calendar();
  });
</script>

<!-- Why Choose Us - Features Section -->
<style>
  @keyframes slideInLeft {
    from {
      opacity: 0;
      transform: translateX(-80px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes slideInRight {
    from {
      opacity: 0;
      transform: translateX(80px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @keyframes float {

    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-15px);
    }
  }

  @keyframes glow {

    0%,
    100% {
      box-shadow: 0 0 20px rgba(0, 255, 153, 0.3);
    }

    50% {
      box-shadow: 0 0 40px rgba(0, 255, 153, 0.6);
    }
  }

  .feature-row {
    position: relative;
    padding: 3rem 0;
    transition: all 0.5s ease;
  }

  .feature-row:hover {
    transform: scale(1.02);
  }

  .feature-image-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    transition: all 0.5s ease;
  }

  .feature-image-wrapper:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(0, 255, 153, 0.3), transparent);
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: 1;
    pointer-events: none;
  }

  .feature-image-wrapper:hover:before {
    opacity: 1;
  }

  .feature-image-wrapper img {
    transition: transform 0.5s ease;
    border-radius: 20px;
  }

  .feature-image-wrapper:hover img {
    transform: scale(1.1) rotate(2deg);
  }

  .feature-icon {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    background: rgba(0, 255, 153, 0.9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
    animation: float 3s infinite ease-in-out;
    box-shadow: 0 0 20px rgba(0, 255, 153, 0.6);
  }

  .feature-content {
    position: relative;
  }

  .feature-content:before {
    content: '';
    position: absolute;
    left: -30px;
    top: 0;
    width: 4px;
    height: 0;
    background: linear-gradient(180deg, #00ff99, #00bfff);
    border-radius: 10px;
    transition: height 0.5s ease;
  }

  .feature-row:hover .feature-content:before {
    height: 100%;
  }

  .feature-number {
    position: absolute;
    top: -20px;
    left: -50px;
    font-size: 8rem;
    font-weight: 900;
    color: rgba(0, 255, 153, 0.1);
    line-height: 1;
    z-index: 0;
  }

  .feature-badge {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(0, 255, 153, 0.15);
    border: 2px solid rgba(0, 255, 153, 0.3);
    border-radius: 25px;
    color: #00ff99;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 1rem;
    animation: glow 2s infinite;
  }

  .check-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    background: rgba(0, 255, 153, 0.2);
    border-radius: 50%;
    margin-right: 12px;
    border: 2px solid #00ff99;
  }
</style>

<!-- Why Choose Us - Features Section (HIGHLY ANIMATED) -->
<section class="py-5" style="background:#18181b; position:relative; overflow:hidden;">

  <!-- Animated Particles Background -->
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; pointer-events:none;">
    <div style="position:absolute; width:4px; height:4px; background:#00ff99; border-radius:50%; top:15%; left:10%; animation:float 8s infinite ease-in-out; opacity:0.3;"></div>
    <div style="position:absolute; width:3px; height:3px; background:#00bfff; border-radius:50%; top:60%; right:15%; animation:float 10s infinite ease-in-out 1s; opacity:0.3;"></div>
    <div style="position:absolute; width:5px; height:5px; background:#00ff99; border-radius:50%; bottom:20%; left:20%; animation:float 12s infinite ease-in-out 2s; opacity:0.3;"></div>
  </div>

  <div class="container" style="position:relative; z-index:1;">

    <!-- Section Header -->
    <div class="text-center mb-5" style="animation: fadeInUp 0.8s ease-out;">
      <span style="color:#00ff99; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 20px; background:rgba(0,255,153,0.1); border-radius:25px; margin-bottom:1rem;">
        <i class="fas fa-star" style="margin-right:8px;"></i>Why Choose Us
      </span>
      <h2 class="fw-bold" style="color:#fff; font-size:2.5rem; text-shadow:0 0 30px rgba(0,255,153,0.3);">Excellence in Every Service</h2>
      <div style="width:80px; height:4px; background:linear-gradient(90deg, transparent, #00ff99, transparent); margin:1rem auto;"></div>
    </div>

    <!-- Feature 1: Skilled IT Technicians -->
    <div class="feature-row row align-items-center mb-5" style="animation: slideInLeft 0.8s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
      <div class="col-md-6">
        <div class="feature-image-wrapper" style="position:relative;">
          <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800" alt="Skilled Team" class="img-fluid shadow-lg">
          <div class="feature-icon">
            <i class="fas fa-users" style="font-size:1.5rem; color:#18181b;"></i>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="feature-content" style="position:relative; padding-left:30px;">
          <span class="feature-number">01</span>
          <span class="feature-badge">
            <i class="fas fa-certificate" style="margin-right:8px;"></i>Certified Team
          </span>
          <h2 class="fw-bold mb-4" style="color:#fff; font-size:2rem; position:relative; z-index:1;">Skilled IT Technicians</h2>
          <p style="color:#bbb; line-height:1.8; font-size:1.05rem; margin-bottom:1.5rem;">At Hackers Haven IT Service, our IT experts have the right kind of skills to accomplish their duties.</p>
          <ul style="list-style:none; padding:0;">
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon">
                <i class="fas fa-check" style="color:#00ff99; font-size:0.85rem;"></i>
              </span>
              Certified professionals with 10+ years experience
            </li>
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon">
                <i class="fas fa-check" style="color:#00ff99; font-size:0.85rem;"></i>
              </span>
              Specialized in enterprise IT infrastructure
            </li>
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon">
                <i class="fas fa-check" style="color:#00ff99; font-size:0.85rem;"></i>
              </span>
              24/7 support from dedicated engineers
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Feature 2: Time Saving -->
    <div class="feature-row row align-items-center mb-5" style="animation: slideInRight 0.8s ease-out 0.4s; opacity:0; animation-fill-mode:forwards;">
      <div class="col-md-6 order-md-2">
        <div class="feature-image-wrapper" style="position:relative;">
          <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=800" alt="Time Saving" class="img-fluid shadow-lg">
          <div class="feature-icon">
            <i class="fas fa-clock" style="font-size:1.5rem; color:#18181b;"></i>
          </div>
        </div>
      </div>
      <div class="col-md-6 order-md-1">
        <div class="feature-content" style="position:relative; padding-left:30px;">
          <span class="feature-number">02</span>
          <span class="feature-badge" style="background:rgba(0,191,255,0.15); border-color:rgba(0,191,255,0.3); color:#00bfff;">
            <i class="fas fa-bolt" style="margin-right:8px;"></i>Fast Response
          </span>
          <h2 class="fw-bold mb-4" style="color:#fff; font-size:2rem; position:relative; z-index:1;">Time Saving</h2>
          <p style="color:#bbb; line-height:1.8; font-size:1.05rem; margin-bottom:1.5rem;">Spend more time ensuring your customers are satisfied and scaling your business.</p>
          <ul style="list-style:none; padding:0;">
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(0,191,255,0.2); border-color:#00bfff;">
                <i class="fas fa-check" style="color:#00bfff; font-size:0.85rem;"></i>
              </span>
              Rapid deployment & quick resolutions
            </li>
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(0,191,255,0.2); border-color:#00bfff;">
                <i class="fas fa-check" style="color:#00bfff; font-size:0.85rem;"></i>
              </span>
              Automated monitoring & alerts
            </li>
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(0,191,255,0.2); border-color:#00bfff;">
                <i class="fas fa-check" style="color:#00bfff; font-size:0.85rem;"></i>
              </span>
              Streamlined IT operations
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Feature 3: Increase Productivity -->
    <div class="feature-row row align-items-center mb-5" style="animation: slideInLeft 0.8s ease-out 0.6s; opacity:0; animation-fill-mode:forwards;">
      <div class="col-md-6">
        <div class="feature-image-wrapper" style="position:relative;">
          <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800" alt="Increase Productivity" class="img-fluid shadow-lg">
          <div class="feature-icon" style="background:rgba(255,0,110,0.9);">
            <i class="fas fa-chart-line" style="font-size:1.5rem; color:#fff;"></i>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="feature-content" style="position:relative; padding-left:30px;">
          <span class="feature-number">03</span>
          <span class="feature-badge" style="background:rgba(255,0,110,0.15); border-color:rgba(255,0,110,0.3); color:#ff006e;">
            <i class="fas fa-rocket" style="margin-right:8px;"></i>Performance Boost
          </span>
          <h2 class="fw-bold mb-4" style="color:#fff; font-size:2rem; position:relative; z-index:1;">Increase Productivity</h2>
          <p style="color:#bbb; line-height:1.8; font-size:1.05rem; margin-bottom:1.5rem;">Let outsourced IT take care of your tech needs while you spend time on your business.</p>
          <ul style="list-style:none; padding:0;">
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(255,0,110,0.2); border-color:#ff006e;">
                <i class="fas fa-check" style="color:#ff006e; font-size:0.85rem;"></i>
              </span>
              Focus on core business operations
            </li>
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(255,0,110,0.2); border-color:#ff006e;">
                <i class="fas fa-check" style="color:#ff006e; font-size:0.85rem;"></i>
              </span>
              Minimize downtime & disruptions
            </li>
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(255,0,110,0.2); border-color:#ff006e;">
                <i class="fas fa-check" style="color:#ff006e; font-size:0.85rem;"></i>
              </span>
              Optimize system performance
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Feature 4: Peace of Mind -->
    <div class="feature-row row align-items-center" style="animation: slideInRight 0.8s ease-out 0.8s; opacity:0; animation-fill-mode:forwards;">
      <div class="col-md-6 order-md-2">
        <div class="feature-image-wrapper" style="position:relative;">
          <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?w=800" alt="Peace of Mind" class="img-fluid shadow-lg">
          <div class="feature-icon" style="background:rgba(138,43,226,0.9);">
            <i class="fas fa-shield-alt" style="font-size:1.5rem; color:#fff;"></i>
          </div>
        </div>
      </div>
      <div class="col-md-6 order-md-1">
        <div class="feature-content" style="position:relative; padding-left:30px;">
          <span class="feature-number">04</span>
          <span class="feature-badge" style="background:rgba(138,43,226,0.15); border-color:rgba(138,43,226,0.3); color:#8a2be2;">
            <i class="fas fa-lock" style="margin-right:8px;"></i>Secured
          </span>
          <h2 class="fw-bold mb-4" style="color:#fff; font-size:2rem; position:relative; z-index:1;">Enjoy Peace of Mind</h2>
          <p style="color:#bbb; line-height:1.8; font-size:1.05rem; margin-bottom:1.5rem;">Enjoy the peace of mind knowing that you're better protected against cyber threats.</p>
          <ul style="list-style:none; padding:0;">
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(138,43,226,0.2); border-color:#8a2be2;">
                <i class="fas fa-check" style="color:#8a2be2; font-size:0.85rem;"></i>
              </span>
              Advanced threat detection & prevention
            </li>
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(138,43,226,0.2); border-color:#8a2be2;">
                <i class="fas fa-check" style="color:#8a2be2; font-size:0.85rem;"></i>
              </span>
              Regular security audits & updates
            </li>
            <li style="color:#ddd; margin-bottom:10px; display:flex; align-items:center;">
              <span class="check-icon" style="background:rgba(138,43,226,0.2); border-color:#8a2be2;">
                <i class="fas fa-check" style="color:#8a2be2; font-size:0.85rem;"></i>
              </span>
              Comprehensive backup & disaster recovery
            </li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- Elite AMC Plan Section -->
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

  @keyframes priceGlow {

    0%,
    100% {
      text-shadow: 0 0 20px rgba(0, 255, 153, 0.5);
    }

    50% {
      text-shadow: 0 0 40px rgba(0, 255, 153, 0.8), 0 0 60px rgba(0, 255, 153, 0.6);
    }
  }

  @keyframes iconFloat {

    0%,
    100% {
      transform: translateY(0) rotate(0deg);
    }

    50% {
      transform: translateY(-10px) rotate(5deg);
    }
  }

  @keyframes shimmer {
    0% {
      background-position: -200% center;
    }

    100% {
      background-position: 200% center;
    }
  }

  .amc-card {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    border: 2px solid rgba(0, 255, 153, 0.1);
  }

  .amc-card:before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, #00ff99, #00bfff, #00ff99);
    border-radius: 15px;
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: -1;
  }

  .amc-card:hover:before {
    opacity: 0.5;
  }

  .amc-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 255, 153, 0.3);
    border-color: rgba(0, 255, 153, 0.5);
  }

  .amc-icon-wrapper {
    transition: all 0.4s ease;
  }

  .amc-card:hover .amc-icon-wrapper {
    animation: iconFloat 2s infinite;
    background: rgba(0, 255, 153, 0.3);
  }

  .amc-card:hover .amc-icon-wrapper i {
    transform: scale(1.2);
  }

  .benefit-icon {
    transition: all 0.3s ease;
  }

  .benefit-icon:hover {
    transform: scale(1.3) rotate(360deg);
  }

  .benefit-item {
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .benefit-item:hover {
    transform: translateY(-5px);
  }

  .benefit-item:hover .benefit-icon {
    color: #fff;
    text-shadow: 0 0 20px rgba(0, 255, 153, 0.8);
  }

  .check-item {
    transition: all 0.2s ease;
  }

  .check-item:hover {
    transform: translateX(10px);
    color: #00ff99 !important;
  }

  .check-item i {
    transition: transform 0.2s ease;
  }

  .check-item:hover i {
    transform: scale(1.3);
  }
</style>

<!-- AMC Plan Section (HIGHLY ANIMATED) -->
<section class="py-5" style="background:#18181b; position:relative; overflow:hidden;">

  <!-- Animated Background Gradient -->
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; background: radial-gradient(circle at 20% 50%, rgba(0,255,153,0.05) 0%, transparent 50%), radial-gradient(circle at 80% 50%, rgba(0,191,255,0.05) 0%, transparent 50%); animation:shimmer 10s infinite; pointer-events:none;"></div>

  <div class="container" style="position:relative; z-index:1;">

    <!-- Header -->
    <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
      <span class="badge bg-warning mb-3" style="font-size:1rem; padding:12px 25px; text-transform:uppercase; letter-spacing:2px; animation:shimmer 3s infinite; background: linear-gradient(90deg, #ffc107, #ff9800, #ffc107); background-size: 200% auto; border-radius:30px; box-shadow:0 5px 20px rgba(255,193,7,0.3);">
        🛡️ Premium Support
      </span>
      <h2 class="fw-bold mt-3" style="color:#fff; font-size:2.5rem; text-shadow:0 0 30px rgba(0,255,153,0.3);">Elite IT & Networking AMC Plan</h2>
      <h3 class="fw-bold mb-3" style="color:#00ff99; font-size:2.5rem; animation:priceGlow 2s infinite;">₹50,000 <span style="font-size:1.2rem; color:#bbb;">/ Month</span></h3>
      <p style="color:#ddd; max-width:800px; margin:0 auto; font-size:1.1rem;">Complete IT Infrastructure Protection Plan — A one-stop Annual Maintenance Contract for your entire technology ecosystem</p>
      <div style="width:100px; height:4px; background:linear-gradient(90deg, transparent, #00ff99, transparent); margin:1.5rem auto;"></div>
    </div>

    <!-- What's Included Grid -->
    <div class="row g-4 mb-5">

      <!-- Card 1: IT Support -->
      <div class="col-md-6" style="animation: fadeInUp 0.6s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
        <div class="amc-card card border-0 h-100" style="background:linear-gradient(135deg, #23272f 0%, #2a2a2a 100%); border-radius:15px; padding:2rem;">
          <div class="d-flex align-items-center mb-3">
            <div class="amc-icon-wrapper" style="width:60px; height:60px; background:rgba(0,255,153,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-right:1rem; border:2px solid rgba(0,255,153,0.3);">
              <i class="fas fa-laptop-code" style="font-size:1.8rem; color:#00ff99; transition:transform 0.3s;"></i>
            </div>
            <h4 class="fw-bold mb-0" style="color:#fff;">IT Support & Maintenance</h4>
          </div>
          <ul style="color:#bbb; line-height:2; list-style:none; padding-left:0;">
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px;"></i> Unlimited software & OS troubleshooting</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px;"></i> OS installation, updates & driver management</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px;"></i> Data backup & recovery assistance</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px;"></i> Antivirus & firewall protection setup</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px;"></i> System performance optimization</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00ff99; margin-right:10px;"></i> Monthly health audits with reports</li>
          </ul>
        </div>
      </div>

      <!-- Card 2: Networking -->
      <div class="col-md-6" style="animation: fadeInUp 0.6s ease-out 0.3s; opacity:0; animation-fill-mode:forwards;">
        <div class="amc-card card border-0 h-100" style="background:linear-gradient(135deg, #23272f 0%, #2a2a2a 100%); border-radius:15px; padding:2rem;">
          <div class="d-flex align-items-center mb-3">
            <div class="amc-icon-wrapper" style="width:60px; height:60px; background:rgba(0,191,255,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-right:1rem; border:2px solid rgba(0,191,255,0.3);">
              <i class="fas fa-network-wired" style="font-size:1.8rem; color:#00bfff; transition:transform 0.3s;"></i>
            </div>
            <h4 class="fw-bold mb-0" style="color:#fff;">Networking & Server Support</h4>
          </div>
          <ul style="color:#bbb; line-height:2; list-style:none; padding-left:0;">
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00bfff; margin-right:10px;"></i> LAN, WAN, VLAN setup & configuration</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00bfff; margin-right:10px;"></i> Router, switch & firewall maintenance</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00bfff; margin-right:10px;"></i> Internet connectivity troubleshooting</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00bfff; margin-right:10px;"></i> Server installation & monitoring</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00bfff; margin-right:10px;"></i> Quarterly network security audits</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#00bfff; margin-right:10px;"></i> Cloud storage, VPN & remote access</li>
          </ul>
        </div>
      </div>

      <!-- Card 3: CCTV -->
      <div class="col-md-6" style="animation: fadeInUp 0.6s ease-out 0.4s; opacity:0; animation-fill-mode:forwards;">
        <div class="amc-card card border-0 h-100" style="background:linear-gradient(135deg, #23272f 0%, #2a2a2a 100%); border-radius:15px; padding:2rem;">
          <div class="d-flex align-items-center mb-3">
            <div class="amc-icon-wrapper" style="width:60px; height:60px; background:rgba(255,0,110,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-right:1rem; border:2px solid rgba(255,0,110,0.3);">
              <i class="fas fa-video" style="font-size:1.8rem; color:#ff006e; transition:transform 0.3s;"></i>
            </div>
            <h4 class="fw-bold mb-0" style="color:#fff;">CCTV & Surveillance Solutions</h4>
          </div>
          <ul style="color:#bbb; line-height:2; list-style:none; padding-left:0;">
            <li class="check-item"><i class="fas fa-check-circle" style="color:#ff006e; margin-right:10px;"></i> New CCTV installation & setup</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#ff006e; margin-right:10px;"></i> DVR/NVR configuration with remote access</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#ff006e; margin-right:10px;"></i> Regular camera & cable health checks</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#ff006e; margin-right:10px;"></i> Data storage & video backup setup</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#ff006e; margin-right:10px;"></i> 24/7 remote monitoring support</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#ff006e; margin-right:10px;"></i> Night vision & motion detection setup</li>
          </ul>
        </div>
      </div>

      <!-- Card 4: Hardware -->
      <div class="col-md-6" style="animation: fadeInUp 0.6s ease-out 0.5s; opacity:0; animation-fill-mode:forwards;">
        <div class="amc-card card border-0 h-100" style="background:linear-gradient(135deg, #23272f 0%, #2a2a2a 100%); border-radius:15px; padding:2rem;">
          <div class="d-flex align-items-center mb-3">
            <div class="amc-icon-wrapper" style="width:60px; height:60px; background:rgba(138,43,226,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-right:1rem; border:2px solid rgba(138,43,226,0.3);">
              <i class="fas fa-tools" style="font-size:1.8rem; color:#8a2be2; transition:transform 0.3s;"></i>
            </div>
            <h4 class="fw-bold mb-0" style="color:#fff;">Hardware & AMC Services</h4>
          </div>
          <ul style="color:#bbb; line-height:2; list-style:none; padding-left:0;">
            <li class="check-item"><i class="fas fa-check-circle" style="color:#8a2be2; margin-right:10px;"></i> Preventive maintenance (every month)</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#8a2be2; margin-right:10px;"></i> Unlimited onsite & remote support</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#8a2be2; margin-right:10px;"></i> Dedicated network engineer assigned</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#8a2be2; margin-right:10px;"></i> Hardware repair/replacement assistance</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#8a2be2; margin-right:10px;"></i> Inventory & IT asset tracking</li>
            <li class="check-item"><i class="fas fa-check-circle" style="color:#8a2be2; margin-right:10px;"></i> Emergency visits — no extra charge</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Premium Benefits -->
    <div class="card border-0 mb-5" style="background:linear-gradient(135deg, #23272f 0%, #2a2a2a 100%); border-radius:20px; padding:3rem; border:2px solid rgba(0,255,153,0.2); animation: fadeInUp 0.6s ease-out 0.6s; opacity:0; animation-fill-mode:forwards;">
      <h3 class="fw-bold text-center mb-4" style="color:#00ff99; text-shadow:0 0 20px rgba(0,255,153,0.3);">⚙️ Additional Premium Benefits</h3>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="benefit-item text-center" style="padding:1.5rem; background:rgba(0,255,153,0.05); border-radius:15px; border:1px solid rgba(0,255,153,0.1);">
            <i class="benefit-icon fas fa-search" style="font-size:2.5rem; color:#00ff99; margin-bottom:1rem; display:block;"></i>
            <h5 style="color:#fff; font-weight:600;">Free IT Infrastructure Audit</h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="benefit-item text-center" style="padding:1.5rem; background:rgba(0,191,255,0.05); border-radius:15px; border:1px solid rgba(0,191,255,0.1);">
            <i class="benefit-icon fas fa-clock" style="font-size:2.5rem; color:#00bfff; margin-bottom:1rem; display:block;"></i>
            <h5 style="color:#fff; font-weight:600;">Priority 6-Hour Response Time</h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="benefit-item text-center" style="padding:1.5rem; background:rgba(255,0,110,0.05); border-radius:15px; border:1px solid rgba(255,0,110,0.1);">
            <i class="benefit-icon fas fa-headset" style="font-size:2.5rem; color:#ff006e; margin-bottom:1rem; display:block;"></i>
            <h5 style="color:#fff; font-weight:600;">Dedicated WhatsApp & Phone Support</h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="benefit-item text-center" style="padding:1.5rem; background:rgba(138,43,226,0.05); border-radius:15px; border:1px solid rgba(138,43,226,0.1);">
            <i class="benefit-icon fas fa-file-alt" style="font-size:2.5rem; color:#8a2be2; margin-bottom:1rem; display:block;"></i>
            <h5 style="color:#fff; font-weight:600;">Monthly Maintenance Reports</h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="benefit-item text-center" style="padding:1.5rem; background:rgba(0,255,153,0.05); border-radius:15px; border:1px solid rgba(0,255,153,0.1);">
            <i class="benefit-icon fas fa-percentage" style="font-size:2.5rem; color:#00ff99; margin-bottom:1rem; display:block;"></i>
            <h5 style="color:#fff; font-weight:600;">Discounted Rates on Upgrades</h5>
          </div>
        </div>
        <div class="col-md-4">
          <div class="benefit-item text-center" style="padding:1.5rem; background:rgba(0,191,255,0.05); border-radius:15px; border:1px solid rgba(0,191,255,0.1);">
            <i class="benefit-icon fas fa-shield-alt" style="font-size:2.5rem; color:#00bfff; margin-bottom:1rem; display:block;"></i>
            <h5 style="color:#fff; font-weight:600;">10% Renewal Discount</h5>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- Contract Details Table -->
<div class="mb-5" style="background:linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%); border-radius:20px; padding:3rem; box-shadow:0 8px 32px rgba(0,255,153,0.1); border:2px solid rgba(0,255,153,0.2); transition:all 0.4s ease; position:relative; overflow:hidden;"
  onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 40px rgba(0,255,153,0.25)'; this.style.borderColor='rgba(0,255,153,0.5)';"
  onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(0,255,153,0.1)'; this.style.borderColor='rgba(0,255,153,0.2)';">

  <!-- Animated Background Effect -->
  <div style="position:absolute; top:-50%; right:-50%; width:200%; height:200%; background:radial-gradient(circle, rgba(0,255,153,0.05) 0%, transparent 70%); animation:rotate 20s linear infinite; pointer-events:none;"></div>

  <style>
    @keyframes rotate {
      from {
        transform: rotate(0deg);
      }

      to {
        transform: rotate(360deg);
      }
    }

    .contract-row {
      border-bottom: 1px solid rgba(0, 255, 153, 0.1);
      transition: all 0.3s ease;
    }

    .contract-row:hover {
      background: rgba(0, 255, 153, 0.05);
      border-left: 3px solid #00ff99;
      padding-left: 12px;
    }

    .contract-row:last-child {
      border-bottom: none;
    }
  </style>

  <div style="position:relative; z-index:1;">
    <h3 class="fw-bold text-center mb-4" style="color:#00ff99; text-shadow:0 0 20px rgba(0,255,153,0.5); font-size:1.8rem;">
      <i class="fas fa-file-contract" style="margin-right:10px;"></i>Contract Details
    </h3>

    <div class="table-responsive">
      <table style="width:100%; color:#ddd; border-collapse:collapse;">
        <tbody>
          <tr class="contract-row">
            <td style="padding:18px 15px; font-weight:600; color:#fff; font-size:1.05rem;">
              <i class="fas fa-calendar-alt" style="color:#00ff99; margin-right:10px;"></i>Duration
            </td>
            <td style="padding:18px 15px; font-size:1.05rem;">1 Year</td>
          </tr>
          <tr class="contract-row">
            <td style="padding:18px 15px; font-weight:600; color:#fff; font-size:1.05rem;">
              <i class="fas fa-clock" style="color:#00ff99; margin-right:10px;"></i>Response Time
            </td>
            <td style="padding:18px 15px; font-size:1.05rem;">Within 6 Hours</td>
          </tr>
          <tr class="contract-row">
            <td style="padding:18px 15px; font-weight:600; color:#fff; font-size:1.05rem;">
              <i class="fas fa-headset" style="color:#00ff99; margin-right:10px;"></i>Support Type
            </td>
            <td style="padding:18px 15px; font-size:1.05rem;">Onsite + Remote</td>
          </tr>
          <tr class="contract-row">
            <td style="padding:18px 15px; font-weight:600; color:#fff; font-size:1.05rem;">
              <i class="fas fa-user-tie" style="color:#00ff99; margin-right:10px;"></i>Technician
            </td>
            <td style="padding:18px 15px; font-size:1.05rem;">Dedicated Engineer</td>
          </tr>
          <tr class="contract-row">
            <td style="padding:18px 15px; font-weight:600; color:#fff; font-size:1.05rem;">
              <i class="fas fa-percentage" style="color:#00ff99; margin-right:10px;"></i>Renewal Discount
            </td>
            <td style="padding:18px 15px; font-size:1.05rem;">10%</td>
          </tr>
          <tr class="contract-row">
            <td style="padding:18px 15px; font-weight:600; color:#fff; font-size:1.05rem;">
              <i class="fas fa-shield-alt" style="color:#00ff99; margin-right:10px;"></i>AMC Type
            </td>
            <td style="padding:18px 15px; font-size:1.05rem;">Comprehensive (Parts + Labor + Support)</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>


<!-- Ideal For -->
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

  @keyframes pulse {

    0%,
    100% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.05);
    }
  }

  @keyframes countUp {
    from {
      opacity: 0;
      transform: scale(0.5);
    }

    to {
      opacity: 1;
      transform: scale(1);
    }
  }

  @keyframes shimmer {
    0% {
      background-position: -200% center;
    }

    100% {
      background-position: 200% center;
    }
  }

  .ideal-card {
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    cursor: pointer;
    border: 2px solid rgba(0, 255, 153, 0.1);
  }

  .ideal-card:hover {
    transform: translateY(-10px) scale(1.05);
    background: linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%) !important;
    border-color: rgba(0, 255, 153, 0.5);
    box-shadow: 0 15px 40px rgba(0, 255, 153, 0.3);
  }

  .ideal-card i {
    transition: all 0.3s ease;
  }

  .ideal-card:hover i {
    transform: scale(1.3) rotate(360deg);
    color: #fff !important;
    text-shadow: 0 0 20px rgba(0, 255, 153, 0.8);
  }

  .cta-btn {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
  }

  .cta-btn:before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .cta-btn:hover:before {
    width: 400px;
    height: 400px;
  }

  .cta-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 255, 153, 0.5);
  }

  .pricing-card {
    transition: all 0.4s ease;
    border: 2px solid rgba(0, 255, 153, 0.1);
  }

  .pricing-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 20px 50px rgba(0, 255, 153, 0.3);
    border-color: rgba(0, 255, 153, 0.5);
  }

  .stat-card {
    transition: all 0.3s ease;
    cursor: pointer;
  }

  .stat-card:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 15px 40px rgba(0, 255, 153, 0.3);
  }

  .stat-card h2 {
    animation: countUp 0.8s ease-out;
  }

  .country-card {
    transition: all 0.5s ease;
    cursor: pointer;
  }

  .country-card:hover {
    transform: scale(1.05);
    box-shadow: 0 20px 50px rgba(0, 255, 153, 0.4);
  }

  .country-card:hover img {
    transform: scale(1.1);
    opacity: 0.3 !important;
  }

  .accordion-button {
    transition: all 0.3s ease;
  }

  .accordion-button:not(.collapsed) {
    background: linear-gradient(90deg, rgba(0, 255, 153, 0.2), transparent) !important;
    box-shadow: 0 0 20px rgba(0, 255, 153, 0.2);
  }
</style>

<!-- Ideal For Section (ANIMATED) -->
<div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out 0.7s; opacity:0; animation-fill-mode:forwards;">
  <h3 class="fw-bold mb-4" style="color:#fff; font-size:2rem; text-shadow:0 0 20px rgba(0,255,153,0.3);">💼 Ideal For</h3>
  <div class="row g-3">
    <div class="col-md-4" style="animation: fadeInUp 0.5s ease-out 0.8s; opacity:0; animation-fill-mode:forwards;">
      <div class="ideal-card card border-0" style="background:#1e1e1e; border-radius:12px; padding:1.5rem;">
        <i class="fas fa-building" style="font-size:2.5rem; color:#00ff99; margin-bottom:0.5rem; display:block;"></i>
        <h5 style="color:#fff; font-weight:600;">IT Companies & Data Centers</h5>
      </div>
    </div>
    <div class="col-md-4" style="animation: fadeInUp 0.5s ease-out 0.9s; opacity:0; animation-fill-mode:forwards;">
      <div class="ideal-card card border-0" style="background:#1e1e1e; border-radius:12px; padding:1.5rem;">
        <i class="fas fa-hospital" style="font-size:2.5rem; color:#00bfff; margin-bottom:0.5rem; display:block;"></i>
        <h5 style="color:#fff; font-weight:600;">Hospitals & Clinics</h5>
      </div>
    </div>
    <div class="col-md-4" style="animation: fadeInUp 0.5s ease-out 1.0s; opacity:0; animation-fill-mode:forwards;">
      <div class="ideal-card card border-0" style="background:#1e1e1e; border-radius:12px; padding:1.5rem;">
        <i class="fas fa-school" style="font-size:2.5rem; color:#ff006e; margin-bottom:0.5rem; display:block;"></i>
        <h5 style="color:#fff; font-weight:600;">Schools & Universities</h5>
      </div>
    </div>
    <div class="col-md-4" style="animation: fadeInUp 0.5s ease-out 1.1s; opacity:0; animation-fill-mode:forwards;">
      <div class="ideal-card card border-0" style="background:#1e1e1e; border-radius:12px; padding:1.5rem;">
        <i class="fas fa-store" style="font-size:2.5rem; color:#8a2be2; margin-bottom:0.5rem; display:block;"></i>
        <h5 style="color:#fff; font-weight:600;">Malls, Hotels & Corporates</h5>
      </div>
    </div>
    <div class="col-md-4" style="animation: fadeInUp 0.5s ease-out 1.2s; opacity:0; animation-fill-mode:forwards;">
      <div class="ideal-card card border-0" style="background:#1e1e1e; border-radius:12px; padding:1.5rem;">
        <i class="fas fa-lock" style="font-size:2.5rem; color:#ff9800; margin-bottom:0.5rem; display:block;"></i>
        <h5 style="color:#fff; font-weight:600;">High-Security Environments</h5>
      </div>
    </div>
  </div>
</div>

<!-- CTA Section (ANIMATED) -->
<div class="text-center" style="animation: fadeInUp 0.6s ease-out 1.3s; opacity:0; animation-fill-mode:forwards;">
  <h3 class="fw-bold mb-4" style="color:#fff; font-size:2rem; text-shadow:0 0 20px rgba(0,255,153,0.3);">Ready to Protect Your IT Infrastructure?</h3>
  <a href="get-amc-quote.php" class="cta-btn btn btn-success btn-lg mx-2 mb-3" style="padding:15px 40px; font-size:1.2rem; border-radius:30px; position:relative; z-index:1;">
    <i class="fas fa-clipboard-list" style="margin-right:10px;"></i>Get AMC Quote
  </a>
  <a href="https://wa.me/917666349952?text=Hi, I need AMC Plan details" target="_blank" class="cta-btn btn btn-outline-success btn-lg mx-2 mb-3" style="padding:15px 40px; font-size:1.2rem; border-radius:30px; position:relative; z-index:1; border-width:2px;">
    <i class="fab fa-whatsapp" style="margin-right:10px;"></i>WhatsApp Now
  </a>
</div>


<!-- Pricing Section (ANIMATED) -->
<section class="py-5" style="background:#18181b; position:relative; overflow:hidden;">
  <div style="position:absolute; top:0; left:0; width:100%; height:100%; background:radial-gradient(circle at 30% 50%, rgba(0,255,153,0.05) 0%, transparent 60%); pointer-events:none;"></div>

  <div class="container" style="position:relative; z-index:1;">
    <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
      <span style="color:#00ff99; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 20px; background:rgba(0,255,153,0.1); border-radius:25px; margin-bottom:1rem;">
        <i class="fas fa-tag" style="margin-right:8px;"></i>Pricing
      </span>
      <h2 class="fw-bold mt-3" style="color:#fff; font-size:2.5rem; text-shadow:0 0 30px rgba(0,255,153,0.3);">Service Packages</h2>
      <div style="width:80px; height:4px; background:linear-gradient(90deg, transparent, #00ff99, transparent); margin:1rem auto;"></div>
    </div>

    <div class="row g-4 justify-content-center">
      <!-- Basic Plan -->
      <section class="pricing-section py-5">
        <div class="container">
          <div class="row g-4 justify-content-center">

            <!-- ========================================
           BASIC PLAN
      ======================================== -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
              <div class="pricing-card h-100" data-plan="basic">
                <div class="card-body p-4 text-center">
                  <!-- Icon -->
                  <div class="pricing-icon">
                    <i class="fas fa-rocket"></i>
                  </div>

                  <!-- Plan Name -->
                  <h5 class="pricing-title">Basic</h5>

                  <!-- Price -->
                  <h2 class="pricing-price">Contact for Quote</h2>

                  <!-- Description -->
                  <p class="pricing-description">
                    Single-site CCTV (up to 4 cams) / small office LAN setup. One-time install + 30 days support.
                  </p>

                  <!-- CTA Button -->
                  <a href="quote-basic.php" class="btn btn-outline-success w-100">
                    <i class="fas fa-paper-plane me-2"></i> Get Quote
                  </a>
                </div>
              </div>
            </div>

            <!-- ========================================
           PRO PLAN (MOST POPULAR)
      ======================================== -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
              <div class="pricing-card h-100" data-plan="pro">
                <!-- Most Popular Badge -->
                <div class="badge-popular">
                  <span>MOST POPULAR</span>
                </div>

                <div class="card-body p-4 text-center">
                  <!-- Icon -->
                  <div class="pricing-icon">
                    <i class="fas fa-star"></i>
                  </div>

                  <!-- Plan Name -->
                  <h5 class="pricing-title">Pro</h5>

                  <!-- Price -->
                  <h2 class="pricing-price">Contact for Quote</h2>

                  <!-- Description -->
                  <p class="pricing-description">
                    CCTV up to 16 cams + NVR, basic server + 3-month support, remote monitoring included.
                  </p>

                  <!-- CTA Button -->
                  <a href="quote-pro.php" class="btn btn-success w-100">
                    <i class="fas fa-paper-plane me-2"></i> Get Quote
                  </a>
                </div>
              </div>
            </div>

            <!-- ========================================
           MANAGED PLAN
      ======================================== -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
              <div class="pricing-card h-100" data-plan="managed">
                <div class="card-body p-4 text-center">
                  <!-- Icon -->
                  <div class="pricing-icon managed-icon">
                    <i class="fas fa-shield-alt"></i>
                  </div>

                  <!-- Plan Name -->
                  <h5 class="pricing-title managed-title">Managed</h5>

                  <!-- Price -->
                  <h2 class="pricing-price">Monthly Fee</h2>

                  <!-- Description -->
                  <p class="pricing-description">
                    24/7 monitoring, monthly patching, weekly backup, SLA response time, priority support.
                  </p>

                  <!-- CTA Button -->
                  <a href="quote-managed.php" class="btn btn-outline-info w-100">
                    <i class="fas fa-paper-plane me-2"></i> Get Quote
                  </a>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>

      <style>
        /* ============================================
     PRICING SECTION STYLES
  ============================================ */

        .pricing-section {
          background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
          padding: 5rem 0;
        }

        /* ============================================
     PRICING CARD BASE STYLES
  ============================================ */

        .pricing-card {
          background: linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%);
          border-radius: 20px;
          border: 2px solid rgba(0, 255, 153, 0.2);
          position: relative;
          overflow: visible;
          transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
          min-height: 480px;
          display: flex;
          flex-direction: column;
          box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .pricing-card .card-body {
          flex: 1;
          display: flex;
          flex-direction: column;
          padding: 2.5rem 2rem;
          overflow: hidden;
          border-radius: 20px;
        }

        /* Hover Effect */
        .pricing-card:hover {
          transform: translateY(-10px) scale(1.02);
          box-shadow: 0 20px 40px rgba(0, 255, 153, 0.2);
          border-color: rgba(0, 255, 153, 0.4);
        }

        /* Glowing Border Animation */
        .pricing-card::before {
          content: '';
          position: absolute;
          top: -50%;
          left: -50%;
          width: 200%;
          height: 200%;
          background: conic-gradient(from 0deg,
              transparent,
              rgba(0, 255, 153, 0.1),
              transparent 30%);
          animation: rotateBorder 6s linear infinite;
          opacity: 0;
          transition: opacity 0.3s;
          pointer-events: none;
        }

        .pricing-card:hover::before {
          opacity: 1;
        }

        @keyframes rotateBorder {
          100% {
            transform: rotate(360deg);
          }
        }

        /* ============================================
     BASIC CARD - PURPLE THEME
  ============================================ */

        [data-plan="basic"] {
          border: 2px solid rgba(147, 51, 234, 0.3);
        }

        [data-plan="basic"]:hover {
          border-color: rgba(147, 51, 234, 0.6);
          box-shadow: 0 20px 40px rgba(147, 51, 234, 0.3);
        }

        [data-plan="basic"]::before {
          background: conic-gradient(from 0deg,
              transparent,
              rgba(147, 51, 234, 0.15),
              transparent 30%);
        }

        [data-plan="basic"] .pricing-icon {
          background: rgba(147, 51, 234, 0.15);
          border-color: rgba(147, 51, 234, 0.3);
        }

        [data-plan="basic"] .pricing-icon i {
          color: #9333ea;
        }

        [data-plan="basic"]:hover .pricing-icon {
          box-shadow: 0 0 25px rgba(147, 51, 234, 0.4);
        }

        [data-plan="basic"]:hover .pricing-icon i {
          color: #a855f7;
        }

        [data-plan="basic"] .pricing-title {
          color: #9333ea;
        }

        /* ============================================
     PRO CARD - GREEN THEME (MOST POPULAR)
  ============================================ */

        [data-plan="pro"] {
          transform: scale(1.05);
          border: 3px solid #00ff99;
          box-shadow: 0 10px 30px rgba(0, 255, 153, 0.3);
          z-index: 2;
          overflow: visible;
          margin-top: 30px;
        }

        [data-plan="pro"]:hover {
          transform: translateY(-10px) scale(1.07);
          box-shadow: 0 25px 50px rgba(0, 255, 153, 0.4);
        }

        [data-plan="pro"]::before {
          background: conic-gradient(from 0deg,
              transparent,
              rgba(0, 255, 153, 0.1),
              transparent 30%);
        }

        [data-plan="pro"] .pricing-icon {
          background: rgba(0, 255, 153, 0.2);
          border-color: #00ff99;
          border-width: 3px;
        }

        [data-plan="pro"] .pricing-icon i {
          color: #00ff99;
        }

        [data-plan="pro"]:hover .pricing-icon {
          box-shadow: 0 0 25px rgba(0, 255, 153, 0.4);
        }

        [data-plan="pro"]:hover .pricing-icon i {
          color: #00ffcc;
        }

        [data-plan="pro"] .pricing-title {
          color: #00ff99;
        }

        /* ============================================
     MOST POPULAR BADGE
  ============================================ */

        .badge-popular {
          position: absolute;
          top: -12px;
          left: 50%;
          transform: translateX(-50%);
          background: linear-gradient(135deg, #00ff99, #00cc77);
          padding: 0;
          border-radius: 20px;
          box-shadow: 0 4px 15px rgba(0, 255, 153, 0.5);
          animation: badgePulse 2s ease-in-out infinite;
          z-index: 20;
          overflow: hidden;
          white-space: nowrap;
        }

        .badge-popular::before {
          content: '';
          position: absolute;
          top: 0;
          left: -100%;
          width: 100%;
          height: 100%;
          background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
          animation: badgeShine 3s infinite;
        }

        .badge-popular span {
          display: block;
          padding: 8px 24px;
          color: #0a0a0a;
          font-size: 0.85rem;
          font-weight: 700;
          text-transform: uppercase;
          letter-spacing: 1px;
          position: relative;
          z-index: 1;
        }

        @keyframes badgePulse {

          0%,
          100% {
            transform: translateX(-50%) scale(1);
            box-shadow: 0 4px 15px rgba(0, 255, 153, 0.5);
          }

          50% {
            transform: translateX(-50%) scale(1.05);
            box-shadow: 0 6px 25px rgba(0, 255, 153, 0.7);
          }
        }

        @keyframes badgeShine {
          0% {
            left: -100%;
          }

          100% {
            left: 100%;
          }
        }

        /* ============================================
     MANAGED CARD - BLUE THEME
  ============================================ */

        [data-plan="managed"] {
          border: 2px solid rgba(0, 191, 255, 0.3);
        }

        [data-plan="managed"]:hover {
          border-color: rgba(0, 191, 255, 0.6);
          box-shadow: 0 20px 40px rgba(0, 191, 255, 0.3);
        }

        [data-plan="managed"]::before {
          background: conic-gradient(from 0deg,
              transparent,
              rgba(0, 191, 255, 0.15),
              transparent 30%);
        }

        [data-plan="managed"] .pricing-icon {
          background: rgba(0, 191, 255, 0.15);
          border-color: rgba(0, 191, 255, 0.3);
        }

        [data-plan="managed"] .pricing-icon i {
          color: #00bfff;
        }

        [data-plan="managed"]:hover .pricing-icon {
          box-shadow: 0 0 25px rgba(0, 191, 255, 0.4);
        }

        [data-plan="managed"]:hover .pricing-icon i {
          color: #38d9ff;
        }

        [data-plan="managed"] .pricing-title {
          color: #00bfff;
        }

        /* ============================================
     ICON CONTAINER
  ============================================ */

        .pricing-icon {
          width: 70px;
          height: 70px;
          background: rgba(0, 255, 153, 0.15);
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          margin: 0 auto 1.5rem;
          border: 2px solid rgba(0, 255, 153, 0.3);
          transition: all 0.4s ease;
          position: relative;
          z-index: 1;
        }

        .pricing-card:hover .pricing-icon {
          transform: rotate(360deg) scale(1.15);
        }

        .pricing-icon i {
          font-size: 1.8rem;
          transition: all 0.3s ease;
        }

        /* ============================================
     TEXT STYLES
  ============================================ */

        .pricing-title {
          font-size: 1.6rem;
          font-weight: 700;
          margin-bottom: 1.2rem;
          text-transform: uppercase;
          letter-spacing: 1px;
          position: relative;
          z-index: 1;
        }

        .pricing-price {
          color: #fff;
          font-size: 1.9rem;
          font-weight: 700;
          margin-bottom: 1.5rem;
          position: relative;
          z-index: 1;
        }

        .pricing-description {
          color: #bbb;
          line-height: 1.8;
          min-height: 100px;
          margin-bottom: auto;
          font-size: 1rem;
          position: relative;
          z-index: 1;
          flex: 1;
        }

        /* ============================================
     CTA BUTTONS
  ============================================ */

        .pricing-card .btn {
          border-radius: 30px;
          padding: 14px 24px;
          font-weight: 700;
          font-size: 1rem;
          text-transform: uppercase;
          letter-spacing: 0.5px;
          transition: all 0.3s ease;
          position: relative;
          z-index: 1;
          overflow: hidden;
          margin-top: 1.5rem;
        }

        /* Basic Button - Purple */
        [data-plan="basic"] .btn-outline-success {
          border: 2px solid #9333ea;
          color: #9333ea;
          background: transparent;
        }

        [data-plan="basic"] .btn-outline-success:hover {
          background: #9333ea;
          color: #0a0a0a;
          box-shadow: 0 6px 25px rgba(147, 51, 234, 0.4);
          transform: translateY(-3px);
        }

        /* Pro Button - Green */
        [data-plan="pro"] .btn-success {
          background: linear-gradient(135deg, #00ff99, #00cc77);
          color: #0a0a0a;
          border: none;
          box-shadow: 0 4px 15px rgba(0, 255, 153, 0.3);
        }

        [data-plan="pro"] .btn-success:hover {
          background: linear-gradient(135deg, #00ffcc, #00ff99);
          box-shadow: 0 6px 25px rgba(0, 255, 153, 0.5);
          transform: translateY(-3px);
        }

        /* Managed Button - Blue */
        [data-plan="managed"] .btn-outline-info {
          border: 2px solid #00bfff;
          color: #00bfff;
          background: transparent;
        }

        [data-plan="managed"] .btn-outline-info:hover {
          background: #00bfff;
          color: #0a0a0a;
          box-shadow: 0 6px 25px rgba(0, 191, 255, 0.4);
          transform: translateY(-3px);
        }

        /* Button Ripple Effect */
        .pricing-card .btn::before {
          content: '';
          position: absolute;
          top: 50%;
          left: 50%;
          width: 0;
          height: 0;
          border-radius: 50%;
          background: rgba(255, 255, 255, 0.3);
          transform: translate(-50%, -50%);
          transition: width 0.6s ease, height 0.6s ease;
        }

        .pricing-card .btn:hover::before {
          width: 300px;
          height: 300px;
        }

        /* ============================================
     RESPONSIVE DESIGN
  ============================================ */

        @media (max-width: 768px) {
          [data-plan="pro"] {
            transform: scale(1);
            margin-top: 30px;
          }

          .pricing-card {
            margin-bottom: 2rem;
            min-height: 450px;
          }

          .badge-popular {
            top: -10px;
          }

          .badge-popular span {
            padding: 6px 18px;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
          }

          .pricing-icon {
            width: 60px;
            height: 60px;
          }

          .pricing-icon i {
            font-size: 1.5rem;
          }

          .pricing-title {
            font-size: 1.4rem;
          }

          .pricing-price {
            font-size: 1.6rem;
          }

          .pricing-description {
            min-height: 90px;
            font-size: 0.95rem;
          }

          .pricing-card .btn {
            padding: 12px 20px;
            font-size: 0.95rem;
          }
        }

        /* ============================================
     TEAM SECTION STYLES
  ============================================ */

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

        @keyframes float {

          0%,
          100% {
            transform: translateY(0);
          }

          50% {
            transform: translateY(-10px);
          }
        }

        @keyframes glow {

          0%,
          100% {
            box-shadow: 0 0 15px rgba(0, 255, 153, 0.6);
          }

          50% {
            box-shadow: 0 0 30px rgba(0, 255, 153, 1), 0 0 50px rgba(0, 255, 153, 0.5);
          }
        }

        .team-card {
          transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
          position: relative;
          overflow: hidden;
          border: 2px solid rgba(0, 255, 153, 0.1);
        }

        .team-card:before {
          content: '';
          position: absolute;
          top: -50%;
          left: -50%;
          width: 200%;
          height: 200%;
          background: radial-gradient(circle, rgba(0, 255, 153, 0.1) 0%, transparent 70%);
          opacity: 0;
          transition: opacity 0.5s ease;
          animation: rotate 10s linear infinite;
          pointer-events: none;
        }

        @keyframes rotate {
          from {
            transform: rotate(0deg);
          }

          to {
            transform: rotate(360deg);
          }
        }

        .team-card:hover:before {
          opacity: 1;
        }

        .team-card:hover {
          transform: translateY(-20px) scale(1.05);
          box-shadow: 0 25px 50px rgba(0, 255, 153, 0.4);
          border-color: rgba(0, 255, 153, 0.6);
          background: linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%) !important;
        }

        .team-img-wrapper {
          position: relative;
          display: inline-block;
          transition: all 0.5s ease;
        }

        .team-img-wrapper:after {
          content: '';
          position: absolute;
          top: 50%;
          left: 50%;
          width: 100%;
          height: 100%;
          border-radius: 50%;
          border: 3px solid rgba(0, 255, 153, 0.5);
          transform: translate(-50%, -50%) scale(1.2);
          opacity: 0;
          transition: all 0.5s ease;
        }

        .team-card:hover .team-img-wrapper:after {
          opacity: 1;
          transform: translate(-50%, -50%) scale(1.3);
        }

        .team-card:hover .team-img-wrapper img {
          animation: glow 2s infinite;
          transform: scale(1.1);
        }

        .team-img-wrapper img {
          transition: transform 0.5s ease;
        }

        .team-role {
          position: relative;
          display: inline-block;
          padding: 8px 20px;
          background: rgba(0, 255, 153, 0.1);
          border-radius: 20px;
          border: 1px solid rgba(0, 255, 153, 0.3);
          transition: all 0.3s ease;
        }

        .team-card:hover .team-role {
          background: rgba(0, 255, 153, 0.2);
          border-color: rgba(0, 255, 153, 0.5);
          box-shadow: 0 0 20px rgba(0, 255, 153, 0.3);
        }

        .team-social {
          position: absolute;
          bottom: 20px;
          left: 50%;
          transform: translateX(-50%);
          opacity: 0;
          transition: all 0.5s ease;
        }

        .team-card:hover .team-social {
          opacity: 1;
          bottom: 30px;
        }

        .social-icon {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          width: 40px;
          height: 40px;
          background: rgba(0, 255, 153, 0.15);
          border-radius: 50%;
          margin: 0 5px;
          transition: all 0.3s ease;
          border: 2px solid rgba(0, 255, 153, 0.3);
        }

        .social-icon:hover {
          background: rgba(0, 255, 153, 0.3);
          transform: translateY(-5px) rotate(360deg);
          box-shadow: 0 5px 15px rgba(0, 255, 153, 0.5);
        }
      </style>

      <!-- Our Team Section -->
      <style>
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

        @keyframes float {

          0%,
          100% {
            transform: translateY(0);
          }

          50% {
            transform: translateY(-10px);
          }
        }

        @keyframes glow {

          0%,
          100% {
            box-shadow: 0 0 15px rgba(0, 255, 153, 0.6);
          }

          50% {
            box-shadow: 0 0 30px rgba(0, 255, 153, 1), 0 0 50px rgba(0, 255, 153, 0.5);
          }
        }

        .team-card {
          transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
          position: relative;
          overflow: hidden;
          border: 2px solid rgba(0, 255, 153, 0.1);
        }

        .team-card:before {
          content: '';
          position: absolute;
          top: -50%;
          left: -50%;
          width: 200%;
          height: 200%;
          background: radial-gradient(circle, rgba(0, 255, 153, 0.1) 0%, transparent 70%);
          opacity: 0;
          transition: opacity 0.5s ease;
          animation: rotate 10s linear infinite;
        }

        @keyframes rotate {
          from {
            transform: rotate(0deg);
          }

          to {
            transform: rotate(360deg);
          }
        }

        .team-card:hover:before {
          opacity: 1;
        }

        .team-card:hover {
          transform: translateY(-20px) scale(1.05);
          box-shadow: 0 25px 50px rgba(0, 255, 153, 0.4);
          border-color: rgba(0, 255, 153, 0.6);
          background: linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%) !important;
        }

        .team-img-wrapper {
          position: relative;
          display: inline-block;
          transition: all 0.5s ease;
        }

        .team-img-wrapper:after {
          content: '';
          position: absolute;
          top: 50%;
          left: 50%;
          width: 100%;
          height: 100%;
          border-radius: 50%;
          border: 3px solid rgba(0, 255, 153, 0.5);
          transform: translate(-50%, -50%) scale(1.2);
          opacity: 0;
          transition: all 0.5s ease;
        }

        .team-card:hover .team-img-wrapper:after {
          opacity: 1;
          transform: translate(-50%, -50%) scale(1.3);
        }

        .team-card:hover .team-img-wrapper img {
          animation: glow 2s infinite;
          transform: scale(1.1);
        }

        .team-img-wrapper img {
          transition: transform 0.5s ease;
        }

        .team-role {
          position: relative;
          display: inline-block;
          padding: 8px 20px;
          background: rgba(0, 255, 153, 0.1);
          border-radius: 20px;
          border: 1px solid rgba(0, 255, 153, 0.3);
          transition: all 0.3s ease;
        }

        .team-card:hover .team-role {
          background: rgba(0, 255, 153, 0.2);
          border-color: rgba(0, 255, 153, 0.5);
          box-shadow: 0 0 20px rgba(0, 255, 153, 0.3);
        }

        .team-social {
          position: absolute;
          bottom: 20px;
          left: 50%;
          transform: translateX(-50%);
          opacity: 0;
          transition: all 0.5s ease;
        }

        .team-card:hover .team-social {
          opacity: 1;
          bottom: 30px;
        }

        .social-icon {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          width: 40px;
          height: 40px;
          background: rgba(0, 255, 153, 0.15);
          border-radius: 50%;
          margin: 0 5px;
          transition: all 0.3s ease;
          border: 2px solid rgba(0, 255, 153, 0.3);
        }

        .social-icon:hover {
          background: rgba(0, 255, 153, 0.3);
          transform: translateY(-5px) rotate(360deg);
          box-shadow: 0 5px 15px rgba(0, 255, 153, 0.5);
        }
      </style>

      <!-- Our Team Section (HIGHLY ANIMATED) -->
      <section id="our-team" class="py-5" style="background:#18181b; position:relative; overflow:hidden;">

        <!-- Animated Particles Background -->
        <div style="position:absolute; top:0; left:0; width:100%; height:100%; pointer-events:none;">
          <div style="position:absolute; width:4px; height:4px; background:#00ff99; border-radius:50%; top:20%; left:15%; animation:float 6s infinite ease-in-out; opacity:0.3;"></div>
          <div style="position:absolute; width:3px; height:3px; background:#00bfff; border-radius:50%; top:70%; right:20%; animation:float 8s infinite ease-in-out 1s; opacity:0.3;"></div>
          <div style="position:absolute; width:5px; height:5px; background:#ff006e; border-radius:50%; bottom:30%; left:25%; animation:float 10s infinite ease-in-out 2s; opacity:0.3;"></div>
        </div>

        <div class="container" style="position:relative; z-index:1;">
          <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
            <span style="color:#00ff99; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 20px; background:rgba(0,255,153,0.1); border-radius:25px; margin-bottom:1rem;">
              <i class="fas fa-users" style="margin-right:8px;"></i>Meet Our Team
            </span>
            <h2 class="section-title fw-bold" style="color:#fff; font-size:2.5rem; text-shadow:0 0 30px rgba(0,255,153,0.3);">Our Team</h2>
            <div style="width:80px; height:4px; background:linear-gradient(90deg, transparent, #00ff99, transparent); margin:1rem auto;"></div>
            <p style="color:#ddd; max-width:600px; margin:0 auto; font-size:1.1rem;">Meet the dedicated professionals behind Hackers Haven</p>
          </div>

          <div class="row g-4 justify-content-center row-cols-1 row-cols-md-2 row-cols-lg-4">

            <!-- Team Member 1: Lilesh -->
            <div class="col">
              <a href="users/profile1.php" style="text-decoration:none;color:inherit;display:block;">
                <div class="team-card card h-100 shadow border-0 text-center" style="background:#1e1e1e;padding:30px;border-radius:20px;position:relative;min-height:400px;">
                  <div class="team-img-wrapper" style="margin:0 auto 1.5rem;">
                    <img src="https://ik.imagekit.io/jm2wcecir/WhatsApp%20Image%202024-11-14%20at%2013.00.45_f17ae3e9.jpg?updatedAt=1750934507595" class="rounded-circle" alt="LILESH PURUSHOTTAM NIMKAR" style="width:160px;height:160px;object-fit:cover;border:4px solid #00ff99;box-shadow:0 0 15px rgba(0,255,153,0.6);" />
                    <div style="position:absolute;top:10px;right:10px;width:20px;height:20px;background:#00ff99;border-radius:50%;border:3px solid #1e1e1e;animation:pulse 2s infinite;"></div>
                  </div>
                  <div class="card-body" style="position:relative;z-index:1;">
                    <h5 class="card-title" style="font-weight:700;color:#00ff99;font-size:1.3rem;margin-bottom:0.5rem;">LILESH PURUSHOTTAM NIMKAR</h5>
                    <div class="team-role" style="margin-bottom:1rem;">
                      <i class="fas fa-crown" style="margin-right:5px;color:#ffc107;"></i>
                      <span style="font-weight:600;color:#bbb;">FOUNDER</span>
                    </div>
                    <p style="color:#888;font-size:0.9rem;line-height:1.6;">Leading Hackers Haven with vision and expertise in cybersecurity and IT infrastructure.</p>
                  </div>
                  <div class="team-social">
                    <a href="#" class="social-icon" style="text-decoration:none;"><i class="fab fa-linkedin" style="color:#00ff99;font-size:1.2rem;"></i></a>
                    <a href="#" class="social-icon" style="text-decoration:none;"><i class="fab fa-twitter" style="color:#00ff99;font-size:1.2rem;"></i></a>
                    <a href="#" class="social-icon" style="text-decoration:none;"><i class="fas fa-envelope" style="color:#00ff99;font-size:1.2rem;"></i></a>
                  </div>
                </div>
              </a>
            </div>

            <!-- Team Member 2: Shriya -->
            <div class="col">
              <a href="users/profile2.php" style="text-decoration:none;color:inherit;display:block;">
                <div class="team-card card h-100 shadow border-0 text-center" style="background:#1e1e1e;padding:30px;border-radius:20px;position:relative;min-height:400px;border-color:rgba(0,191,255,0.1);">
                  <div class="team-img-wrapper" style="margin:0 auto 1.5rem;">
                    <img src="https://ik.imagekit.io/jm2wcecir/IMG_20251031_021250.jpg?updatedAt=1761857008199" class="rounded-circle" alt="SHRIYA NITIN DIXIT" style="width:160px;height:160px;object-fit:cover;object-position:center top;border:4px solid #00bfff;box-shadow:0 0 15px rgba(0,191,255,0.6);" />
                    <div style="position:absolute;top:10px;right:10px;width:20px;height:20px;background:#00bfff;border-radius:50%;border:3px solid #1e1e1e;animation:pulse 2s infinite;"></div>
                  </div>
                  <div class="card-body" style="position:relative;z-index:1;">
                    <h5 class="card-title" style="font-weight:700;color:#00bfff;font-size:1.3rem;margin-bottom:0.5rem;">SHRIYA NITIN DIXIT</h5>
                    <div class="team-role" style="margin-bottom:1rem;background:rgba(0,191,255,0.1);border-color:rgba(0,191,255,0.3);">
                      <i class="fas fa-user-tie" style="margin-right:5px;color:#00bfff;"></i>
                      <span style="font-weight:600;color:#bbb;">OPERATION HEAD</span>
                    </div>
                    <p style="color:#888;font-size:0.9rem;line-height:1.6;">Co-leading strategic initiatives at Hackers Haven, building innovative tech solutions.</p>
                  </div>
                  <div class="team-social">
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(0,191,255,0.15);border-color:rgba(0,191,255,0.3);"><i class="fab fa-linkedin" style="color:#00bfff;font-size:1.2rem;"></i></a>
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(0,191,255,0.15);border-color:rgba(0,191,255,0.3);"><i class="fab fa-twitter" style="color:#00bfff;font-size:1.2rem;"></i></a>
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(0,191,255,0.15);border-color:rgba(0,191,255,0.3);"><i class="fas fa-envelope" style="color:#00bfff;font-size:1.2rem;"></i></a>
                  </div>
                </div>
              </a>
            </div>

            <!-- Team Member 3: Nafees -->
            <div class="col">
              <a href="users/profile3.php" style="text-decoration:none;color:inherit;display:block;">
                <div class="team-card card h-100 shadow border-0 text-center" style="background:#1e1e1e;padding:30px;border-radius:20px;position:relative;min-height:400px;border-color:rgba(255,0,110,0.1);">
                  <div class="team-img-wrapper" style="margin:0 auto 1.5rem;">
                    <img src="https://ik.imagekit.io/jm2wcecir/Gemini_Generated_Image_io2pabio2pabio2p%20(1).png?updatedAt=1761849301504" class="rounded-circle" alt="MD NAFEES" style="width:160px;height:160px;object-fit:cover;border:4px solid #ff006e;box-shadow:0 0 15px rgba(255,0,110,0.6);" />
                    <div style="position:absolute;top:10px;right:10px;width:20px;height:20px;background:#ff006e;border-radius:50%;border:3px solid #1e1e1e;animation:pulse 2s infinite;"></div>
                  </div>
                  <div class="card-body" style="position:relative;z-index:1;">
                    <h5 class="card-title" style="font-weight:700;color:#ff006e;font-size:1.3rem;margin-bottom:0.5rem;">MD NAFEES</h5>
                    <div class="team-role" style="margin-bottom:1rem;background:rgba(255,0,110,0.1);border-color:rgba(255,0,110,0.3);">
                      <i class="fas fa-network-wired" style="margin-right:5px;color:#ff006e;"></i>
                      <span style="font-weight:600;color:#bbb;">NETWORKING HEAD</span>
                    </div>
                    <p style="color:#888;font-size:0.9rem;line-height:1.6;">Expert in Networking & AMC services, ensuring seamless IT operations and maintenance.</p>
                  </div>
                  <div class="team-social">
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(255,0,110,0.15);border-color:rgba(255,0,110,0.3);"><i class="fab fa-linkedin" style="color:#ff006e;font-size:1.2rem;"></i></a>
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(255,0,110,0.15);border-color:rgba(255,0,110,0.3);"><i class="fab fa-twitter" style="color:#ff006e;font-size:1.2rem;"></i></a>
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(255,0,110,0.15);border-color:rgba(255,0,110,0.3);"><i class="fas fa-envelope" style="color:#ff006e;font-size:1.2rem;"></i></a>
                  </div>
                </div>
              </a>
            </div>

            <!-- Team Member 4: Hameed  -->
            <div class="col">
              <a href="users/profile4.php" style="text-decoration:none;color:inherit;display:block;">
                <div class="team-card card h-100 shadow border-0 text-center" style="background:#111b1c;padding:30px;border-radius:20px;position:relative;min-height:400px;border-color:rgba(0,255,195,0.45);">
                  <div class="team-img-wrapper" style="margin:0 auto 1.5rem;position:relative;">
                    <img src="https://ik.imagekit.io/jm2wcecir/hamid%20profile.png" class="rounded-circle" alt="SYED ABDUL HAMEED" style="width:160px;height:160px;object-fit:cover;object-position:center top;border:4px solid #00ffc3;box-shadow:0 0 15px rgba(0,255,195,0.9);" />
                    <div style="position:absolute;top:10px;right:10px;width:20px;height:20px;background:#00ffc3;border-radius:50%;border:3px solid #111b1c;animation:pulse 2s infinite;"></div>
                  </div>
                  <div class="card-body" style="position:relative;z-index:1;">
                    <h5 class="card-title" style="font-weight:700;color:#00ffc3;font-size:1.3rem;margin-bottom:0.5rem;">SYED ABDUL HAMEED</h5>
                    <div class="team-role" style="margin-bottom:1rem;padding:6px 12px;background:rgba(0,255,195,0.10);border-radius:999px;border:1px solid rgba(0,255,195,0.55);display:inline-block;">
                      <i class="fas fa-headset" style="margin-right:6px;color:#00ffc3;"></i>
                      <span style="font-weight:600;color:#e4fffb;">TECHNICAL HEAD</span>
                    </div>
                    <p style="color:#888;font-size:0.9rem;line-height:1.6;">Network and IT support specialist at Hackers Haven, handling hardware, OS installs, and secure network setups for smooth operations.</p>
                  </div>
                  <div class="team-social">
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(0,255,195,0.16);border-color:rgba(0,255,195,0.4);"><i class="fab fa-linkedin" style="color:#00ffc3;font-size:1.2rem;"></i></a>
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(0,255,195,0.16);border-color:rgba(0,255,195,0.4);"><i class="fab fa-twitter" style="color:#00ffc3;font-size:1.2rem;"></i></a>
                    <a href="#" class="social-icon" style="text-decoration:none;background:rgba(0,255,195,0.16);border-color:rgba(0,255,195,0.4);"><i class="fas fa-envelope" style="color:#00ffc3;font-size:1.2rem;"></i></a>
                  </div>
                </div>
              </a>
            </div>

          </div>



        </div>
    </div>
</section>

<!-- Stats Section (ANIMATED) -->
<section class="py-5" style="background:#23272f;">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-3" style="animation: fadeInUp 0.5s ease-out 0.1s; opacity:0; animation-fill-mode:forwards;">
        <div class="stat-card card border-0 h-100" style="background:linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%); border-radius:15px; padding:2rem; border:2px solid rgba(0,255,153,0.1);">
          <div style="color:#00ff99; font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:1rem; font-weight:600;">Reviewed On</div>
          <div style="background:rgba(0,255,153,0.1); padding:1rem; border-radius:10px; margin-bottom:1rem;">
            <i class="fas fa-star" style="color:#00ff99; font-size:2rem;"></i>
          </div>
          <div style="color:#ff9500; margin-bottom:0.5rem;">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
          <div style="color:#fff; font-weight:600;">115 REVIEWS</div>
        </div>
      </div>

      <div class="col-md-3" style="animation: fadeInUp 0.5s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
        <div class="stat-card card border-0 h-100" style="background:linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%); border-radius:15px; padding:2rem; border:2px solid rgba(0,191,255,0.1);">
          <div style="color:#00bfff; font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:1rem; font-weight:600;">Experience</div>
          <h2 class="fw-bold mb-0" style="color:#00bfff; font-size:4rem; text-shadow:0 0 30px rgba(0,191,255,0.5);">10+</h2>
          <p style="color:#bbb; margin-top:0.5rem; font-weight:600;">Years</p>
        </div>
      </div>

      <div class="col-md-3" style="animation: fadeInUp 0.5s ease-out 0.3s; opacity:0; animation-fill-mode:forwards;">
        <div class="stat-card card border-0 h-100" style="background:linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%); border-radius:15px; padding:2rem; border:2px solid rgba(255,0,110,0.1);">
          <div style="color:#ff006e; font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:1rem; font-weight:600;">Customer Satisfaction</div>
          <h2 class="fw-bold mb-0" style="color:#ff006e; font-size:4rem; text-shadow:0 0 30px rgba(255,0,110,0.5);">98%</h2>
        </div>
      </div>

      <div class="col-md-3" style="animation: fadeInUp 0.5s ease-out 0.4s; opacity:0; animation-fill-mode:forwards;">
        <div class="stat-card card border-0 h-100" style="background:linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%); border-radius:15px; padding:2rem; border:2px solid rgba(0,255,153,0.1);">
          <div style="color:#00ff99; font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:1rem; font-weight:600;">Projects Done</div>
          <h2 class="fw-bold mb-0" style="color:#00ff99; font-size:4rem; text-shadow:0 0 30px rgba(0,255,153,0.5);">500+</h2>
        </div>
      </div>

      <div class="col-md-3" style="animation: fadeInUp 0.5s ease-out 0.5s; opacity:0; animation-fill-mode:forwards;">
        <div class="stat-card card border-0 h-100" style="background:linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%); border-radius:15px; padding:2rem; border:2px solid rgba(138,43,226,0.1);">
          <div style="color:#8a2be2; font-size:0.85rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:1rem; font-weight:600;">Average Response Time</div>
          <h2 class="fw-bold mb-0" style="color:#8a2be2; font-size:4rem; text-shadow:0 0 30px rgba(138,43,226,0.5);">24h</h2>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================
     TESTIMONIALS SECTION - INFINITE SCROLL
============================================ -->

<style>
  /* ============================================
   TESTIMONIALS SECTION STYLES
============================================ */

  .testimonials-section {
    background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
    padding: 80px 0;
    position: relative;
    overflow: hidden;
  }

  /* Animated Grid Background */
  .testimonials-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image:
      linear-gradient(rgba(0, 255, 153, 0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0, 255, 153, 0.03) 1px, transparent 1px);
    background-size: 50px 50px;
    z-index: 0;
    pointer-events: none;
    animation: gridMove 20s linear infinite;
  }

  @keyframes gridMove {
    0% {
      transform: translate(0, 0);
    }

    100% {
      transform: translate(50px, 50px);
    }
  }

  .testimonials-container {
    position: relative;
    z-index: 1;
  }

  /* Header */
  .testimonials-header {
    text-align: center;
    margin-bottom: 60px;
    animation: fadeInUp 0.8s ease-out;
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

  .testimonials-badge {
    display: inline-block;
    background: linear-gradient(135deg, #00ff99, #00bfff);
    color: #0a0a0a;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 2px;
    margin-bottom: 20px;
    box-shadow: 0 4px 20px rgba(0, 255, 153, 0.4);
    animation: pulse 2s infinite;
  }

  @keyframes pulse {

    0%,
    100% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.05);
    }
  }

  .testimonials-title {
    font-size: 3rem;
    font-weight: 900;
    background: linear-gradient(90deg, #fff 0%, #00ff99 50%, #00bfff 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
    font-family: 'Orbitron', sans-serif;
  }

  .testimonials-subtitle {
    color: rgba(255, 255, 255, 0.7);
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
  }

  /* Infinite Scroll Container */
  .testimonials-track-wrapper {
    position: relative;
    overflow: hidden;
    margin: 50px 0;
    padding: 20px 0;
  }

  .testimonials-track {
    display: flex;
    gap: 30px;
    animation: scrollTestimonials 40s linear infinite;
    width: max-content;
  }

  /* Pause on hover */
  .testimonials-track:hover {
    animation-play-state: paused;
  }

  @keyframes scrollTestimonials {
    0% {
      transform: translateX(0);
    }

    100% {
      transform: translateX(-50%);
    }
  }

  /* Testimonial Card */
  .testimonial-card {
    background: linear-gradient(145deg, rgba(24, 24, 27, 0.95), rgba(35, 39, 47, 0.92));
    border-radius: 20px;
    padding: 30px;
    width: 450px;
    flex-shrink: 0;
    position: relative;
    border: 2px solid rgba(0, 255, 153, 0.2);
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
  }

  .testimonial-card:hover {
    transform: translateY(-10px) scale(1.03);
    border-color: #00ff99;
    box-shadow: 0 20px 50px rgba(0, 255, 153, 0.3);
  }

  /* Rotating Border on Hover */
  .testimonial-card::before {
    content: '';
    position: absolute;
    top: -3px;
    left: -3px;
    right: -3px;
    bottom: -3px;
    background: conic-gradient(from 0deg, #00ff99, #00bfff, #00ff99);
    border-radius: 20px;
    z-index: -1;
    opacity: 0;
    transition: opacity 0.4s;
    animation: borderRotate 3s linear infinite;
    filter: blur(8px);
  }

  .testimonial-card:hover::before {
    opacity: 1;
  }

  @keyframes borderRotate {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }

  /* Card Header */
  .testimonial-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
  }

  .testimonial-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: 3px solid #00ff99;
    object-fit: cover;
    box-shadow: 0 5px 15px rgba(0, 255, 153, 0.4);
    transition: all 0.3s;
  }

  .testimonial-card:hover .testimonial-avatar {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 8px 25px rgba(0, 255, 153, 0.6);
  }

  .testimonial-info {
    flex: 1;
  }

  .testimonial-name {
    color: #fff;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 5px;
  }

  .testimonial-date {
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.85rem;
  }

  .testimonial-platform {
    width: 80px;
    height: auto;
    opacity: 0.8;
    transition: opacity 0.3s;
  }

  .testimonial-card:hover .testimonial-platform {
    opacity: 1;
  }

  /* Star Rating */
  .testimonial-rating {
    display: flex;
    gap: 5px;
    margin-bottom: 15px;
  }

  .star {
    color: #00ff99;
    font-size: 1.2rem;
    animation: starPulse 2s ease-in-out infinite;
  }

  .star:nth-child(1) {
    animation-delay: 0s;
  }

  .star:nth-child(2) {
    animation-delay: 0.1s;
  }

  .star:nth-child(3) {
    animation-delay: 0.2s;
  }

  .star:nth-child(4) {
    animation-delay: 0.3s;
  }

  .star:nth-child(5) {
    animation-delay: 0.4s;
  }

  @keyframes starPulse {

    0%,
    100% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.2);
    }
  }

  /* Quote */
  .testimonial-quote {
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.95rem;
    line-height: 1.7;
    position: relative;
    padding-left: 20px;
    border-left: 3px solid #00ff99;
  }

  /* Bottom CTA */
  .testimonials-cta {
    text-align: center;
    margin-top: 50px;
    animation: fadeInUp 1s ease-out 0.5s;
    opacity: 0;
    animation-fill-mode: forwards;
  }

  .testimonials-link {
    color: #00ff99;
    font-size: 1.1rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
  }

  .testimonials-link:hover {
    color: #00bfff;
    transform: translateX(5px);
  }

  .testimonials-link i {
    transition: transform 0.3s;
  }

  .testimonials-link:hover i {
    transform: translateX(5px);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .testimonials-title {
      font-size: 2rem;
    }

    .testimonial-card {
      width: 350px;
    }
  }

  @media (max-width: 480px) {
    .testimonial-card {
      width: 300px;
      padding: 20px;
    }

    .testimonials-title {
      font-size: 1.75rem;
    }
  }
</style>

<section class="testimonials-section">
  <div class="testimonials-container">
    <!-- Header -->
    <div class="testimonials-header">
      <span class="testimonials-badge">
        <i class="fas fa-comments"></i> TESTIMONIALS
      </span>
      <h2 class="testimonials-title">What Our Clients Say About Us</h2>
      <p class="testimonials-subtitle">
        Don't just take our word for it - hear from our satisfied clients who trust us with their IT infrastructure.
      </p>
    </div>

    <!-- Infinite Scroll Track -->
    <!-- Infinite Scroll Track -->
    <div class="testimonials-track-wrapper">
      <div class="testimonials-track" id="testimonialTrack">
        <!-- Testimonial 1 -->
        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=12" alt="Rajesh Kumar" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Rajesh Kumar</div>
              <div class="testimonial-date">2 weeks ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "HackersHaven transformed our IT infrastructure completely! Their 24/7 monitoring service has given us peace of mind and prevented multiple potential disasters. The team is incredibly responsive and knowledgeable."
          </p>
        </div>

        <!-- Testimonial 2 -->
        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=47" alt="Priya Sharma" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Priya Sharma</div>
              <div class="testimonial-date">1 month ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Outstanding cybersecurity solutions! They implemented a comprehensive security framework that has protected our business from multiple threats. Their proactive approach is exactly what we needed."
          </p>
        </div>

        <!-- Testimonial 3 -->
        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=33" alt="Amit Patel" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Amit Patel</div>
              <div class="testimonial-date">3 weeks ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Their CCTV installation was flawless! Professional team, high-quality equipment, and the remote monitoring feature works perfectly. I can check my office from anywhere in the world."
          </p>
        </div>

        <!-- Testimonial 4 -->
        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=29" alt="Sneha Desai" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Sneha Desai</div>
              <div class="testimonial-date">5 days ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Best IT support company we've worked with! They migrated our entire infrastructure to the cloud seamlessly with zero downtime. Their managed services package is worth every penny."
          </p>
        </div>

        <!-- Testimonial 5 -->
        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=68" alt="Vikram Singh" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Vikram Singh</div>
              <div class="testimonial-date">2 months ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Incredible network setup! They designed and implemented a robust network infrastructure for our multi-location business. Lightning-fast speeds and rock-solid reliability. Highly recommended!"
          </p>
        </div>

        <!-- Testimonial 6 -->
        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=20" alt="Neha Gupta" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Neha Gupta</div>
              <div class="testimonial-date">1 week ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Their backup and disaster recovery solutions saved our business during a ransomware attack. We were back online in hours, not days. Their expertise and quick response time were invaluable."
          </p>
        </div>

        <!-- DUPLICATE SET FOR INFINITE SCROLL -->
        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=12" alt="Rajesh Kumar" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Rajesh Kumar</div>
              <div class="testimonial-date">2 weeks ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "HackersHaven transformed our IT infrastructure completely! Their 24/7 monitoring service has given us peace of mind and prevented multiple potential disasters. The team is incredibly responsive and knowledgeable."
          </p>
        </div>

        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=47" alt="Priya Sharma" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Priya Sharma</div>
              <div class="testimonial-date">1 month ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Outstanding cybersecurity solutions! They implemented a comprehensive security framework that has protected our business from multiple threats. Their proactive approach is exactly what we needed."
          </p>
        </div>

        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=33" alt="Amit Patel" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Amit Patel</div>
              <div class="testimonial-date">3 weeks ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Their CCTV installation was flawless! Professional team, high-quality equipment, and the remote monitoring feature works perfectly. I can check my office from anywhere in the world."
          </p>
        </div>

        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=29" alt="Sneha Desai" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Sneha Desai</div>
              <div class="testimonial-date">5 days ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Best IT support company we've worked with! They migrated our entire infrastructure to the cloud seamlessly with zero downtime. Their managed services package is worth every penny."
          </p>
        </div>

        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=68" alt="Vikram Singh" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Vikram Singh</div>
              <div class="testimonial-date">2 months ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Incredible network setup! They designed and implemented a robust network infrastructure for our multi-location business. Lightning-fast speeds and rock-solid reliability. Highly recommended!"
          </p>
        </div>

        <div class="testimonial-card">
          <div class="testimonial-header">
            <img src="https://i.pravatar.cc/150?img=20" alt="Neha Gupta" class="testimonial-avatar">
            <div class="testimonial-info">
              <div class="testimonial-name">Neha Gupta</div>
              <div class="testimonial-date">1 week ago</div>
            </div>
          </div>
          <div class="testimonial-rating">
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
            <i class="fas fa-star star"></i>
          </div>
          <p class="testimonial-quote">
            "Their backup and disaster recovery solutions saved our business during a ransomware attack. We were back online in hours, not days. Their expertise and quick response time were invaluable."
          </p>
        </div>
      </div>
    </div>
</section>
<!-- ============================================
     PARTNERS / CLIENTS LOGO SECTION
============================================ -->

<style>
  /* ============================================
   PARTNERS LOGO SECTION STYLES
============================================ */

  .partners-section {
    background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
    padding: 60px 0;
    position: relative;
    overflow: hidden;
  }

  /* Grid Background */
  .partners-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image:
      linear-gradient(rgba(0, 255, 153, 0.02) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0, 255, 153, 0.02) 1px, transparent 1px);
    background-size: 50px 50px;
    z-index: 0;
    pointer-events: none;
  }

  .partners-container {
    position: relative;
    z-index: 1;
  }

  /* Header */
  .partners-header {
    text-align: center;
    margin-bottom: 50px;
    animation: fadeInUp 0.8s ease-out;
  }

  @keyframes fadeInUp {
    0% {
      opacity: 0;
      transform: translateY(20px);
    }

    100% {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .partners-title {
    font-size: 2rem;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 10px;
  }

  .partners-subtitle {
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.95rem;
  }

  /* Infinite Scroll Container */
  .partners-track-wrapper {
    position: relative;
    overflow: hidden;
    padding: 20px 0;
  }

  /* Fade edges effect */
  .partners-track-wrapper::before,
  .partners-track-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    width: 150px;
    height: 100%;
    z-index: 2;
    pointer-events: none;
  }

  .partners-track-wrapper::before {
    left: 0;
    background: linear-gradient(90deg, #0a0a0a 0%, transparent 100%);
  }

  .partners-track-wrapper::after {
    right: 0;
    background: linear-gradient(90deg, transparent 0%, #0a0a0a 100%);
  }

  .partners-track {
    display: flex;
    gap: 80px;
    animation: scrollPartners 30s linear infinite;
    width: max-content;
  }

  /* Pause on hover */
  .partners-track:hover {
    animation-play-state: paused;
  }

  @keyframes scrollPartners {
    0% {
      transform: translateX(0);
    }

    100% {
      transform: translateX(-50%);
    }
  }

  /* Logo Item */
  .partner-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 80px;
    padding: 0 40px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 15px;
    border: 1px solid rgba(0, 255, 153, 0.1);
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    position: relative;
    overflow: hidden;
  }

  /* Animated gradient background on hover */
  .partner-logo::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(0, 255, 153, 0.1), transparent);
    transition: left 0.5s;
  }

  .partner-logo:hover::before {
    left: 100%;
  }

  .partner-logo:hover {
    background: rgba(0, 255, 153, 0.05);
    border-color: #00ff99;
    transform: scale(1.1) translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 255, 153, 0.2);
  }

  .partner-logo img {
    max-width: 140px;
    max-height: 60px;
    object-fit: contain;
    filter: grayscale(100%) brightness(0) invert(0.7);
    transition: all 0.4s;
  }

  .partner-logo:hover img {
    filter: grayscale(0%) brightness(1) invert(0);
  }

  /* SVG Text Logos */
  .partner-logo svg {
    max-width: 140px;
    max-height: 60px;
    fill: rgba(255, 255, 255, 0.6);
    transition: all 0.4s;
  }

  .partner-logo:hover svg {
    fill: #00ff99;
  }

  /* Text-based logos */
  .partner-text-logo {
    font-size: 1.8rem;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.6);
    transition: all 0.4s;
  }

  .partner-logo:hover .partner-text-logo {
    color: #00ff99;
    text-shadow: 0 0 20px rgba(0, 255, 153, 0.5);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .partners-title {
      font-size: 1.5rem;
    }

    .partner-logo {
      height: 70px;
      padding: 0 30px;
    }

    .partner-logo img,
    .partner-logo svg {
      max-width: 120px;
      max-height: 50px;
    }
  }
</style>

<section class="partners-section">
  <div class="partners-container">
    <!-- Header -->
    <div class="partners-header">
      <h2 class="partners-title">Trusted by Leading Companies</h2>
      <p class="partners-subtitle">Join hundreds of businesses who rely on our IT solutions</p>
    </div>

    <!-- Infinite Scroll Track -->
    <div class="partners-track-wrapper">
      <div class="partners-track">
        <!-- Logo 1 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-4.png" alt="Client 1">
        </div>

        <!-- Logo 2 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-5.png" alt="Client 2">
        </div>

        <!-- Logo 3 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-6.png" alt="Client 3">
        </div>

        <!-- Logo 4 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-7.png" alt="Client 4">
        </div>

        <!-- Logo 5 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-8.png" alt="Client 5">
        </div>

        <!-- Logo 6 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-9.png" alt="Client 6">
        </div>

        <!-- DUPLICATE SET FOR INFINITE SCROLL -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-4.png" alt="Client 1">
        </div>

        <!-- Logo 2 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-5.png" alt="Client 2">
        </div>

        <!-- Logo 3 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-6.png" alt="Client 3">
        </div>

        <!-- Logo 4 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-7.png" alt="Client 4">
        </div>

        <!-- Logo 5 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-8.png" alt="Client 5">
        </div>

        <!-- Logo 6 -->
        <div class="partner-logo">
          <img src="https://365adminsupport.com/wp-content/uploads/2024/05/partner-9.png" alt="Client 6">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Countries & Clients Section (ANIMATED) -->
<section class="py-5" style="background:#18181b;">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6" style="animation: fadeInUp 0.6s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
        <div class="country-card card border-0 h-100" style="background:linear-gradient(135deg, rgba(0,150,136,0.2) 0%, rgba(0,0,0,0.3) 100%); border-radius:20px; padding:3rem; position:relative; overflow:hidden; border:2px solid rgba(0,255,153,0.2);">
          <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=800" alt="Countries" style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; opacity:0.2; border-radius:20px; transition:all 0.5s;">
          <div style="position:relative; z-index:1;">
            <h2 class="fw-bold mb-3" style="color:#00ff99; font-size:4rem; text-shadow:0 0 30px rgba(0,255,153,0.5);">15+</h2>
            <h3 class="fw-bold mb-3" style="color:#fff; font-size:2rem;">Countries</h3>
            <p style="color:#ddd; line-height:1.8;">To succeed, every IT solution must be deeply integrated into the existing tech environment.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6" style="animation: fadeInUp 0.6s ease-out 0.3s; opacity:0; animation-fill-mode:forwards;">
        <div class="country-card card border-0 h-100" style="background:linear-gradient(135deg, rgba(33,150,243,0.2) 0%, rgba(0,0,0,0.3) 100%); border-radius:20px; padding:3rem; position:relative; overflow:hidden; border:2px solid rgba(0,191,255,0.2);">
          <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=800" alt="Happy Clients" style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; opacity:0.2; border-radius:20px; transition:all 0.5s;">
          <div style="position:relative; z-index:1;">
            <h2 class="fw-bold mb-3" style="color:#00bfff; font-size:4rem; text-shadow:0 0 30px rgba(0,191,255,0.5);">500+</h2>
            <h3 class="fw-bold mb-3" style="color:#fff; font-size:2rem;">Happy Clients</h3>
            <p style="color:#ddd; line-height:1.8;">To succeed, every IT solution must be deeply integrated into the existing tech environment.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section (ANIMATED) -->
<section id="faq" class="py-5" style="background:#18181b;">
  <div class="container">
    <div class="text-center mb-5" style="animation: fadeInUp 0.6s ease-out;">
      <span style="color:#00ff99; font-weight:600; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; display:inline-block; padding:8px 20px; background:rgba(0,255,153,0.1); border-radius:25px; margin-bottom:1rem;">
        <i class="fas fa-question-circle" style="margin-right:8px;"></i>FAQ
      </span>
      <h2 class="section-title fw-bold" style="color:#fff; font-size:2.5rem; text-shadow:0 0 30px rgba(0,255,153,0.3);">Frequently Asked Questions</h2>
      <div style="width:80px; height:4px; background:linear-gradient(90deg, transparent, #00ff99, transparent); margin:1rem auto;"></div>
    </div>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="accordion" id="faqAccordion">
          <div class="accordion-item" style="background:#1e1e1e; border:2px solid rgba(0,255,153,0.1); margin-bottom:1rem; border-radius:10px; animation: fadeInUp 0.5s ease-out 0.2s; opacity:0; animation-fill-mode:forwards;">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" style="background:#1e1e1e; color:#00ff99; font-weight:700; border-radius:10px;">
                <i class="fas fa-search" style="margin-right:10px;"></i>How does the site survey work?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
              <div class="accordion-body" style="color:#ddd; padding:1.5rem; line-height:1.8;">
                We first take a remote call, and then do a 1-hour free site survey to provide a detailed quote.
              </div>
            </div>
          </div>

          <div class="accordion-item" style="background:#1e1e1e; border:2px solid rgba(0,255,153,0.1); margin-bottom:1rem; border-radius:10px; animation: fadeInUp 0.5s ease-out 0.3s; opacity:0; animation-fill-mode:forwards;">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" style="background:#1e1e1e; color:#00ff99; font-weight:700; border-radius:10px;">
                <i class="fas fa-shield-alt" style="margin-right:10px;"></i>Warranty/Support?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body" style="color:#ddd; padding:1.5rem; line-height:1.8;">
                30 days of free support post-installation; SLA available for managed clients.
              </div>
            </div>
          </div>

          <div class="accordion-item" style="background:#1e1e1e; border:2px solid rgba(0,255,153,0.1); border-radius:10px; animation: fadeInUp 0.5s ease-out 0.4s; opacity:0; animation-fill-mode:forwards;">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" style="background:#1e1e1e; color:#00ff99; font-weight:700; border-radius:10px;">
                <i class="fas fa-clock" style="margin-right:10px;"></i>What is the response time?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body" style="color:#ddd; padding:1.5rem; line-height:1.8;">
                We contact within 24 hours. Priority support is provided to managed clients.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>