<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
<style>
    body {
        background: linear-gradient(120deg, #181a24 90%, #23273a 120%);
        color: #e9fff2;
        font-family: 'Montserrat', Arial, sans-serif;
        min-height: 100vh;
        margin: 0;
    }

    .news-container {
        max-width: 800px;
        margin: 70px auto;
        padding: 0 2vw;
    }

    .news-title {
        color: #00ff99;
        font-family: 'Orbitron', sans-serif;
        font-weight: 900;
        text-shadow: 0 0 19px #00ff9940;
        font-size: 2.6rem;
        margin-bottom: 2.2rem;
        text-align: center;
        letter-spacing: 1.5px;
        animation: gPulse 4s infinite;
    }

    @keyframes gPulse {

        0%,
        100% {
            text-shadow: 0 0 20px #00ff9960;
        }

        50% {
            text-shadow: 0 0 65px #00ff99;
        }
    }

    .news-list {
        margin-top: 10px;
    }

    .n-item {
        background: #18181b;
        color: #fafafa;
        border-radius: 18px;
        padding: 2rem;
        margin-bottom: 22px;
        box-shadow: 0 0 20px #00ff991a;
        animation: slideUp .95s;
    }

    .n-header {
        font-size: 1.15rem;
        margin-bottom: 10px;
        color: #00ff99;
        font-weight: bold;
    }

    .n-body {
        font-size: 1.23rem;
        animation: fadeIn .8s;
    }

    .n-date {
        float: right;
        color: #fff;
        opacity: .47;
        font-size: .92rem;
    }

    @keyframes slideUp {
        0% {
            transform: translateY(40px);
            opacity: 0.2
        }

        100% {
            transform: translateY(0px);
            opacity: 1
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0
        }

        to {
            opacity: 1
        }
    }

    .n-item:hover {
        box-shadow: 0 0 44px #00ff9939;
    }

    .latest-badge {
        display: inline-block;
        padding: .28rem .85rem;
        margin-bottom: 1rem;
        border-radius: 19px;
        background: #00ff99;
        font-weight: 700;
        color: #18181b;
        box-shadow: 0 0 16px #00ff99a9;
        font-size: .93rem;
    }

    .n-img {
        width: 100%;
        max-width: 400px;
        display: block;
        margin: 0 auto 14px;
        border-radius: 11px;
        box-shadow: 0 0 12px #00ff9933;
    }
</style>
<div class="news-container">
    <div class="news-title"><i class="fas fa-bullhorn"></i> Community News Feed</div>
    <div id="news-list" class="news-list"></div>
</div>
<script>
    function showNews(newsArr) {
        if (!Array.isArray(newsArr) || newsArr.length === 0) {
            document.getElementById('news-list').innerHTML =
                '<div style="color:#00ff99;text-align:center;font-size:1.25rem;margin-top:48px;">No news yet, check back soon!</div>';
            return;
        }
        let html = newsArr.map((news, i) => `
    <div class="n-item">
      ${i===0 ? '<span class="latest-badge"><i class="fas fa-star"></i> Latest News</span>' : ''}
      <div class="n-header">
        <i class="fas fa-user-circle"></i> ${news.author || 'Community'} 
        <span class="n-date">${news.date ? new Date(news.date).toLocaleString() : ''}</span>
      </div>
      ${news.image ? `<img class="n-img" src="${news.image}" alt="" loading="lazy">` : ''}
      <div class="n-body">${news.message}</div>
    </div>
  `).join('');
        document.getElementById('news-list').innerHTML = html;
    }

    function fetchNews() {
        fetch('news-latest.json?_=' + Date.now())
            .then(r => r.ok ? r.json() : [])
            .then(showNews)
            .catch(() => showNews([]));
    }
    setInterval(fetchNews, 10000);
    fetchNews();
</script>
<?php include '../includes/footer.php'; ?>