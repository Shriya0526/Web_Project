<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedbacks - Hackers Haven</title>
  <link rel="stylesheet" href="/assets/css/main.css">
  <style>
    body {
      background-color: #0f1115;
      color: #e0e0e0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 40px;
    }
    .feedbacks-container {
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
    .feedback {
      background-color: #21242b;
      padding: 20px;
      border-left: 4px solid #00ffaa;
      margin-bottom: 20px;
      border-radius: 6px;
    }
    .feedback .user {
      font-weight: bold;
      color: #00ffaa;
    }
    .feedback .date {
      font-size: 12px;
      color: #999;
      margin-bottom: 10px;
    }
    .feedback .message {
      font-size: 15px;
      line-height: 1.6;
    }
  </style>
</head>
<body>
  <?php include('/includes/header.php'); ?>

  <div class="feedbacks-container">
    <h1>What Our Students Say</h1>

    <div class="feedback">
      <div class="user">Aarav Mehta</div>
      <div class="date">May 10, 2025</div>
      <div class="message">Hackers Haven helped me build a solid foundation in ethical hacking. The videos and books are truly beginner-friendly!</div>
    </div>

    <div class="feedback">
      <div class="user">Simran Kaur</div>
      <div class="date">May 18, 2025</div>
      <div class="message">The way Lilesh sir explains complex topics is amazing. Highly recommended platform for cybersecurity enthusiasts.</div>
    </div>

    <div class="feedback">
      <div class="user">Rohan Verma</div>
      <div class="date">June 2, 2025</div>
      <div class="message">I was able to crack my CEH exam after following their videos and ebook material. Thanks HH team!</div>
    </div>
  </div>

  <?php include('/includes/footer.php'); ?>
</body>
</html>