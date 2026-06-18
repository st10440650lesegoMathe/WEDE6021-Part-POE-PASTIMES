<?php 
include("DBCOnn.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// ========== MOVED TO TOP - AJAX HANDLERS ==========
// Handle Update Order Status via AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_order_status') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    $sql = "UPDATE tblAorder SET order_status='$status' WHERE order_id='$order_id'";
    if ($conn->query($sql)) {
        $response = ['success' => true, 'message' => 'Order status updated successfully!'];
    } else {
        $response = ['success' => false, 'message' => 'Error updating order status'];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// Handle Get Order Details via AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'get_order_details') {
    header('Content-Type: application/json');
    $order_id = $_POST['order_id'];
    
    // Get order with customer details
    $order_query = $conn->query("
        SELECT o.*, u.full_name as customer_name, u.email as customer_email, u.phone as customer_phone 
        FROM tblAorder o 
        LEFT JOIN tblUser u ON o.user_id = u.user_id 
        WHERE o.order_id = '$order_id'
    ");
    $order = $order_query->fetch_assoc();
    
    if ($order) {
        // Get order items
        $items_query = $conn->query("
            SELECT o.*, c.product_name 
            FROM tblAorder o 
            JOIN tblClothes c ON o.clothes_id = c.clothes_id 
            WHERE o.order_number = '{$order['order_number']}'
        ");
        $items = [];
        while ($item = $items_query->fetch_assoc()) {
            $items[] = $item;
        }
        $order['items'] = $items;
        echo json_encode(['success' => true, 'order' => $order]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
    }
    exit();
}
// ========== END OF AJAX HANDLERS ==========

include("menu.php");

// Get all orders with customer details
$orders_result = $conn->query("
    SELECT DISTINCT o.order_id, o.order_number, o.order_date, o.total_amount, o.order_status, o.payment_status, o.shipping_address,
           u.full_name as customer_name, u.email as customer_email 
    FROM tblAorder o 
    LEFT JOIN tblUser u ON o.user_id = u.user_id 
    ORDER BY o.order_date DESC
");

// Check if query was successful
$orders_count = ($orders_result && $orders_result->num_rows > 0) ? $orders_result->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      
        .container {
            width: 90%;
            margin: 0 auto;
            background: transparent;
        }
        
        .header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .header h1 {
            font-size: 24px;
            color: #333;
            font-weight: 600;
        }
        
        .header h1 i {
            color: #667eea;
            margin-right: 10px;
        }
        
        .header p {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
        
        /* Filter Bar */
        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .filter-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 5px 14px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.3s;
        }
        
        .filter-btn:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .stats {
            font-size: 13px;
            color: #666;
            background: #f8f9fa;
            padding: 5px 12px;
            border-radius: 20px;
        }
        
        .stats i {
            margin-right: 5px;
            color: #667eea;
        }
        
        /* Table */
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f8f9fa;
            padding: 12px 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #e0e0e0;
        }
        
        td {
            padding: 12px 12px;
            font-size: 13px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        
        tr:hover {
            background: #fafafa;
        }
        
        /* Status Badges */
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-shipped {
            background: #d4edda;
            color: #155724;
        }
        
        .status-delivered {
            background: #28a745;
            color: white;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        /* Status Select */
        .status-select {
            padding: 5px 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 12px;
            cursor: pointer;
            background: white;
        }
        
        .status-select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        /* View Button */
        .view-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
            transition: 0.2s;
        }
        
        .view-btn:hover {
            background: #5a67d8;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background: white;
            width: 90%;
            max-width: 550px;
            margin: 50px auto;
            border-radius: 10px;
        }
        
        .modal-header {
            padding: 15px 20px;
            background: #667eea;
            color: white;
            border-radius: 10px 10px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            font-size: 16px;
        }
        
        .close-modal {
            font-size: 22px;
            cursor: pointer;
        }
        
        .close-modal:hover {
            opacity: 0.8;
        }
        
        .modal-body {
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .detail-row {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-label {
            font-weight: 600;
            width: 120px;
            color: #555;
            font-size: 12px;
        }
        
        .detail-value {
            flex: 1;
            color: #333;
            font-size: 13px;
        }
        
        .products-list {
            margin-top: 5px;
            padding-left: 20px;
        }
        
        .products-list li {
            margin: 3px 0;
            font-size: 12px;
        }
        
        .modal-footer {
            padding: 12px 20px;
            background: #f8f9fa;
            border-radius: 0 0 10px 10px;
            text-align: right;
        }
        
        .close-btn {
            background: #6c757d;
            color: white;
            border: none;
            padding: 6px 18px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        
        /* Toast */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 18px;
            border-radius: 6px;
            color: white;
            z-index: 1100;
            animation: slideIn 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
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
        
        .toast.success {
            background: #28a745;
        }
        
        .toast.error {
            background: #dc3545;
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 50px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            .container {
                width: 100%;
            }
            .filter-bar {
                flex-direction: column;
                align-items: flex-start;
            }
            .detail-row {
                flex-direction: column;
            }
            .detail-label {
                width: 100%;
                margin-bottom: 4px;
            }
        }
    </style>
</head>
<body><br>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-shopping-cart"></i> Orders Management</h1>
            <p>View and update customer order status</p>
        </div>
        
        <div class="filter-bar">
            <div class="filter-buttons">
                <button class="filter-btn active" onclick="filterOrders('all')">All</button>
                <button class="filter-btn" onclick="filterOrders('pending')">Pending</button>
                <button class="filter-btn" onclick="filterOrders('confirmed')">Confirmed</button>
                <button class="filter-btn" onclick="filterOrders('shipped')">Shipped</button>
                <button class="filter-btn" onclick="filterOrders('delivered')">Delivered</button>
                <button class="filter-btn" onclick="filterOrders('cancelled')">Cancelled</button>
            </div>
            <div class="stats">
                <i class="fas fa-chart-line"></i> Total: <?php echo $orders_count; ?> orders
            </div>
        </div>
        
        <div class="table-container">
            <table id="ordersTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($orders_result && $orders_result->num_rows > 0): ?>
                        <?php while($order = $orders_result->fetch_assoc()): ?>
                            <tr data-status="<?php echo $order['order_status']; ?>">
                                <td><strong>#<?php echo $order['order_id']; ?></strong><br><small style="color:#888;"><?php echo $order['order_number']; ?></small></td>
                                <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_email'] ?? 'N/A'); ?></td>
                                <td><strong style="color: #667eea;">R<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <select class="status-select" onchange="updateOrderStatus(<?php echo $order['order_id']; ?>, this.value)">
                                        <option value="pending" <?php echo $order['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="confirmed" <?php echo $order['order_status'] == 'confirmed' ? 'selected' : ''; ?>>✓ Confirmed</option>
                                        <option value="shipped" <?php echo $order['order_status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                        <option value="delivered" <?php echo $order['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        <option value="cancelled" <?php echo $order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </td>
                                <td>
                                    <button class="view-btn" onclick="viewOrderDetails(<?php echo $order['order_id']; ?>)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-shopping-cart"></i>
                                    <p>No orders yet</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Order Details Modal -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-receipt"></i> Order Details</h3>
                <span class="close-modal" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body" id="orderDetails">
                <div style="text-align: center; padding: 30px;">
                    <i class="fas fa-spinner fa-spin"></i> Loading...
                </div>
            </div>
            <div class="modal-footer">
                <button class="close-btn" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
    
    <script>
        // Filter orders by status
        function filterOrders(status) {
            const rows = document.querySelectorAll('#ordersTable tbody tr');
            let count = 0;
            
            rows.forEach(row => {
                if (row.querySelector('.empty-state')) return;
                
                if (status === 'all' || row.getAttribute('data-status') === status) {
                    row.style.display = '';
                    count++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Update stats
            document.querySelector('.stats').innerHTML = `<i class="fas fa-chart-line"></i> Showing ${count} of <?php echo $orders_count; ?> orders`;
            
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.innerText.toLowerCase() === status || (status === 'all' && btn.innerText === 'All')) {
                    btn.classList.add('active');
                }
            });
        }
        
        // Update order status
        function updateOrderStatus(orderId, newStatus) {
            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=update_order_status&order_id=' + orderId + '&status=' + newStatus
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    // Update row status
                    const rows = document.querySelectorAll('#ordersTable tbody tr');
                    for (let row of rows) {
                        if (row.cells && row.cells[0] && row.cells[0].innerText.includes('#' + orderId)) {
                            row.setAttribute('data-status', newStatus);
                            break;
                        }
                    }
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                showToast('Error updating status', 'error');
            });
        }
        
        // View order details
        function viewOrderDetails(orderId) {
            const modal = document.getElementById('orderModal');
            const detailsDiv = document.getElementById('orderDetails');
            
            detailsDiv.innerHTML = `<div style="text-align: center; padding: 30px;"><i class="fas fa-spinner fa-spin"></i> Loading order details...</div>`;
            modal.style.display = 'block';
            
            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=get_order_details&order_id=' + orderId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const order = data.order;
                    let itemsHtml = '';
                    if (order.items && order.items.length > 0) {
                        order.items.forEach(item => {
                            itemsHtml += `<li>${item.quantity}x ${item.product_name} - R${parseFloat(item.unit_price).toFixed(2)} each</li>`;
                        });
                    } else {
                        itemsHtml = '<li>No items found</li>';
                    }
                    
                    let statusClass = '';
                    switch(order.order_status) {
                        case 'pending': statusClass = 'status-pending'; break;
                        case 'confirmed': statusClass = 'status-confirmed'; break;
                        case 'shipped': statusClass = 'status-shipped'; break;
                        case 'delivered': statusClass = 'status-delivered'; break;
                        case 'cancelled': statusClass = 'status-cancelled'; break;
                        default: statusClass = 'status-pending';
                    }
                    
                    detailsDiv.innerHTML = `
                        <div class="detail-row">
                            <div class="detail-label">Order ID:</div>
                            <div class="detail-value"><strong>#${order.order_id}</strong> (${order.order_number})</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Customer:</div>
                            <div class="detail-value">${order.customer_name || 'Guest'}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Email:</div>
                            <div class="detail-value">${order.customer_email || 'N/A'}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Phone:</div>
                            <div class="detail-value">${order.customer_phone || 'N/A'}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Total Amount:</div>
                            <div class="detail-value"><strong style="color: #667eea;">R${parseFloat(order.total_amount).toFixed(2)}</strong></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Order Date:</div>
                            <div class="detail-value">${new Date(order.order_date).toLocaleString()}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Status:</div>
                            <div class="detail-value"><span class="status-badge ${statusClass}">${order.order_status.toUpperCase()}</span></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Payment Method:</div>
                            <div class="detail-value">${order.payment_method || 'N/A'}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Payment Status:</div>
                            <div class="detail-value">${order.payment_status || 'pending'}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Products:</div>
                            <div class="detail-value">
                                <ul class="products-list">
                                    ${itemsHtml}
                                </ul>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Shipping Address:</div>
                            <div class="detail-value">${order.shipping_address ? order.shipping_address.replace(/\n/g, '<br>') : 'N/A'}</div>
                        </div>
                        ${order.notes ? `
                        <div class="detail-row">
                            <div class="detail-label">Notes:</div>
                            <div class="detail-value">${order.notes}</div>
                        </div>
                        ` : ''}
                    `;
                } else {
                    detailsDiv.innerHTML = `<div style="text-align: center; padding: 30px; color: red;">${data.message}</div>`;
                }
            })
            .catch(error => {
                detailsDiv.innerHTML = `<div style="text-align: center; padding: 30px; color: red;">Error loading order details</div>`;
            });
        }
        
        // Close modal
        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }
        
        // Show toast
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        
        // Click outside to close
        window.onclick = function(event) {
            const modal = document.getElementById('orderModal');
            if (event.target === modal) closeModal();
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>