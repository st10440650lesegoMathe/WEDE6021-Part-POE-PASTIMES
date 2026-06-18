<?php

include("DBCOnn.php");

// Get cart items
$cart_items = [];
$total = 0;
$item_count = 0;
$shipping_cost = 0;
$shipping_threshold = 500;
$free_shipping = false;

if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $id => $item) {
        $cart_items[] = $item;
        $total += $item['price'] * $item['quantity'];
        $item_count += $item['quantity'];
    }
}

// Calculate shipping
if($total >= $shipping_threshold) {
    $free_shipping = true;
    $shipping_cost = 0;
} else {
    $shipping_cost = 60; // R60 flat rate
}

$tax = $total * 0.15; // 15% VAT
$grand_total = $total + $shipping_cost;

// Handle cart updates via AJAX
if(isset($_POST['ajax_update']) && isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = max(1, min(99, (int)$_POST['quantity']));
    
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    }
    
    // Recalculate totals
    $new_total = 0;
    $new_count = 0;
    foreach($_SESSION['cart'] as $id => $item) {
        $new_total += $item['price'] * $item['quantity'];
        $new_count += $item['quantity'];
    }
    
    $new_shipping = ($new_total >= $shipping_threshold) ? 0 : 60;
    $new_grand = $new_total + $new_shipping;
    
    echo json_encode([
        'success' => true, 
        'item_subtotal' => number_format($_SESSION['cart'][$product_id]['price'] * $quantity, 2),
        'cart_total' => number_format($new_total, 2),
        'shipping' => $new_shipping == 0 ? 'FREE' : 'R' . number_format($new_shipping, 2),
        'shipping_cost' => $new_shipping,
        'grand_total' => number_format($new_grand, 2),
        'item_count' => $new_count,
        'free_shipping' => ($new_total >= $shipping_threshold)
    ]);
    exit;
}

// Handle remove via AJAX
if(isset($_POST['ajax_remove']) && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    if(isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    
    // Recalculate totals
    $new_total = 0;
    $new_count = 0;
    foreach($_SESSION['cart'] as $id => $item) {
        $new_total += $item['price'] * $item['quantity'];
        $new_count += $item['quantity'];
    }
    
    $new_shipping = ($new_total >= $shipping_threshold) ? 0 : 60;
    $new_grand = $new_total + $new_shipping;
    
    echo json_encode([
        'success' => true,
        'cart_empty' => ($new_count == 0),
        'cart_total' => number_format($new_total, 2),
        'shipping' => $new_shipping == 0 ? 'FREE' : 'R' . number_format($new_shipping, 2),
        'grand_total' => number_format($new_grand, 2),
        'item_count' => $new_count,
        'free_shipping' => ($new_total >= $shipping_threshold)
    ]);
    exit;
}

// Handle clear cart via POST
if(isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php?cleared=1");
    exit;
}

// Recalculate after updates
$cart_items = [];
$total = 0;
$item_count = 0;
if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $id => $item) {
        $cart_items[] = $item;
        $total += $item['price'] * $item['quantity'];
        $item_count += $item['quantity'];
    }
}

// Recalculate shipping after updates
if($total >= $shipping_threshold) {
    $free_shipping = true;
    $shipping_cost = 0;
} else {
    $shipping_cost = 60;
}
$tax = $total * 0.15;
$grand_total = $total + $shipping_cost;

