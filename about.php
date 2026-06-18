<?php 
session_start();
include("options.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - PastTimes Clothing Library</title>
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
        .about-hero {
            background: #2c2418;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fdf8f0;
            position: relative;
            margin-top: 2px;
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
        
        /* About Story Section */
        .about-story {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            margin-bottom: 60px;
        }
        
        .story-content h2 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #2c2418;
            position: relative;
        }
        
        .story-content h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 2px;
            background: #c4a77d;
        }
        
        .story-content p {
            color: #5a4a3a;
            line-height: 1.8;
            margin-bottom: 20px;
            font-size: 16px;
        }
        
        .story-image {
            border-radius: 0;
            overflow: hidden;
            border: 1px solid #e8dcc8;
        }
        
        .story-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        /* Mission & Vision */
        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 60px;
        }
        
        .mission-card, .vision-card {
            background: white;
            padding: 40px;
            border-radius: 0;
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid #e8dcc8;
        }
        
        .mission-card:hover, .vision-card:hover {
            transform: translateY(-5px);
            border-color: #c4a77d;
        }
        
        .mission-card i, .vision-card i {
            font-size: 50px;
            color: #c4a77d;
            margin-bottom: 20px;
        }
        
        .mission-card h3, .vision-card h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #2c2418;
        }
        
        .mission-card p, .vision-card p {
            color: #5a4a3a;
            line-height: 1.6;
            font-size: 15px;
        }
        
        /* Values Section */
        .values-section {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .values-section h2 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #2c2418;
            position: relative;
            display: inline-block;
        }
        
        .values-section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 2px;
            background: #c4a77d;
        }
        
        .values-section p {
            color: #5a4a3a;
            margin-bottom: 40px;
            font-size: 16px;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }
        
        .value-card {
            padding: 35px 25px;
            border-radius: 0;
            transition: all 0.3s ease;
            border: 1px solid #e8dcc8;
            background: white;
        }
        
        .value-card:hover {
            border-color: #c4a77d;
            transform: translateY(-5px);
        }
        
        .value-card i {
            font-size: 45px;
            color: #c4a77d;
            margin-bottom: 20px;
        }
        
        .value-card h4 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #2c2418;
            font-family: 'Playfair Display', serif;
        }
        
        .value-card p {
            font-size: 14px;
            color: #5a4a3a;
            line-height: 1.6;
        }
        
        /* Stats Section - Book Style */
        .stats-section {
            background: #2c2418;
            padding: 60px 0;
            border-radius: 0;
            margin: 60px 0;
            border-top: 1px solid #e8dcc8;
            border-bottom: 1px solid #e8dcc8;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            text-align: center;
            color: #fdf8f0;
        }
        
        .stat-item h3 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 10px;
            color: #c4a77d;
            font-family: 'Playfair Display', serif;
        }
        
        .stat-item p {
            font-size: 14px;
            opacity: 0.9;
            letter-spacing: 1px;
            font-family: monospace;
        }
        
        /* Responsive */
        @media (max-width: 968px) {
            .about-story {
                grid-template-columns: 1fr;
            }
            .mission-vision {
                grid-template-columns: 1fr;
            }
            .values-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 40px;
            }
        }
        
        @media (max-width: 768px) {
            .values-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .hero-overlay h1 {
                font-size: 36px;
            }
            .story-content h2, .values-section h2 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>



<section class="about-hero">
    <div class="hero-overlay">
        <div class="chapter-marker">✦ CHAPTER I ✦</div>
        <h1>About PastTimes</h1>
        <p>Sustainable fashion for a better tomorrow</p>
    </div>
</section>

<main class="container">
    <!-- Our Story -->
    <div class="about-story">
        <div class="story-content">
            <h2>Our Story</h2>
            <p>PastTimes was born from a simple idea - that great fashion shouldn't come at the cost of our planet. Founded in 2020, we set out to create a marketplace where style meets sustainability.</p>
            <p>What started as a small thrift store has grown into a community of conscious consumers who believe in giving pre-loved clothing a second chance. Every piece in our collection tells a story, and we're proud to help continue that story.</p>
            <p>Today, we've helped thousands of customers find unique, high-quality second-hand clothing while reducing textile waste and promoting circular fashion.</p>
        </div>
        <div class="story-image">
            <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=600" alt="Our Store">
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="mission-vision">
        <div class="mission-card">
            <i class="fas fa-bullseye"></i>
            <h3>Our Mission</h3>
            <p>To make sustainable fashion accessible to everyone by providing high-quality pre-loved clothing that's affordable, stylish, and good for the planet.</p>
        </div>
        <div class="vision-card">
            <i class="fas fa-eye"></i>
            <h3>Our Vision</h3>
            <p>A world where fashion is circular, waste is eliminated, and every piece of clothing gets the love it deserves.</p>
        </div>
    </div>

    <!-- Our Values -->
    <div class="values-section">
        <h2>Our Values</h2>
        <p>What drives us every day</p>
        <div class="values-grid">
            <div class="value-card">
                <i class="fas fa-leaf"></i>
                <h4>Sustainability</h4>
                <p>Committed to reducing fashion waste and promoting circular economy</p>
            </div>
            <div class="value-card">
                <i class="fas fa-hand-holding-heart"></i>
                <h4>Quality</h4>
                <p>Every item is carefully inspected for quality and condition</p>
            </div>
            <div class="value-card">
                <i class="fas fa-users"></i>
                <h4>Community</h4>
                <p>Building a community of conscious fashion lovers</p>
            </div>
            <div class="value-card">
                <i class="fas fa-gem"></i>
                <h4>Authenticity</h4>
                <p>Real vintage pieces with unique character and history</p>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <h3>5000+</h3>
                <p><i class="fas fa-users"></i> Happy Customers</p>
            </div>
            <div class="stat-item">
                <h3>10,000+</h3>
                <p><i class="fas fa-tshirt"></i> Items Sold</p>
            </div>
            <div class="stat-item">
                <h3>5000kg</h3>
                <p><i class="fas fa-leaf"></i> Waste Reduced</p>
            </div>
            <div class="stat-item">
                <h3>4.9</h3>
                <p><i class="fas fa-star"></i> Customer Rating</p>
            </div>
        </div>
    </div>
</main>

<?php include("footer.php"); ?>
</body>
</html>