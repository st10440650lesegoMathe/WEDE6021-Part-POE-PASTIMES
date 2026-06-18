<?php 
include("DBConn.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $product_name = $conn->real_escape_string($_POST['product_name']);
        $category = $conn->real_escape_string($_POST['category']);
        $size = $conn->real_escape_string($_POST['size']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $condition_product = $conn->real_escape_string($_POST['condition_product']);
        $original_price = $_POST['original_price'] ?: NULL;
        $selling_price = $_POST['selling_price'];
        $quantity = $_POST['quantity'];
        $description = $conn->real_escape_string($_POST['description']);
        $added_by = $_SESSION['admin_id'];
        
        // Handle image upload
        $image_url = '';
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $filename = $_FILES['product_image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                if (!file_exists('uploads/')) {
                    mkdir('uploads/', 0777, true);
                }
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = 'uploads/' . $new_filename;
                if (move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                    $image_url = $upload_path;
                }
            }
        }
        
        $sql = "INSERT INTO tblClothes (product_name, category, size, gender, condition_product, 
                original_price, selling_price, quantity, description, image_url, added_by) 
                VALUES ('$product_name', '$category', '$size', '$gender', '$condition_product', 
                '$original_price', '$selling_price', '$quantity', '$description', '$image_url', '$added_by')";
        
        if ($conn->query($sql)) {
            $success = "Product uploaded successfully!";
            echo "<script>setTimeout(() => { window.location.href = ''; }, 1500);</script>";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}


