<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// 获取 user_id 和订单状态
$userId = $_GET['user_id'] ?? null;
$status = $_GET['status'] ?? null;

if (!$userId) {
    echo json_encode(['success' => false, 'message' => '未找到用户信息']);
    exit;
}

try {
    // 根据状态过滤订单
    $statusFilter = '';
    if ($status === 'pending') {
        $statusFilter = "AND o.status = 'pending'";
    } elseif ($status === 'confirmed,cancelled') {
        $statusFilter = "AND (o.status = 'confirmed' OR o.status = 'cancelled')";
    }

    // 查询订单
    $sql = "
        SELECT o.order_id, o.check_in_date, o.check_out_date, o.total_price, o.status, h.name AS hotel_name,
               IFNULL(r.review_id, NULL) AS review_id
        FROM orders o
        LEFT JOIN reviews r ON o.order_id = r.order_id
        JOIN hotels h ON o.hotel_id = h.hotel_id
        WHERE o.user_id = ? $statusFilter
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $userId);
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