<?php include '../includes/header.php'; ?>
<style>
  body {
    background: linear-gradient(120deg, #181a24 90%, #23273a 120%);
    color: #e9fff2;
    font-family: 'Montserrat', Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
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
    0% { transform: translate(0, 0); }
    100% { transform: translate(54px, 54px); }
  }

  .scroll-progress {
    position: fixed;
    top: 0;
    left: 0;
    height: 3px;
    width: 0%;
    background: linear-gradient(90deg, #00ff99, #00bfff);
    z-index: 9999;
    box-shadow: 0 0 12px rgba(0,255,153,.7);
    transform-origin: left center;
  }

  .page-blob-wrap {
    position: fixed;
    inset: 0;
    overflow: hidden;
    z-index: 0;
    pointer-events: none;
  }
  .page-blob {
    position: absolute;
    width: 520px;
    height: 520px;
    background: radial-gradient(circle at 30% 20%, #00ff99, #00bfff 65%, transparent 80%);
    filter: blur(26px);
    opacity: 0.55;
    top: -10%;
    right: -12%;
    mix-blend-mode: screen;
    animation: blobMorph 26s ease-in-out infinite;
  }
  @keyframes blobMorph {
    0% {
      transform: translate(0%, 0%) scale(1) rotate(0deg);
      border-radius: 60% 40% 30% 70% / 100% 85% 92% 74%;
    }
    33% {
      transform: translate(-20%, 18%) scale(1.1) rotate(18deg);
      border-radius: 40% 60% 70% 30% / 60% 80% 30% 70%;
    }
    66% {
      transform: translate(-45%, -5%) scale(1.05) rotate(-22deg);
      border-radius: 72% 28% 45% 55% / 68% 32% 58% 42%;
    }
    100% {
      transform: translate(0%, 0%) scale(1) rotate(0deg);
      border-radius: 60% 40% 30% 70% / 100% 85% 92% 74%;
    }
  }

  .article-hero {
    padding: 90px 0 30px 0;
    position: relative;
    z-index: 1;
  }
  .breadcrumb {
    font-size:.78rem;
    color:#9cf7dd;
    margin-bottom:10px;
  }
  .breadcrumb a {
    color:#9cf7dd;
    text-decoration:none;
  }
  .breadcrumb span {
    opacity:.7;
  }

  .article-title {
    font-size: 2.2rem;
    font-weight: 900;
    color: #00ff99;
    text-shadow: 0 0 32px #00ff9988;
    margin-bottom: 10px;
    max-width: 780px;
  }

  .article-subtitle {
    color:#d7fff1;
    font-size:1rem;
    max-width:760px;
  }

  .article-meta {
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:16px;
    font-size:.82rem;
    color:#bfffe6;
  }
  .article-meta span {
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:4px 10px;
    border-radius:999px;
    border:1px solid rgba(0,255,153,.4);
    background:rgba(4,12,10,.9);
  }
  .article-meta i { color:#00ff99; }

  .hero-summary-card {
    margin-top:18px;
    max-width:520px;
    border-radius:18px;
    padding:14px 14px 12px;
    background:radial-gradient(circle at top left,rgba(0,255,153,.18),rgba(4,10,12,.98));
    border:1px solid rgba(0,255,153,.6);
    box-shadow:0 14px 32px rgba(0,0,0,.6);
    font-size:.86rem;
    color:#e6fff8;
  }

  .article-layout {
    position:relative;
    z-index:1;
    padding: 10px 0 50px 0;
  }
  .article-main {
    max-width: 780px;
  }
  .article-sidebar {
    max-width: 320px;
  }

  .article-grid {
    display:flex;
    flex-wrap:wrap;
    gap:30px;
  }

  .article-main h2 {
    font-size:1.3rem;
    margin-top:26px;
    margin-bottom:8px;
    color:#00ffb3;
  }
  .article-main p {
    font-size:.95rem;
    line-height:1.7;
    color:#e9fff2;
    margin-bottom:10px;
  }
  .article-main ul {
    margin:8px 0 10px 18px;
    padding:0;
    font-size:.94rem;
  }
  .article-main li {
    margin-bottom:6px;
  }

  .callout {
    margin:18px 0;
    padding:12px 14px;
    border-radius:12px;
    border:1px solid rgba(0,255,153,.45);
    background:rgba(3,10,9,.96);
    font-size:.9rem;
  }

  .sidebar-card {
    background:linear-gradient(145deg,rgba(8,15,15,.96),rgba(6,10,10,.96));
    border-radius:16px;
    border:1px solid rgba(0,255,153,.45);
    padding:14px 14px 16px;
    box-shadow:0 12px 28px rgba(0,0,0,.7);
    margin-bottom:16px;
  }
  .sidebar-card h3 {
    font-size:.96rem;
    margin-bottom:6px;
    color:#f5fffe;
  }
  .sidebar-card ul {
    list-style:none;
    padding:0;
    margin:0;
    font-size:.85rem;
  }
  .sidebar-card li {
    margin-bottom:6px;
  }
  .sidebar-card a {
    color:#aefee7;
    text-decoration:none;
  }

  .article-cta {
    margin-top:24px;
    padding:16px 16px 18px;
    border-radius:18px;
    border:1px solid rgba(0,255,153,.7);
    background:radial-gradient(circle at top left,rgba(0,255,153,.22),rgba(4,10,11,.98));
  }
  .article-cta h3 {
    font-size:1.05rem;
    margin-bottom:6px;
  }
  .article-cta p {
    font-size:.9rem;
    margin-bottom:10px;
  }

  .btn-main {
    background: linear-gradient(90deg, #20e878, #00ff99 80%);
    color: #141f1b;
    font-weight: 700;
    padding: 9px 22px;
    border-radius: 24px;
    font-size: .9rem;
    box-shadow: 0 0 18px #00ff9940;
    border: none;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: .08em;
    transition: all .25s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .45rem;
  }
  .btn-main i { font-size:.9rem; }
  .btn-main:hover {
    background: linear-gradient(90deg, #00ff99, #20e878);
    color: #0a1812;
    box-shadow: 0 0 40px #00ff99bb, 0 0 16px #fff;
    transform: translateY(-1px);
  }

  @media(max-width:992px){
    .article-grid{flex-direction:column;}
    .article-sidebar{max-width:100%;}
  }
  @media(max-width:640px){
    .article-title{font-size:1.7rem;}
  }
</style>

<body>
<div class="scroll-progress" id="scrollProgress"></div>
<div class="page-blob-wrap"><div class="page-blob"></div></div>

<section class="article-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="/blog.php">Blog</a> <span>›</span> Security basics for employees
    </div>

    <h1 class="article-title">Security basics every employee should know</h1>
    <p class="article-subtitle">
      Short, practical habits that dramatically reduce your organisation’s day‑to‑day cyber risk.
    </p>

    <div class="article-meta">
      <span><i class="far fa-calendar"></i> July 2025</span>
      <span><i class="far fa-clock"></i> 4 min read</span>
      <span><i class="fas fa-layer-group"></i> Security • Awareness</span>
    </div>

    <div class="hero-summary-card">
      Most incidents start with a simple mistake: a reused password, a rushed click or files shared to the wrong place. Training people on a few key habits is one of the best security investments you can make.
    </div>
  </div>
</section>

<section class="article-layout">
  <div class="container">
    <div class="article-grid">
      <article class="article-main">
        <h2>1. Slow down on unexpected messages</h2>
        <p>
          Most phishing succeeds because someone is busy and reacts quickly. Teach people to pause before clicking links or opening attachments they did not expect.
        </p>

        <h2>2. Use strong, unique passwords plus MFA</h2>
        <p>
          Password managers and multifactor authentication make it much harder for attackers to reuse old credentials.
        </p>

        <h2>3. Keep work and personal accounts separate</h2>
        <p>
          Mixing accounts makes it harder to contain compromise and to meet compliance requirements.
        </p>

        <h2>4. Report problems early</h2>
        <p>
          People should feel safe admitting a mistake. Early reporting gives IT and security a chance to contain issues before they spread.
        </p>

        <div class="article-cta">
          <h3>Looking for simple training material?</h3>
          <p>Haven IT Hub can help you turn these basics into quick sessions and checklists for your team.</p>
          <a href="mailto:support@hackershaven.in?subject=Security%20Basics%20Training" class="btn-main">
            <i class="fas fa-calendar-check"></i> Talk about training
          </a>
        </div>
      </article>

      <aside class="article-sidebar">
        <div class="sidebar-card">
          <h3>Security series</h3>
          <ul>
            <li><a href="/blog/zero-trust-basics.php">Zero‑trust basics</a></li>
            <li><a href="/blog/ransomware-in-professional-services.php">Ransomware resilience</a></li>
          </ul>
        </div>
      </aside>
    </div>
  </div>
</section>

<script>
  (function() {
    const bar = document.getElementById('scrollProgress');
    if (!bar) return;
    function updateScrollBar() {
      const scrollTop = window.scrollY || document.documentElement.scrollTop;
      const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
      bar.style.width = progress + '%';
    }
    window.addEventListener('scroll', updateScrollBar, { passive: true });
    window.addEventListener('resize', updateScrollBar);
    updateScrollBar();
  })();
</script>

<?php include '../includes/footer.php'; ?>
</body>
