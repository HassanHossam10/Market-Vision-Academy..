<?php
include_once 'db.php';
$data = json_decode(file_get_contents("php://input"));
$action = isset($data->action) ? $data->action : '';
if ($action === 'verify_admin') {
    echo json_encode(["success" => true]);
    exit();
}
if ($action === 'get_pending') {
    $query = "SELECT full_name, email, created_at FROM users WHERE is_active = 0 ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users);
    exit();
}
if ($action === 'get_all') {
    $query = "SELECT id, full_name, email, is_active, role, enrolled_courses FROM users ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users);
    exit();
}

if ($action === 'grant_course' && isset($data->email) && isset($data->course_id)) {
    // 1. Get current courses
    $query = "SELECT enrolled_courses FROM users WHERE email = :email";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $data->email);
    $stmt->execute();
    $current = $stmt->fetchColumn();

    $courses = $current ? explode(',', $current) : [];

    // 2. Add if not exists
    if (!in_array($data->course_id, $courses)) {
        $courses[] = $data->course_id;
        $new_courses = implode(',', $courses);

        $update = "UPDATE users SET enrolled_courses = :courses WHERE email = :email";
        $stmt = $conn->prepare($update);
        $stmt->bindParam(':courses', $new_courses);
        $stmt->bindParam(':email', $data->email);
        $stmt->execute();
    }

    echo json_encode(["success" => true]);
    exit();
}
if ($action === 'activate' && isset($data->email)) {
    $query = "UPDATE users SET is_active = 1 WHERE email = :email";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $data->email);
    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
    exit();
}
if ($action === 'delete' && isset($data->email)) {
    $query = "DELETE FROM users WHERE email = :email";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $data->email);
    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
    exit();
}
echo json_encode(["success" => false, "message" => "Invalid action"]);
?>