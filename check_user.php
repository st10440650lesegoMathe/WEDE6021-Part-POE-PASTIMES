<?php

include("DBCOnn.php");

if(isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    $stmt = $conn->prepare("SELECT user_id, full_name, phone, address FROM tblUser WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($user = $result->fetch_assoc()) {
        echo json_encode([
            'exists' => true,
            'user_id' => $user['user_id'],
            'full_name' => $user['full_name'],
            'phone' => $user['phone'],
            'address' => $user['address']
        ]);
    } else {
        echo json_encode(['exists' => false]);
    }
} else {
    echo json_encode(['exists' => false, 'error' => 'No email provided']);
}

$conn->close();
?>