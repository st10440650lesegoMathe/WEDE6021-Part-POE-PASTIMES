<?php

include("DBCOnn.php");

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_input = trim($_POST['login_input']);
    $password = $_POST['password'];
    $user_type = $_POST['user_type'] ?? 'buyer';
    
    if ($user_type == 'buyer') {
        // Login as buyer
        $stmt = $conn->prepare("SELECT * FROM tblUser WHERE (username = ? OR email = ?) AND status = 'active'");
        $stmt->bind_param("ss", $login_input, $login_input);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['user_type'] = 'buyer';
            header("Location: orders.php");
            exit;
        } else {
            $error = "Invalid username/email or password.";
        }
        $stmt->close();
    } else {
        // Login as seller/admin
        $stmt = $conn->prepare("SELECT * FROM tblAdmin WHERE (username = ? OR email = ?)");
        $stmt->bind_param("ss", $login_input, $login_input);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['full_name'] = $admin['full_name'];
            $_SESSION['user_type'] = 'admin';
            $_SESSION['role'] = $admin['role'];
            
            // Update last login
            $update = $conn->prepare("UPDATE tblAdmin SET last_login = NOW() WHERE admin_id = ?");
            $update->bind_param("i", $admin['admin_id']);
            $update->execute();
            
            header("Location: add_products.php");
            exit;
        } else {
            $error = "Invalid username/email or password.";
        }
        $stmt->close();
    }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PastTimes Clothing Library</title>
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
        
        h1, h2, h3, .login-header h1 {
            font-family: 'Playfair Display', serif;
        }
        
        .login-container {
            max-width: 450px;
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
        
        .login-header {
            background: #2c2418;
            color: #fdf8f0;
            padding: 35px 30px;
            text-align: center;
            border-bottom: 1px solid #e8dcc8;
        }
        
        .login-header h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }
        
        .login-header h1 i {
            color: #c4a77d;
            margin-right: 8px;
        }
        
        .login-header p {
            font-size: 15px;
            opacity: 0.85;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .login-body {
            padding: 30px;
            background: #fdf8f0;
        }
        
        .user-type-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            background: white;
            padding: 5px;
            border: 1px solid #e8dcc8;
        }
        
        .user-type-btn {
            flex: 1;
            padding: 12px;
            border: none;
            background: transparent;
            font-size: 15px;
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
        
        .user-type-btn:first-child.active {
            background: #2c2418;
        }
        
        .user-type-btn:last-child.active {
            background: #2c2418;
        }
        
        .user-type-btn:hover:not(.active) {
            background: #f5efe6;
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
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e8dcc8;
            border-radius: 0;
            font-family: 'Cormorant Garamond', serif;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #c4a77d;
            box-shadow: none;
        }
        
        .login-btn {
            width: 100%;
            padding: 14px;
            background: #2c2418;
            color: #fdf8f0;
            border: none;
            border-radius: 0;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            font-family: 'Cormorant Garamond', serif;
        }
        
        .login-btn:hover {
            background: #c4a77d;
            transform: translateY(-2px);
        }
        
        .register-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e8dcc8;
            font-size: 14px;
            color: #5a4a3a;
        }
        
        .register-link a {
            color: #c4a77d;
            text-decoration: none;
            font-weight: 600;
        }
        
        .register-link a:hover {
            text-decoration: underline;
            color: #2c2418;
        }
        
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            border-left: 3px solid;
        }
        
        .alert-error {
            background: #f5efe6;
            color: red;
            border-left-color: #c4a77d;
        }
        
        .forgot-password {
            text-align: right;
            margin-top: 5px;
        }
        
        .forgot-password a {
            font-size: 12px;
            color: #5a4a3a;
            text-decoration: none;
        }
        
        .forgot-password a:hover {
            color: #c4a77d;
        }
        
        .chapter-marker {
            font-family: monospace;
            font-size: 10px;
            letter-spacing: 2px;
            color: #c4a77d;
            margin-bottom: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="chapter-marker">✦ CHAPTER LOGIN ✦</div>
            <h1><i class="fas fa-tshirt"></i><br> Welcome Back</h1>
            <p>Sign in to your PastTimes account</p>
        </div>
        
        <div class="login-body">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <!-- User Type Selection -->
                <div class="user-type-tabs">
                    <button type="button" class="user-type-btn active" data-type="buyer">
                        <i class="fas fa-user"></i> User
                    </button>
                    <button type="button" class="user-type-btn" data-type="seller">
                        <i class="fas fa-store"></i> Seller
                    </button>
                </div>
                
                <input type="hidden" name="user_type" id="userType" value="buyer">
                
                <div class="form-group">
                    <label>Username or Email</label>
                    <input type="text" name="login_input" placeholder="Enter your username or email" required>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <div class="forgot-password">
                    <a href="forgot_password.php">Forgot password?</a>
                </div>
                
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
                
                <div class="register-link">
                    Don't have an account? <a href="register.php">Register Now</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // User type switching
        const buyerBtn = document.querySelector('.user-type-btn[data-type="buyer"]');
        const sellerBtn = document.querySelector('.user-type-btn[data-type="seller"]');
        const userTypeInput = document.getElementById('userType');
        
        function setUserType(type) {
            userTypeInput.value = type;
            
            document.querySelectorAll('.user-type-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            if (type === 'buyer') {
                buyerBtn.classList.add('active');
            } else {
                sellerBtn.classList.add('active');
            }
        }
        
        buyerBtn.addEventListener('click', () => setUserType('buyer'));
        sellerBtn.addEventListener('click', () => setUserType('seller'));
    </script>
</body>
</html>