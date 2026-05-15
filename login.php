<?php
require_once 'db.php';
session_start();

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(["message" => "用户名和密码不能为空"]);
        exit();
    }

    $checkUserStmt = $conn->prepare("SELECT user_id, password FROM users WHERE account = ?");
    $checkUserStmt->bind_param("s", $username);
    $checkUserStmt->execute();
    $checkUserStmt->store_result();

    if ($checkUserStmt->num_rows === 0) {
        echo json_encode(["message" => "用户名不存在"]);
        $checkUserStmt->close();
        exit();
    }

    $checkUserStmt->bind_result($user_id, $stored_password);
    $checkUserStmt->fetch();
    $checkUserStmt->close();

    if (!password_verify($password, $stored_password)) {
        echo json_encode(["message" => "密码错误"]);
        exit();
    }

    // 登录成功，保存 user_id 到会话中
    $_SESSION['user_id'] = $user_id;

    echo json_encode(["message" => "登录成功"]);
} else {
    echo json_encode(["message" => "请求方法错误"]);
}

$conn->close();
?>