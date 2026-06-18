<?php
include("DBCOnn.php");

// Create table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS tblAorder (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    clothes_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    order_status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method ENUM('Cash on Delivery', 'Bank Transfer', 'Mobile Money', 'Card Payment') NOT NULL,
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    delivery_date DATE,
    covid_safety_measures TEXT,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES tblUser(user_id) ON DELETE CASCADE,
    FOREIGN KEY (clothes_id) REFERENCES tblClothes(clothes_id) ON DELETE CASCADE
)");

// Check login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Cancel order
if(isset($_POST['cancel_order'])) {
    $order_number = $_POST['order_number'];
    $conn->query("UPDATE tblAorder SET order_status = 'cancelled' WHERE order_number = '$order_number' AND user_id = '$user_id'");
    header("Location: orders.php");
    exit;
}

// Handle AJAX request for order details
if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' && isset($_POST['action']) && $_POST['action'] == 'get_order_details') {
    header('Content-Type: application/json');
    $order_number = $_POST['order_number'];
    
    // Get order details
    $order_query = $conn->query("SELECT DISTINCT order_number, order_date, total_amount, order_status, payment_status, payment_method, shipping_address, notes FROM tblAorder WHERE order_number = '$order_number' AND user_id = $user_id");
    $order = $order_query->fetch_assoc();
    
    if($order) {
        // Get order items
        $items_query = $conn->query("SELECT o.*, c.product_name FROM tblAorder o JOIN tblClothes c ON o.clothes_id = c.clothes_id WHERE o.order_number = '$order_number'");
        $items = [];
        while($item = $items_query->fetch_assoc()) {
            $items[] = [
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price']
            ];
        }
        $order['items'] = $items;
        $order['order_date'] = date('l, d F Y H:i', strtotime($order['order_date']));
        echo json_encode(['success' => true, 'order' => $order]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
    }
    exit;
}

