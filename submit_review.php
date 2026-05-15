<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 获取用户ID和评价内容
$user_id = $_SESSION['user_id'] ?? null;
$data = json_decode(file_get_contents('php://input'), true);
$order_id = $data['order_id'] ?? null;
$review_text = $data['review_text'] ?? null;

if (!$user_id || !$order_id || !$review_text) {
    echo json_encode(['success' => false, 'message' => '缺少必要的参数']);
    exit;
}

try {
    // 获取用户的 display_name
    $sql = "SELECT display_name FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->bind_result($user_name);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '未找到用户信息']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // 检查是否已经存在对该订单的评价
    $sql = "SELECT review_id FROM reviews WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => '您已经对该订单进行过评价']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // 获取订单中的酒店ID
    $sql = "SELECT hotel_id FROM orders WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $stmt->bind_result($hotel_id);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => '未找到订单信息']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // 插入评价
    $sql = "INSERT INTO reviews (order_id, user_id, hotel_id, review_text, user_name) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iiiss', $order_id, $user_id, $hotel_id, $review_text, $user_name);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => '评价提交失败: ' . $stmt->error]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '服务器错误: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>