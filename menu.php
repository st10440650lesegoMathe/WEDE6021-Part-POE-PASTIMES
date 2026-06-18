<?php
//include("createTable.php");
include("DBCOnn.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Get current page
$current_page = isset($_GET['page']) ? $_GET['page'] : 'products';
// Get admin name
$admin_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : (isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PastTimes - Admin Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cormorant Garamond', serif;
            background: #fdf8f0;
            min-height: 100vh;
        }

        h1,
        h2,
        h3,
        .adminmenu_logo-area .adminmenu_store-name {
            font-family: 'Playfair Display', serif;
        }

        /* Sticky Top Bar - Book Style */
        .adminmenu_top-bar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fdf8f0;
            border-bottom: 2px solid #e8dcc8;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .adminmenu_logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .adminmenu_logo-area:hover {
            transform: translateY(-2px);
        }

        .adminmenu_logo-area img {
            height: 70px;
            width: auto;
            display: block;
            border: 1px solid #e8dcc8;
            padding: 5px;
            background: white;
        }

        .adminmenu_logo-area .adminmenu_store-name {
            font-size: 28px;
            font-weight: 800;
            color: #2c2418;
            letter-spacing: 2px;
            position: relative;
        }

        .adminmenu_logo-area .adminmenu_store-name::before {
            content: '✦';
            position: absolute;
            left: -20px;
            color: #c4a77d;
            font-size: 14px;
        }

        .adminmenu_logo-area .adminmenu_store-name small {
            font-size: 10px;
            font-style: normal;
            color: #c4a77d;
            display: block;
            margin-top: 4px;
            font-family: monospace;
            letter-spacing: 2px;
        }

        .adminmenu_nav-menu {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .adminmenu_nav-item {
            padding: 10px 22px;
            text-decoration: none;
            color: #5a4a3a;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            border: 1px solid #e8dcc8;
            font-family: 'Cormorant Garamond', serif;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .adminmenu_nav-item::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #c4a77d;
            transition: width 0.3s ease;
        }

        .adminmenu_nav-item:hover::before {
            width: 100%;
        }

        .adminmenu_nav-item i {
            font-size: 15px;
            color: #c4a77d;
        }

        .adminmenu_nav-item:hover {
            background: #f5efe6;
            color: #c4a77d;
            transform: translateY(-2px);
            border-color: #c4a77d;
        }

        .adminmenu_nav-item.active {
            background: #2c2418;
            color: #fdf8f0;
            border-color: #2c2418;
        }

        .adminmenu_nav-item.active i {
            color: #c4a77d;
        }

        .adminmenu_nav-item.active::before {
            width: 100%;
            background: #c4a77d;
        }

        .adminmenu_logout-btn {
            background: #fdf8f0;
            color: #dc2626;
            border-color: #f5efe6;
        }

        .adminmenu_logout-btn:hover {
            background: #fee2e2;
            color: #dc2626;
            border-color: #dc2626;
        }

        .adminmenu_logout-btn:hover i {
            color: #dc2626;
        }

        /* Welcome Section */
        .adminmenu_welcome {
            background: linear-gradient(135deg, #2c2418 0%, #1a1510 100%);
            margin: 20px 5% 0 5%;
            padding: 30px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            border: 1px solid #e8dcc8;
        }

        .adminmenu_welcome-text .adminmenu_chapter-marker {
            font-family: monospace;
            font-size: 11px;
            letter-spacing: 3px;
            color: #c4a77d;
            margin-bottom: 10px;
        }

        .adminmenu_welcome-text h2 {
            font-size: 28px;
            font-weight: 700;
            color: #fdf8f0;
            margin-bottom: 8px;
        }

        .adminmenu_welcome-text p {
            font-size: 15px;
            color: #aaa;
            font-family: 'Cormorant Garamond', serif;
        }

        .adminmenu_welcome-stats {
            display: flex;
            gap: 30px;
        }

        .adminmenu_stat {
            text-align: center;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.05);
            border-left: 2px solid #c4a77d;
        }

        .adminmenu_stat h3 {
            font-size: 28px;
            font-weight: 800;
            color: #c4a77d;
        }

        .adminmenu_stat p {
            font-size: 11px;
            color: #aaa;
            letter-spacing: 1px;
            font-family: monospace;
        }

        /* Content Area */
        .adminmenu_content {
            padding: 40px 5%;
            min-height: 400px;
        }

        .adminmenu_content-card {
            background: white;
            border: 1px solid #e8dcc8;
            padding: 30px;
            text-align: center;
        }

        .adminmenu_content-card h3 {
            font-size: 24px;
            color: #2c2418;
            margin-bottom: 15px;
        }

        .adminmenu_content-card p {
            color: #5a4a3a;
            font-size: 15px;
            margin-bottom: 20px;
        }

        .adminmenu_content-card i {
            font-size: 48px;
            color: #c4a77d;
            margin-bottom: 15px;
        }

        .adminmenu_quick-links {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .adminmenu_quick-link {
            background: #fdf8f0;
            border: 1px solid #e8dcc8;
            padding: 25px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .adminmenu_quick-link:hover {
            transform: translateY(-5px);
            border-color: #c4a77d;
            background: white;
        }

        .adminmenu_quick-link i {
            font-size: 32px;
            color: #c4a77d;
            margin-bottom: 12px;
        }

        .adminmenu_quick-link h4 {
            font-size: 16px;
            color: #2c2418;
            margin-bottom: 5px;
            font-family: 'Playfair Display', serif;
        }

        .adminmenu_quick-link p {
            font-size: 12px;
            color: #5a4a3a;
        }

        @media (max-width: 768px) {
            .adminmenu_top-bar {
                padding: 15px 20px;
                flex-direction: column;
                text-align: center;
            }

            .adminmenu_logo-area img {
                height: 50px;
            }

            .adminmenu_logo-area .adminmenu_store-name {
                font-size: 22px;
            }

            .adminmenu_nav-item {
                padding: 8px 16px;
                font-size: 13px;
            }

            .adminmenu_welcome {
                flex-direction: column;
                text-align: center;
                margin: 15px 20px 0 20px;
                padding: 25px;
            }

            .adminmenu_welcome-stats {
                flex-wrap: wrap;
                justify-content: center;
            }

            .adminmenu_quick-links {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .adminmenu_quick-links {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Sticky Top Bar Menu -->
    <div class="adminmenu_top-bar">
        <div class="adminmenu_logo-area" onclick="window.location.href='index.php'">
            <img src="logo.png" alt="PastTimes Logo" onerror="this.src='https://via.placeholder.com/70x70?text=PT'">
            <div class="adminmenu_store-name">
                PastTimes
                <small>ADMIN LIBRARY</small>
            </div>
        </div>
        <div class="adminmenu_nav-menu"> <a href="users.php" class="adminmenu_nav-item <?php echo $current_page == 'users' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Users
            </a>
            <a href="add_products.php" class="adminmenu_nav-item <?php echo $current_page == 'add_product' ? 'active' : ''; ?>">
                <i class="fas fa-feather-alt"></i> Add Product
            </a>
            <a href="view_product.php" class="adminmenu_nav-item <?php echo $current_page == 'view_products' ? 'active' : ''; ?>">
                <i class="fas fa-tshirt"></i> View Products
            </a>

            <a href="view_orders.php" class="adminmenu_nav-item <?php echo $current_page == 'orders' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i> Orders
            </a>
            <a href="logout.php" class="adminmenu_nav-item adminmenu_logout-btn">
                <i class="fas fa-sign-out-alt"></i> Sign Out
            </a>
        </div>
    </div>





</body>

</html>