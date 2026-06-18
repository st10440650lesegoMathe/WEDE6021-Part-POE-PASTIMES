<?php
include("DBCOnn.php");

// Handle AJAX order submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
    header('Content-Type: application/json');
    
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $shipping_address = trim($_POST['shipping_address']);
    $payment_method = $_POST['payment_method'];
    $notes = trim($_POST['notes']);
    $covid_safety = "Standard COVID-19 safety measures applied - masks worn, hands sanitized, contactless delivery";
    
    // Get cart items from session
    $cart_items = [];
    $total = 0;
    
    if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach($_SESSION['cart'] as $id => $item) {
            $check_stmt = $conn->prepare("SELECT quantity, selling_price FROM tblClothes WHERE clothes_id = ? AND quantity > 0");
            $check_stmt->bind_param("i", $id);
            $check_stmt->execute();
            $product_check = $check_stmt->get_result()->fetch_assoc();
            
            if($product_check && $product_check['quantity'] >= $item['quantity']) {
                $cart_items[] = $item;
                $total += $item['price'] * $item['quantity'];
            } 
        }
    }
    
    $errors = [];
    
    if(empty($email)) {
        $errors[] = "Email address is required";
    }
    if(empty($shipping_address)) {
        $errors[] = "Shipping address is required";
    }
    if(empty($cart_items)) {
        $errors[] = "Your cart is empty";
    }
    
    if(empty($errors)) {
        // Check if user exists by email
        $user_stmt = $conn->prepare("SELECT user_id, full_name, phone, address FROM tblUser WHERE email = ?");
        $user_stmt->bind_param("s", $email);
        $user_stmt->execute();
        $user_result = $user_stmt->get_result();
        $existing_user = $user_result->fetch_assoc();
        
        if($existing_user) {
            $user_id = $existing_user['user_id'];
            
            if(!empty($full_name) && $full_name != $existing_user['full_name']) {
                $update_user = $conn->prepare("UPDATE tblUser SET full_name = ?, phone = ?, address = ? WHERE user_id = ?");
                $update_user->bind_param("sssi", $full_name, $phone, $shipping_address, $user_id);
                $update_user->execute();
            }
        } else {
            $username = strtolower(explode('@', $email)[0]);
            $default_password = password_hash('changeme123', PASSWORD_DEFAULT);
            
            $insert_user = $conn->prepare("INSERT INTO tblUser (username, email, password, full_name, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
            $insert_user->bind_param("ssssss", $username, $email, $default_password, $full_name, $phone, $shipping_address);
            
            if($insert_user->execute()) {
                $user_id = $conn->insert_id;
            } else {
                $errors[] = "Failed to create user account";
            }
        }
        
        if(empty($errors) && isset($user_id)) {
            $order_number = 'PAST-' . strtoupper(uniqid()) . '-' . date('Ymd');
            
            $conn->begin_transaction();
            
            try {
                foreach($cart_items as $item) {
                    $total_amount = $item['price'] * $item['quantity'];
                    
                    $stmt = $conn->prepare("INSERT INTO tblAorder (order_number, user_id, clothes_id, quantity, unit_price, total_amount, payment_method, shipping_address, notes, covid_safety_measures, order_status, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending')");
                    $stmt->bind_param("siiiddssss", $order_number, $user_id, $item['id'], $item['quantity'], $item['price'], $total_amount, $payment_method, $shipping_address, $notes, $covid_safety);
                    $stmt->execute();
                    
                    $update_stmt = $conn->prepare("UPDATE tblClothes SET quantity = quantity - ? WHERE clothes_id = ?");
                    $update_stmt->bind_param("ii", $item['quantity'], $item['id']);
                    $update_stmt->execute();
                }
                
                $conn->commit();
                $_SESSION['cart'] = [];
                
                echo json_encode([
                    'success' => true, 
                    'order_number' => $order_number,
                    'email' => $email,
                    'message' => 'Order placed successfully!'
                ]);
                exit;
                
            } catch(Exception $e) {
                $conn->rollback();
                echo json_encode(['success' => false, 'errors' => ['Failed to place order. Please try again.']]);
                exit;
            }
        }
    }
    
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// Get cart items for display
$cart_items = [];
$total = 0;
$item_count = 0;
$shipping_cost = 0;
$shipping_threshold = 500;
$free_shipping = false;

if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $id => $item) {
        $check_stmt = $conn->prepare("SELECT quantity, selling_price FROM tblClothes WHERE clothes_id = ? AND quantity > 0");
        $check_stmt->bind_param("i", $id);
        $check_stmt->execute();
        $product_check = $check_stmt->get_result()->fetch_assoc();
        
        if($product_check && $product_check['quantity'] >= $item['quantity']) {
            $cart_items[] = $item;
            $total += $item['price'] * $item['quantity'];
            $item_count += $item['quantity'];
        } 
    }
}

