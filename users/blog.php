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
  .hero-left { flex: 1 1 340px; }
  .hero-right { flex: 1 1 260px; }

  .hero-tag {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: 6px 14px;
    border-radius: 999px;
    border: 1px solid rgba(0,255,153,.6);
    background: rgba(2,10,8,.85);
    font-size: .85rem;
    color: #aefee3;
    margin-bottom: 10px;
  }
  .hero-tag i { color:#00ff99; }

  .hero-title {
    font-size: 2.6rem;
    font-weight: 900;
    color: #00ff99;
    text-shadow: 0 0 40px #00ff9988, 0 0 2px #fff;
    font-family: 'Orbitron', sans-serif;
    margin-bottom: 14px;
    letter-spacing: 1px;
  }
  .hero-subtitle {
    color: #d0ffe6;
    font-size: 1.03rem;
    margin-bottom: 18px;
    max-width: 520px;
  }

  .hero-meta {
    display:flex;
    flex-wrap:wrap;
    gap:14px;
    margin-top:8px;
    font-size:.86rem;
    color:#bfffe6;
  }
  .hero-meta span {
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:4px 10px;
    border-radius:999px;
    border:1px solid rgba(0,255,153,.4);
    background:rgba(5,15,12,.9);
  }
  .hero-meta i{color:#00ff99;}

  .search-wrap {
    position: relative;
    margin-top: 18px;
    max-width: 360px;
  }
  .search-wrap input {
    width: 100%;
    padding: 10px 38px 10px 14px;
    border-radius: 999px;
    border: 1px solid rgba(0,255,153,.4);
    background: rgba(4,12,10,.9);
    color: #e9fff2;
    font-size: .9rem;
    outline: none;
  }
  .search-wrap button {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    border-radius: 50%;
    width: 28px;
    height: 28px;
    border: none;
    background: linear-gradient(135deg,#00ff99,#00bfff);
    color:#04120f;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    font-size:.8rem;
  }

  .hero-right-blob {
    max-width: 360px;
    margin: 0 auto;
    border-radius: 22px;
    padding: 20px 20px 18px;
    background: radial-gradient(circle at top left, rgba(0,255,153,.25), rgba(3,8,10,.98));
    border: 1.5px solid rgba(0,255,153,.7);
    box-shadow: 0 18px 40px rgba(0,255,153,.35);
  }
  .hero-right-blob h3 {
    font-size: 1rem;
    margin-bottom: 6px;
  }
  .hero-right-blob p {
    font-size: .86rem;
    color:#e4fff9;
    margin-bottom:8px;
  }
  .hero-right-blob a {
    font-size:.83rem;
    color:#00ffbf;
    text-decoration:none;
  }

  .section {
    padding: 30px 0 30px 0;
    position: relative;
    z-index: 1;
  }
  .section-header {
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    margin-bottom: 20px;
  }
  .section-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #00ff99;
    text-shadow: 0 0 18px #00ff9966;
  }
  .section-sub {
    color: #bfffe6;
    font-size: .9rem;
    max-width: 460px;
  }

  .category-pills {
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:6px;
  }
  .category-pill {
    padding:6px 12px;
    border-radius:999px;
    border:1px solid rgba(0,255,153,.4);
    background:rgba(5,15,12,.9);
    font-size:.8rem;
    color:#c2fff0;
    cursor:pointer;
    transition:all .2s;
  }
  .category-pill.active,
  .category-pill:hover {
    background:linear-gradient(135deg,#00ff99,#00bfff);
    color:#02110c;
    box-shadow:0 0 18px rgba(0,255,153,.5);
  }

  .featured-post {
    display:flex;
    flex-wrap:wrap;
    gap:22px;
    background: radial-gradient(circle at top left, rgba(0,255,153,.15), rgba(4,10,12,.98));
    border-radius:20px;
    padding:18px;
    border:1.5px solid rgba(0,255,153,.7);
    box-shadow:0 16px 40px rgba(0,0,0,.6);
  }
  .featured-thumb {
    flex:0 0 220px;
    border-radius:16px;
    background:linear-gradient(135deg,#001b18,#003a30);
    position:relative;
    overflow:hidden;
  }
  .featured-thumb::after {
    content:'Featured';
    position:absolute;
    left:12px;
    top:12px;
    font-size:.7rem;
    text-transform:uppercase;
    letter-spacing:.12em;
    padding:4px 8px;
    border-radius:999px;
    background:rgba(0,0,0,.75);
    border:1px solid rgba(0,255,153,.7);
    color:#00ffbf;
  }
  .featured-thumb-inner {
    width:100%;
    height:100%;
    min-height:150px;
    background:radial-gradient(circle at 20% 10%,rgba(0,255,153,.6),transparent 60%);
  }

  .featured-body {
    flex:1 1 260px;
  }
  .post-meta {
    font-size:.8rem;
    color:#9cf9dc;
    margin-bottom:4px;
  }
  .post-meta span {
    margin-right:10px;
    display:inline-flex;
    align-items:center;
    gap:4px;
  }
  .post-meta i{color:#00ff99;}

  .post-title {
    font-size:1.1rem;
    font-weight:700;
    margin-bottom:6px;
    color:#f4fffe;
  }
  .post-excerpt {
    font-size:.9rem;
    color:#e6fff7;
    margin-bottom:10px;
  }
  .post-tags {
    display:flex;
    flex-wrap:wrap;
    gap:6px;
    margin-bottom:10px;
  }
  .post-tag {
    font-size:.75rem;
    padding:3px 8px;
    border-radius:999px;
    border:1px solid rgba(0,255,153,.4);
    color:#bfffe6;
  }
  .post-link {
    font-size:.86rem;
    color:#00ffbf;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:6px;
  }

  .posts-grid {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:18px;
  }
  .post-card {
    background:linear-gradient(145deg,rgba(8,15,15,.96),rgba(6,10,10,.96));
    border-radius:16px;
    border:1px solid rgba(0,255,153,.4);
    padding:14px 14px 16px;
    box-shadow:0 10px 26px rgba(0,0,0,.6);
    transition:transform .25s, box-shadow .25s, border-color .25s;
  }
  .post-card:hover {
    transform:translateY(-6px);
    border-color:#00ffea;
    box-shadow:0 18px 40px rgba(0,255,153,.5);
  }
  .post-card-title {
    font-size:.98rem;
    font-weight:700;
    margin-bottom:6px;
  }
  .post-card-excerpt {
    font-size:.86rem;
    color:#e5fff7;
    margin-bottom:8px;
  }

  .pagination {
    margin-top:20px;
    display:flex;
    justify-content:center;
    gap:6px;
  }
  .page-btn {
    width:32px;
    height:32px;
    border-radius:50%;
    border:1px solid rgba(0,255,153,.4);
    background:rgba(5,15,12,.9);
    color:#caffef;
    font-size:.8rem;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
    transition:all .2s;
  }
  .page-btn.active,
  .page-btn:hover {
    background:linear-gradient(135deg,#00ff99,#00bfff);
    color:#02110c;
    box-shadow:0 0 16px rgba(0,255,153,.5);
  }

  @media(max-width:992px){
    .hero-inner{flex-direction:column;}
    .posts-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
  }
  @media(max-width:640px){
    .posts-grid{grid-template-columns:1fr;}
    .featured-post{flex-direction:column;}
  }
</style>

<body>
<div class="scroll-progress" id="scrollProgress"></div>
<div class="page-blob-wrap"><div class="page-blob"></div></div>

<section class="hero-section">
  <div class="container">
    <div class="hero-inner">
      <div class="hero-left">
        <div class="hero-tag">
          <i class="fas fa-newspaper"></i>
          Haven IT Hub Blog
        </div>
        <h1 class="hero-title">Turn downtime into uptime, and IT noise into clear decisions.</h1>
        <p class="hero-subtitle">
          Articles, guides and playbooks on managed IT, security and strategy so you can protect your business, support your team and plan what comes next. 
        </p>
        <div class="hero-meta">
          <span><i class="fas fa-layer-group"></i> Strategy • Security • Sectors • Stories</span>
          <span><i class="fas fa-clock"></i> Short, action‑focused reads</span>
        </div>

        <form class="search-wrap" action="/blog-search.php" method="get">
          <input type="text" name="q" placeholder="Search topics (e.g. ransomware, uptime, remote work)">
          <button type="submit"><i class="fas fa-search"></i></button>
        </form>
      </div>

      <div class="hero-right">
        <div class="hero-right-blob">
          <h3>New on the blog</h3>
          <p>From downtime to uptime: how managed IT keeps your business online and secure with 24/7 monitoring and recovery. </p>
          <a href="/users/downtime-to-uptime.php">
            Read the story <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FILTERS + FEATURED -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title">Explore Haven IT Hub insights</h2>
        <p class="section-sub">
          Browse by theme to find practical guidance on security, uptime, strategy, sector‑specific IT and more. 
        </p>
      </div>
      <div class="category-pills" id="categoryPills">
        <button class="category-pill active" data-cat="all">All</button>
        <button class="category-pill" data-cat="security">Security</button>
        <button class="category-pill" data-cat="uptime">Uptime & reliability</button>
        <button class="category-pill" data-cat="strategy">IT strategy</button>
        <button class="category-pill" data-cat="sector">Industry stories</button>
      </div>
    </div>

    <article class="featured-post" data-cat="strategy uptime">
      <div class="featured-thumb">
        <div class="featured-thumb-inner"></div>
      </div>
      <div class="featured-body">
        <div class="post-meta">
          <span><i class="far fa-calendar"></i> December 2025</span>
          <span><i class="far fa-clock"></i> 7 min read</span>
        </div>
        <h3 class="post-title">From downtime to uptime: a practical guide to managed IT for growing teams</h3>
        <p class="post-excerpt">
          Learn how 24/7 monitoring, patching and recovery can cut surprise outages, protect data and keep people productive wherever they work. 
        </p>
        <div class="post-tags">
          <span class="post-tag">Managed IT</span>
          <span class="post-tag">Business continuity</span>
          <span class="post-tag">SMBs</span>
        </div>
        <a href="/users/downtime-to-uptime.php" class="post-link">
          Read article <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </article>
  </div>
</section>

<!-- LATEST POSTS GRID -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Latest from Haven IT Hub</h2>
      <p class="section-sub">
        Recently published pieces designed to answer real questions about IT, cybersecurity and working with a managed partner. 
      </p>
    </div>

    <div class="posts-grid" id="postsGrid">
      <!-- Example cards – replace links with your slugs -->
      <article class="post-card" data-cat="security sector">
        <div class="post-meta">
          <span><i class="far fa-calendar"></i> Nov 2025</span>
          <span><i class="far fa-clock"></i> 6 min</span>
        </div>
        <h3 class="post-card-title">Ransomware in professional services: what actually works to stay resilient</h3>
        <p class="post-card-excerpt">
          A plain‑language checklist for law, finance and consulting firms to reduce risk and recover faster. 
        </p>
        <a href="/users/ransomware-in-professional-services.php" class="post-link">
          Read article <i class="fas fa-arrow-right"></i>
        </a>
      </article>

      <article class="post-card" data-cat="uptime strategy">
        <div class="post-meta">
          <span><i class="far fa-calendar"></i> Oct 2025</span>
          <span><i class="far fa-clock"></i> 5 min</span>
        </div>
        <h3 class="post-card-title">7 ways managed IT strengthens your internal IT team</h3>
        <p class="post-card-excerpt">
          How co‑managed models free in‑house IT from firefighting so they can focus on projects and innovation. 
        </p>
        <a href="/users/ways-managed-it-strengthens-your-team.php" class="post-link">
          Read article <i class="fas fa-arrow-right"></i>
        </a>
      </article>

      <article class="post-card" data-cat="security uptime">
        <div class="post-meta">
          <span><i class="far fa-calendar"></i> Sep 2025</span>
          <span><i class="far fa-clock"></i> 8 min</span>
        </div>
        <h3 class="post-card-title">Zero‑trust basics: a starter guide for growing organisations</h3>
        <p class="post-card-excerpt">
          The core ideas behind zero‑trust security and how to apply them without breaking day‑to‑day work. 
        </p>
        <a href="/users/zero-trust-basics.php" class="post-link">
          Read article <i class="fas fa-arrow-right"></i>
        </a>
      </article>

      <article class="post-card" data-cat="sector strategy">
        <div class="post-meta">
          <span><i class="far fa-calendar"></i> Sep 2025</span>
          <span><i class="far fa-clock"></i> 6 min</span>
        </div>
        <h3 class="post-card-title">What “good” IT looks like in logistics, retail and manufacturing</h3>
        <p class="post-card-excerpt">
          A quick benchmark to compare your environment with what high‑performing operations use today. [web:389][web:401]
        </p>
        <a href="/users/sector-it-benchmarks.php" class="post-link">
          Read article <i class="fas fa-arrow-right"></i>
        </a>
      </article>

      <article class="post-card" data-cat="strategy">
        <div class="post-meta">
          <span><i class="far fa-calendar"></i> Aug 2025</span>
          <span><i class="far fa-clock"></i> 5 min</span>
        </div>
        <h3 class="post-card-title">How to plan your next 12 months of IT improvements</h3>
        <p class="post-card-excerpt">
          A simple roadmap format to prioritise security, stability and user experience projects. [web:388][web:401]
        </p>
        <a href="/users/12-month-it-roadmap.php" class="post-link">
          Read article <i class="fas fa-arrow-right"></i>
        </a>
      </article>

      <article class="post-card" data-cat="security">
        <div class="post-meta">
          <span><i class="far fa-calendar"></i> Jul 2025</span>
          <span><i class="far fa-clock"></i> 4 min</span>
        </div>
        <h3 class="post-card-title">Security basics every employee should know</h3>
        <p class="post-card-excerpt">
          Short, practical habits that cut a large chunk of everyday cyber risk. [web:392][web:395]
        </p>
        <a href="/users/security-basics-for-employees.php" class="post-link">
          Read article <i class="fas fa-arrow-right"></i>
        </a>
      </article>
    </div>

    <div class="pagination">
      <button class="page-btn active">1</button>
      <button class="page-btn">2</button>
      <button class="page-btn">3</button>
      <button class="page-btn"><i class="fas fa-chevron-right"></i></button>
    </div>
  </div>
</section>

<script>
  // Scroll progress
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

  // Category filter (front-end only; adjust if you load posts dynamically)
  document.addEventListener('DOMContentLoaded', () => {
    const pills = document.querySelectorAll('.category-pill');
    const cards = document.querySelectorAll('#postsGrid .post-card, .featured-post');

    pills.forEach(pill => {
      pill.addEventListener('click', () => {
        pills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');

        const cat = pill.dataset.cat;
        cards.forEach(card => {
          if (cat === 'all') {
            card.style.display = '';
            return;
          }
          const cardCats = (card.dataset.cat || '').split(' ');
          card.style.display = cardCats.includes(cat) ? '' : 'none';
        });
      });
    });
  });
</script>

<?php include '../includes/footer.php'; ?>
</body>
