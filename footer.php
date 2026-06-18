<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PastTimes - Second Hand Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Cormorant Garamond', serif;
            background: #fdf8f0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        h1, h2, h3, h4, .logo-area .store-name {
            font-family: 'Playfair Display', serif;
        }
        
        /* Sticky Top Bar - Book Style */
        .top-bar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fdf8f0;
            border-bottom: 1px solid #e8dcc8;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 30px;
        }
        
        .logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
        }
        
        .logo-area img {
            height: 70px;
            width: auto;
            display: block;
            border: 1px solid #e8dcc8;
        }
        
        .logo-area .store-name {
            font-size: 28px;
            font-weight: 800;
            color: #2c2418;
            letter-spacing: 1px;
        }
        
        .logo-area .store-name small {
            font-size: 10px;
            font-style: normal;
            color: #c4a77d;
            display: block;
            margin-top: 4px;
            font-family: monospace;
            letter-spacing: 1px;
        }
        
        .nav-menu {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .nav-item {
            padding: 10px 20px;
            text-decoration: none;
            color: #5a4a3a;
            font-size: 16px;
            font-weight: 500;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .nav-item i {
            font-size: 14px;
            color: #c4a77d;
        }
        
        .nav-item:hover {
            background: #f5efe6;
            color: #c4a77d;
        }
        
        /* Special buttons for login/register - Book Style */
        .login-btn {
            background: #2c2418;
            color: #fdf8f0;
            border: none;
        }
        
        .login-btn:hover {
            background: #c4a77d;
            color: #2c2418;
        }
        
        .register-btn {
            background: transparent;
            color: #2c2418;
            border: 1px solid #2c2418;
        }
        
        .register-btn:hover {
            background: #2c2418;
            color: #fdf8f0;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 50px;
        }
        
        /* Hero Section - Book Style */
        .hero {
            background: #2c2418;
            color: #fdf8f0;
            padding: 80px 40px;
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            border: 1px solid #e8dcc8;
        }
        
        .hero h1 {
            font-size: 56px;
            margin-bottom: 20px;
            font-family: 'Playfair Display', serif;
        }
        
        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .chapter-marker {
            font-family: monospace;
            font-size: 11px;
            letter-spacing: 2px;
            color: #c4a77d;
            margin-bottom: 15px;
        }
        
        .shop-btn {
            display: inline-block;
            padding: 12px 35px;
            background: #c4a77d;
            color: #2c2418;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
            font-family: 'Cormorant Garamond', serif;
            border: none;
        }
        
        .shop-btn:hover {
            background: #d4b78d;
            transform: translateY(-3px);
        }
        
        /* Page Content */
        .page {
            display: none;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .page.active {
            display: block;
        }
        
        .page h1 {
            font-size: 42px;
            color: #2c2418;
            margin-bottom: 20px;
            text-align: center;
            font-family: 'Playfair Display', serif;
        }
        
        .page h1 i {
            color: #c4a77d;
            margin-right: 15px;
        }
        
        .page p {
            font-size: 18px;
            color: #5a4a3a;
            margin-bottom: 20px;
            text-align: center;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .contact-info {
            margin-top: 30px;
            background: white;
            padding: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            border: 1px solid #e8dcc8;
        }
        
        .contact-info p {
            margin: 15px 0;
            text-align: left;
        }
        
        .contact-info i {
            width: 30px;
            color: #c4a77d;
        }
        
        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .product-card {
            background: white;
            overflow: hidden;
            transition: 0.3s;
            cursor: pointer;
            border: 1px solid #e8dcc8;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            border-color: #c4a77d;
        }
        
        .product-image {
            height: 200px;
            background: #f5efe6;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-image i {
            font-size: 60px;
            color: #c4a77d;
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-info h3 {
            font-size: 18px;
            color: #2c2418;
            margin-bottom: 8px;
            font-family: 'Playfair Display', serif;
        }
        
        .product-price {
            color: #c4a77d;
            font-weight: bold;
            font-size: 20px;
        }
        
        /* Form Styles - Book Style */
        .form-container {
            max-width: 400px;
            margin: 30px auto;
            text-align: left;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #5a4a3a;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e8dcc8;
            background: white;
            font-size: 14px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #c4a77d;
        }
        
        .form-btn {
            width: 100%;
            padding: 12px;
            background: #2c2418;
            color: #fdf8f0;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            font-family: 'Cormorant Garamond', serif;
            transition: all 0.3s;
        }
        
        .form-btn:hover {
            background: #c4a77d;
            transform: translateY(-2px);
        }
        
        /* Footer - Book Style */
        .footer {
            background: #2c2418;
            color: #fdf8f0;
            padding: 50px 50px 20px;
            margin-top: 50px;
            border-top: 1px solid #e8dcc8;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer-section h3 {
            font-size: 20px;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
            font-family: 'Playfair Display', serif;
            color: #c4a77d;
        }
        
        .footer-section h3:after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 2px;
            background: #c4a77d;
        }
        
        .footer-section p {
            color: #aaa;
            line-height: 1.8;
            font-size: 14px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 12px;
        }
        
        .footer-section ul li a {
            color: #aaa;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .footer-section ul li a:hover {
            color: #c4a77d;
            padding-left: 5px;
        }
        
        .footer-section ul li i {
            color: #c4a77d;
            width: 25px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fdf8f0;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .social-links a:hover {
            background: #c4a77d;
            color: #2c2418;
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #888;
            font-size: 13px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        @media (max-width: 768px) {
            .top-bar {
                padding: 15px 20px;
            }
            .logo-area img {
                height: 50px;
            }
            .logo-area .store-name {
                font-size: 20px;
            }
            .nav-menu {
                width: 100%;
                justify-content: center;
            }
            .nav-item {
                padding: 6px 14px;
                font-size: 14px;
            }
            .hero h1 {
                font-size: 32px;
            }
            .hero {
                padding: 40px 20px;
            }
            .page h1 {
                font-size: 28px;
            }
            .main-content {
                padding: 30px 20px;
            }
            .footer {
                padding: 40px 20px 20px;
            }
            .footer-content {
                gap: 30px;
            }
        }
    </style>
</head>
<body>
  
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>PastTimes</h3>
                <p>Quality pre-loved fashion at affordable prices. Sustainable shopping for a better tomorrow.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#" onclick="showPage('home')">Home</a></li>
                    <li><a href="#" onclick="showPage('shop')">Shop</a></li>
                    <li><a href="#" onclick="showPage('orders')">Orders</a></li>
                    <li><a href="#" onclick="showPage('about')">About Us</a></li>
                    <li><a href="#" onclick="showPage('contact')">Contact Us</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Shipping Policy</a></li>
                    <li><a href="#">Returns & Exchanges</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
    
        
        <div class="footer-bottom">
            <p>&copy; 2024 PastTimes - Second Hand Store. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        function showPage(pageName) {
            // Hide all pages
            const pages = ['home', 'shop', 'orders', 'contact', 'about', 'login', 'register'];
            pages.forEach(page => {
                const pageElement = document.getElementById(`${page}-page`);
                if (pageElement) {
                    pageElement.classList.remove('active');
                }
            });
            
            // Show selected page
            const selectedPage = document.getElementById(`${pageName}-page`);
            if (selectedPage) {
                selectedPage.classList.add('active');
            }
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>