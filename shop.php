<?php
include("DBCOnn.php");

$where = ["quantity > 0"];
$params = [];
$types = "";

if(isset($_GET['category']) && !empty($_GET['category'])) {
    $where[] = "category = ?";
    $params[] = $_GET['category'];
    $types .= "s";
}
if(isset($_GET['gender']) && !empty($_GET['gender'])) {
    $where[] = "gender = ?";
    $params[] = $_GET['gender'];
    $types .= "s";
}
if(isset($_GET['size']) && !empty($_GET['size'])) {
    $where[] = "size = ?";
    $params[] = $_GET['size'];
    $types .= "s";
}
if(isset($_GET['condition']) && !empty($_GET['condition'])) {
    $where[] = "condition_product = ?";
    $params[] = $_GET['condition'];
    $types .= "s";
}
if(isset($_GET['min_price']) && is_numeric($_GET['min_price'])) {
    $where[] = "selling_price >= ?";
    $params[] = (float)$_GET['min_price'];
    $types .= "d";
}
if(isset($_GET['max_price']) && is_numeric($_GET['max_price'])) {
    $where[] = "selling_price <= ?";
    $params[] = (float)$_GET['max_price'];
    $types .= "d";
}
if(isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $where[] = "product_name LIKE ?";
    $params[] = "%" . trim($_GET['search']) . "%";
    $types .= "s";
}

$where_sql = implode(" AND ", $where);

// Sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$order_by = "created_at DESC";

if($sort == 'price_low') {
    $order_by = "selling_price ASC";
} elseif($sort == 'price_high') {
    $order_by = "selling_price DESC";
} elseif($sort == 'name_asc') {
    $order_by = "product_name ASC";
} elseif($sort == 'name_desc') {
    $order_by = "product_name DESC";
} else {
    $order_by = "created_at DESC";
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM tblClothes WHERE $where_sql";
$count_stmt = $conn->prepare($count_sql);
if(!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$total_products = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_products / $limit);

// Get products
$sql = "SELECT * FROM tblClothes WHERE $where_sql ORDER BY $order_by LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();

// Cart count
$cart_count = 0;
if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += isset($item['quantity']) ? $item['quantity'] : 1;
    }
}

// Handle AJAX add to cart
if(isset($_POST['action']) && $_POST['action'] == 'add_to_cart') {
    header('Content-Type: application/json');
    $product_id = intval($_POST['product_id']);
    $quantity = intval(isset($_POST['quantity']) ? $_POST['quantity'] : 1);
    
    $stmt2 = $conn->prepare("SELECT * FROM tblClothes WHERE clothes_id = ? AND quantity > 0");
    $stmt2->bind_param("i", $product_id);
    $stmt2->execute();
    $product = $stmt2->get_result()->fetch_assoc();
    
    if($product) {
        if(!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }
        
        if(isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = array(
                'id' => $product_id,
                'name' => $product['product_name'],
                'price' => $product['selling_price'],
                'quantity' => $quantity,
                'image' => $product['image_url']
            );
        }
        
        $new_count = 0;
        foreach($_SESSION['cart'] as $item) {
            $new_count += $item['quantity'];
        }
        
        echo json_encode(array('success' => true, 'cart_count' => $new_count));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Product not available'));
    }
    exit;
}

// Helper function for query strings
function buildQueryString($params) {
    $parts = array();
    foreach($params as $key => $value) {
        if($value !== '' && $value !== null && $key !== 'page') {
            $parts[] = urlencode($key) . '=' . urlencode($value);
        }
    }
    if(isset($params['page']) && $params['page'] != 1) {
        $parts[] = 'page=' . urlencode($params['page']);
    }
    return implode('&', $parts);
}
?>

