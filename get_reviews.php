<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once 'db.php';

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => '数据库连接失败: ' . $conn->connect_error]);
    exit;
}

header('Content-Type: application/json');

$hotel_id = $_GET['hotel_id'] ?? null;

if (!$hotel_id) {
    http_response_code(400);
    echo json_encode(['error' => '酒店ID不能为空']);
    exit;
}

if (!is_numeric($hotel_id)) {
    http_response_code(400);
    echo json_encode(['error' => '酒店ID必须为整数']);
    exit;
}

$sort = isset($_GET['sort']) && $_GET['sort'] === 'asc' ? 'ASC' : 'DESC';//按时间排序


$sql = "SELECT * FROM reviews WHERE hotel_id = ? ORDER BY created_at $sort";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['error' => 'SQL 语句准备失败: ' . $conn->error]);
    exit;
}

$stmt->bind_param('i', $hotel_id);
$stmt->execute();
$result = $stmt->get_result();
$reviews = $result->fetch_all(MYSQLI_ASSOC);

foreach ($reviews as &$review) {
    $review['created_at'] = date('Y-m-d H:i:s', strtotime($review['created_at']));
}

echo json_encode($reviews);

$stmt->close();
$conn->close();
?>