// Get notification message
$notification = '';
if(isset($_GET['cleared'])) $notification = 'Cart has been cleared!';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - PastTimes Clothing Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Cormorant Garamond', serif; 
            background: #fdf8f0 !important; 
            color: #2c2418;
        }
        
        h1, h2, h3, .cart-header h1 {
            font-family: 'Playfair Display', serif;
        }
        
        .cart-container {
            max-width: 1400px;
            margin: 120px auto 80px;
            padding: 0 20px;
            background: #fdf8f0;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .cart-header h1 {
            font-size: 42px;
            font-weight: 800;
            color: #2c2418;
        }
        
        .cart-header h1 i {
            color: #c4a77d;
            margin-right: 10px;
        }
        
        .continue-shopping {
            color: #2c2418;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-family: 'Cormorant Garamond', serif;
            border-bottom: 1px solid #e8dcc8;
            padding-bottom: 5px;
        }
        
        .continue-shopping:hover {
            color: #c4a77d;
            border-bottom-color: #c4a77d;
        }
        
        /* Notification */
        .notification {
            background: #f5efe6;
            color: #2c2418;
            padding: 15px 20px;
            border-radius: 0;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 3px solid #c4a77d;
        }
        
        /* Free shipping banner */
        .shipping-banner {
            background: #2c2418;
            color: #fdf8f0;
            padding: 15px 20px;
            border-radius: 0;
            margin-bottom: 30px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            border: 1px solid #e8dcc8;
        }
        
        .shipping-progress {
            background: rgba(255,255,255,0.2);
            border-radius: 0;
            height: 4px;
            width: 200px;
            overflow: hidden;
        }
        
        .shipping-progress-fill {
            background: #c4a77d;
            height: 100%;
            transition: width 0.5s ease;
        }
        
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
        }
        
        @media (max-width: 900px) {
            .cart-layout { grid-template-columns: 1fr; }
        }
        
        .cart-items {
            background: white;
            border-radius: 0;
            border: 1px solid #e8dcc8;
            overflow: hidden;
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr auto auto 40px;
            gap: 20px;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #e8dcc8;
            transition: background 0.3s ease;
        }
        
        .cart-item:hover {
            background: #fdf8f0;
        }
        
        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 70px 1fr;
                gap: 15px;
                position: relative;
                padding-right: 50px;
            }
            .cart-item-price, .cart-item-quantity, .cart-item-subtotal {
                grid-column: 2;
            }
            .cart-item-subtotal { text-align: left; }
            .cart-item-remove { position: absolute; right: 20px; top: 20px; }
        }
        
        .cart-item-image {
            width: 80px;
            height: 80px;
            background: #f5efe6;
            border-radius: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e8dcc8;
        }
        
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cart-item-details h3 { 
            font-size: 18px; 
            font-weight: 600; 
            margin-bottom: 5px;
            color: #2c2418;
            font-family: 'Playfair Display', serif;
        }
        
        .cart-item-details p { 
            font-size: 12px; 
            color: #5a4a3a;
            font-family: monospace;
        }
        
        .cart-item-price { 
            font-weight: 700; 
            font-size: 18px; 
            color: #c4a77d;
        }
        
        /* Quantity selector */
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 5px;
            background: #f5efe6;
            border-radius: 0;
            padding: 3px;
            border: 1px solid #e8dcc8;
        }
        
        .quantity-btn {
            width: 32px;
            height: 32px;
            background: white;
            border: none;
            border-radius: 0;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #2c2418;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .quantity-btn:hover {
            background: #c4a77d;
            color: white;
        }
        
        .quantity-btn:active {
            transform: scale(0.95);
        }
        
        .quantity-input {
            width: 50px;
            text-align: center;
            border: none;
            background: transparent;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 0;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .quantity-input:focus {
            outline: none;
        }
        
        .quantity-input::-webkit-inner-spin-button,
        .quantity-input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        
        .quantity-input[type=number] {
            -moz-appearance: textfield;
        }
        
        .cart-item-subtotal { 
            font-weight: 700; 
            font-size: 16px;
            color: #2c2418;
        }
        
        .cart-item-remove {
            color: #c4a77d;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
            padding: 8px;
        }
        
        .cart-item-remove:hover {
            transform: scale(1.1);
            color: #2c2418;
        }
        
        .cart-summary {
            background: white;
            border-radius: 0;
            padding: 25px;
            border: 1px solid #e8dcc8;
            position: sticky;
            top: 100px;
        }
        
        .cart-summary h3 {
            font-size: 24px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e8dcc8;
            color: #2c2418;
            font-family: 'Playfair Display', serif;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 15px;
            color: #5a4a3a;
        }
        
        .summary-row.total {
            font-size: 22px;
            font-weight: 700;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e8dcc8;
            color: #2c2418;
        }
        
        .summary-row.highlight {
            color: #c4a77d;
            font-weight: 600;
        }
        
        .checkout-btn, .clear-cart-btn {
            width: 100%;
            padding: 14px;
            border-radius: 0;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            font-size: 15px;
            text-align: center;
            border: none;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .checkout-btn {
            background: #2c2418;
            color: #fdf8f0;
        }
        
        .checkout-btn:hover {
            background: #c4a77d;
            transform: translateY(-2px);
        }
        
        .clear-cart-btn {
            background: none;
            border: 1px solid #e8dcc8;
            color: #2c2418;
        }
        
        .clear-cart-btn:hover {
            background: #f5efe6;
            color: #c4a77d;
            border-color: #c4a77d;
        }
        
        .empty-cart {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 0;
            border: 1px solid #e8dcc8;
        }
        
        .empty-cart i { 
            font-size: 80px; 
            color: #c4a77d; 
            margin-bottom: 20px;
        }
        
        .empty-cart h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #2c2418;
            font-family: 'Playfair Display', serif;
        }
        
        .empty-cart p {
            color: #5a4a3a;
            margin-bottom: 30px;
        }
        
        .shop-now-btn {
            background: #2c2418;
            color: #fdf8f0;
            padding: 12px 30px;
            border-radius: 0;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .shop-now-btn:hover {
            background: #c4a77d;
            transform: translateY(-2px);
        }
        
        .coupon-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e8dcc8;
        }
        
        .coupon-input {
            display: flex;
            gap: 10px;
        }
        
        .coupon-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #e8dcc8;
            border-radius: 0;
            font-family: 'Cormorant Garamond', serif;
            background: #fdf8f0;
        }
        
        .coupon-input button {
            padding: 10px 15px;
            background: #f5efe6;
            border: 1px solid #e8dcc8;
            border-radius: 0;
            cursor: pointer;
            font-weight: 500;
            font-family: 'Cormorant Garamond', serif;
            transition: all 0.3s;
        }
        
        .coupon-input button:hover {
            background: #c4a77d;
            color: white;
            border-color: #c4a77d;
        }
        
        /* Toast notification */
        .toast-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2c2418;
            color: #fdf8f0;
            padding: 15px 25px;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            font-weight: 500;
            border-left: 3px solid #c4a77d;
        }
        
        .toast-notification.show {
            transform: translateX(0);
        }
        
        .continue-row {
            text-align: center;
            margin-top: 40px;
        }
        
        .continue-row a {
            color: #2c2418;
            text-decoration: none;
            font-weight: 500;
            border-bottom: 1px solid #e8dcc8;
            padding-bottom: 5px;
        }
        
        .continue-row a:hover {
            color: #c4a77d;
            border-bottom-color: #c4a77d;
        }
        
        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        /* Chapter marker */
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

