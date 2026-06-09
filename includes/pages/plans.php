<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plans - Hackers Haven</title>
  <link rel="stylesheet" href="/assets/css/main.css" />
  <style>
    body {
      background-color: #0f1115;
      color: #e0e0e0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 40px;
    }
    .plans-container {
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
      text-align: center;
      margin-bottom: 30px;
    }
    .plan {
      background-color: #21242b;
      border: 2px solid #00ffaa;
      padding: 25px;
      margin-bottom: 30px;
      border-radius: 8px;
    }
    .plan h2 {
      font-size: 24px;
      color: #00ffaa;
    }
    .plan p {
      font-size: 15px;
      line-height: 1.6;
      margin-top: 10px;
    }
    .price {
      color: #8affd1;
      font-weight: bold;
      font-size: 18px;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <?php include('/includes/header.php'); ?>

  <div class="plans-container">
    <h1>Choose Your Learning Plan</h1>

    <div class="plan">
      <h2>Free Demo Access</h2>
      <p>Access to a few demo classes and previews of ethical hacking, cybersecurity & networking content.</p>
      <p class="price">Price: ₹0</p>
    </div>

    <div class="plan">
      <h2>Basic Plan</h2>
      <p>Includes beginner-level courses, ebooks, and basic tools. Perfect for students and absolute beginners.</p>
      <p class="price">Price: ₹599</p>
    </div>

    <div class="plan">
      <h2>Standard Plan</h2>
      <p>Includes all beginner + intermediate courses, exclusive ebooks, video tutorials, and private forum access.</p>
      <p class="price">Price: ₹999</p>
    </div>

    <div class="plan">
      <h2>Premium Plan</h2>
      <p>All access plan with advanced tools, certifications guidance, live sessions & career mentorship.</p>
      <p class="price">Price: ₹1499</p>
    </div>
  </div>

  <?php include('/includes/footer.php'); ?>
</body>
</html>