<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('未登录或登录信息已过期，请重新登录！'); window.location.href = 'login.html';</script>";
    exit();
}
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>悦住 - 用户中心</title>
    <style>
        /* 全局样式 */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f0e3; /* 米色背景 */
            color: #5d4037; /* 棕色文字 */
            display: flex;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* 主容器样式 */
        .container {
            width: 100%;
            max-width: 1200px;
            display: flex;
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            height: 80vh;
        }

        /* 左侧导航栏样式 */
        .sidebar {
            width: 300px;
            background-color: #f5e6c9; /* 浅米色背景 */
            padding: 40px 20px;
            border-right: 1px solid #e0e0e0;
        }

        .sidebar .user-center-btn {
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: #5d4037; /* 棕色标题 */
            text-align: center;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.3s;
            width: 100%;
            padding: 10px 20px;
        }

        .sidebar .user-center-btn:hover {
            color: #d35400; /* 深橙色文字 */
        }

        .sidebar .nav-btn {
            display: block;
            width: 100%;
            padding: 15px 20px;
            background-color: transparent;
            border: none;
            color: #5d4037; /* 棕色文字 */
            text-align: left;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            font-size: 1rem; /* 统一字体大小 */
        }

        .sidebar .nav-btn:hover {
            background-color: rgba(230, 126, 34, 0.1);
            color: #d35400; /* 深橙色文字 */
        }

        /* 右侧内容区样式 */
        .content {
            flex: 1;
            padding: 50px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .content h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #5d4037; /* 棕色标题 */
        }

        .content p {
            font-size: 1.2rem;
            color: #776151;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        /* 返回首页按钮样式 */
        .sidebar .back-to-home-btn {
            display: block;
            width: 100%;
            padding: 15px 20px;
            background-color: transparent;
            border: none;
            color: #5d4037; /* 棕色文字 */
            text-align: left;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            font-size: 1rem;
            margin-top: 10px;
        }

        .sidebar .back-to-home-btn:hover {
            background-color: rgba(230, 126, 34, 0.1);
            color: #d35400; /* 深橙色文字 */
        }
    </style>
</head>
<body>
    <!-- 主容器 -->
    <div class="container">
        <!-- 左侧导航栏 -->
        <div class="sidebar">
            <button class="user-center-btn" onclick="location.href='user.php'">用户中心</button>
            <button class="nav-btn" onclick="location.href='user_1.php'">查看和管理订单</button>
            <button class="nav-btn" onclick="location.href='user_2.php'">历史订单</button>
            <button class="nav-btn" onclick="location.href='user_3.php'">个人信息</button>
            <!-- 返回首页按钮 -->
            <button class="back-to-home-btn" onclick="location.href='index.php'">返回首页</button>
        </div>

        <!-- 右侧内容区 -->
        <div class="content">
            <h1>悦住</h1>
            <p style="color: #3d2a20;">欢迎来到悦住用户中心</p> <!-- 字体颜色加深 -->
            <p style="color: #3d2a20;">在这里，您可以管理您的订单、查看历史订单以及更新个人信息</p> <!-- 字体颜色加深 -->
            <p style="color: #3d2a20;">祝您使用愉快！</p> <!-- 字体颜色加深 -->
        </div>
    </div>

    <!-- 引入Bootstrap JS -->
    <script src="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>


</body>
</html>