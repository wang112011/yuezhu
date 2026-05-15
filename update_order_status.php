<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// 获取 POST 数据
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data || !isset($data['orderId']) || !isset($data['status'])) {
    echo json_encode(['success' => false, 'message' => '无效的请求数据']);
    exit;
}

$orderId = $data['orderId'];
$status = $data['status'];

try {
    // 更新订单状态
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param('si', $status, $orderId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => '订单状态更新失败']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '服务器错误: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>