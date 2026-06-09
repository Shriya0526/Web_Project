<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Community Forum - Hackers Haven</title>
  <link rel="stylesheet" href="/assets/css/main.css">
  <style>
    body {
      background-color: #0f1115;
      color: #e0e0e0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 40px;
    }
    .forum-container {
      max-width: 1000px;
      margin: auto;
      background: #1a1c20;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 20px #00ffaa44;
    }
    h1 {
      color: #00ffaa;
      font-size: 36px;
      margin-bottom: 30px;
      text-align: center;
    }
    .topic {
      background-color: #21242b;
      padding: 20px;
      border-left: 4px solid #00ffaa;
      margin-bottom: 20px;
      border-radius: 6px;
    }
    .topic-title {
      font-size: 18px;
      font-weight: bold;
      color: #00ffaa;
    }
    .topic-meta {
      font-size: 12px;
      color: #999;
      margin-bottom: 8px;
    }
    .topic-body {
      font-size: 14px;
      line-height: 1.6;
    }
  </style>
</head>
<body>
  <?php include('/includes/header.php'); ?>

  <div class="forum-container">
    <h1>Community Forum</h1>

    <div class="topic">
      <div class="topic-title">How do I start learning ethical hacking?</div>
      <div class="topic-meta">Posted by Neha Sharma on June 25, 2025</div>
      <div class="topic-body">
        I'm a beginner and not from a tech background. Can someone suggest how I can get started with HH courses and ebooks?
      </div>
    </div>

    <div class="topic">
      <div class="topic-title">Best tools for network scanning?</div>
      <div class="topic-meta">Posted by Ankit Joshi on June 24, 2025</div>
      <div class="topic-body">
        What are some beginner-friendly tools for footprinting and scanning like Nmap and Wireshark? Any HH tutorials for these?
      </div>
    </div>

    <div class="topic">
      <div class="topic-title">Can I practice without using Kali Linux?</div>
      <div class="topic-meta">Posted by Priya Desai on June 22, 2025</div>
      <div class="topic-body">
        I'm using Windows and don't want to dual boot. Is it possible to learn using only tools available for Windows or Android?
      </div>
    </div>
  </div>

  <?php include('/includes/footer.php'); ?>
</body>
</html>