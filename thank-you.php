<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Quote Request Sent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .thank-you-container {
            max-width: 600px;
            background: linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 100%);
            border-radius: 20px;
            border: 2px solid #00ff99;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.6s ease;
        }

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

        .success-icon {
            width: 100px;
            height: 100px;
            background: rgba(0, 255, 153, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            border: 3px solid #00ff99;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(0, 255, 153, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(0, 255, 153, 0);
            }
        }

        .success-icon i {
            font-size: 3rem;
            color: #00ff99;
        }

        h1 {
            color: #00ff99;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        p {
            color: #bbb;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .btn-home {
            background: linear-gradient(135deg, #00ff99, #00cc77);
            color: #0a0a0a;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 255, 153, 0.3);
        }

        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(0, 255, 153, 0.5);
            color: #0a0a0a;
        }

        .info-box {
            background: rgba(0, 255, 153, 0.1);
            border: 1px solid rgba(0, 255, 153, 0.3);
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }

        .info-box h3 {
            color: #00ff99;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .info-box ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-box li {
            padding: 0.5rem 0;
            color: #ddd;
            position: relative;
            padding-left: 30px;
        }

        .info-box li::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #00ff99;
            position: absolute;
            left: 0;
        }
    </style>
</head>
<body>
    <div class="thank-you-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>

        <h1>Thank You!</h1>
        
        <p>
            Your quote request has been successfully submitted. Our team will review your requirements and get back to you within 24 hours.
        </p>

        <div class="info-box">
            <h3><i class="fas fa-info-circle me-2"></i> What Happens Next?</h3>
            <ul>
                <li>Our team will review your request</li>
                <li>We'll prepare a customized quote</li>
                <li>You'll receive an email within 24 hours</li>
                <li>We'll schedule a consultation call</li>
            </ul>
        </div>

        <p style="font-size: 0.95rem; color: #888;">
            <i class="fas fa-envelope me-2"></i> 
            A confirmation email has been sent to Lilesh and Shriya
        </p>

        <a href="index.php" class="btn-home">
            <i class="fas fa-home me-2"></i> Back to Home
        </a>
    </div>
</body>
</html>
