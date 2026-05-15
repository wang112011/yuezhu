<?php
// 引入数据库连接文件
require_once 'db.php';

// 设置返回内容为 JSON 格式
header('Content-Type: application/json');


error_reporting(E_ALL);
ini_set('display_errors', 1);

// 确保请求是 POST 请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 获取表单数据
    $account = $_POST['account'] ?? '';  // 获取账号
    $password = $_POST['password'] ?? '';  // 获取密码
    $confirm_password = $_POST['confirm_password'] ?? '';  // 获取确认密码

    // 1. 检查字段是否为空
    if (empty($account) || empty($password) || empty($confirm_password)) {
        echo json_encode(["message" => "请完整填写表单"]);
        exit();
    }

    // 2. 检查密码和确认密码是否一致
    if ($password !== $confirm_password) {
        echo json_encode(["message" => "密码和确认密码不一致"]);
        exit();
    }

    // 3. 密码验证：至少8位，包含字母和数字
    $passwordRegex = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/";
    if (!preg_match($passwordRegex, $password)) {
        echo json_encode(["message" => "密码必须至少8位,且包含字母和数字"]);
        exit();
    }

    // 4. 检查账号是否已存在
    $checkAccountStmt = $conn->prepare("SELECT admin_id FROM admin WHERE account = ?");
    $checkAccountStmt->bind_param("s", $account);
    $checkAccountStmt->execute();
    $checkAccountStmt->store_result();

    if ($checkAccountStmt->num_rows > 0) {
        echo json_encode(["message" => "账号已存在"]);
        $checkAccountStmt->close();
        exit();
    }
    $checkAccountStmt->close();

    // 5. 插入数据到数据库
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT); // 对密码进行哈希处理

    $insertStmt = $conn->prepare("INSERT INTO admin (account, password) VALUES (?, ?)");
    $insertStmt->bind_param("ss", $account, $hashedPassword);

    if ($insertStmt->execute()) {
        echo json_encode(["message" => "管理员注册成功"]);
    } else {
        echo json_encode(["message" => "注册失败，请重试"]);
        error_log("数据库插入错误: " . $conn->error);
    }

    $insertStmt->close();
} else {
    // 如果请求不是 POST，返回错误消息
    echo json_encode(["message" => "请求方法错误"]);
}

$conn->close();
?>
