<?php 
include("DBConn.php");


// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle Update Product via AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $response = ['success' => false, 'message' => ''];
    
    if ($_POST['action'] == 'update') {
        $clothes_id = $_POST['clothes_id'];
        $product_name = $conn->real_escape_string($_POST['product_name']);
        $category = $conn->real_escape_string($_POST['category']);
        $size = $conn->real_escape_string($_POST['size']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $condition_product = $conn->real_escape_string($_POST['condition_product']);
        $original_price = $_POST['original_price'] ?: NULL;
        $selling_price = $_POST['selling_price'];
        $quantity = $_POST['quantity'];
        $description = $conn->real_escape_string($_POST['description']);
        
        $sql = "UPDATE tblClothes SET 
                product_name='$product_name', category='$category', size='$size', 
                gender='$gender', condition_product='$condition_product', 
                original_price='$original_price', selling_price='$selling_price', 
                quantity='$quantity', description='$description' 
                WHERE clothes_id='$clothes_id'";
        
        if ($conn->query($sql)) {
            $response['success'] = true;
            $response['message'] = "Product updated successfully!";
        } else {
            $response['message'] = "Error: " . $conn->error;
        }
    }
    
    // Get Product for Edit
    elseif ($_POST['action'] == 'get_product') {
        $clothes_id = $_POST['clothes_id'];
        $result = $conn->query("SELECT * FROM tblClothes WHERE clothes_id='$clothes_id'");
        if ($product = $result->fetch_assoc()) {
            $response['success'] = true;
            $response['product'] = $product;
        } else {
            $response['message'] = "Product not found";
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// Handle Delete Product
if (isset($_GET['delete'])) {
    $clothes_id = $_GET['delete'];
    $result = $conn->query("SELECT image_url FROM tblClothes WHERE clothes_id='$clothes_id'");
    if ($row = $result->fetch_assoc()) {
        if ($row['image_url'] && file_exists($row['image_url'])) {
            unlink($row['image_url']);
        }
    }
    
    $sql = "DELETE FROM tblClothes WHERE clothes_id='$clothes_id'";
    if ($conn->query($sql)) {
        header("Location: view_product.php");
        exit();
    }
}
include("menu.php");

// Get all products
$products = $conn->query("SELECT * FROM tblClothes ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      
        .container {
            width: 95%;
            margin: 0 auto;
        }
        
        /* Header */
        .header {
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .header h2 {
            font-size: 20px;
            color: #333;
            font-weight: 600;
        }
        
        .header h2 i {
            color: #667eea;
            margin-right: 8px;
        }
        
        .header p {
            font-size: 13px;
            color: #6c757d;
            margin-top: 6px;
        }
        
        /* Search Bar */
        .search-bar {
            background: #f8f9fa;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .search-box {
            position: relative;
            flex: 1;
            max-width: 300px;
        }
        
        .search-box input {
            width: 100%;
            padding: 8px 32px 8px 12px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            font-size: 13px;
            background: white;
        }
        
        .search-box i {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 13px;
        }
        
        .stats {
            font-size: 13px;
            color: #6c757d;
        }
        
        .stats i {
            margin-right: 4px;
        }
        
        /* Table */
        .table-container {
            background: transparent;
            border-radius: 12px;
            overflow-x: auto;
            border: 1px solid #e9ecef;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        
        th {
            background: #f8f9fa;
            padding: 12px 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #495057;
            border-bottom: 1px solid #dee2e6;
        }
        
        td {
            padding: 10px 12px;
            font-size: 13px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .product-img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 6px;
        }
        
        .no-image {
            width: 45px;
            height: 45px;
            background: #f0f0f0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .no-image i {
            color: #ccc;
            font-size: 20px;
        }
        
        .product-name {
            font-weight: 500;
            color: #333;
        }
        
        .price {
            color: #667eea;
            font-weight: 600;
        }
        
        .status-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
        }
        
        .status-in {
            background: #d4edda;
            color: #155724;
        }
        
        .status-low {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-out {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .edit-btn, .delete-btn {
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            border: none;
        }
        
        .edit-btn {
            background: #28a745;
            color: white;
        }
        
        .edit-btn:hover {
            background: #218838;
        }
        
        .delete-btn {
            background: #dc3545;
            color: white;
        }
        
        .delete-btn:hover {
            background: #c82333;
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
            animation: fadeIn 0.2s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background: white;
            width: 90%;
            max-width: 90%;
            margin: 50px auto;
            border-radius: 12px;
            animation: slideDown 0.2s;
            max-height: 95vh;
            overflow-y: auto;
        }
        
        @keyframes slideDown {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
        }
        
        .modal-header h3 {
            font-size: 16px;
            font-weight: 600;
        }
        
        .modal-header h3 i {
            margin-right: 8px;
        }
        
        .close-modal {
            font-size: 24px;
            cursor: pointer;
            transition: 0.2s;
        }
        
        .close-modal:hover {
            transform: scale(1.1);
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .form-group {
            margin-bottom: 5px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #495057;
            font-size: 12px;
        }
        
        .form-group label i {
            color: #667eea;
            margin-right: 5px;
            width: 16px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            font-size: 13px;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 70px;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        .modal-footer {
            padding: 16px 20px;
            background: #f8f9fa;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            position: sticky;
            bottom: 0;
        }
        
        .btn-update, .btn-cancel {
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
        }
        
        .btn-update {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .btn-update:hover {
            transform: translateY(-1px);
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
        }
        
        /* Toast */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 18px;
            border-radius: 8px;
            color: white;
            z-index: 1100;
            animation: slideInRight 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }
        
        @keyframes slideInRight {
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
        
        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 12px;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .full-width {
                grid-column: span 1;
            }
            .modal-content {
                margin: 20px auto;
                width: 95%;
            }
        }
    </style>
</head>
<body><br>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-boxes"></i> Product Manager</h2>
            <p>View, edit and manage all your products</p>
        </div>
        
        <div class="search-bar">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search products..." onkeyup="searchProducts()">
                <i class="fas fa-search"></i>
            </div>
            <div class="stats">
                <i class="fas fa-chart-line"></i> Total Products: <?php echo $products->num_rows; ?>
            </div>
        </div>
        
        <div class="table-container">
            <table id="productsTable">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Gender</th>
                        <th>Condition</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($products && $products->num_rows > 0): ?>
                        <?php while($product = $products->fetch_assoc()): ?>
                            <tr id="row-<?php echo $product['clothes_id']; ?>">
                                <td>
                                    <?php if($product['image_url']): ?>
                                        <img src="<?php echo $product['image_url']; ?>" class="product-img">
                                    <?php else: ?>
                                        <div class="no-image">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                  </td>
                                <td>
                                    <div class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></div>
                                  </td>
                                <td><?php echo $product['category']; ?></td>
                                <td><?php echo $product['size']; ?></td>
                                <td><?php echo $product['gender']; ?></td>
                                <td><?php echo $product['condition_product']; ?></td>
                                <td>R<span class="price"><?php echo number_format($product['selling_price'], 2); ?></span></td>
                                <td><?php echo $product['quantity']; ?></td>
                                <td>
                                    <?php 
                                    if($product['quantity'] == 0) {
                                        $status = 'out';
                                        $text = 'Out of Stock';
                                    } elseif($product['quantity'] < 5) {
                                        $status = 'low';
                                        $text = 'Low Stock';
                                    } else {
                                        $status = 'in';
                                        $text = 'In Stock';
                                    }
                                    ?>
                                    <span class="status-badge status-<?php echo $status; ?>">
                                        <?php echo $text; ?>
                                    </span>
                                  </td>
                                <td>
                                    <div class="action-buttons">
                                        <button onclick="openEditModal(<?php echo $product['clothes_id']; ?>)" class="edit-btn">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="?delete=<?php echo $product['clothes_id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this product?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                  </td>
                              </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <i class="fas fa-box-open"></i>
                                    <p>No products found</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Edit Product</h3>
                <span class="close-modal" onclick="closeModal()">&times;</span>
            </div>
            <form id="editForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="clothes_id" id="edit_clothes_id">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Product Name</label>
                            <input type="text" name="product_name" id="edit_product_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-list"></i> Category</label>
                            <select name="category" id="edit_category" required>
                                <option value="T-Shirt">T-Shirt</option>
                                <option value="Shirt">Shirt</option>
                                <option value="Jeans">Jeans</option>
                                <option value="Pants">Pants</option>
                                <option value="Jacket">Jacket</option>
                                <option value="Dress">Dress</option>
                                <option value="Shoes">Shoes</option>
                                <option value="Accessories">Accessories</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-ruler"></i> Size</label>
                            <select name="size" id="edit_size" required>
                                <option value="XS">XS</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="XXL">XXL</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-venus-mars"></i> Gender</label>
                            <select name="gender" id="edit_gender" required>
                                <option value="Men">Men</option>
                                <option value="Women">Women</option>
                                <option value="Unisex">Unisex</option>
                                <option value="Kids">Kids</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-clipboard-list"></i> Condition</label>
                            <select name="condition_product" id="edit_condition" required>
                                <option value="Like New">Like New</option>
                                <option value="Very Good">Very Good</option>
                                <option value="Good">Good</option>
                                <option value="Fair">Fair</option>
                                <option value="Poor">Poor</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-coins"></i> Original Price</label>
                            <input type="number" step="0.01" name="original_price" id="edit_original_price">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-money-bill-wave"></i> Selling Price</label>
                            <input type="number" step="0.01" name="selling_price" id="edit_selling_price" required>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-boxes"></i> Quantity</label>
                            <input type="number" name="quantity" id="edit_quantity" required min="0">
                        </div>
                        
                        <div class="form-group full-width">
                            <label><i class="fas fa-align-left"></i> Description</label>
                            <textarea name="description" id="edit_description" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-update" id="submitBtn">
                        <i class="fas fa-save"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Search Products
        function searchProducts() {
            let input = document.getElementById('searchInput');
            let filter = input.value.toLowerCase();
            let table = document.getElementById('productsTable');
            let rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName('td');
                if (cells.length > 0) {
                    let productName = cells[1]?.innerText.toLowerCase() || '';
                    let category = cells[2]?.innerText.toLowerCase() || '';
                    
                    if (productName.indexOf(filter) > -1 || category.indexOf(filter) > -1) {
                        rows[i].style.display = '';
                    } else {
                        rows[i].style.display = 'none';
                    }
                }
            }
        }
        
        // Open Edit Modal
        function openEditModal(productId) {
            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=get_product&clothes_id=' + productId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const p = data.product;
                    document.getElementById('edit_clothes_id').value = p.clothes_id;
                    document.getElementById('edit_product_name').value = p.product_name;
                    document.getElementById('edit_category').value = p.category;
                    document.getElementById('edit_size').value = p.size;
                    document.getElementById('edit_gender').value = p.gender;
                    document.getElementById('edit_condition').value = p.condition_product;
                    document.getElementById('edit_original_price').value = p.original_price;
                    document.getElementById('edit_selling_price').value = p.selling_price;
                    document.getElementById('edit_quantity').value = p.quantity;
                    document.getElementById('edit_description').value = p.description;
                    document.getElementById('editModal').style.display = 'block';
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                showToast('Error loading product', 'error');
            });
        }
        
        // Close Modal
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Show Toast
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
        
        // Update row in table
        function updateTableRow(product) {
            const row = document.getElementById(`row-${product.clothes_id}`);
            if (row) {
                row.cells[1].innerHTML = `<div class="product-name">${product.product_name}</div>`;
                row.cells[2].innerHTML = product.category;
                row.cells[3].innerHTML = product.size;
                row.cells[4].innerHTML = product.gender;
                row.cells[5].innerHTML = product.condition_product;
                row.cells[6].innerHTML = `<span class="price">R${parseFloat(product.selling_price).toFixed(2)}</span>`;
                row.cells[7].innerHTML = product.quantity;
                
                let statusClass = '', statusText = '';
                if (product.quantity == 0) {
                    statusClass = 'out';
                    statusText = 'Out of Stock';
                } else if (product.quantity < 5) {
                    statusClass = 'low';
                    statusText = 'Low Stock';
                } else {
                    statusClass = 'in';
                    statusText = 'In Stock';
                }
                row.cells[8].innerHTML = `<span class="status-badge status-${statusClass}">${statusText}</span>`;
            }
        }
        
        // Handle Form Submit
        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="loading"></span> Updating...';
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    closeModal();
                    // Reload page to refresh data
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showToast(data.message, 'error');
                }
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            })
            .catch(error => {
                showToast('Error updating product', 'error');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeModal();
            }
        }
        
        // Close with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>