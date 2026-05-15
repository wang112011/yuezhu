<?php
session_start(); // 开启 session
require_once 'db.php'; // 引入数据库连接文件

header('Content-Type: application/json'); // 设置响应头为 JSON 格式

// 获取用户 ID
$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    echo json_encode(["success" => false, "message" => "未登录或登录已过期"]);
    exit();
}

// 根据 action 参数执行不同的操作
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'getUserInfo':
        // 获取用户信息
        $stmt = $conn->prepare("SELECT account, phone, display_name FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            echo json_encode([
                "success" => true,
                "data" => [
                    "display_name" => $user['display_name'] ?? $user['account'], // 优先使用display_name
                    "phone" => $user['phone'],
                    "account" => $user['account'] // 也返回account字段供参考
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "未找到用户信息"]);
        }
        $stmt->close();
        break;

    case 'updateUserInfo':
        // 更新用户信息
        $displayName = $_POST['display_name'] ?? '';
        $phone = $_POST['phone'] ?? '';

        // 验证数据
        if (empty($displayName)) {
            echo json_encode(["success" => false, "message" => "显示名称不能为空"]);
            exit();
        }

        if (empty($phone)) {
            echo json_encode(["success" => false, "message" => "手机号码不能为空"]);
            exit();
        }

        // 检查手机号格式
        if (!preg_match("/^1[3-9]\d{9}$/", $phone)) {
            echo json_encode(["success" => false, "message" => "手机号码格式不正确"]);
            exit();
        }

        // 检查用户是否已有记录
        $checkStmt = $conn->prepare("SELECT user_id FROM users WHERE user_id = ?");
        $checkStmt->bind_param("i", $userId);
        $checkStmt->execute();
        $checkStmt->store_result();
        $userExists = $checkStmt->num_rows > 0;
        $checkStmt->close();

        if ($userExists) {
            // 更新现有用户信息（只更新display_name和phone）
            $stmt = $conn->prepare("UPDATE users SET display_name = ?, phone = ? WHERE user_id = ?");
            $stmt->bind_param("ssi", $displayName, $phone, $userId);
            
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "用户信息更新成功"]);
            } else {
                echo json_encode(["success" => false, "message" => "用户信息更新失败"]);
            }
            $stmt->close();
        } else {
            echo json_encode(["success" => false, "message" => "用户记录不存在"]);
        }
        break;

    default:
        echo json_encode(["success" => false, "message" => "无效的操作"]);
        break;
}

$conn->close(); // 关闭数据库连接
?>