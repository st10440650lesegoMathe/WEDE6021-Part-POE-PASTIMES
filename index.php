<?php
include("createTable.php");
include("DBCOnn.php");

// Get featured products
$featured_products = $conn->query("SELECT * FROM tblClothes WHERE quantity > 0 ORDER BY created_at DESC LIMIT 8");

// Get cart count for badge
$cart_count = 0;
if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'] ?? 1;
    }
}

// Handle Add to Cart AJAX request
if(isset($_POST['action']) && $_POST['action'] == 'add_to_cart') {
    header('Content-Type: application/json');
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity'] ?? 1);
    
    $stmt = $conn->prepare("SELECT * FROM tblClothes WHERE clothes_id = ? AND quantity > 0");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product_query = $stmt->get_result();
    
    if($product = $product_query->fetch_assoc()) {
        if(!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if(isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product_id,
                'name' => $product['product_name'],
                'price' => $product['selling_price'],
                'quantity' => $quantity,
                'image' => $product['image_url']
            ];
        }
        
        $new_count = 0;
        foreach($_SESSION['cart'] as $item) {
            $new_count += $item['quantity'];
        }
        
        echo json_encode(['success' => true, 'cart_count' => $new_count]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not available']);
    }
    $stmt->close();
    exit;
}
?>



<?php 

include("options.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PastTimes - The Fashion Library</title>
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

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        /* Book Page Container */
        .book-page {
             width: 100%;
            margin: 0 auto;
            background: #fdf8f0;
            box-shadow: 0 0 50px rgba(0,0,0,0.05);
        }

        /* Vintage Header */
        .book-header {
            padding: 25px 5%;
            border-bottom: 1px solid #e8dcc8;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fdf8f0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .book-logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .book-logo span {
            font-size: 11px;
            letter-spacing: 4px;
            display: block;
            font-style: normal;
            color: #c4a77d;
        }

        .book-nav {
            display: flex;
            gap: 35px;
        }

        .book-nav a {
            text-decoration: none;
            color: #2c2418;
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px;
            letter-spacing: 1px;
            transition: color 0.3s;
            position: relative;
        }

        .book-nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: #c4a77d;
            transition: width 0.3s;
        }

        .book-nav a:hover::after {
            width: 100%;
        }

        .book-nav a:hover {
            color: #c4a77d;
        }

        .book-actions {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .book-icon {
            font-size: 18px;
            color: #2c2418;
            position: relative;
            cursor: pointer;
            transition: color 0.3s;
            text-decoration: none;
        }

        .book-icon:hover {
            color: #c4a77d;
        }

        .cart-count {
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

        /* Hero Section - Fashion Chapter */
        .book-hero {
            padding: 100px 10%;
            background: linear-gradient(rgba(253,248,240,0.92), rgba(253,248,240,0.96)), url('https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=1920') center/cover;
            text-align: center;
            border-bottom: 1px solid #e8dcc8;
        }

        .chapter-marker {
            font-family: monospace;
            font-size: 12px;
            letter-spacing: 3px;
            color: #c4a77d;
            margin-bottom: 20px;
        }

        .book-hero h1 {
            font-size: 72px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .book-hero p {
            max-width: 600px;
            margin: 0 auto 40px;
            font-size: 18px;
            color: #5a4a3a;
        }

        .book-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 35px;
            background: #2c2418;
            color: #fdf8f0;
            text-decoration: none;
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .book-btn i {
            transition: transform 0.3s;
        }

        .book-btn:hover {
            background: #c4a77d;
        }

        .book-btn:hover i {
            transform: translateX(5px);
        }

        .book-btn-outline {
            background: transparent;
            border: 1px solid #2c2418;
            color: #2c2418;
        }

        .book-btn-outline:hover {
            background: #2c2418;
            color: #fdf8f0;
        }

        /* Stats - Fashion Footprints */
        .book-stats {
            padding: 60px 10%;
            background: #f5efe6;
            border-bottom: 1px solid #e8dcc8;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 42px;
            font-weight: 800;
            color: #c4a77d;
            margin-bottom: 10px;
        }

        .stat-item p {
            font-size: 14px;
            letter-spacing: 1px;
            color: #5a4a3a;
        }

        /* Features - Why PastTimes */
        .book-features {
            padding: 80px 10%;
            background: #fdf8f0;
            border-bottom: 1px solid #e8dcc8;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .chapter-number {
            font-family: monospace;
            font-size: 14px;
            color: #c4a77d;
            letter-spacing: 3px;
            margin-bottom: 10px;
        }

        .section-header h2 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-header p {
            font-size: 16px;
            color: #5a4a3a;
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .feature-card {
            text-align: center;
            padding: 40px 20px;
            border: 1px solid #e8dcc8;
            background: white;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: #c4a77d;
        }

        .feature-icon {
            font-size: 48px;
            color: #c4a77d;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 14px;
            color: #5a4a3a;
            line-height: 1.6;
        }

        /* Products - Fashion Collection */
        .book-products {
            padding: 80px 10%;
            background: #f5efe6;
            border-bottom: 1px solid #e8dcc8;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .product-card {
            background: white;
            border: 1px solid #e8dcc8;
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-8px);
            border-color: #c4a77d;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .product-image {
            height: 320px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            background: #f5efe6;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #c4a77d;
            color: white;
            padding: 3px 12px;
            font-size: 10px;
            font-family: monospace;
            letter-spacing: 1px;
        }

        .product-info {
            padding: 20px;
        }

        .product-info h3 {
            font-size: 18px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .product-info h3:hover {
            color: #c4a77d;
        }

        .product-meta {
            display: flex;
            gap: 8px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .product-meta span {
            font-size: 11px;
            font-family: monospace;
            background: #f5efe6;
            padding: 2px 8px;
            color: #5a4a3a;
        }

        .product-price {
            font-size: 22px;
            font-weight: 700;
            color: #c4a77d;
            margin: 10px 0;
        }

        .product-original {
            font-size: 14px;
            text-decoration: line-through;
            color: #aaa;
            margin-left: 8px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e8dcc8;
        }

        .add-to-cart {
            flex: 1;
            background: #2c2418;
            color: white;
            border: none;
            padding: 10px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .add-to-cart:hover {
            background: #c4a77d;
        }

        .quick-view {
            background: transparent;
            border: 1px solid #e8dcc8;
            padding: 10px 15px;
            cursor: pointer;
            transition: all 0.3s;
            color: #2c2418;
        }

        .quick-view:hover {
            border-color: #c4a77d;
            color: #c4a77d;
        }

        /* Newsletter */
        .book-newsletter {
            padding: 80px 10%;
            background: #2c2418;
            color: #fdf8f0;
            text-align: center;
        }

        .book-newsletter h2 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .book-newsletter p {
            margin-bottom: 30px;
            opacity: 0.8;
        }

        .newsletter-form {
            display: flex;
            justify-content: center;
            gap: 10px;
            max-width: 450px;
            margin: 0 auto;
            flex-wrap: wrap;
        }

        .newsletter-form input {
            flex: 1;
            padding: 14px 20px;
            border: 1px solid #5a4a3a;
            background: transparent;
            color: #fdf8f0;
            font-family: 'Cormorant Garamond', serif;
            outline: none;
            min-width: 200px;
        }

        .newsletter-form input::placeholder {
            color: #8a7a6a;
        }

        .newsletter-form button {
            background: #c4a77d;
            border: none;
            padding: 14px 30px;
            color: #2c2418;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .newsletter-form button:hover {
            background: #d4b78d;
        }

        .view-all {
            text-align: center;
            margin-top: 60px;
        }

        /* Toast */
        .book-toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2c2418;
            color: #fdf8f0;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s;
            font-family: 'Cormorant Garamond', serif;
            border-left: 3px solid #c4a77d;
        }

        .book-toast.show {
            transform: translateX(0);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .features-grid, .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .book-nav {
                display: none;
            }
            .book-hero h1 {
                font-size: 42px;
            }
            .features-grid, .products-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .section-header h2 {
                font-size: 32px;
            }
            .product-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="book-page">
   

    <!-- Hero Section -->
    <section class="book-hero">
        <div class="chapter-marker">✦ SUSTAINABLE FASHION ✦</div>
        <h1>The PastTimes<br>Clothing Library</h1>
        <p>Every garment tells a story. Browse our curated collection of premium second-hand clothing.</p>
        <div>
            <a href="shop.php" class="book-btn">Explore Collection <i class="fas fa-arrow-right"></i></a>
            <a href="about.php" class="book-btn book-btn-outline" style="margin-left: 15px;">Our Mission <i class="fas fa-leaf"></i></a>
        </div>
    </section>

    <!-- Stats -->
    <section class="book-stats">
        <div class="stats-grid">
            <div class="stat-item"><h3>5,000+</h3><p><i class="fas fa-users"></i> Happy Customers</p></div>
            <div class="stat-item"><h3>15k+</h3><p><i class="fas fa-tshirt"></i> Items Sold</p></div>
            <div class="stat-item"><h3>98%</h3><p><i class="fas fa-star"></i> Satisfaction Rate</p></div>
            <div class="stat-item"><h3>24/7</h3><p><i class="fas fa-headset"></i> Support</p></div>
        </div>
    </section>

    <!-- Features -->
    <section class="book-features">
        <div class="section-header">
            <div class="chapter-number">✦ WHY PASTTIMES ✦</div>
            <h2>Why Choose <i class="fas fa-tshirt"></i> Us?</h2>
            <p>Quality second-hand fashion with purpose</p>
        </div>
        <div class="features-grid">
            <div class="feature-card"><div class="feature-icon"><i class="fas fa-leaf"></i></div><h3>Sustainable</h3><p>Give clothes a second life. Reduce fashion waste.</p></div>
            <div class="feature-card"><div class="feature-icon"><i class="fas fa-tag"></i></div><h3>Affordable</h3><p>Up to 70% off retail. Quality you can afford.</p></div>
            <div class="feature-card"><div class="feature-icon"><i class="fas fa-check-circle"></i></div><h3>Quality Checked</h3><p>Every piece inspected. No compromises.</p></div>
            <div class="feature-card"><div class="feature-icon"><i class="fas fa-truck-fast"></i></div><h3>Fast Shipping</h3><p>Free shipping on orders R500+.</p></div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="book-products">
        <div class="section-header">
            <div class="chapter-number">✦ FEATURED PIECES ✦</div>
            <h2>This Week's <i class="fas fa-crown"></i> Favorites</h2>
            <p>Our most loved clothing items this season</p>
        </div>
        <div class="products-grid">
            <?php if($featured_products && $featured_products->num_rows > 0): ?>
                <?php while($product = $featured_products->fetch_assoc()): 
                    $has_discount = isset($product['original_price']) && $product['original_price'] && $product['original_price'] > $product['selling_price'];
                    $discount_percent = $has_discount ? round((($product['original_price'] - $product['selling_price']) / $product['original_price']) * 100) : 0;
                ?>
                    <div class="product-card">
                        <div class="product-image" onclick="location.href='product.php?id=<?php echo $product['clothes_id']; ?>'">
                            <?php if($has_discount): ?>
                                <div class="product-badge">-<?php echo $discount_percent; ?>% OFF</div>
                            <?php elseif(isset($product['created_at']) && strtotime($product['created_at']) > strtotime('-7 days')): ?>
                                <div class="product-badge">NEW ARRIVAL</div>
                            <?php endif; ?>
                            <?php 
                            $image_path = $product['image_url'] ?? '';
                            $image_exists = $image_path && file_exists($image_path);
                            ?>
                            <?php if($image_exists): ?>
                                <img src="<?php echo $image_path; ?>" alt="<?php echo $product['product_name']; ?>" loading="lazy">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f5efe6;">
                                    <i class="fas fa-tshirt" style="font-size: 55px; color: #c4a77d;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3 onclick="location.href='product.php?id=<?php echo $product['clothes_id']; ?>'"><?php echo $product['product_name']; ?></h3>
                            <div class="product-meta">
                                <span><i class="fas fa-tag"></i> <?php echo $product['category']; ?></span>
                                <span><i class="fas fa-ruler"></i> <?php echo $product['size']; ?></span>
                                <span><i class="fas fa-venus-mars"></i> <?php echo $product['gender']; ?></span>
                                <span><i class="fas fa-star"></i> <?php echo $product['condition_product']; ?></span>
                            </div>
                            <div class="product-price">
                                R<?php echo number_format($product['selling_price'], 2); ?>
                                <?php if($has_discount): ?>
                                    <span class="product-original">R<?php echo number_format($product['original_price'], 2); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <button class="add-to-cart" data-id="<?php echo $product['clothes_id']; ?>" data-name="<?php echo $product['product_name']; ?>">
                                    <i class="fas fa-shopping-bag"></i> Add to Bag
                                </button>
                                <button class="quick-view" onclick="location.href='shop.php'">
                                    <i class="fas fa-eye"></i> More
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; grid-column: 1/-1; padding: 60px;">
                    <i class="fas fa-tshirt" style="font-size: 64px; color: #c4a77d;"></i>
                    <p style="margin-top: 20px;">No products available yet. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="view-all">
            <a href="shop.php" class="book-btn">Browse All Clothing <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="book-newsletter">
        <h2><i class="fas fa-envelope"></i> Stay Updated</h2>
        <p>Get early access to new arrivals and sustainable fashion tips.</p>
        <form class="newsletter-form" method="POST">
            <input type="email" name="email" placeholder="Your email address" required>
            <button type="submit">Subscribe <i class="fas fa-paper-plane"></i></button>
        </form>
    </section>
</div>

<!-- Toast -->
<div id="bookToast" class="book-toast">
    <i class="fas fa-check-circle"></i>
    <span id="toastMessage">Added to bag!</span>
</div>

<?php include("footer.php"); ?>

<script>
    function showToast(message, isError = false) {
        const toast = document.getElementById('bookToast');
        const toastMessage = document.getElementById('toastMessage');
        const icon = toast.querySelector('i');
        
        toastMessage.textContent = message;
        
        if (isError) {
            icon.className = 'fas fa-exclamation-circle';
        } else {
            icon.className = 'fas fa-check-circle';
        }
        
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    }
    
    function updateCartCount(count) {
        const cartCountElements = document.querySelectorAll('.cart-count');
        cartCountElements.forEach(el => {
            if (count > 0) {
                el.textContent = count;
                el.style.display = 'inline-block';
            } else {
                el.style.display = 'none';
            }
        });
    }
    
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (this.classList.contains('loading')) return;
            
            const productId = this.getAttribute('data-id');
            const productName = this.getAttribute('data-name');
            const originalText = this.innerHTML;
            
            this.classList.add('loading');
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            
            try {
                const formData = new FormData();
                formData.append('action', 'add_to_cart');
                formData.append('product_id', productId);
                formData.append('quantity', 1);
                
                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast(`${productName} added to bag!`);
                    updateCartCount(data.cart_count);
                } else {
                    showToast(data.message || 'Failed to add', true);
                }
            } catch (error) {
                showToast('Error occurred', true);
            } finally {
                this.classList.remove('loading');
                this.innerHTML = originalText;
            }
        });
    });
</script>

</body>
</html>

<?php 
if(isset($conn) && $conn) {
    $conn->close();
}
?>