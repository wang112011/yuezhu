<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// 获取 hotel_id
$hotelId = $_GET['hotel_id'] ?? null;
if (!$hotelId) {
    echo json_encode(['success' => false, 'message' => '未找到酒店信息']);
    exit;
}

try {
    // 查询订单
    $stmt = $conn->prepare("
        SELECT o.order_id, o.guest_name, r.name AS room_type, o.check_in_date, o.check_out_date, o.status
        FROM orders o
        JOIN rooms r ON o.room_id = r.room_id
        WHERE o.hotel_id = ?
    ");
    $stmt->bind_param('i', $hotelId);
    $stmt->execute();
    $result = $stmt->get_result();

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }

    echo json_encode(['success' => true, 'orders' => $orders]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '服务器错误: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>