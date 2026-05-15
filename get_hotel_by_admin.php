<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// 获取 admin_id
$adminId = $_GET['admin_id'] ?? null;
if (!$adminId) {
    echo json_encode(['success' => false, 'message' => '未找到管理员信息']);
    exit;
}

try {
    // 查询 hotel_id
    $stmt = $conn->prepare("SELECT hotel_id FROM hotels WHERE admin_id = ?");
    $stmt->bind_param('i', $adminId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $hotel = $result->fetch_assoc();
        echo json_encode(['success' => true, 'hotel_id' => $hotel['hotel_id']]);
    } else {
        echo json_encode(['success' => false, 'message' => '未找到酒店信息']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '服务器错误: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>