<?php
session_start(); // 开启 session
require_once 'db.php'; // 确保 db.php 文件正确配置了数据库连接

header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 文件上传目录
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// 获取管理员 ID
$adminId = $_SESSION['admin_id'] ?? null;
if (!$adminId) {
    echo json_encode(["message" => "未登录或登录已过期"]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // 获取酒店信息
    $stmt = $conn->prepare("SELECT * FROM hotels WHERE admin_id = ?");
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $hotel = $result->fetch_assoc();

        // 获取酒店的多张图片
        $imageStmt = $conn->prepare("SELECT image_path FROM hotel_images WHERE hotel_id = ?");
        $imageStmt->bind_param("i", $hotel['hotel_id']);
        $imageStmt->execute();
        $imageResult = $imageStmt->get_result();

        $images = [];
        while ($row = $imageResult->fetch_assoc()) {
            $images[] = 'http://localhost:8080/yuezhu/uploads/' . basename($row['image_path']); // 拼接完整的 URL
        }

        $hotel['images'] = $images; // 将图片路径添加到酒店信息中
        $hotel['map_image'] = 'http://localhost:8080/yuezhu/uploads/' . basename($hotel['map_image']); // 拼接完整的 URL
        echo json_encode($hotel);
    } else {
        echo json_encode(["message" => "未找到酒店信息"]);
    }

    $stmt->close();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 提交酒店信息
    $name = $_POST['name'] ?? '';
    $address = $_POST['address'] ?? '';
    $year = $_POST['year'] ?? '';
    $description = $_POST['description'] ?? '';
    $starRating = $_POST['star_rating'] ?? '';

    // 检查是否已有酒店信息
    $checkStmt = $conn->prepare("SELECT hotel_id FROM hotels WHERE admin_id = ?");
    $checkStmt->bind_param("i", $adminId);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        // 更新酒店信息
        $checkStmt->bind_result($hotelId);
        $checkStmt->fetch();

        $stmt = $conn->prepare("UPDATE hotels SET name = ?, address = ?, year = ?, description = ?, star_rating = ? WHERE hotel_id = ?");
        $stmt->bind_param("sssisi", $name, $address, $year, $description, $starRating, $hotelId);
    } else {
        // 插入新酒店信息
        $stmt = $conn->prepare("INSERT INTO hotels (admin_id, name, address, year, description, star_rating) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssi", $adminId, $name, $address, $year, $description, $starRating);
    }

    if ($stmt->execute()) {
        $hotelId = $stmt->insert_id; // 获取插入的酒店 ID

        // 处理地图图片上传
        if (!empty($_FILES['map_image'])) {
            if ($_FILES['map_image']['error'] === UPLOAD_ERR_OK) {
                $mapImageName = basename($_FILES['map_image']['name']);
                $mapImagePath = $uploadDir . $mapImageName;

                // 确保文件名唯一
                $counter = 1;
                while (file_exists($mapImagePath)) {
                    $mapImageName = pathinfo($_FILES['map_image']['name'], PATHINFO_FILENAME) . "_$counter." . pathinfo($_FILES['map_image']['name'], PATHINFO_EXTENSION);
                    $mapImagePath = $uploadDir . $mapImageName;
                    $counter++;
                }

                // 移动文件到上传目录
                if (move_uploaded_file($_FILES['map_image']['tmp_name'], $mapImagePath)) {
                    // 更新酒店信息，存储地图图片路径
                    $updateStmt = $conn->prepare("UPDATE hotels SET map_image = ? WHERE hotel_id = ?");
                    $updateStmt->bind_param("si", $mapImagePath, $hotelId);
                    $updateStmt->execute();
                    $updateStmt->close();
                } else {
                    error_log("地图图片上传失败: " . $_FILES['map_image']['name']);
                }
            } else {
                error_log("地图图片上传错误: " . $_FILES['map_image']['error']);
            }
        }

        // 处理多张酒店图片上传
        if (!empty($_FILES['hotel_images'])) {
            foreach ($_FILES['hotel_images']['tmp_name'] as $index => $tmpName) {
                if ($_FILES['hotel_images']['error'][$index] === UPLOAD_ERR_OK) {
                    $imageName = basename($_FILES['hotel_images']['name'][$index]);
                    $imagePath = $uploadDir . $imageName;

                    // 确保文件名唯一
                    $counter = 1;
                    while (file_exists($imagePath)) {
                        $imageName = pathinfo($_FILES['hotel_images']['name'][$index], PATHINFO_FILENAME) . "_$counter." . pathinfo($_FILES['hotel_images']['name'][$index], PATHINFO_EXTENSION);
                        $imagePath = $uploadDir . $imageName;
                        $counter++;
                    }

                    // 移动文件到上传目录
                    if (move_uploaded_file($tmpName, $imagePath)) {
                        // 将图片路径插入到 hotel_images 表
                        $imageStmt = $conn->prepare("INSERT INTO hotel_images (hotel_id, image_path) VALUES (?, ?)");
                        $imageStmt->bind_param("is", $hotelId, $imagePath);
                        $imageStmt->execute();
                        $imageStmt->close();
                    } else {
                        error_log("文件上传失败: " . $_FILES['hotel_images']['name'][$index]);
                    }
                } else {
                    error_log("文件上传错误: " . $_FILES['hotel_images']['error'][$index]);
                }
            }
        }

        echo json_encode(["message" => "酒店信息提交成功"]);
    } else {
        echo json_encode(["message" => "提交失败"]);
    }

    $stmt->close();
    $checkStmt->close();
} else {
    echo json_encode(["message" => "请求方法错误"]);
}

$conn->close();
?>