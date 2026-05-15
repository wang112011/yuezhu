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

        /* 当前页面导航按钮样式 */
        .sidebar .nav-btn.active {
            background-color: #e0d4b8; /* 底色变深 */
            color: #d35400; /* 深橙色文字 */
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
            font-size: 1rem; /* 统一字体大小 */
            margin-top: 10px;
        }

        .sidebar .back-to-home-btn:hover {
            background-color: rgba(230, 126, 34, 0.1);
            color: #d35400; /* 深橙色文字 */
        }

        /* 右侧内容区样式 */
        .content {
            flex: 1;
            padding: 50px;
        }

        .content h1 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            color: #5d4037; /* 棕色标题 */
            text-align: center;
        }

        /* 订单列表样式 */
        .orders-container {
            width: 100%;
        }

        .order-item {
            background-color: #f9f0e3;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-info {
            flex: 1;
        }

        .order-id {
            font-size: 0.9rem;
            color: #776151;
            margin-bottom: 5px;
        }

        .hotel-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .order-dates {
            font-size: 0.9rem;
            color: #776151;
        }

        .order-status {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9rem;
            margin-left: 10px;
        }

        .status-paid {
            background-color: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .order-total {
            font-weight: bold;
            margin-left: 10px;
        }

        .review-btn {
            background-color: #d35400;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }

        .review-btn:hover {
            background-color: #b04a00;
        }

        .reviewed {
            font-size: 0.9rem;
            color: #776151;
            margin-left: 10px;
        }

        /* 弹窗样式 */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            width: 80%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            color: #776151;
            cursor: pointer;
        }

        .modal h2 {
            margin-bottom: 20px;
            color: #5d4037;
        }

        .review-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .submit-btn {
            background-color: #d35400;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #b04a00;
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
            <button class="nav-btn active" onclick="location.href='user_2.php'">历史订单</button>
            <button class="nav-btn" onclick="location.href='user_3.php'">个人信息</button>
            <!-- 返回首页按钮 -->
            <button class="back-to-home-btn" onclick="location.href='index.php'">返回首页</button>
        </div>

        <!-- 右侧内容区 -->
        <div class="content">
            <h1>历史订单</h1>
            <div class="orders-container" id="ordersContainer">
                <!-- 订单将动态加载 -->
            </div>
        </div>
    </div>

    <!-- 弹窗 -->
    <div class="modal" id="reviewModal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeReviewModal()">×</span>
            <h2>评价订单</h2>
            <textarea class="review-input" placeholder="请输入您的评价" id="reviewText"></textarea>
            <button class="submit-btn" onclick="submitReview()">提交评价</button>
        </div>
    </div>

    <!-- 引入Bootstrap JS -->
    <script src="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // 从 PHP 中获取 user_id
        const user_id = <?php echo json_encode($user_id); ?>;

        // 加载历史订单
        async function loadOrders() {
            try {
                const response = await fetch(`get_orders_by_user.php?user_id=${user_id}&status=confirmed,cancelled`);
                if (!response.ok) throw new Error('获取订单信息失败');
                const result = await response.json();

                // 渲染订单列表
                const ordersContainer = document.getElementById('ordersContainer');
                if (result.orders.length === 0) {
                    ordersContainer.innerHTML = '<div class="no-orders">暂无历史订单</div>';
                } else {
                    ordersContainer.innerHTML = result.orders.map(order => `
                        <div class="order-item">
                            <div class="order-info">
                                <div class="order-id">订单编号: #${order.order_id}</div>
                                <div class="hotel-name">${order.hotel_name}</div>
                                <div class="order-dates">
                                    入住: ${order.check_in_date} | 退房: ${order.check_out_date}
                                </div>
                            </div>
                            <div>
                                <span class="order-status ${order.status === 'confirmed' ? 'status-paid' : 'status-cancelled'}">${order.status === 'confirmed' ? '已确认' : '已取消'}</span>
                                <span class="order-total">¥${order.total_price}</span>
                                ${order.review_id ? '<span class="reviewed">已评价</span>' : `<button class="review-btn" onclick="openReviewModal(${order.order_id})">评价</button>`}
                            </div>
                        </div>
                    `).join('');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('加载订单失败，请稍后重试');
            }
        }

        // 弹窗相关功能
        function openReviewModal(order_id) {
            document.getElementById('reviewModal').style.display = 'flex';
            document.getElementById('reviewText').value = '';
            document.getElementById('reviewText').dataset.orderId = order_id;
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').style.display = 'none';
        }

        // 提交评价
        async function submitReview() {
            const reviewText = document.getElementById('reviewText').value;
            const orderId = document.getElementById('reviewText').dataset.orderId;

            if (!reviewText.trim()) {
                alert('请输入评价内容');
                return;
            }

            try {
                const response = await fetch('submit_review.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ order_id: orderId, review_text: reviewText }),
                });

                const result = await response.json();
                if (result.success) {
                    alert('评价提交成功！');
                    closeReviewModal();
                    loadOrders(); // 重新加载订单列表
                } else {
                    alert(`评价提交失败：${result.message}`);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('评价提交失败，请稍后重试');
            }
        }

        // 页面加载完成后调用
        document.addEventListener('DOMContentLoaded', loadOrders);
    </script>
</body>
</html>