<?php include("options.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - PastTimes Clothing Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body, html {
            background: #fdf8f0 !important;
            margin: 0;
            padding: 0;
            font-family: 'Cormorant Garamond', serif;
            color: #2c2418;
        }
        
        .shop-container { 
            max-width: 1400px; 
            margin: 0 auto; 
            padding: 20px; 
            background: #fdf8f0; 
        }
        
        .shop-title { 
            font-family: 'Playfair Display', serif;
            font-size: 48px; 
            font-weight: 800; 
            margin-bottom: 10px;
            color: #2c2418;
        }
        .shop-title span { color: #c4a77d; }
        .shop-subtitle { color: #5a4a3a; margin-bottom: 30px; font-size: 18px; }
        
        /* Filter Bar - Book Style */
        .filter-bar {
            background: #fdf8f0;
            border-radius: 0;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid #e8dcc8;
        }
        
        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: flex-end;
        }
        
        .filter-group { flex: 1; min-width: 150px; }
        .filter-group label { 
            display: block; 
            font-size: 12px; 
            font-weight: 600; 
            color: #c4a77d; 
            margin-bottom: 6px;
            letter-spacing: 1px;
            font-family: monospace;
        }
        .filter-group select, .filter-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e8dcc8;
            border-radius: 0;
            font-family: 'Cormorant Garamond', serif;
            font-size: 14px;
            background: white;
            color: #2c2418;
        }
        .filter-group select:focus, .filter-group input:focus {
            outline: none;
            border-color: #c4a77d;
        }
        .price-range { display: flex; gap: 10px; }
        .price-range input { width: 50%; }
        
        .filter-btn, .reset-btn {
            padding: 12px 24px;
            border-radius: 0;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Cormorant Garamond', serif;
            transition: all 0.3s;
        }
        .filter-btn { 
            background: #2c2418; 
            color: #fdf8f0; 
            border: none;
        }
        .filter-btn:hover { background: #c4a77d; }
        .reset-btn { 
            background: transparent; 
            color: #2c2418; 
            border: 1px solid #e8dcc8;
        }
        .reset-btn:hover { background: #f5efe6; }
        
        .sort-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e8dcc8;
        }
        .results-count { font-size: 14px; color: #5a4a3a; }
        .sort-select select { 
            padding: 8px 15px; 
            border-radius: 0; 
            border: 1px solid #e8dcc8; 
            background: white;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }
        
        @media (max-width: 1200px) { .products-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 900px) { .products-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 600px) { .products-grid { grid-template-columns: 1fr; } }
        
        .product-card {
            background: white;
            border-radius: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #e8dcc8;
        }
        .product-card:hover { 
            transform: translateY(-5px); 
            border-color: #c4a77d;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .product-image {
            width: 100%;
            height: 280px;
            background: #f5efe6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            cursor: pointer;
        }
        .product-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
        .product-card:hover .product-image img { transform: scale(1.05); }
        
        .product-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #c4a77d;
            color: white;
            padding: 4px 12px;
            border-radius: 0;
            font-size: 11px;
            font-weight: 600;
            font-family: monospace;
        }
        
        .product-info { padding: 18px; background: white; }
        .product-info h3 { 
            font-family: 'Playfair Display', serif;
            font-size: 18px; 
            font-weight: 600; 
            margin-bottom: 8px; 
            cursor: pointer; 
            color: #2c2418; 
        }
        .product-info h3:hover { color: #c4a77d; }
        
        .product-meta { display: flex; gap: 8px; margin-bottom: 10px; flex-wrap: wrap; }
        .product-meta span { 
            font-size: 11px; 
            background: #f5efe6; 
            padding: 3px 10px; 
            border-radius: 0; 
            color: #5a4a3a;
            font-family: monospace;
        }
        
        .product-price {
            font-size: 22px;
            font-weight: 700;
            color: #c4a77d;
            margin-bottom: 12px;
            font-family: 'Playfair Display', serif;
        }
        
        .product-actions { display: flex; gap: 10px; }
        .add-to-cart-btn {
            flex: 1;
            background: #2c2418;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 0;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Cormorant Garamond', serif;
            transition: all 0.3s;
        }
        .add-to-cart-btn:hover { background: #c4a77d; }
        .catalogue-view-btn {
            background: transparent;
            color: #2c2418;
            border: 1px solid #e8dcc8;
            padding: 10px 15px;
            border-radius: 0;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .catalogue-view-btn:hover {
            background: #f5efe6;
            border-color: #c4a77d;
            color: #c4a77d;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 50px;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 10px 16px;
            border-radius: 0;
            text-decoration: none;
            color: #2c2418;
            background: white;
            border: 1px solid #e8dcc8;
            font-family: 'Cormorant Garamond', serif;
        }
        .pagination .active {
            background: #2c2418;
            color: white;
            border: none;
        }
        .pagination a:hover {
            background: #f5efe6;
            border-color: #c4a77d;
        }
        
        .toast-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2c2418;
            color: white;
            padding: 15px 25px;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            border-left: 3px solid #c4a77d;
        }
        .toast-notification.show { transform: translateX(0); }
        .no-results { 
            text-align: center; 
            padding: 80px; 
            background: white; 
            border-radius: 0; 
            grid-column: 1/-1; 
            border: 1px solid #e8dcc8; 
        }
        
        /* Book Chapter Marker */
        .chapter-marker {
            font-family: monospace;
            font-size: 11px;
            letter-spacing: 2px;
            color: #c4a77d;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="shop-container">
    <div class="shop-header">
        <div class="chapter-marker">✦ COLLECTION ✦</div>
        <h1 class="shop-title">The <span>Clothing</span> Library</h1>
        <p class="shop-subtitle">Browse our curated collection of premium second-hand garments</p>
    </div>
    
    <!-- Filter Form -->
    <form method="GET" class="filter-bar" id="filterForm">
        <div class="filter-row">
            <div class="filter-group">
                <label>CATEGORY</label>
                <select name="category">
                    <option value="">All</option>
                    <option value="T-Shirt" <?php echo (isset($_GET['category']) && $_GET['category'] == 'T-Shirt') ? 'selected' : ''; ?>>T-Shirt</option>
                    <option value="Shirt" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Shirt') ? 'selected' : ''; ?>>Shirt</option>
                    <option value="Jeans" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Jeans') ? 'selected' : ''; ?>>Jeans</option>
                    <option value="Pants" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Pants') ? 'selected' : ''; ?>>Pants</option>
                    <option value="Jacket" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Jacket') ? 'selected' : ''; ?>>Jacket</option>
                    <option value="Dress" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Dress') ? 'selected' : ''; ?>>Dress</option>
                    <option value="Skirt" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Skirt') ? 'selected' : ''; ?>>Skirt</option>
                    <option value="Shoes" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Shoes') ? 'selected' : ''; ?>>Shoes</option>
                    <option value="Accessories" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Accessories') ? 'selected' : ''; ?>>Accessories</option>
                </select>
            </div>
            <div class="filter-group">
                <label>GENDER</label>
                <select name="gender">
                    <option value="">All</option>
                    <option value="Men" <?php echo (isset($_GET['gender']) && $_GET['gender'] == 'Men') ? 'selected' : ''; ?>>Men</option>
                    <option value="Women" <?php echo (isset($_GET['gender']) && $_GET['gender'] == 'Women') ? 'selected' : ''; ?>>Women</option>
                    <option value="Unisex" <?php echo (isset($_GET['gender']) && $_GET['gender'] == 'Unisex') ? 'selected' : ''; ?>>Unisex</option>
                    <option value="Kids" <?php echo (isset($_GET['gender']) && $_GET['gender'] == 'Kids') ? 'selected' : ''; ?>>Kids</option>
                </select>
            </div>
            <div class="filter-group">
                <label>SIZE</label>
                <select name="size">
                    <option value="">All</option>
                    <option value="XS" <?php echo (isset($_GET['size']) && $_GET['size'] == 'XS') ? 'selected' : ''; ?>>XS</option>
                    <option value="S" <?php echo (isset($_GET['size']) && $_GET['size'] == 'S') ? 'selected' : ''; ?>>S</option>
                    <option value="M" <?php echo (isset($_GET['size']) && $_GET['size'] == 'M') ? 'selected' : ''; ?>>M</option>
                    <option value="L" <?php echo (isset($_GET['size']) && $_GET['size'] == 'L') ? 'selected' : ''; ?>>L</option>
                    <option value="XL" <?php echo (isset($_GET['size']) && $_GET['size'] == 'XL') ? 'selected' : ''; ?>>XL</option>
                    <option value="XXL" <?php echo (isset($_GET['size']) && $_GET['size'] == 'XXL') ? 'selected' : ''; ?>>XXL</option>
                </select>
            </div>
            <div class="filter-group">
                <label>CONDITION</label>
                <select name="condition">
                    <option value="">All</option>
                    <option value="Like New" <?php echo (isset($_GET['condition']) && $_GET['condition'] == 'Like New') ? 'selected' : ''; ?>>Like New</option>
                    <option value="Very Good" <?php echo (isset($_GET['condition']) && $_GET['condition'] == 'Very Good') ? 'selected' : ''; ?>>Very Good</option>
                    <option value="Good" <?php echo (isset($_GET['condition']) && $_GET['condition'] == 'Good') ? 'selected' : ''; ?>>Good</option>
                    <option value="Fair" <?php echo (isset($_GET['condition']) && $_GET['condition'] == 'Fair') ? 'selected' : ''; ?>>Fair</option>
                </select>
            </div>
            <div class="filter-group">
                <label>PRICE RANGE (R)</label>
                <div class="price-range">
                    <input type="number" name="min_price" placeholder="Min" value="<?php echo htmlspecialchars(isset($_GET['min_price']) ? $_GET['min_price'] : ''); ?>">
                    <input type="number" name="max_price" placeholder="Max" value="<?php echo htmlspecialchars(isset($_GET['max_price']) ? $_GET['max_price'] : ''); ?>">
                </div>
            </div>
            <div class="filter-actions">
                <button type="submit" class="filter-btn"><i class="fas fa-filter"></i> Apply</button>
                <a href="shop.php" class="reset-btn"><i class="fas fa-times"></i> Reset</a>
            </div>
        </div>
    </form>
    
    <!-- Search Bar -->
    <form method="GET" class="filter-bar" style="margin-top: -15px;">
        <div class="filter-row">
            <div class="filter-group" style="flex: 3;">
                <label>SEARCH COLLECTION</label>
                <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars(isset($_GET['search']) ? $_GET['search'] : ''); ?>">
            </div>
            <div class="filter-actions">
                <button type="submit" class="filter-btn"><i class="fas fa-search"></i> Search</button>
            </div>
        </div>
        <?php 
        $preserve_params = array('category', 'gender', 'size', 'condition', 'min_price', 'max_price', 'sort');
        foreach($preserve_params as $p) {
            if(isset($_GET[$p]) && !empty($_GET[$p])) {
                echo '<input type="hidden" name="'.$p.'" value="'.htmlspecialchars($_GET[$p]).'">';
            }
        }
        ?>
    </form>
    
    <!-- Sort Row -->
    <div class="sort-row">
        <div class="results-count"><i class="fas fa-tshirt"></i> Showing <?php echo $products->num_rows; ?> of <?php echo $total_products; ?> garments</div>
        <div class="sort-select">
            <label>Sort by:</label>
            <select id="sortSelect" onchange="window.location.href=updateSortParam(this.value)">
                <option value="newest" <?php echo ($sort == 'newest') ? 'selected' : ''; ?>>Newest</option>
                <option value="price_low" <?php echo ($sort == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
                <option value="price_high" <?php echo ($sort == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
                <option value="name_asc" <?php echo ($sort == 'name_asc') ? 'selected' : ''; ?>>Name: A to Z</option>
                <option value="name_desc" <?php echo ($sort == 'name_desc') ? 'selected' : ''; ?>>Name: Z to A</option>
            </select>
        </div>
    </div>
    
    <!-- Products Grid -->
    <div class="products-grid">
        <?php if($products->num_rows > 0): ?>
            <?php while($product = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-image" onclick="location.href='product.php?id=<?php echo $product['clothes_id']; ?>'">
                        <?php if(strtotime($product['created_at']) > strtotime('-7 days')): ?>
                            <div class="product-badge">NEW</div>
                        <?php endif; ?>
                        <?php if(!empty($product['image_url']) && file_exists($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php else: ?>
                            <i class="fas fa-tshirt" style="font-size: 60px; color: #c4a77d;"></i>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3 onclick="location.href='product.php?id=<?php echo $product['clothes_id']; ?>'"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <div class="product-meta">
                            <span><?php echo htmlspecialchars($product['category']); ?></span>
                            <span><?php echo htmlspecialchars($product['size']); ?></span>
                            <span><?php echo htmlspecialchars($product['gender']); ?></span>
                        </div>
                        <div class="product-price">R<?php echo number_format($product['selling_price'], 2); ?></div>
                        <div class="product-actions">
                            <button class="add-to-cart-btn" data-id="<?php echo $product['clothes_id']; ?>" data-name="<?php echo htmlspecialchars($product['product_name']); ?>" data-price="<?php echo $product['selling_price']; ?>">
                                <i class="fas fa-shopping-bag"></i> Add to Bag
                            </button>
                            <button class="catalogue-view-btn" onclick="location.href='cart.php'">
                                <i class="fas fa-tshirt"></i> Catalogue View
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-search" style="font-size: 64px; color: #c4a77d;"></i>
                <h3>No garments found</h3>
                <p>Try adjusting your filters</p>
                <a href="shop.php" class="reset-btn" style="display: inline-block; margin-top: 20px;">Clear Filters</a>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
        <div class="pagination">
            <?php if($page > 1): ?>
                <a href="?<?php echo buildQueryString(array_merge($_GET, array('page' => $page - 1))); ?>"><i class="fas fa-chevron-left"></i> Prev</a>
            <?php endif;
            
            $start = max(1, $page - 2);
            $end = min($total_pages, $page + 2);
            for($i = $start; $i <= $end; $i++): ?>
                <?php if($i == $page): ?>
                    <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?<?php echo buildQueryString(array_merge($_GET, array('page' => $i))); ?>"><?php echo $i; ?></a>
                <?php endif;
            endfor;
            
            if($page < $total_pages): ?>
                <a href="?<?php echo buildQueryString(array_merge($_GET, array('page' => $page + 1))); ?>">Next <i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<div id="toastNotification" class="toast-notification">
    <i class="fas fa-check-circle"></i>
    <span id="toastMessage">Added to bag!</span>
</div>

<script>
function updateSortParam(value) {
    var url = new URL(window.location.href);
    url.searchParams.set('sort', value);
    url.searchParams.set('page', '1');
    return url.toString();
}

function showToast(msg, isError) {
    isError = isError || false;
    var toast = document.getElementById('toastNotification');
    toast.querySelector('span').textContent = msg;
    var icon = toast.querySelector('i');
    if(isError) {
        icon.className = 'fas fa-exclamation-circle';
        toast.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a5a 100%)';
    } else {
        icon.className = 'fas fa-check-circle';
        toast.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
    }
    toast.classList.add('show');
    setTimeout(function() { toast.classList.remove('show'); }, 3000);
}

function updateCartCount(count) {
    var elements = document.querySelectorAll('.cart-count');
    for(var i = 0; i < elements.length; i++) {
        if(count > 0) {
            elements[i].textContent = count;
            elements[i].style.display = 'inline-block';
        } else {
            elements[i].style.display = 'none';
        }
    }
}

var addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
for(var i = 0; i < addToCartButtons.length; i++) {
    addToCartButtons[i].addEventListener('click', function(e) {
        e.stopPropagation();
        var btn = this;
        if(btn.classList.contains('loading')) return;
        var id = btn.getAttribute('data-id');
        var name = btn.getAttribute('data-name');
        
        btn.classList.add('loading');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        var formData = new FormData();
        formData.append('action', 'add_to_cart');
        formData.append('product_id', id);
        formData.append('quantity', 1);
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if(data.success) {
                showToast(name + ' added to cart!', false);
                updateCartCount(data.cart_count);
            } else {
                showToast(data.message || 'Error', true);
            }
        })
        .catch(function(err) {
            showToast('Error adding to cart', true);
        })
        .finally(function() {
            btn.classList.remove('loading');
            btn.innerHTML = '<i class="fas fa-shopping-cart"></i> Add';
        });
    });
}
</script>

<?php include("footer.php"); ?>
<?php $conn->close(); ?>
</body>
</html>