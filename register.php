<?php

include("DBCOnn.php");

$error = '';
$success = '';

// Handle registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_type = $_POST['user_type'] ?? 'buyer';
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Check if username or email already exists in either table
        $check_sql = "SELECT 'user' as type FROM tblUser WHERE username = ? OR email = ? 
                      UNION 
                      SELECT 'admin' as type FROM tblAdmin WHERE username = ? OR email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ssss", $username, $email, $username, $email);
        $check_stmt->execute();
        $existing = $check_stmt->get_result()->fetch_assoc();
        
        if ($existing) {
            $error = "Username or email already exists. Please use different credentials.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($user_type == 'buyer') {
                // Register as buyer
                $stmt = $conn->prepare("INSERT INTO tblUser (username, email, password, full_name, phone, address, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
                $stmt->bind_param("ssssss", $username, $email, $hashed_password, $full_name, $phone, $address);
                
                if ($stmt->execute()) {
                    $user_id = $conn->insert_id;
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['full_name'] = $full_name;
                    $_SESSION['user_type'] = 'buyer';
                    $success = "Registration successful! Redirecting...";
                    echo '<meta http-equiv="refresh" content="2;url=index.php">';
                } else {
                    $error = "Registration failed. Please try again.";
                }
                $stmt->close();
            } else {
                // Register as seller/admin
                $role = $_POST['role'] ?? 'staff';
                $stmt = $conn->prepare("INSERT INTO tblAdmin (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $username, $email, $hashed_password, $full_name, $role);
                
                if ($stmt->execute()) {
                    $admin_id = $conn->insert_id;
                    $_SESSION['admin_id'] = $admin_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['full_name'] = $full_name;
                    $_SESSION['user_type'] = 'admin';
                    $_SESSION['role'] = $role;
                    $success = "Seller registration successful! Redirecting...";
                    echo '<meta http-equiv="refresh" content="2;url=view_products.php">';
                } else {
                    $error = "Registration failed. Please try again.";
                }
                $stmt->close();
            }
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PastTimes Clothing Library</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        
        h1, h2, h3, .register-header h1 {
            font-family: 'Playfair Display', serif;
        }
        
        .register-container {
            max-width: 550px;
            width: 100%;
            background: white;
            border-radius: 0;
            border: 1px solid #e8dcc8;
            overflow: hidden;
            animation: fadeInUp 0.6s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .register-header {
            background: #2c2418;
            color: #fdf8f0;
            padding: 35px 30px;
            text-align: center;
            border-bottom: 1px solid #e8dcc8;
        }
        
        .register-header h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }
        
        .register-header h1 i {
            color: #c4a77d;
            margin-right: 8px;
        }
        
        .register-header p {
            font-size: 16px;
            opacity: 0.85;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .chapter-marker {
            font-family: monospace;
            font-size: 12px;
            letter-spacing: 2px;
            color: #c4a77d;
            margin-bottom: 8px;
            text-align: center;
        }
        
        .register-body {
            padding: 35px;
            background: #fdf8f0;
        }
        
        .user-type-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: white;
            padding: 5px;
            border: 1px solid #e8dcc8;
        }
        
        .user-type-btn {
            flex: 1;
            padding: 14px;
            border: none;
            background: transparent;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #5a4a3a;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .user-type-btn.active {
            background: #2c2418;
            color: #fdf8f0;
        }
        
        .user-type-btn:hover:not(.active) {
            background: #f5efe6;
        }
        
        .form-group {
            margin-bottom: 22px;
        }
        
        .form-group label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #5a4a3a;
            letter-spacing: 0.5px;
        }
        
        .form-group label .required {
            color: #dc3545;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e8dcc8;
            border-radius: 0;
            font-family: 'Cormorant Garamond', serif;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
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
        
        .register-btn {
            width: 100%;
            padding: 16px;
            background: #2c2418;
            color: #fdf8f0;
            border: none;
            border-radius: 0;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .register-btn:hover {
            background: #c4a77d;
            transform: translateY(-2px);
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e8dcc8;
            font-size: 15px;
            color: #5a4a3a;
        }
        
        .login-link a {
            color: #c4a77d;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
        }
        
        .login-link a:hover {
            text-decoration: underline;
            color: #2c2418;
        }
        
        .alert {
            padding: 14px 18px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            border-left: 4px solid;
        }
        
        .alert-error {
            background: #ffebee;
            color: #c62828;
            border-left-color: #c62828;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left-color: #2e7d32;
        }
        
        .alert-error i,
        .alert-success i {
            font-size: 18px;
        }
        
        .role-field {
            display: none;
        }
        
        .role-field.show {
            display: block;
        }
        
        .info-text {
            font-size: 12px;
            color: #5a4a3a;
            margin-top: 6px;
        }
        
        .info-text i {
            color: #c4a77d;
        }
        
        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: #e8dcc8;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
        }
        
        .password-strength-bar.weak { background: #dc3545; width: 33%; }
        .password-strength-bar.medium { background: #ffc107; width: 66%; }
        .password-strength-bar.strong { background: #28a745; width: 100%; }
        
        @media (max-width: 500px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .register-body {
                padding: 20px;
            }
            .register-container {
                max-width: 95%;
            }
            .user-type-btn {
                font-size: 15px;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <div class="chapter-marker">✦ JOIN THE LIBRARY ✦</div>
            <h1><i class="fas fa-user-plus"></i> Create Account</h1>
            <p>Join the PastTimes community today</p>
        </div>
        
        <div class="register-body">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="registerForm">
                <!-- User Type Selection -->
                <div class="user-type-tabs">
                    <button type="button" class="user-type-btn active" data-type="buyer">
                        <i class="fas fa-user"></i> Buyer
                    </button>
                    <button type="button" class="user-type-btn" data-type="seller">
                        <i class="fas fa-store"></i> Seller
                    </button>
                </div>
                
                <input type="hidden" name="user_type" id="userType" value="buyer">
                
                <!-- Common Fields -->
                <div class="form-group">
                    <label>Username <span class="required">*</span></label>
                    <input type="text" name="username" placeholder="Choose a username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email" placeholder="your@email.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <input type="password" name="password" id="password" placeholder="Minimum 6 characters" required>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrength"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password <span class="required">*</span></label>
                        <input type="password" name="confirm_password" placeholder="Re-enter password" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="full_name" placeholder="Your full name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" placeholder="+27 XX XXX XXXX" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" placeholder="Your address" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                    </div>
                </div>
                
                <!-- Admin Role Field (Only for sellers) -->
                <div class="form-group role-field" id="roleField">
                    <label>Seller Role</label>
                    <select name="role">
                        <option value="staff">Staff Member</option>
                        <option value="manager">Manager</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                    <div class="info-text">
                        <i class="fas fa-info-circle"></i> Staff: Can manage products, Manager: Can manage staff and products, Super Admin: Full access
                    </div>
                </div>
                
                <button type="submit" class="register-btn">
                    <i class="fas fa-user-plus"></i> Register
                </button>
                
                <div class="login-link">
                    Already have an account? <a href="login.php">Sign In</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // User type switching
        const buyerBtn = document.querySelector('.user-type-btn[data-type="buyer"]');
        const sellerBtn = document.querySelector('.user-type-btn[data-type="seller"]');
        const userTypeInput = document.getElementById('userType');
        const roleField = document.getElementById('roleField');
        
        function setUserType(type) {
            userTypeInput.value = type;
            
            // Update active button styling
            document.querySelectorAll('.user-type-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            if (type === 'buyer') {
                buyerBtn.classList.add('active');
                roleField.classList.remove('show');
            } else {
                sellerBtn.classList.add('active');
                roleField.classList.add('show');
            }
        }
        
        buyerBtn.addEventListener('click', () => setUserType('buyer'));
        sellerBtn.addEventListener('click', () => setUserType('seller'));
        
        // Password strength checker
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('passwordStrength');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            strengthBar.className = 'password-strength-bar';
            
            if (password.length === 0) {
                strengthBar.style.width = '0%';
            } else if (strength <= 2) {
                strengthBar.classList.add('weak');
            } else if (strength <= 4) {
                strengthBar.classList.add('medium');
            } else {
                strengthBar.classList.add('strong');
            }
        });
        
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirm = document.querySelector('input[name="confirm_password"]').value;
            
            if (password !== confirm) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
        });
    </script>
</body>
</html>