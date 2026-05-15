<?php
error_reporting(E_ALL); // 报告所有错误
ini_set('display_errors', 1); // 显示错误
header('Content-Type: application/json'); // 确保返回 JSON 格式

// 检查用户是否登录
session_start();
require_once 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit;
}

// 获取 POST 数据
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => '无效的请求数据']);
    exit;
}

// 检查必需字段是否存在
$requiredFields = ['roomId', 'hotelId', 'price', 'guestName', 'checkInDate', 'checkOutDate', 'guestCount', 'guestIdCard', 'guestPhone'];
foreach ($requiredFields as $field) {
    if (!isset($data[$field])) {
        echo json_encode(['success' => false, 'message' => "缺少字段: $field"]);
        exit;
    }
}

// 提取数据
$roomId = $data['roomId'];
$hotelId = $data['hotelId']; // 确保提取 hotelId
$price = $data['price'];
$guestName = $data['guestName'];
$checkInDate = $data['checkInDate'];
$checkOutDate = $data['checkOutDate'];
$guestCount = $data['guestCount'];
$guestIdCard = $data['guestIdCard'];
$guestPhone = $data['guestPhone'];

// 检查房间的入住人数是否合法
$sql = "SELECT capacity FROM rooms WHERE room_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $roomId);
$stmt->execute();
$result = $stmt->get_result();
$room = $result->fetch_assoc();

if (!$room) {
    echo json_encode(['success' => false, 'message' => '未找到房间信息']);
    exit;
}

if ($guestCount > $room['capacity']) {
    echo json_encode(['success' => false, 'message' => '入住人数超过房间最大容量']);
    exit;
}

// 创建订单
$sql = "INSERT INTO orders (user_id, hotel_id, room_id, check_in_date, check_out_date, total_price, guest_name, guest_count, guest_id_card, guest_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL 准备失败: ' . $conn->error]);
    exit;
}

// 绑定参数
$stmt->bind_param(
    'iiissdssss', // 修正类型定义字符串
    $_SESSION['user_id'], // 整数
    $hotelId, // 整数
    $roomId, // 整数
    $checkInDate, // 字符串
    $checkOutDate, // 字符串
    $price, // 浮点数
    $guestName, // 字符串
    $guestCount, // 整数
    $guestIdCard, // 字符串
    $guestPhone // 字符串
);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => '订单创建失败: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>