<?php
session_start(); // 开启 session
require_once 'db.php'; // 引入数据库连接文件

header('Content-Type: application/json'); // 设置响应头为 JSON 格式

// 文件上传目录
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true); // 如果目录不存在，则创建
}

// 获取管理员 ID
$adminId = $_SESSION['admin_id'] ?? null;
if (!$adminId) {
    echo json_encode(["message" => "未登录或登录已过期"]);
    exit();
}

// 获取酒店 ID
$stmt = $conn->prepare("SELECT hotel_id FROM hotels WHERE admin_id = ?");
$stmt->bind_param("i", $adminId);
$stmt->execute();
$stmt->bind_result($hotelId);
$stmt->fetch();
$stmt->close();

if (!$hotelId) {
    echo json_encode(["message" => "未找到酒店信息"]);
    exit();
}

// 根据 action 参数执行不同的操作
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'getRooms':
        // 获取房间列表
        $stmt = $conn->prepare("SELECT * FROM rooms WHERE hotel_id = ?");
        $stmt->bind_param("i", $hotelId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rooms = [];

        while ($row = $result->fetch_assoc()) {
            $rooms[] = $row;
        }

        echo json_encode($rooms);
        break;

    case 'getRoomDetails':
        // 获取房间详情
        $roomId = $_GET['room_id'] ?? '';
        $stmt = $conn->prepare("SELECT * FROM rooms WHERE room_id = ?");
        $stmt->bind_param("i", $roomId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $room = $result->fetch_assoc();
            echo json_encode($room);
        } else {
            echo json_encode(["message" => "未找到房间信息"]);
        }
        break;

    case 'uploadRoom':
        // 上传房间信息
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? '';
        $description = $_POST['description'] ?? '';
        $capacity = $_POST['capacity'] ?? 2; // 默认房间人数为 2

        $imagePath = '';
        if (!empty($_FILES['image'])) {
            $imageName = basename($_FILES['image']['name']);
            $imagePath = $uploadDir . $imageName;

            // 确保文件名唯一
            $counter = 1;
            while (file_exists($imagePath)) {
                $imageName = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME) . "_$counter." . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imagePath = $uploadDir . $imageName;
                $counter++;
            }

            // 移动文件到上传目录
            if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                $imagePath = 'http://localhost:8080/yuezhu/uploads/' . $imageName; // 更新路径
            } else {
                $imagePath = '';
            }
        }

        // 插入新房间信息
        $stmt = $conn->prepare("INSERT INTO rooms (hotel_id, name, price, description, image_path, capacity) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssi", $hotelId, $name, $price, $description, $imagePath, $capacity);
        $stmt->execute();
        $stmt->close();

        echo json_encode(["message" => "房间信息上传成功"]);
        break;

    case 'updateRoom':
        // 更新房间信息
        $roomId = $_GET['room_id'] ?? '';
        if (empty($roomId)) {
            echo json_encode(["message" => "房间 ID 不能为空"]);
            exit();
        }

        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? '';
        $description = $_POST['description'] ?? '';
        $capacity = $_POST['capacity'] ?? 2; // 默认房间人数为 2

        $imagePath = '';
        if (!empty($_FILES['image'])) {
            $imageName = basename($_FILES['image']['name']);
            $imagePath = $uploadDir . $imageName;

            // 确保文件名唯一
            $counter = 1;
            while (file_exists($imagePath)) {
                $imageName = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME) . "_$counter." . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imagePath = $uploadDir . $imageName;
                $counter++;
            }

            // 移动文件到上传目录
            if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                $imagePath = 'http://localhost:8080/yuezhu/uploads/' . $imageName; // 更新路径
            } else {
                $imagePath = '';
            }
        }

        if ($imagePath) {
            // 如果有新图片，更新图片路径
            $stmt = $conn->prepare("UPDATE rooms SET name = ?, price = ?, description = ?, image_path = ?, capacity = ? WHERE room_id = ?");
            $stmt->bind_param("ssssii", $name, $price, $description, $imagePath, $capacity, $roomId);
        } else {
            // 如果没有新图片，只更新其他信息
            $stmt = $conn->prepare("UPDATE rooms SET name = ?, price = ?, description = ?, capacity = ? WHERE room_id = ?");
            $stmt->bind_param("sssii", $name, $price, $description, $capacity, $roomId);
        }

        if ($stmt->execute()) {
            echo json_encode(["message" => "房间信息修改成功"]);
        } else {
            echo json_encode(["message" => "房间信息修改失败"]);
        }
        $stmt->close();
        break;

    case 'deleteRoom':
        // 删除房间信息
        $roomId = $_GET['room_id'] ?? '';
        $stmt = $conn->prepare("DELETE FROM rooms WHERE room_id = ?");
        $stmt->bind_param("i", $roomId);
        $stmt->execute();
        $stmt->close();

        echo json_encode(["message" => "房间删除成功"]);
        break;

    default:
        echo json_encode(["message" => "无效的操作"]);
        break;
}

$conn->close(); // 关闭数据库连接
?>