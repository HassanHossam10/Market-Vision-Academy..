<?php
include_once 'db.php';
$data = json_decode(file_get_contents("php://input"));
$full_name = $data->full_name ?? '';
$email = $data->email ?? '';
$password = $data->password ?? '';

if ($full_name === '' || $email === '' || $password === '') {
    echo json_encode([
        "success" => false,
        "message" => "Incomplete data. Received: " . json_encode($data)
    ]);
    exit;
}

$checkQuery = "SELECT id FROM users WHERE email = :email";
$stmt = $conn->prepare($checkQuery);
$stmt->bindParam(':email', $email);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    echo json_encode(["success" => false, "message" => "Email already registered"]);
} else {
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $is_active = 0;
    $query = "INSERT INTO users (full_name, email, password_hash, is_active) VALUES (:name, :email, :pass, :active)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':name', $full_name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':pass', $password_hash);
    $stmt->bindParam(':active', $is_active);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Account created successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Registration failed"]);
    }
}
?>