<?php 
session_start();
include("options.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - PastTimes Clothing Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fdf8f0 !important;
            font-family: 'Cormorant Garamond', serif;
            color: #2c2418;
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }

        /* Hero Section - Book Style */
        .contact-hero {
            background: #2c2418;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fdf8f0;
            position: relative;
            border-bottom: 1px solid #e8dcc8;
        }

        .hero-overlay h1 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 15px;
            font-family: 'Playfair Display', serif;
        }

        .hero-overlay p {
            font-size: 18px;
            opacity: 0.9;
            font-family: 'Cormorant Garamond', serif;
        }

        .chapter-marker {
            font-family: monospace;
            font-size: 12px;
            letter-spacing: 3px;
            color: #c4a77d;
            margin-bottom: 15px;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
            background: #fdf8f0;
        }

        /* Contact Grid */
        .contact-main {
            padding: 60px 20px;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }

        .section-title {
            font-size: 36px;
            font-weight: 700;
            position: relative;
            padding-bottom: 12px;
            margin-bottom: 25px;
            color: #2c2418;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 2px;
            background: #c4a77d;
        }

        .intro-text {
            margin-bottom: 40px;
            color: #5a4a3a;
            line-height: 1.7;
            font-size: 16px;
        }

        /* Info Items */
        .info-item {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            align-items: flex-start;
        }
        
        .icon-box {
            width: 50px;
            height: 50px;
            background: white;
            color: #c4a77d;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0;
            font-size: 20px;
            border: 1px solid #e8dcc8;
        }
        
        .info-item h4 {
            margin-bottom: 8px;
            font-size: 18px;
            color: #2c2418;
            font-family: 'Playfair Display', serif;
        }
        
        .info-item p {
            color: #5a4a3a;
            font-size: 15px;
            line-height: 1.6;
        }
        
        .info-item span {
            font-size: 13px;
            color: #c4a77d;
        }

        /* Form Card - Book Style */
        .contact-form-card {
            background: white;
            padding: 40px;
            border-radius: 0;
            border: 1px solid #e8dcc8;
        }
        
        .contact-form-card h3 {
            margin-bottom: 10px;
            font-size: 28px;
            color: #2c2418;
            font-family: 'Playfair Display', serif;
        }
        
        .contact-form-card p {
            color: #5a4a3a;
            margin-bottom: 30px;
            font-size: 15px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e8dcc8;
            border-radius: 0;
            background: #fdf8f0;
            outline: none;
            font-size: 14px;
            font-family: 'Cormorant Garamond', serif;
            color: #2c2418;
        }
        
        .form-group input:focus, .form-group textarea:focus {
            border-color: #c4a77d;
        }
        
        .form-group input::placeholder, .form-group textarea::placeholder {
            color: #aaa;
        }
        
        .send-btn {
            width: 100%;
            padding: 14px;
            background: #2c2418;
            color: #fdf8f0;
            border: none;
            border-radius: 0;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            font-family: 'Cormorant Garamond', serif;
            transition: all 0.3s;
        }
        
        .send-btn:hover {
            background: #c4a77d;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .hero-overlay h1 {
                font-size: 42px;
            }
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 28px;
            }
            .contact-form-card {
                padding: 25px;
            }
            .info-item {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .section-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
            .section-title {
                text-align: center;
            }
            .intro-text {
                text-align: center;
            }
        }
    </style>
</head>
<body>


<section class="contact-hero">
    <div class="hero-overlay">
        <div class="chapter-marker">✦ CORRESPONDENCE ✦</div>
        <h1>Get in Touch</h1>
        <p>We'd love to hear from you. Whether you have a question,<br>collaboration idea, or just want to say hello.</p>
    </div>
</section>

<main class="container contact-main">
    <div class="contact-grid">
        
        <!-- Contact Information -->
        <div class="contact-info">
            <h2 class="section-title">Contact Us</h2>
            <p class="intro-text">Got questions? We're here to help. Reach out to us through any of these channels and we'll get back to you within 24 hours.</p>

            <div class="info-item">
                <div class="icon-box"><i class="fas fa-location-dot"></i></div>
                <div>
                    <h4>Visit Our Library</h4>
                    <p>Montana<br>Pretoria, 012<br>South Africa</p>
                </div>
            </div>

            <div class="info-item">
                <div class="icon-box"><i class="fas fa-phone"></i></div>
                <div>
                    <h4>Call Us</h4>
                    <p>+27 12 165 7667<br><span>Mon-Fri: 9am - 5pm</span></p>
                </div>
            </div>

            <div class="info-item">
                <div class="icon-box"><i class="fas fa-envelope"></i></div>
                <div>
                    <h4>Email Us</h4>
                    <p>hello@pasttimes.co.za<br>support@pasttimes.co.za</p>
                </div>
            </div>

            <div class="info-item">
                <div class="icon-box"><i class="fas fa-clock"></i></div>
                <div>
                    <h4>Library Hours</h4>
                    <p>Monday - Friday: 9:00 - 18:00<br>Saturday: 10:00 - 15:00</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-card">
            <h3>Send a Letter</h3>
            <p>Fill out the form below and we'll respond as soon as possible.</p>
            
            <form method="POST" action="send_message.php">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <input type="text" name="subject" placeholder="Subject">
                </div>
                <div class="form-group">
                    <textarea name="message" rows="5" placeholder="Your Message"></textarea>
                </div>
                <button type="submit" class="send-btn">Send Message <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>

    </div>
</main>

<?php include("footer.php"); ?>
</body>
</html>