<?php include("options.php"); ?>

<div class="cart-container">
    <div class="cart-header">
        <div>
            <div class="chapter-marker">✦ YOUR SELECTIONS ✦</div>
            <h1><i class="fas fa-shopping-bag"></i> Shopping Bag</h1>
        </div>
        <a href="shop.php" class="continue-shopping"><i class="fas fa-arrow-left"></i> Continue Browsing</a>
    </div>
    
    <?php if($notification): ?>
    <div class="notification">
        <i class="fas fa-check-circle"></i>
        <span><?php echo $notification; ?></span>
    </div>
    <?php endif; ?>
    
    <div id="shippingBannerContainer">
        <?php if(!empty($cart_items) && !$free_shipping): ?>
        <div class="shipping-banner" id="shippingBanner">
            <i class="fas fa-truck"></i>
            <span>Add R<?php echo number_format($shipping_threshold - $total, 2); ?> more for FREE shipping!</span>
            <div class="shipping-progress">
                <div class="shipping-progress-fill" style="width: <?php echo min(100, ($total / $shipping_threshold) * 100); ?>%"></div>
            </div>
        </div>
        <?php elseif(!empty($cart_items) && $free_shipping): ?>
        <div class="shipping-banner" style="background: #2c2418; border-left: 3px solid #c4a77d;" id="shippingBanner">
            <i class="fas fa-check-circle"></i>
            <span>Congratulations! You've earned FREE shipping!</span>
        </div>
        <?php endif; ?>
    </div>
    
    <?php if(empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-bag"></i>
            <h2>Your bag is empty</h2>
            <p>Looks like you haven't added any garments to your bag yet.</p>
            <a href="shop.php" class="shop-now-btn"><i class="fas fa-store"></i> Browse Collection</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items" id="cartItemsContainer">
                <?php foreach($cart_items as $item): ?>
                    <div class="cart-item" data-product-id="<?php echo $item['id']; ?>">
                        <div class="cart-item-image">
                            <?php if(!empty($item['image']) && file_exists($item['image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                <i class="fas fa-tshirt" style="font-size: 40px; color: #c4a77d;"></i>
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-details">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                           
                        </div>
                        <div class="cart-item-price">
                            R<?php echo number_format($item['price'], 2); ?>
                        </div>
                        <div class="cart-item-quantity">
                            <div class="quantity-selector">
                                <button class="quantity-btn decrease-qty" data-id="<?php echo $item['id']; ?>" <?php echo $item['quantity'] <= 1 ? 'disabled' : ''; ?>>
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" max="99" data-id="<?php echo $item['id']; ?>" readonly>
                                <button class="quantity-btn increase-qty" data-id="<?php echo $item['id']; ?>" <?php echo $item['quantity'] >= 99 ? 'disabled' : ''; ?>>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button class="cart-item-remove" data-id="<?php echo $item['id']; ?>">
                            <i class="fas fa-trash-alt"></i>
                        </button><div class="cart-item-subtotal" id="subtotal-<?php echo $item['id']; ?>">
                            R<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary" id="cartSummary">
                <h3>Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal (<span id="itemCount"><?php echo $item_count; ?></span> items)</span>
                    <span id="cartTotal">R<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="summary-row" id="shippingRow">
                    <span>Shipping</span>
                    <span id="shippingAmount"><?php echo $free_shipping ? 'FREE' : 'R' . number_format($shipping_cost, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax (15% VAT)</span>
                    <span id="taxAmount">R<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="grandTotal">R<?php echo number_format($grand_total, 2); ?></span>
                </div>
                
                <a href="checkout.php" class="checkout-btn" style="display: block; text-decoration: none; text-align: center;">
                    <i class="fas fa-credit-card"></i> Proceed to Checkout
                </a>
                
                <button id="clearCartBtn" class="clear-cart-btn">
                    <i class="fas fa-trash-alt"></i> Clear Bag
                </button>
                
                <div class="coupon-section">
                    <p style="font-size: 13px; color: #5a4a3a; margin-bottom: 10px;"><i class="fas fa-ticket-alt"></i> Have a coupon code?</p>
                    <div class="coupon-input">
                        <input type="text" placeholder="Enter coupon code" id="couponCode">
                        <button type="button" onclick="alert('Coupon feature coming soon!')">Apply</button>
                    </div>
                </div>
            </div>
        </div>
    
    <?php endif; ?>
</div>

<!-- Toast Notification -->
<div id="toastNotification" class="toast-notification">
    <i class="fas fa-check-circle"></i>
    <span id="toastMessage">Bag updated!</span>
</div>


<script>
function showToast(message, isError = false) {
    var toast = document.getElementById('toastNotification');
    var toastMessage = document.getElementById('toastMessage');
    var icon = toast.querySelector('i');
    
    toastMessage.textContent = message;
    
    if(isError) {
        icon.className = 'fas fa-exclamation-circle';
        toast.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a5a 100%)';
    } else {
        icon.className = 'fas fa-check-circle';
        toast.style.background = 'linear-gradient(135deg, #51cf66 0%, #2b8c3e 100%)';
    }
    
    toast.classList.add('show');
    
    setTimeout(function() {
        toast.classList.remove('show');
    }, 3000);
}

function updateQuantity(productId, newQuantity) {
    var formData = new FormData();
    formData.append('ajax_update', '1');
    formData.append('product_id', productId);
    formData.append('quantity', newQuantity);
    
    return fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if(data.success) {
            // Update subtotal for this item
            var subtotalEl = document.getElementById('subtotal-' + productId);
            if(subtotalEl) {
                subtotalEl.textContent = 'R' + data.item_subtotal;
            }
            
            // Update cart totals
            document.getElementById('cartTotal').textContent = 'R' + data.cart_total;
            document.getElementById('shippingAmount').textContent = data.shipping;
            document.getElementById('grandTotal').textContent = 'R' + data.grand_total;
            document.getElementById('itemCount').textContent = data.item_count;
            
            // Update cart header count
            var headerCount = document.querySelector('.cart-header h1 span');
            if(headerCount) {
                headerCount.textContent = '(' + data.item_count + ' items)';
            }
            
            // Update shipping banner
            updateShippingBanner(data.free_shipping, parseFloat(data.cart_total.replace(/[^0-9.-]+/g, '')));
            
            // Update + and - button states
            var decreaseBtn = document.querySelector('.decrease-qty[data-id="' + productId + '"]');
            var increaseBtn = document.querySelector('.increase-qty[data-id="' + productId + '"]');
            if(decreaseBtn) decreaseBtn.disabled = (newQuantity <= 1);
            if(increaseBtn) increaseBtn.disabled = (newQuantity >= 99);
            
            return true;
        }
        return false;
    });
}

function removeItem(productId) {
    var formData = new FormData();
    formData.append('ajax_remove', '1');
    formData.append('product_id', productId);
    
    return fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if(data.success) {
            if(data.cart_empty) {
                location.reload();
            } else {
                // Remove the item from DOM
                var itemEl = document.querySelector('.cart-item[data-product-id="' + productId + '"]');
                if(itemEl) itemEl.remove();
                
                // Update cart totals
                document.getElementById('cartTotal').textContent = 'R' + data.cart_total;
                document.getElementById('shippingAmount').textContent = data.shipping;
                document.getElementById('grandTotal').textContent = 'R' + data.grand_total;
                document.getElementById('itemCount').textContent = data.item_count;
                
                // Update cart header count
                var headerCount = document.querySelector('.cart-header h1 span');
                if(headerCount) {
                    if(data.item_count > 0) {
                        headerCount.textContent = '(' + data.item_count + ' items)';
                    } else {
                        headerCount.remove();
                    }
                }
                
                // Update shipping banner
                updateShippingBanner(data.free_shipping, parseFloat(data.cart_total.replace(/[^0-9.-]+/g, '')));
                
                showToast('Item removed from cart!', false);
                
                // If no items left, reload to show empty cart
                if(data.item_count === 0) {
                    setTimeout(function() { location.reload(); }, 1000);
                }
            }
            return true;
        }
        return false;
    });
}