if($total >= $shipping_threshold) {
    $free_shipping = true;
    $shipping_cost = 0;
} else {
    $shipping_cost = 60;
}

$tax = $total * 0.15;
$grand_total = $total + $shipping_cost + $tax;

// Get user data if logged in
$logged_in_user = null;
if(isset($_SESSION['user_id'])) {
    $user_stmt = $conn->prepare("SELECT * FROM tblUser WHERE user_id = ?");
    $user_stmt->bind_param("i", $_SESSION['user_id']);
    $user_stmt->execute();
    $logged_in_user = $user_stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PastTimes Clothing Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Cormorant Garamond', serif; 
            background: #fdf8f0 !important; 
            color: #2c2418;
        }
        
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }
        
        .checkout-container {
            max-width: 1200px;
            margin: 120px auto 80px;
            padding: 0 20px;
        }
        
        .checkout-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .checkout-header h1 {
            font-size: 42px;
            font-weight: 800;
            color: #2c2418;
            margin-bottom: 10px;
        }
        
        .checkout-header h1 i {
            color: #c4a77d;
            margin-right: 10px;
        }
        
        .checkout-header p {
            color: #5a4a3a;
            font-size: 16px;
        }
        
        .chapter-marker {
            font-family: monospace;
            font-size: 11px;
            letter-spacing: 2px;
            color: #c4a77d;
            margin-bottom: 5px;
        }
        
        .checkout-layout {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 40px;
        }
        
        @media (max-width: 900px) {
            .checkout-layout { grid-template-columns: 1fr; }
        }
        
        .checkout-form {
            background: white;
            border-radius: 0;
            border: 1px solid #e8dcc8;
            padding: 30px;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .form-section h3 {
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e8dcc8;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2c2418;
        }
        
        .form-section h3 i {
            color: #c4a77d;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #5a4a3a;
            letter-spacing: 0.5px;
        }
        
        .form-group label .required {
            color: #c4a77d;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e8dcc8;
            border-radius: 0;
            font-family: 'Cormorant Garamond', serif;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #fdf8f0;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #c4a77d;
            box-shadow: none;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .payment-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border: 1px solid #e8dcc8;
            border-radius: 0;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        
        .payment-option:hover {
            border-color: #c4a77d;
            background: #fdf8f0;
        }
        
        .payment-option.selected {
            border-color: #c4a77d;
            background: #fdf8f0;
        }
        
        .payment-option input {
            width: auto;
            margin: 0;
        }
        
        .payment-option label {
            margin: 0;
            cursor: pointer;
            flex: 1;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .payment-icon {
            width: 40px;
            font-size: 22px;
            color: #c4a77d;
        }
        
        .order-summary {
            background: white;
            border-radius: 0;
            border: 1px solid #e8dcc8;
            padding: 25px;
            position: sticky;
            top: 100px;
        }
        
        .order-summary h3 {
            font-size: 22px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e8dcc8;
            color: #2c2418;
        }
        
        .order-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        
        .order-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #e8dcc8;
        }
        
        .order-item-image {
            width: 50px;
            height: 50px;
            background: #f5efe6;
            border-radius: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e8dcc8;
        }
        
        .order-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .order-item-details {
            flex: 1;
        }
        
        .order-item-details h4 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
            color: #2c2418;
        }
        
        .order-item-details p {
            font-size: 11px;
            color: #5a4a3a;
            font-family: monospace;
        }
        
        .order-item-price {
            text-align: right;
        }
        
        .order-item-price .price {
            font-weight: 700;
            color: #c4a77d;
        }
        
        .order-item-price .quantity {
            font-size: 11px;
            color: #5a4a3a;
        }
        
        .summary-totals {
            border-top: 1px solid #e8dcc8;
            padding-top: 15px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
            color: #5a4a3a;
        }
        
        .summary-row.total {
            font-size: 20px;
            font-weight: 700;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #e8dcc8;
            color: #2c2418;
        }
        
        .place-order-btn {
            width: 100%;
            padding: 16px;
            background: #2c2418;
            color: #fdf8f0;
            border: none;
            border-radius: 0;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .place-order-btn:hover {
            background: #c4a77d;
            transform: translateY(-2px);
        }
        
        .place-order-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        /* Loading Overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 1001;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        
        .loading-overlay.show {
            display: flex;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 3px solid #e8dcc8;
            border-top: 3px solid #c4a77d;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .loading-overlay p {
            color: #fdf8f0;
            margin-top: 20px;
            font-size: 16px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 1002;
            align-items: center;
            justify-content: center;
        }
        
        .modal.show {
            display: flex;
        }
        
        .modal-content {
            background: #fdf8f0;
            border-radius: 0;
            max-width: 500px;
            width: 90%;
            padding: 40px;
            text-align: center;
            animation: modalSlideIn 0.3s ease;
            border: 1px solid #e8dcc8;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-content i {
            font-size: 80px;
            color: #c4a77d;
            margin-bottom: 20px;
        }
        
        .modal-content h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #2c2418;
        }
        
        .modal-content p {
            color: #5a4a3a;
            margin-bottom: 20px;
        }
        
        .order-number {
            background: white;
            padding: 12px;
            border-radius: 0;
            font-family: monospace;
            font-size: 16px;
            font-weight: 600;
            margin: 20px 0;
            border: 1px solid #e8dcc8;
            color: #c4a77d;
        }
        
        .modal-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }
        
        .modal-btn {
            padding: 12px 24px;
            border-radius: 0;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .modal-btn.primary {
            background: #2c2418;
            color: #fdf8f0;
        }
        
        .modal-btn.primary:hover {
            background: #c4a77d;
        }
        
        .modal-btn.secondary {
            background: white;
            color: #2c2418;
            border: 1px solid #e8dcc8;
        }
        
        .modal-btn.secondary:hover {
            background: #f5efe6;
        }
        
        .error-message {
            background: #f5efe6;
            color: #2c2418;
            padding: 12px 15px;
            border-radius: 0;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 3px solid #c4a77d;
        }
        
        .back-to-cart {
            display: inline-block;
            margin-bottom: 20px;
            color: #2c2418;
            text-decoration: none;
            border-bottom: 1px solid #e8dcc8;
            padding-bottom: 5px;
            transition: all 0.3s;
        }
        
        .back-to-cart:hover {
            color: #c4a77d;
            border-bottom-color: #c4a77d;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border: 1px solid #e8dcc8;
        }
        
        .empty-cart i {
            color: #c4a77d;
        }
        
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #e8dcc8;
        }
        
        .user-found-info {
            background: #f5efe6;
            padding: 12px 15px;
            border-radius: 0;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 3px solid #c4a77d;
        }
        
        .user-found-info i {
            color: #c4a77d;
        }
        
        .check-email-btn {
            background: white;
            border: 1px solid #e8dcc8;
            padding: 12px 20px;
            border-radius: 0;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .check-email-btn:hover {
            background: #2c2418;
            color: #fdf8f0;
            border-color: #2c2418;
        }
        
        .email-status {
            margin-top: 10px;
            font-size: 13px;
        }
        
        .email-status.success {
            color: #c4a77d;
        }
        
        .email-status.error {
            color: #2c2418;
        }
        
        .toast-message {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #2c2418;
            color: #fdf8f0;
            padding: 12px 20px;
            border-radius: 0;
            z-index: 1003;
            animation: slideIn 0.3s ease;
            border-left: 3px solid #c4a77d;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>

<?php include("options.php"); ?>

<div class="checkout-container">
    <div class="checkout-header">
        <div class="chapter-marker">✦ FINALIZE YOUR ORDER ✦</div>
        <h1><i class="fas fa-tshirt"></i> Checkout</h1>
        <p>Complete your order to receive your garments</p>
    </div>
    
    <?php if(empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-bag" style="font-size: 64px; margin-bottom: 20px;"></i>
            <h2>Your bag is empty</h2>
            <p>Add some garments to your bag before checking out.</p>
            <a href="shop.php" class="place-order-btn" style="display: inline-block; width: auto; padding: 12px 30px; text-decoration: none;">
                <i class="fas fa-store"></i> Browse Collection
            </a>
        </div>
    <?php else: ?>
        <a href="cart.php" class="back-to-cart"><i class="fas fa-arrow-left"></i> Back to Bag</a>
        
        <div class="checkout-layout">
            <form class="checkout-form" id="checkoutForm">
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Contact Information</h3>
                    
                    <div class="form-group">
                        <label>Email Address <span class="required">*</span></label>
                        <div style="display: flex; gap: 10px;">
                            <input type="email" name="email" id="emailInput" 
                                   value="<?php echo htmlspecialchars($logged_in_user['email'] ?? ''); ?>" 
                                   placeholder="your@email.com" required style="flex: 1;">
                            <button type="button" id="checkEmailBtn" class="check-email-btn">
                                <i class="fas fa-search"></i> Verify
                            </button>
                        </div>
                        <div id="emailStatus" class="email-status"></div>
                    </div>
                    
                    <div id="userInfoFields">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name <span class="required">*</span></label>
                                <input type="text" name="full_name" id="fullNameInput" 
                                       value="<?php echo htmlspecialchars($logged_in_user['full_name'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Phone Number <span class="required">*</span></label>
                                <input type="tel" name="phone" id="phoneInput" 
                                       value="<?php echo htmlspecialchars($logged_in_user['phone'] ?? ''); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-map-marker-alt"></i> Shipping Address</h3>
                    <div class="form-group">
                        <label>Street Address <span class="required">*</span></label>
                        <textarea name="shipping_address" id="addressInput" rows="3" required placeholder="House number, street name, suburb/city, province, postal code"><?php echo htmlspecialchars($logged_in_user['address'] ?? ''); ?></textarea>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                    <div class="payment-methods" id="paymentMethods">
                        <div class="payment-option selected" data-method="Cash on Delivery">
                            <div class="payment-icon"><i class="fas fa-money-bill-wave"></i></div>
                            <input type="radio" name="payment_method" value="Cash on Delivery" id="cod" checked style="width: auto;">
                            <label for="cod">Cash on Delivery</label>
                        </div>
                        <div class="payment-option" data-method="Bank Transfer">
                            <div class="payment-icon"><i class="fas fa-university"></i></div>
                            <input type="radio" name="payment_method" value="Bank Transfer" id="bank" style="width: auto;">
                            <label for="bank">Bank Transfer / EFT</label>
                        </div>
                        <div class="payment-option" data-method="Mobile Money">
                            <div class="payment-icon"><i class="fas fa-mobile-alt"></i></div>
                            <input type="radio" name="payment_method" value="Mobile Money" id="mobile" style="width: auto;">
                            <label for="mobile">Mobile Money (M-Pesa, Airtel Money)</label>
                        </div>
                        <div class="payment-option" data-method="Card Payment">
                            <div class="payment-icon"><i class="fas fa-credit-card"></i></div>
                            <input type="radio" name="payment_method" value="Card Payment" id="card" style="width: auto;">
                            <label for="card">Credit / Debit Card</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-pen"></i> Additional Notes (Optional)</h3>
                    <div class="form-group">
                        <textarea name="notes" id="notesInput" rows="3" placeholder="Special delivery instructions, preferred delivery time, etc."></textarea>
                    </div>
                </div>
            </form>
            
            <div class="order-summary">
                <h3>Order Summary</h3>
                <div class="order-items">
                    <?php foreach($cart_items as $item): ?>
                        <div class="order-item">
                            <div class="order-item-image">
                                <?php if(!empty($item['image']) && file_exists($item['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <?php else: ?>
                                    <i class="fas fa-tshirt" style="font-size: 20px; color: #c4a77d;"></i>
                                <?php endif; ?>
                            </div>
                            <div class="order-item-details">
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <p>SKU: #<?php echo $item['id']; ?></p>
                            </div>
                            <div class="order-item-price">
                                <div class="price">R<?php echo number_format($item['price'], 2); ?></div>
                                <div class="quantity">x<?php echo $item['quantity']; ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-totals">
                    <div class="summary-row">
                        <span>Subtotal (<?php echo $item_count; ?> items)</span>
                        <span>R<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span><?php echo $free_shipping ? 'FREE' : 'R' . number_format($shipping_cost, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (15% VAT)</span>
                        <span>R<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <hr>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>R<?php echo number_format($grand_total, 2); ?></span>
                    </div>
                </div>
                
                <button type="button" id="placeOrderBtn" class="place-order-btn">
                    <i class="fas fa-check-circle"></i> Place Order
                </button>
                
                <p style="font-size: 12px; color: #5a4a3a; text-align: center; margin-top: 15px;">
                    <i class="fas fa-lock"></i> Your information is secure
                </p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay">
    <div class="spinner"></div>
    <p>Processing your order...</p>
</div>

<!-- Success Modal -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <i class="fas fa-check-circle"></i>
        <h2>Order Placed Successfully!</h2>
        <p>Thank you for shopping with PastTimes. Your order has been received.</p>
        <div class="order-number" id="orderNumberDisplay"></div>
        <p>A confirmation letter has been sent to your email address.</p>
     
    </div>
</div>

<script>
// Payment method selection styling
document.querySelectorAll('.payment-option').forEach(option => {
    option.addEventListener('click', function() {
        const radio = this.querySelector('input[type="radio"]');
        radio.checked = true;
        
        document.querySelectorAll('.payment-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        this.classList.add('selected');
    });
});

// Check email function
document.getElementById('checkEmailBtn')?.addEventListener('click', async function() {
    const email = document.getElementById('emailInput').value.trim();
    const statusDiv = document.getElementById('emailStatus');
    
    if(!email) {
        statusDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please enter an email address';
        statusDiv.className = 'email-status error';
        return;
    }
    
    if(!isValidEmail(email)) {
        statusDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please enter a valid email address';
        statusDiv.className = 'email-status error';
        return;
    }
    
    statusDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking email...';
    statusDiv.className = 'email-status';
    
    try {
        const response = await fetch('check_user.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'email=' + encodeURIComponent(email)
        });
        const data = await response.json();
        
        if(data.exists) {
            statusDiv.innerHTML = '<i class="fas fa-check-circle"></i> Welcome back, ' + data.full_name + '! Your details have been loaded.';
            statusDiv.className = 'email-status success';
            
            document.getElementById('fullNameInput').value = data.full_name || '';
            document.getElementById('phoneInput').value = data.phone || '';
            document.getElementById('addressInput').value = data.address || '';
            
            const userInfoFields = document.getElementById('userInfoFields');
            const existingMsg = document.querySelector('.user-found-info');
            if(existingMsg) existingMsg.remove();
            
            const infoMsg = document.createElement('div');
            infoMsg.className = 'user-found-info';
            infoMsg.innerHTML = '<i class="fas fa-user-check"></i> Existing reader found! Your information has been loaded.';
            userInfoFields.insertBefore(infoMsg, userInfoFields.firstChild);
            
            setTimeout(() => infoMsg.remove(), 5000);
        } else {
            statusDiv.innerHTML = '<i class="fas fa-user-plus"></i> New reader! Please fill in your details below.';
            statusDiv.className = 'email-status success';
        }
    } catch(error) {
        statusDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error checking email. Please try again.';
        statusDiv.className = 'email-status error';
    }
});

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showToast(message, isError = false) {
    const toast = document.createElement('div');
    toast.className = 'toast-message';
    toast.innerHTML = '<i class="fas ' + (isError ? 'fa-exclamation-circle' : 'fa-check-circle') + '"></i> ' + message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

// AJAX Order Submission
const placeOrderBtn = document.getElementById('placeOrderBtn');
const loadingOverlay = document.getElementById('loadingOverlay');

if(placeOrderBtn) {
    placeOrderBtn.addEventListener('click', async function() {
        // Validate required fields
        const email = document.getElementById('emailInput').value.trim();
        const fullName = document.getElementById('fullNameInput').value.trim();
        const phone = document.getElementById('phoneInput').value.trim();
        const address = document.getElementById('addressInput').value.trim();
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;
        
        if(!email) {
            showToast('Please enter your email address', true);
            return;
        }
        if(!isValidEmail(email)) {
            showToast('Please enter a valid email address', true);
            return;
        }
        if(!fullName) {
            showToast('Please enter your full name', true);
            return;
        }
        if(!phone) {
            showToast('Please enter your phone number', true);
            return;
        }
        if(!address) {
            showToast('Please enter your shipping address', true);
            return;
        }
        if(!paymentMethod) {
            showToast('Please select a payment method', true);
            return;
        }
        
        // Show loading overlay
        loadingOverlay.classList.add('show');
        placeOrderBtn.disabled = true;
        
        // Prepare form data
        const formData = new URLSearchParams();
        formData.append('email', email);
        formData.append('full_name', fullName);
        formData.append('phone', phone);
        formData.append('shipping_address', address);
        formData.append('payment_method', paymentMethod);
        formData.append('notes', document.getElementById('notesInput')?.value || '');
        
        try {
            const response = await fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData.toString()
            });
            
            const data = await response.json();
            
            if(data.success) {
                // Show success modal
                const modal = document.getElementById('successModal');
                const orderNumberDisplay = document.getElementById('orderNumberDisplay');
                orderNumberDisplay.textContent = 'Order #: ' + data.order_number;
                modal.classList.add('show');
                
                setTimeout(() => {
                    window.location.href = 'shop.php';
                }, 5000);
            } else {
                // Show errors
                if(data.errors && data.errors.length > 0) {
                    data.errors.forEach(error => showToast(error, true));
                } else {
                    showToast('Failed to place order. Please try again.', true);
                }
            }
        } catch(error) {
            console.error('Error:', error);
            showToast('An error occurred. Please try again.', true);
        } finally {
            // Hide loading overlay
            loadingOverlay.classList.remove('show');
            placeOrderBtn.disabled = false;
        }
    });
}

// Close modal when clicking outside
document.getElementById('successModal')?.addEventListener('click', function(e) {
    if(e.target === this) {
        this.classList.remove('show');
    }
});
</script>

<?php include("footer.php"); ?>
<?php $conn->close(); ?>
</body>
</html>