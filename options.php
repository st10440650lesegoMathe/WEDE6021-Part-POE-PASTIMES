<?php

// Get user info if logged in
$is_logged_in = false;
$user_name = '';

if(isset($_SESSION['user_id']) && isset($_SESSION['full_name'])) {
    $is_logged_in = true;
    $user_name = $_SESSION['full_name'];
} elseif(isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $is_logged_in = true;
    $user_name = $_SESSION['username'];
}

// Get cart count for badge
$cart_count = 0;
if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'] ?? 1;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PastTimes - Second Hand Clothing Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fdf8f0;
            font-family: 'Cormorant Garamond', serif;
            color: #2c2418;
            line-height: 1.7;
        }

        h1, h2, h3, h4, .usermenu_book-logo {
            font-family: 'Playfair Display', serif;
        }

        /* Book Theme Header */
        .usermenu_book-header {
            padding: 20px 5%;
            border-bottom: 1px solid #e8dcc8;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fdf8f0;
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap;
            gap: 20px;
        }

        .usermenu_book-logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .usermenu_book-logo:hover {
            color: #c4a77d;
        }

        .usermenu_book-logo span {
            font-size: 10px;
            letter-spacing: 3px;
            display: block;
            font-style: normal;
            color: #c4a77d;
        }

        .usermenu_book-nav {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .usermenu_book-nav a {
            text-decoration: none;
            color: #2c2418;
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px;
            letter-spacing: 1px;
            transition: color 0.3s;
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .usermenu_book-nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: #c4a77d;
            transition: width 0.3s;
        }

        .usermenu_book-nav a:hover::after {
            width: 100%;
        }

        .usermenu_book-nav a:hover {
            color: #c4a77d;
        }

        .usermenu_book-actions {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .usermenu_book-icon {
            font-size: 17px;
            color: #2c2418;
            position: relative;
            cursor: pointer;
            transition: color 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Cormorant Garamond', serif;
        }

        .usermenu_book-icon:hover {
            color: #c4a77d;
        }

        .usermenu_cart-count {
            position: absolute;
            top: -10px;
            right: -12px;
            background: #c4a77d;
            color: white;
            font-size: 10px;
            font-family: monospace;
            padding: 2px 6px;
            border-radius: 50%;
            min-width: 18px;
            text-align: center;
        }

        /* User Dropdown - Book Theme */
        .usermenu_user-menu {
            position: relative;
            display: inline-block;
        }

        .usermenu_user-btn {
            background: #2c2418;
            color: #fdf8f0;
            padding: 8px 18px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-family: 'Cormorant Garamond', serif;
            font-size: 14px;
            transition: all 0.3s;
            border: none;
        }

        .usermenu_user-btn i {
            font-size: 14px;
        }

        .usermenu_user-btn:hover {
            background: #c4a77d;
        }

        .usermenu_dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 45px;
            background: #fdf8f0;
            min-width: 220px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-radius: 8px;
            z-index: 100;
            overflow: hidden;
            border: 1px solid #e8dcc8;
        }

        .usermenu_user-menu:hover .usermenu_dropdown-content {
            display: block;
        }

        .usermenu_dropdown-item {
            padding: 12px 20px;
            text-decoration: none;
            color: #2c2418;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
            cursor: pointer;
            border-bottom: 1px solid #e8dcc8;
            font-family: 'Cormorant Garamond', serif;
            font-size: 14px;
        }

        .usermenu_dropdown-item:last-child {
            border-bottom: none;
        }

        .usermenu_dropdown-item:hover {
            background: #f5efe6;
            color: #c4a77d;
        }

        .usermenu_dropdown-item i {
            width: 20px;
            color: #c4a77d;
        }

        .usermenu_user-welcome {
            padding: 12px 20px;
            background: #f5efe6;
            border-bottom: 1px solid #e8dcc8;
            font-weight: 600;
            color: #c4a77d;
            font-size: 13px;
            font-family: 'Cormorant Garamond', serif;
        }

        /* Book Buttons */
        .usermenu_book-btn {
            background: #2c2418;
            color: #fdf8f0;
            padding: 8px 18px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-family: 'Cormorant Garamond', serif;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            border: none;
        }

        .usermenu_book-btn:hover {
            background: #c4a77d;
        }

        .usermenu_book-btn-outline {
            background: transparent;
            border: 1px solid #2c2418;
            color: #2c2418;
        }

        .usermenu_book-btn-outline:hover {
            background: #2c2418;
            color: #fdf8f0;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .usermenu_book-header {
                flex-direction: column;
                text-align: center;
            }
            .usermenu_book-nav {
                justify-content: center;
            }
            .usermenu_book-actions {
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .usermenu_book-nav {
                gap: 15px;
            }
            .usermenu_book-nav a {
                font-size: 13px;
            }
            .usermenu_book-logo {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <!-- Book Theme Header for PastTimes Clothing Store -->
    <header class="usermenu_book-header">
        <div class="usermenu_book-logo" onclick="window.location.href='index.php'">
            PASTTIMES
            <span>CLOTHING LIBRARY</span>
        </div>
        
        <nav class="usermenu_book-nav">
            <a href="index.php"><i class="fas fa-book-open"></i> Home</a>
            <a href="shop.php"><i class="fas fa-tshirt"></i> Shop</a>
            <a href="about.php"><i class="fas fa-leaf"></i> About</a>
            <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
        </nav>
        
        <div class="usermenu_book-actions">
            <?php if($is_logged_in): ?>
                <!-- Cart when logged in -->
                <a href="cart.php" class="usermenu_book-icon" style="position: relative;">
                    <i class="fas fa-shopping-bag"></i> Cart
                    <?php if($cart_count > 0): ?>
                        <span class="usermenu_cart-count"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
                <a href="orders.php" class="usermenu_book-icon">
                    <i class="fas fa-truck"></i> Orders
                </a>
                <!-- User Dropdown -->
                <div class="usermenu_user-menu">
                    <div class="usermenu_user-btn">
                        <i class="fas fa-user-circle"></i>
                        <?php echo htmlspecialchars($user_name); ?>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="usermenu_dropdown-content">
                        <div class="usermenu_user-welcome">
                            <i class="fas fa-user"></i> Welcome, <?php echo htmlspecialchars($user_name); ?>
                        </div>
                    
                        <div class="usermenu_dropdown-item" onclick="window.location.href='logout.php'">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Cart when not logged in -->
                <a href="cart.php" class="usermenu_book-icon" style="position: relative;">
                    <i class="fas fa-shopping-bag"></i> Cart
                    <?php if($cart_count > 0): ?>
                        <span class="usermenu_cart-count"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
                <!-- Login/Register buttons -->
                <a href="login.php" class="usermenu_book-btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="register.php" class="usermenu_book-btn usermenu_book-btn-outline">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            <?php endif; ?>
        </div>
    </header>
</body>
</html>