function updateShippingBanner(freeShipping, cartTotal) {
    var bannerContainer = document.getElementById('shippingBannerContainer');
    var threshold = <?php echo $shipping_threshold; ?>;
    
    if(freeShipping) {
        bannerContainer.innerHTML = '<div class="shipping-banner" style="background: linear-gradient(135deg, #51cf66 0%, #2b8c3e 100%);">' +
            '<i class="fas fa-check-circle"></i>' +
            '<span>Congratulations! You\'ve earned FREE shipping!</span>' +
            '</div>';
    } else {
        var amountNeeded = threshold - cartTotal;
        var percent = Math.min(100, (cartTotal / threshold) * 100);
        bannerContainer.innerHTML = '<div class="shipping-banner" id="shippingBanner">' +
            '<i class="fas fa-truck"></i>' +
            '<span>Add R' + amountNeeded.toFixed(2) + ' more for FREE shipping!</span>' +
            '<div class="shipping-progress">' +
            '<div class="shipping-progress-fill" style="width: ' + percent + '%;"></div>' +
            '</div>' +
            '</div>';
    }
}

// Event listeners for + and - buttons
document.querySelectorAll('.decrease-qty').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var productId = this.getAttribute('data-id');
        var input = this.parentElement.querySelector('.quantity-input');
        var currentVal = parseInt(input.value);
        if(currentVal > 1) {
            var newVal = currentVal - 1;
            input.value = newVal;
            updateQuantity(productId, newVal);
        }
    });
});

document.querySelectorAll('.increase-qty').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var productId = this.getAttribute('data-id');
        var input = this.parentElement.querySelector('.quantity-input');
        var currentVal = parseInt(input.value);
        if(currentVal < 99) {
            var newVal = currentVal + 1;
            input.value = newVal;
            updateQuantity(productId, newVal);
        }
    });
});

// Remove item buttons
document.querySelectorAll('.cart-item-remove').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var productId = this.getAttribute('data-id');
        if(confirm('Remove this item from cart?')) {
            removeItem(productId);
        }
    });
});

// Clear cart button
var clearCartBtn = document.getElementById('clearCartBtn');
if(clearCartBtn) {
    clearCartBtn.addEventListener('click', function() {
        if(confirm('Are you sure you want to clear your entire cart? This cannot be undone.')) {
            var form = document.createElement('form');
            form.method = 'POST';
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'clear_cart';
            input.value = '1';
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Show message if coming from clear cart
if(window.location.search.indexOf('cleared') !== -1) {
    showToast('Cart has been cleared!', false);
}
</script>

<?php include("footer.php"); ?>
<?php $conn->close(); ?>
</body>
</html>