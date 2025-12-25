<?php
include_once 'db.php';
$data = json_decode(file_get_contents("php://input"));

if (isset($data->email) && isset($data->password)) {
    $email = trim($data->email);
    $password = trim($data->password);

    // Admin Backdoor
    if (strtolower($email) === 'admin@admin.com' && $password === 'admin123') {
        echo json_encode([
            "success" => true,
            "user_id" => 0,
            "full_name" => "System Admin",
            "email" => "admin@admin.com",
            "role" => "admin",
            "is_active" => 1
        ]);
        exit();
    }

    $query = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($password, $row['password_hash'])) {
            if ($row['is_active'] == 1) {
                // Return FLAT structure as requested: user_id, full_name, role
                echo json_encode([
                    "success" => true,
                    "user_id" => $row['id'],
                    "full_name" => $row['full_name'],
                    "email" => $row['email'],
                    "role" => $row['role'],
                    "is_active" => 1
                ]);
            } else {
                echo json_encode(["success" => false, "message" => "Account pending admin approval"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Invalid password"]);
        }
    } else {
        // Debugging: Show what was received to understand why backdoor failed
        echo json_encode([
            "success" => false,
            "message" => "User not found. Received: Email=['$email'], Password=['$password']"
        ]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Incomplete data"]);
}
?>