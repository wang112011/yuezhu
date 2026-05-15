<?php
require_once 'db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $account = $_POST['account'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($account) || empty($password)) {
        echo json_encode(["message" => "账号和密码不能为空"]);
        exit();
    }

    $stmt = $conn->prepare("SELECT admin_id, password FROM admin WHERE account = ?");
    $stmt->bind_param("s", $account);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo json_encode(["message" => "账号不存在"]);
        exit();
    }

    $stmt->bind_result($admin_id, $hashedPassword);
    $stmt->fetch();

    if (!password_verify($password, $hashedPassword)) {
        echo json_encode(["message" => "密码错误"]);
        exit();
    }

    // 登录成功，存储 admin_id 到 session
    session_start();
    $_SESSION['admin_id'] = $admin_id;

    // 返回登录成功信息和 admin_id
    echo json_encode([
        "message" => "登录成功",
        "adminId" => $admin_id
    ]);
} else {
    echo json_encode(["message" => "请求方法错误"]);
}
$conn->close();
?>