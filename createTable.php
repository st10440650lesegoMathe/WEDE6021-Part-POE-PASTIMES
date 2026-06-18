<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$port = 3306;

// Create connection without database
$conn = new mysqli($servername, $username, $password, "", $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS clothing_Stores";
if ($conn->query($sql) === TRUE) {
   // echo "Database 'clothingStore' created successfully or already exists<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db("clothing_Stores");

// Create tblUser table
$sql = "CREATE TABLE IF NOT EXISTS tblUser (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
)";

if ($conn->query($sql) === TRUE) {
   // echo "Table 'tblUser' created successfully<br>";
} else {
    echo "Error creating tblUser: " . $conn->error . "<br>";
}

// Create tblAdmin table
$sql = "CREATE TABLE IF NOT EXISTS tblAdmin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'manager', 'staff') DEFAULT 'staff',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
   // echo "Table 'tblAdmin' created successfully<br>";
} else {
    echo "Error creating tblAdmin: " . $conn->error . "<br>";
}

// Create tblClothes table
$sql = "CREATE TABLE IF NOT EXISTS tblClothes (
    clothes_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category ENUM('T-Shirt', 'Shirt', 'Jeans', 'Pants', 'Jacket', 'Dress', 'Skirt', 'Shoes', 'Accessories') NOT NULL,
    size ENUM('XS', 'S', 'M', 'L', 'XL', 'XXL') NOT NULL,
    gender ENUM('Men', 'Women', 'Unisex', 'Kids') NOT NULL,
    condition_product ENUM('Like New', 'Very Good', 'Good', 'Fair', 'Poor') NOT NULL,
    original_price DECIMAL(10, 2),
    selling_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    description TEXT,
    image_url VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES tblAdmin(admin_id) ON DELETE SET NULL
)";

if ($conn->query($sql) === TRUE) {
  //  echo "Table 'tblClothes' created successfully<br>";
} else {
    echo "Error creating tblClothes: " . $conn->error . "<br>";
}

// Create tblAorder table (Admin Orders)
$sql = "CREATE TABLE IF NOT EXISTS tblAorder (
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
)";




if ($conn->query($sql) === TRUE) {




  //  echo "Table 'tblAorder' created successfully<br>";
} else {
    echo "Error creating tblAorder: " . $conn->error . "<br>";
}

// Insert default admin user
$default_password = password_hash("admin123", PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO tblAdmin (username, email, password, full_name, role) VALUES 
        ('admin', 'admin@clothingshop.com', '$default_password', 'System Administrator', 'super_admin')";

if ($conn->query($sql) === TRUE) {
   // echo "Default admin user created (username: admin, password: admin123)<br>";
   /*$conn->query("INSERT IGNORE INTO `tblclothes` (`product_name`, `category`, `size`, `gender`, `condition_product`, `original_price`, `selling_price`, `quantity`, `description`, `image_url`, `is_available`, `added_by`, `created_at`, `updated_at`) VALUES
('male top', 'Jacket', 'M', 'Men', 'Like New', '200.00', '150.00', 90, 'best on the market', 'uploads/1777384602_69f0bc9ab61e2.webp', 1, 1, NOW(), NOW()),
('jersey', 'Jacket', 'XL', 'Unisex', 'Good', '4000.00', '350.00', 10, '', 'uploads/1777384856_69f0bd9806d5e.webp', 1, 1, NOW(), NOW()),
('Formal shoes', 'Shoes', 'M', 'Men', 'Like New', '800.00', '200.00', 14, '', 'uploads/1777384908_69f0bdcc82add.webp', 1, 1, NOW(), NOW()),
('Kid cap', 'Accessories', 'S', 'Kids', 'Very Good', '90.00', '20.00', 13, '', 'uploads/1777385007_69f0be2f307d6.webp', 1, 1, NOW(), NOW())");
*/

}



//echo "<br>Database setup completed successfully!";
$conn->close();
?>