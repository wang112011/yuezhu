<?php
session_start();
require_once 'db.php'; // 引入数据库连接文件

header('Content-Type: application/json'); // 设置响应头为 JSON 格式

// 启用错误显示
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 获取 hotel_id
$hotelId = $_GET['hotel_id'] ?? null;
if (!$hotelId) {
    echo json_encode(["message" => "未找到酒店信息"]);
    exit();
}

try {
    // 查询酒店详情
    $stmt = $conn->prepare("SELECT * FROM hotels WHERE hotel_id = ?");
    if (!$stmt) {
        throw new Exception("数据库查询准备失败: " . $conn->error);
    }
    $stmt->bind_param("i", $hotelId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $hotel = $result->fetch_assoc();

        // 查询酒店图片
        $imageStmt = $conn->prepare("SELECT image_path FROM hotel_images WHERE hotel_id = ?");
        if (!$imageStmt) {
            throw new Exception("图片查询准备失败: " . $conn->error);
        }
        $imageStmt->bind_param("i", $hotelId);
        $imageStmt->execute();
        $imageResult = $imageStmt->get_result();

        $images = [];
        while ($row = $imageResult->fetch_assoc()) {
            $images[] = 'http://localhost:8080/yuezhu/uploads/' . basename($row['image_path']);
        }

        // 查询酒店房间
        $roomStmt = $conn->prepare("SELECT * FROM rooms WHERE hotel_id = ?");
        if (!$roomStmt) {
            throw new Exception("房间查询准备失败: " . $conn->error);
        }
        $roomStmt->bind_param("i", $hotelId);
        $roomStmt->execute();
        $roomResult = $roomStmt->get_result();

        $rooms = [];
        while ($row = $roomResult->fetch_assoc()) {
            $rooms[] = [
                'room_id' => $row['room_id'], // 确保返回 room_id
                'type' => $row['name'],
                'price' => $row['price'],
                'features' => $row['description'],
                'image' => 'http://localhost:8080/yuezhu/uploads/' . basename($row['image_path'])
            ];
        }

        // 返回酒店详情
        echo json_encode([
            'hotel_id' => $hotel['hotel_id'], // 确保返回 hotel_id
            'name' => $hotel['name'],
            'address' => $hotel['address'],
            'description' => $hotel['description'],
            'rating' => $hotel['star_rating'],
            'map_image' => 'http://localhost:8080/yuezhu/uploads/' . basename($hotel['map_image']),
            'images' => $images,
            'rooms' => $rooms
        ]);
    } else {
        echo json_encode(["message" => "未找到酒店信息"]);
    }
} catch (Exception $e) {
    // 捕获异常并返回错误信息
    echo json_encode(["message" => "服务器错误: " . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>