// Get orders
$orders = $conn->query("SELECT DISTINCT order_number, order_date, total_amount, order_status, payment_status, shipping_address FROM tblAorder WHERE user_id = $user_id ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - PastTimes Clothing Library</title>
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
            font-family: 'Cormorant Garamond', serif;
        }
        
        h1, h2, h3, th {
            font-family: 'Playfair Display', serif;
        }
        
        .container {
            width: 100%;
            margin: 100px 0 60px 0;
            padding: 0 20px;
            background: #fdf8f0;
        }
        
        .page-header {
            max-width: 100%;
            margin: 0 auto 30px auto;
            padding-bottom: 20px;
            border-bottom: 1px solid #e8dcc8;
        }
        
        .chapter-marker {
            font-family: monospace;
            font-size: 11px;
            letter-spacing: 2px;
            color: #c4a77d;
            margin-bottom: 8px;
        }
        
        h1 {
            font-size: 38px;
            font-weight: 800;
            color: #2c2418;
            margin-bottom: 8px;
        }
        
        h1 i {
            color: #c4a77d;
            margin-right: 10px;
        }
        
        .page-header p {
            color: #5a4a3a;
            font-size: 16px;
        }
        
        /* Borderless Clean Table - Book Style */
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border: 1px solid #e8dcc8;
        }
        
        .orders-table th {
            padding: 18px 16px;
            text-align: left;
            font-weight: 700;
            font-size: 14px;
            color: #2c2418;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e8dcc8;
            background: #fdf8f0;
        }
        
        .orders-table td {
            padding: 18px 16px;
            border-bottom: 1px solid #e8dcc8;
            vertical-align: middle;
            font-size: 15px;
            color: #2c2418;
        }
        
        .orders-table tbody tr {
            transition: all 0.2s ease;
            background: white;
        }
        
        .orders-table tbody tr:hover {
            background: #fdf8f0;
        }
        
        .order-number {
            font-weight: 600;
            color: #c4a77d;
            font-size: 15px;
        }
        
        /* Status Badges */
        .status {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 0;
            font-size: 13px;
            font-weight: 600;
            font-family: monospace;
        }
        
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-confirmed { background: #dbeafe; color: #2563eb; }
        .status-shipped { background: #e0e7ff; color: #4f46e5; }
        .status-delivered { background: #d1fae5; color: #059669; }
        .status-cancelled { background: #fee2e2; color: #dc2626; }
        
        .payment-paid { background: #d1fae5; color: #059669; }
        .payment-pending { background: #fef3c7; color: #d97706; }
        .payment-failed { background: #fee2e2; color: #dc2626; }
        
        .amount {
            font-weight: 700;
            color: #c4a77d;
            font-size: 16px;
        }
        
        /* Buttons */
        .btn-cancel {
            background: none;
            color: #dc2626;
            border: 1px solid #fee2e2;
            padding: 7px 16px;
            border-radius: 0;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            margin-right: 8px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .btn-cancel:hover {
            background: #fee2e2;
        }
        
        .btn-view {
            background: none;
            color: #c4a77d;
            border: 1px solid #e8dcc8;
            padding: 7px 16px;
            border-radius: 0;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .btn-view:hover {
            background: #f5efe6;
            color: #2c2418;
        }
        
        /* Empty State */
        .empty {
            text-align: center;
            padding: 80px 20px;
            background: white;
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #e8dcc8;
        }
        
        .empty i {
            font-size: 80px;
            color: #c4a77d;
            margin-bottom: 20px;
        }
        
        .empty h3 {
            margin-bottom: 10px;
            color: #2c2418;
            font-size: 26px;
            font-weight: 700;
        }
        
        .empty p {
            color: #5a4a3a;
            margin-bottom: 25px;
            font-size: 16px;
        }
        
        .btn-shop {
            background: #2c2418;
            color: #fdf8f0;
            padding: 12px 30px;
            border-radius: 0;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .btn-shop:hover {
            background: #c4a77d;
            transform: translateY(-2px);
        }
        
        /* Modal Popup - Book Style */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.show {
            display: flex;
        }
        
        .modal-content {
            background: #fdf8f0;
            border-radius: 0;
            max-width: 700px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            animation: modalSlideIn 0.3s ease;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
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
        
        .modal-header {
            padding: 25px 25px 15px 25px;
            border-bottom: 1px solid #e8dcc8;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
        }
        
        .modal-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: #2c2418;
        }
        
        .modal-header h2 i {
            color: #c4a77d;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #999;
            transition: color 0.2s;
        }
        
        .close-modal:hover {
            color: #c4a77d;
        }
        
        .modal-body {
            padding: 25px;
            background: #fdf8f0;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .info-label {
            font-size: 11px;
            color: #c4a77d;
            margin-bottom: 5px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-family: monospace;
        }
        
        .info-value {
            font-size: 15px;
            font-weight: 500;
            color: #2c2418;
        }
        
        .shipping-address {
            grid-column: span 2;
        }
        
        .modal-items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        .modal-items-table th {
            text-align: left;
            padding: 10px 8px;
            background: white;
            font-size: 13px;
            font-weight: 700;
            color: #2c2418;
            border-bottom: 1px solid #e8dcc8;
        }
        
        .modal-items-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e8dcc8;
            font-size: 14px;
            color: #5a4a3a;
        }
        
        .modal-total-row {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #e8dcc8;
            text-align: right;
            font-size: 20px;
            font-weight: 800;
            color: #c4a77d;
        }
        
        @media (max-width: 768px) {
            .orders-table {
                display: block;
                overflow-x: auto;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .shipping-address {
                grid-column: span 1;
            }
            
            h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>

<?php include("options.php"); ?>

<div class="container">
    <div class="page-header">
        <div class="chapter-marker">✦ ORDER HISTORY ✦</div>
        <h1><i class="fas fa-tshirt"></i> My Orders</h1>
        <p>View and track all your orders from the library</p>
    </div>
    
    <?php if($orders->num_rows == 0): ?>
        <div class="empty">
            <i class="fas fa-shopping-bag"></i>
            <h3>No Orders Yet</h3>
            <p>You haven't placed any orders yet. Start shopping now!</p>
            <a href="shop.php" class="btn-shop">Browse Collection</a>
        </div>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>ORDER #</th>
                    <th>DATE</th>
                    <th>ITEMS</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                    <th>PAYMENT</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $orders->fetch_assoc()): 
                    $items = $conn->query("SELECT o.*, c.product_name FROM tblAorder o JOIN tblClothes c ON o.clothes_id = c.clothes_id WHERE o.order_number = '{$order['order_number']}'");
                    $items_list = [];
                    while($item = $items->fetch_assoc()) {
                        $items_list[] = $item;
                    }
                ?>
                    <tr>
                        <td class="order-number"><?php echo $order['order_number']; ?></td>
                        <td><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                        <td>
                            <?php 
                            $first_items = array_slice($items_list, 0, 2);
                            foreach($first_items as $idx => $item): ?>
                                <?php echo $item['quantity']; ?>x <?php echo htmlspecialchars($item['product_name']); ?><?php echo ($idx < count($first_items)-1) ? '<br>' : ''; ?>
                            <?php endforeach; ?>
                            <?php if(count($items_list) > 2): ?>
                                <span style="color:#c4a77d; font-size:12px;">+<?php echo (count($items_list) - 2); ?> more</span>
                            <?php endif; ?>
                        </td>
                        <td class="amount">R<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>
                            <span class="status status-<?php echo $order['order_status']; ?>">
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status payment-<?php echo $order['payment_status']; ?>">
                                <?php echo ucfirst($order['payment_status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($order['order_status'] == 'pending'): ?>
                                <form method="POST" onsubmit="return confirm('Cancel this order?')" style="display: inline;">
                                    <input type="hidden" name="order_number" value="<?php echo $order['order_number']; ?>">
                                    <button type="submit" name="cancel_order" class="btn-cancel">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </form>
                            <?php endif; ?>
                            <button onclick="showOrderDetails('<?php echo $order['order_number']; ?>')" class="btn-view">
                                <i class="fas fa-book-open"></i> View
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
         </table>
    <?php endif; ?>
</div>

<!-- Modal Popup -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-receipt"></i> Order Details</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body" id="modalBody">
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 40px; color: #c4a77d;"></i>
                <p style="margin-top: 15px;">Loading order details...</p>
            </div>
        </div>
    </div>
</div>

<script>
function showOrderDetails(orderNumber) {
    document.getElementById('orderModal').classList.add('show');
    document.getElementById('modalBody').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <i class="fas fa-spinner fa-spin" style="font-size: 40px; color: #c4a77d;"></i>
            <p style="margin-top: 15px;">Loading order details...</p>
        </div>
    `;
    
    fetch(window.location.href, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'action=get_order_details&order_number=' + encodeURIComponent(orderNumber)
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            displayModal(data.order);
        } else {
            document.getElementById('modalBody').innerHTML = `
                <div style="text-align: center; padding: 40px;">
                    <i class="fas fa-exclamation-circle" style="font-size: 40px; color: #dc2626;"></i>
                    <p style="margin-top: 15px;">${data.message}</p>
                </div>
            `;
        }
    })
    .catch(error => {
        document.getElementById('modalBody').innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-exclamation-circle" style="font-size: 40px; color: #dc2626;"></i>
                <p style="margin-top: 15px;">Error loading order details</p>
            </div>
        `;
    });
}

function displayModal(order) {
    let itemsHtml = '';
    order.items.forEach(item => {
        itemsHtml += `
            <tr>
                <td>${item.product_name}</td>
                <td style="text-align: center;">${item.quantity}</td>
                <td style="text-align: right;">R${parseFloat(item.unit_price).toFixed(2)}</td>
                <td style="text-align: right;">R${(item.quantity * item.unit_price).toFixed(2)}</td>
            </tr>
        `;
    });
    
    document.getElementById('modalBody').innerHTML = `
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">ORDER NUMBER</div>
                <div class="info-value">${order.order_number}</div>
            </div>
            <div class="info-item">
                <div class="info-label">ORDER DATE</div>
                <div class="info-value">${order.order_date}</div>
            </div>
            <div class="info-item">
                <div class="info-label">ORDER STATUS</div>
                <div class="info-value">
                    <span class="status status-${order.order_status}">${order.order_status.charAt(0).toUpperCase() + order.order_status.slice(1)}</span>
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">PAYMENT STATUS</div>
                <div class="info-value">
                    <span class="status payment-${order.payment_status}">${order.payment_status.charAt(0).toUpperCase() + order.payment_status.slice(1)}</span>
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">PAYMENT METHOD</div>
                <div class="info-value">${order.payment_method}</div>
            </div>
            <div class="info-item">
                <div class="info-label">TOTAL AMOUNT</div>
                <div class="info-value" style="font-size: 20px; font-weight: 800; color: #c4a77d;">R${parseFloat(order.total_amount).toFixed(2)}</div>
            </div>
            <div class="info-item shipping-address">
                <div class="info-label">SHIPPING ADDRESS</div>
                <div class="info-value">${order.shipping_address.replace(/\n/g, '<br>')}</div>
            </div>
        </div>
        
        <div class="info-label">ORDER ITEMS</div>
        <table class="modal-items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Unit Price</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>${itemsHtml}</tbody>
        </table>
        
        <div class="modal-total-row">
            Total: R${parseFloat(order.total_amount).toFixed(2)}
        </div>
        
        ${order.notes ? `
            <div style="margin-top: 20px;">
                <div class="info-label">NOTES</div>
                <div class="info-value">${order.notes}</div>
            </div>
        ` : ''}
    `;
}

function closeModal() {
    document.getElementById('orderModal').classList.remove('show');
}

document.getElementById('orderModal').addEventListener('click', function(e) {
    if(e.target === this) closeModal();
});
</script>

<?php include("footer.php"); ?>
<?php $conn->close(); ?>
</body>
</html>