include("menu.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Uploader - PastTimes Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
       
        h1, h2, h3, .header h2 {
            font-family: 'Playfair Display', serif;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border: 1px solid #e8dcc8;
            padding: 30px;
        }
        
        .header {
            text-align: start;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e8dcc8;
        }
        
        .chapter-marker {
            font-family: monospace;
            font-size: 11px;
            letter-spacing: 2px;
            color: #c4a77d;
            margin-bottom: 8px;
        }
        
        .header h2 {
            font-size: 28px;
            color: #2c2418;
            font-weight: 800;
        }
        
        .header h2 i {
            color: #c4a77d;
            margin-right: 8px;
        }
        
        .header p {
            font-size: 15px;
            color: #5a4a3a;
            margin-top: 6px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .message {
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 3px solid;
        }
        
        .success {
            background: #f5efe6;
            color: #2c2418;
            border-left-color: #c4a77d;
        }
        
        .error {
            background: #f5efe6;
            color: #dc2626;
            border-left-color: #dc2626;
        }
        
        .message i {
            margin-right: 8px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        
        .form-group {
            margin-bottom: 8px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #5a4a3a;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        
        .form-group label i {
            color: #c4a77d;
            margin-right: 6px;
            width: 18px;
        }
        
        .required:after {
            content: " *";
            color: #c4a77d;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e8dcc8;
            background: #fdf8f0;
            font-size: 14px;
            transition: all 0.2s;
            font-family: 'Cormorant Garamond', serif;
            color: #2c2418;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #c4a77d;
            box-shadow: none;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        /* Image Upload - Book Style */
        .image-upload-area {
            border: 1px dashed #e8dcc8;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: #fdf8f0;
        }
        
        .image-upload-area:hover {
            border-color: #c4a77d;
            background: #f5efe6;
        }
        
        .image-upload-area i {
            font-size: 32px;
            color: #c4a77d;
            margin-bottom: 8px;
        }
        
        .image-upload-area p {
            color: #5a4a3a;
            font-size: 12px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .image-preview {
            margin-top: 12px;
            display: none;
            text-align: center;
        }
        
        .image-preview img {
            max-width: 100px;
            max-height: 100px;
            border: 1px solid #e8dcc8;
            padding: 4px;
            background: white;
        }
        
        .btn-upload {
            background: #2c2418;
            color: #fdf8f0;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .btn-upload:hover {
            background: #c4a77d;
            transform: translateY(-2px);
        }
        
        .btn-upload:active {
            transform: translateY(0);
        }
        
        hr {
            margin: 20px 0 16px;
            border: none;
            border-top: 1px solid #e8dcc8;
        }
        
        .info-text {
            text-align: center;
            font-size: 12px;
            color: #5a4a3a;
            margin-top: 16px;
            font-family: monospace;
        }
        
        .info-text i {
            margin-right: 4px;
            color: #c4a77d;
        }
        
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
            .container {
                padding: 20px;
            }
            .form-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            .full-width {
                grid-column: span 1;
            }
            .header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <br><br>
    <div class="container">
        <div class="header">
            <div class="chapter-marker">✦ ADD TO COLLECTION ✦</div>
            <h2><i class="fas fa-feather-alt"></i> Product Uploader</h2>
            <p>Add new garments to the PastTimes library</p>
        </div>
        
        <?php if(isset($success)): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="message error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" id="uploadForm">
            <div class="form-grid">
                <div class="form-group">
                    <label class="required"><i class="fas fa-tag"></i> Product Name</label>
                    <input type="text" name="product_name" required placeholder="e.g., Vintage Denim Jacket">
                </div>
                
                <div class="form-group">
                    <label class="required"><i class="fas fa-list"></i> Category</label>
                    <select name="category" required>
                        <option value="">Select</option>
                        <option value="T-Shirt">T-Shirt</option>
                        <option value="Shirt">Shirt</option>
                        <option value="Jeans">Jeans</option>
                        <option value="Pants">Pants</option>
                        <option value="Jacket">Jacket</option>
                        <option value="Dress">Dress</option>
                        <option value="Skirt">Skirt</option>
                        <option value="Shoes">Shoes</option>
                        <option value="Accessories">Accessories</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="required"><i class="fas fa-ruler"></i> Size</label>
                    <select name="size" required>
                        <option value="">Select</option>
                        <option value="XS">XS</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                        <option value="XXL">XXL</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="required"><i class="fas fa-venus-mars"></i> Gender</label>
                    <select name="gender" required>
                        <option value="">Select</option>
                        <option value="Men">Men</option>
                        <option value="Women">Women</option>
                        <option value="Unisex">Unisex</option>
                        <option value="Kids">Kids</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="required"><i class="fas fa-clipboard-list"></i> Condition</label>
                    <select name="condition_product" required>
                        <option value="">Select</option>
                        <option value="Like New">Like New</option>
                        <option value="Very Good">Very Good</option>
                        <option value="Good">Good</option>
                        <option value="Fair">Fair</option>
                        <option value="Poor">Poor</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-dollar-sign"></i> Original Price</label>
                    <input type="number" step="0.01" name="original_price" placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label class="required"><i class="fas fa-tag"></i> Selling Price</label>
                    <input type="number" step="0.01" name="selling_price" required placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label class="required"><i class="fas fa-boxes"></i> Quantity</label>
                    <input type="number" name="quantity" required min="0" value="1">
                </div>
            </div>
            
            <div class="form-group full-width">
                <label><i class="fas fa-image"></i> Product Image</label>
                <div class="image-upload-area" onclick="document.getElementById('product_image').click()">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Click to upload image (JPG, PNG, GIF)</p>
                </div>
                <input type="file" name="product_image" id="product_image" accept="image/*" style="display: none;" onchange="previewImage(this)">
                <div class="image-preview" id="imagePreview">
                    <img id="previewImg" src="">
                </div>
            </div>
            
            <div class="form-group full-width">
                <label><i class="fas fa-align-left"></i> Description</label>
                <textarea name="description" placeholder="Describe the garment - material, condition, features..."></textarea>
            </div>
            
            <input type="hidden" name="action" value="add">
            
            <button type="submit" class="btn-upload" id="submitBtn">
                <i class="fas fa-upload"></i>
                <span>Add to Library</span>
            </button>
            
            <div class="info-text">
                <i class="fas fa-info-circle"></i> All fields marked with * are required
            </div>
        </form>
    </div>
    

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
        
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Uploading...';
            submitBtn.disabled = true;
        });
        
        setTimeout(() => {
            const messages = document.querySelectorAll('.message');
            messages.forEach(message => {
                message.style.opacity = '0';
                message.style.transition = 'opacity 0.5s';
                setTimeout(() => {
                    message.style.display = 'none';
                }, 500);
            });
        }, 3000);
    </script>
</body>
</html>

<?php $conn->close(); ?>