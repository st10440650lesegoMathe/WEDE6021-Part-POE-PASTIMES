<?php 
session_start();
include("DBConn.php");
// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle Add/Update/Delete for Users
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $response = ['success' => false, 'message' => ''];
    
    // Add User
    if ($_POST['action'] == 'add_user') {
        $username = $conn->real_escape_string($_POST['username']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $full_name = $conn->real_escape_string($_POST['full_name']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $address = $conn->real_escape_string($_POST['address']);
        $status = $_POST['status'];
        
        $sql = "INSERT INTO tblUser (username, email, password, full_name, phone, address, status) 
                VALUES ('$username', '$email', '$password', '$full_name', '$phone', '$address', '$status')";
        
        if ($conn->query($sql)) {
            $response['success'] = true;
            $response['message'] = "User added successfully!";
        } else {
            $response['message'] = "Error: " . $conn->error;
        }
    }
    
    // Update User
    elseif ($_POST['action'] == 'update_user') {
        $user_id = $_POST['user_id'];
        $username = $conn->real_escape_string($_POST['username']);
        $email = $conn->real_escape_string($_POST['email']);
        $full_name = $conn->real_escape_string($_POST['full_name']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $address = $conn->real_escape_string($_POST['address']);
        $status = $_POST['status'];
        
        $sql = "UPDATE tblUser SET 
                username='$username', email='$email', full_name='$full_name', 
                phone='$phone', address='$address', status='$status' 
                WHERE user_id='$user_id'";
        
        if ($conn->query($sql)) {
            $response['success'] = true;
            $response['message'] = "User updated successfully!";
        } else {
            $response['message'] = "Error: " . $conn->error;
        }
    }
    
    // Delete User
    elseif ($_POST['action'] == 'delete_user') {
        $user_id = $_POST['user_id'];
        $sql = "DELETE FROM tblUser WHERE user_id='$user_id'";
        
        if ($conn->query($sql)) {
            $response['success'] = true;
            $response['message'] = "User deleted successfully!";
        } else {
            $response['message'] = "Error: " . $conn->error;
        }
    }
    
    // Add Admin
    elseif ($_POST['action'] == 'add_admin') {
        $username = $conn->real_escape_string($_POST['username']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $full_name = $conn->real_escape_string($_POST['full_name']);
        $role = $_POST['role'];
        
        $sql = "INSERT INTO tblAdmin (username, email, password, full_name, role) 
                VALUES ('$username', '$email', '$password', '$full_name', '$role')";
        
        if ($conn->query($sql)) {
            $response['success'] = true;
            $response['message'] = "Admin added successfully!";
        } else {
            $response['message'] = "Error: " . $conn->error;
        }
    }
    
    // Update Admin
    elseif ($_POST['action'] == 'update_admin') {
        $admin_id = $_POST['admin_id'];
        $username = $conn->real_escape_string($_POST['username']);
        $email = $conn->real_escape_string($_POST['email']);
        $full_name = $conn->real_escape_string($_POST['full_name']);
        $role = $_POST['role'];
        
        $sql = "UPDATE tblAdmin SET 
                username='$username', email='$email', full_name='$full_name', role='$role' 
                WHERE admin_id='$admin_id'";
        
        if ($conn->query($sql)) {
            $response['success'] = true;
            $response['message'] = "Admin updated successfully!";
        } else {
            $response['message'] = "Error: " . $conn->error;
        }
    }
    
    // Delete Admin
    elseif ($_POST['action'] == 'delete_admin') {
        $admin_id = $_POST['admin_id'];
        $sql = "DELETE FROM tblAdmin WHERE admin_id='$admin_id'";
        
        if ($conn->query($sql)) {
            $response['success'] = true;
            $response['message'] = "Admin deleted successfully!";
        } else {
            $response['message'] = "Error: " . $conn->error;
        }
    }
    
    // Get User for Edit
    elseif ($_POST['action'] == 'get_user') {
        $user_id = $_POST['user_id'];
        $result = $conn->query("SELECT * FROM tblUser WHERE user_id='$user_id'");
        if ($user = $result->fetch_assoc()) {
            $response['success'] = true;
            $response['user'] = $user;
        } else {
            $response['message'] = "User not found";
        }
    }
    
    // Get Admin for Edit
    elseif ($_POST['action'] == 'get_admin') {
        $admin_id = $_POST['admin_id'];
        $result = $conn->query("SELECT * FROM tblAdmin WHERE admin_id='$admin_id'");
        if ($admin = $result->fetch_assoc()) {
            $response['success'] = true;
            $response['admin'] = $admin;
        } else {
            $response['message'] = "Admin not found";
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// Get all users
$users_result = $conn->query("SELECT * FROM tblUser ORDER BY user_id DESC");
$users_count = ($users_result) ? $users_result->num_rows : 0;

// Get all admins
$admins_result = $conn->query("SELECT * FROM tblAdmin ORDER BY admin_id DESC");
$admins_count = ($admins_result) ? $admins_result->num_rows : 0;

// Get current tab
$current_tab = isset($_GET['tab']) ? $_GET['tab'] : 'users';

include("menu.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User & Admin Management</title>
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
        
        /* Tabs */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .tab-btn {
            padding: 10px 25px;
            background: none;
            border: none;
            font-size: 14px;
            cursor: pointer;
            color: #666;
            transition: 0.3s;
            position: relative;
        }
        
        .tab-btn i {
            margin-right: 8px;
        }
        
        .tab-btn:hover {
            color: #667eea;
        }
        
        .tab-btn.active {
            color: #667eea;
            font-weight: 600;
        }
        
        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: #667eea;
        }
        
        /* Content Panels */
        .tab-panel {
            display: none;
        }
        
        .tab-panel.active {
            display: block;
        }
        
        /* Action Bar */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .add-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }
        
        .add-btn i {
            margin-right: 8px;
        }
        
        .add-btn:hover {
            background: #218838;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding: 7px 30px 7px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 12px;
            width: 220px;
        }
        
        .search-box i {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 12px;
        }
        
        .stats {
            font-size: 13px;
            color: #666;
            background: #f8f9fa;
            padding: 5px 12px;
            border-radius: 20px;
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
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .role-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .role-super_admin {
            background: #cce5ff;
            color: #004085;
        }
        
        .role-manager {
            background: #fff3cd;
            color: #856404;
        }
        
        .role-staff {
            background: #d4edda;
            color: #155724;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .edit-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 4px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
        }
        
        .edit-btn:hover {
            background: #5a67d8;
        }
        
        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 4px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        
        .modal-body {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
            font-size: 12px;
        }
        
        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 13px;
        }
        
        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .modal-footer {
            padding: 15px 20px;
            background: #f8f9fa;
            border-radius: 0 0 10px 10px;
            text-align: right;
        }
        
        .btn-submit {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            margin-right: 10px;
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
            .action-bar {
                flex-direction: column;
                align-items: flex-start;
            }
            .search-box input {
                width: 100%;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body><br>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-users-cog"></i> User & Admin Management</h1>
            <p>Manage customers and administrators</p>
        </div>
        
        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn <?php echo $current_tab == 'users' ? 'active' : ''; ?>" onclick="switchTab('users')">
                <i class="fas fa-users"></i> Customers (<?php echo $users_count; ?>)
            </button>
            <button class="tab-btn <?php echo $current_tab == 'admins' ? 'active' : ''; ?>" onclick="switchTab('admins')">
                <i class="fas fa-user-shield"></i> Administrators (<?php echo $admins_count; ?>)
            </button>
        </div>
        
        <!-- Users Panel -->
        <div id="users-panel" class="tab-panel <?php echo $current_tab == 'users' ? 'active' : ''; ?>">
            <div class="action-bar">
                <button class="add-btn" onclick="openAddUserModal()">
                    <i class="fas fa-plus"></i> Add New Customer
                </button>
                <div class="search-box">
                    <input type="text" id="searchUsers" placeholder="Search customers..." onkeyup="searchTable('usersTable', this.value)">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            
            <div class="table-container">
                <table id="usersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($users_result && $users_result->num_rows > 0): ?>
                            <?php while($user = $users_result->fetch_assoc()): ?>
                                <tr id="user-row-<?php echo $user['user_id']; ?>">
                                    <td><?php echo $user['user_id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $user['status']; ?>">
                                            <?php echo ucfirst($user['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($user['registration_date'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="edit-btn" onclick="editUser(<?php echo $user['user_id']; ?>)">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="delete-btn" onclick="deleteUser(<?php echo $user['user_id']; ?>)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fas fa-users"></i>
                                        <p>No customers found</p>
                                    </div>
                                 </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Admins Panel -->
        <div id="admins-panel" class="tab-panel <?php echo $current_tab == 'admins' ? 'active' : ''; ?>">
            <div class="action-bar">
                <button class="add-btn" onclick="openAddAdminModal()">
                    <i class="fas fa-plus"></i> Add New Admin
                </button>
                <div class="search-box">
                    <input type="text" id="searchAdmins" placeholder="Search admins..." onkeyup="searchTable('adminsTable', this.value)">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            
            <div class="table-container">
                <table id="adminsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Last Login</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($admins_result && $admins_result->num_rows > 0): ?>
                            <?php while($admin = $admins_result->fetch_assoc()): ?>
                                <tr id="admin-row-<?php echo $admin['admin_id']; ?>">
                                    <td><?php echo $admin['admin_id']; ?></td>
                                    <td><?php echo htmlspecialchars($admin['username']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['email']); ?></td>
                                    <td>
                                        <span class="role-badge role-<?php echo $admin['role']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $admin['role'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $admin['last_login'] ? date('M d, Y', strtotime($admin['last_login'])) : 'Never'; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($admin['created_at'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="edit-btn" onclick="editAdmin(<?php echo $admin['admin_id']; ?>)">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="delete-btn" onclick="deleteAdmin(<?php echo $admin['admin_id']; ?>)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-user-shield"></i>
                                        <p>No administrators found</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- User Modal -->
    <div id="userModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="userModalTitle"><i class="fas fa-user-plus"></i> Add Customer</h3>
                <span class="close-modal" onclick="closeModal('userModal')">&times;</span>
            </div>
            <form id="userForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="userAction" value="add_user">
                    <input type="hidden" name="user_id" id="userId">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Username *</label>
                            <input type="text" name="username" id="userUsername" required>
                        </div>
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" id="userFullName" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" id="userEmail" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" id="userPhone">
                        </div>
                    </div>
                    
                    <div class="form-group" id="passwordField">
                        <label>Password *</label>
                        <input type="password" name="password" id="userPassword">
                    </div>
                    
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" id="userAddress" rows="2"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="userStatus">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('userModal')">Cancel</button>
                    <button type="submit" class="btn-submit">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Admin Modal -->
    <div id="adminModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="adminModalTitle"><i class="fas fa-user-shield"></i> Add Admin</h3>
                <span class="close-modal" onclick="closeModal('adminModal')">&times;</span>
            </div>
            <form id="adminForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="adminAction" value="add_admin">
                    <input type="hidden" name="admin_id" id="adminId">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Username *</label>
                            <input type="text" name="username" id="adminUsername" required>
                        </div>
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" id="adminFullName" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" id="adminEmail" required>
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" id="adminRole">
                                <option value="staff">Staff</option>
                                <option value="manager">Manager</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group" id="adminPasswordField">
                        <label>Password *</label>
                        <input type="password" name="password" id="adminPassword">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('adminModal')">Cancel</button>
                    <button type="submit" class="btn-submit">Save Admin</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Switch tabs
        function switchTab(tab) {
            // Update URL
            window.history.pushState({}, '', '?tab=' + tab);
            
            // Update panels
            document.getElementById('users-panel').classList.remove('active');
            document.getElementById('admins-panel').classList.remove('active');
            document.getElementById(tab + '-panel').classList.add('active');
            
            // Update buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Search table
        function searchTable(tableId, searchTerm) {
            const table = document.getElementById(tableId);
            const rows = table.getElementsByTagName('tr');
            const term = searchTerm.toLowerCase();
            
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                let text = '';
                for (let j = 0; j < row.cells.length - 1; j++) {
                    text += row.cells[j].innerText.toLowerCase() + ' ';
                }
                row.style.display = text.indexOf(term) > -1 ? '' : 'none';
            }
        }
        
        // Open Add User Modal
        function openAddUserModal() {
            document.getElementById('userModalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Add Customer';
            document.getElementById('userAction').value = 'add_user';
            document.getElementById('userForm').reset();
            document.getElementById('userId').value = '';
            document.getElementById('passwordField').style.display = 'block';
            document.getElementById('userModal').style.display = 'block';
        }
        
        // Edit User
        function editUser(userId) {
            fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=get_user&user_id=' + userId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const user = data.user;
                    document.getElementById('userModalTitle').innerHTML = '<i class="fas fa-user-edit"></i> Edit Customer';
                    document.getElementById('userAction').value = 'update_user';
                    document.getElementById('userId').value = user.user_id;
                    document.getElementById('userUsername').value = user.username;
                    document.getElementById('userFullName').value = user.full_name;
                    document.getElementById('userEmail').value = user.email;
                    document.getElementById('userPhone').value = user.phone;
                    document.getElementById('userAddress').value = user.address;
                    document.getElementById('userStatus').value = user.status;
                    document.getElementById('passwordField').style.display = 'none';
                    document.getElementById('userModal').style.display = 'block';
                }
            });
        }
        
        // Delete User
        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                fetch('', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=delete_user&user_id=' + userId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        document.getElementById('user-row-' + userId).remove();
                    } else {
                        showToast(data.message, 'error');
                    }
                });
            }
        }
        
        // Open Add Admin Modal
        function openAddAdminModal() {
            document.getElementById('adminModalTitle').innerHTML = '<i class="fas fa-user-shield"></i> Add Admin';
            document.getElementById('adminAction').value = 'add_admin';
            document.getElementById('adminForm').reset();
            document.getElementById('adminId').value = '';
            document.getElementById('adminPasswordField').style.display = 'block';
            document.getElementById('adminModal').style.display = 'block';
        }
        
        // Edit Admin
        function editAdmin(adminId) {
            fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=get_admin&admin_id=' + adminId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const admin = data.admin;
                    document.getElementById('adminModalTitle').innerHTML = '<i class="fas fa-user-edit"></i> Edit Admin';
                    document.getElementById('adminAction').value = 'update_admin';
                    document.getElementById('adminId').value = admin.admin_id;
                    document.getElementById('adminUsername').value = admin.username;
                    document.getElementById('adminFullName').value = admin.full_name;
                    document.getElementById('adminEmail').value = admin.email;
                    document.getElementById('adminRole').value = admin.role;
                    document.getElementById('adminPasswordField').style.display = 'none';
                    document.getElementById('adminModal').style.display = 'block';
                }
            });
        }
        
        // Delete Admin
        function deleteAdmin(adminId) {
            if (confirm('Are you sure you want to delete this admin?')) {
                fetch('', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=delete_admin&admin_id=' + adminId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        document.getElementById('admin-row-' + adminId).remove();
                    } else {
                        showToast(data.message, 'error');
                    }
                });
            }
        }
        
        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Show toast
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
        
        // Form submissions
        document.getElementById('userForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        closeModal('userModal');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(data.message, 'error');
                    }
                });
        });
        
        document.getElementById('adminForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        closeModal('adminModal');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(data.message, 'error');
                    }
                });
        });
        
        // Close modals on outside click
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>