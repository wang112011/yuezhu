<?php
session_start();
require_once 'db.php'; 
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 获取所有酒店信息
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // 查询所有酒店信息
        $stmt = $conn->prepare("
            SELECT h.hotel_id, h.name, h.address, h.star_rating, hi.image_path 
            FROM hotels h
            LEFT JOIN hotel_images hi ON h.hotel_id = hi.hotel_id
            WHERE hi.image_path IS NOT NULL
        ");
        $stmt->execute();
        $result = $stmt->get_result();

        $hotels = [];
        while ($row = $result->fetch_assoc()) {
            $hotelId = $row['hotel_id'];
            if (!isset($hotels[$hotelId])) {
                $hotels[$hotelId] = [
                    'hotel_id' => $hotelId, 
                    'name' => $row['name'],
                    'address' => $row['address'],
                    'star_rating' => $row['star_rating'],
                    'images' => []
                ];
            }
            if ($row['image_path']) {
                $hotels[$hotelId]['images'][] = 'http://localhost:8080/yuezhu/uploads/' . basename($row['image_path']);
            }
        }

        // 将关联数组转换为索引数组
        $hotels = array_values($hotels);

        echo json_encode($hotels);
    } catch (Exception $e) {
        echo json_encode(["message" => "获取酒店信息失败: " . $e->getMessage()]);
    }
}
?>