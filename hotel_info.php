<?php
session_start();  // 确保 session_start() 是在文件的最顶部
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>悦住 - 酒店详情</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #b79f00; /* 金色主调 */
            --secondary-color: #786000; /* 深金色次调 */
            --background-color: #f9f0e3; /* 米色背景 */
            --accent-color: #f5e6c9; /* 浅米色点缀 */
            --text-color: #5d4037; /* 棕色文字 */
        }

        body {
            background-color: var(--background-color);
            color: var(--text-color);
            font-family: 'Arial', sans-serif;
        }

        .navbar-custom {
            background: rgba(183, 159, 0, 0.95); /* 半透明金色背景 */
            padding: 1rem 0;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }
        .navbar-custom .navbar-brand {
            color: white !important;
            font-size: 1.5rem; /* 增大"悦住"字体大小 */
            font-weight: bold;
        }

        .nav-link {
            color: white !important;
            margin: 0 15px;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }
        .nav-link:hover {
            color: var(--secondary-color); /* 悬停时变为深金色 */
            transform: translateY(-2px); /* 添加轻微上浮效果 */
        }
        .nav-link.active {
            color: var(--secondary-color);
        }

        .hotel-detail-section {
            padding: 4rem 0;
        }

        .hotel-info-section {
            background-color: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .hotel-header {
            margin-bottom: 2rem;
        }

        .hotel-name {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .hotel-location {
            font-size: 1.2rem;
            color: var(--text-color);
            margin-bottom: 1rem;
        }

        .hotel-description {
            font-size: 1rem;
            line-height: 1.6;
            color: var(--text-color);
            margin-bottom: 2rem;
        }

        .hotel-carousel {
            margin-bottom: 3rem;
        }

        .carousel-item img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 20px;
        }

        /* 星级和地图合并区域 */
        .hotel-rating-map {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            margin: 2rem 0;
        }

        .hotel-score {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .score-value {
            background-color: var(--primary-color);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .stars {
            display: flex;
            gap: 5px;
        }

        .star {
            color: #ffc107; /* 黄色背景 */
            font-size: 1.5rem;
        }

        .star.active {
            color: var(--primary-color); /* 金色填充 */
        }

        .hotel-map {
            flex: 1;
            max-width: 300px;
        }

        .map-image {
            width: 100%;
            height: 150px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

       /* 用户点评区域 */
       .review-section {
            margin: 2rem 0;
            padding: 1.5rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .review-section h4 {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .review-item {
            margin-bottom: 1rem;
            padding: 1rem;
            background-color: var(--accent-color);
            border-radius: 8px;
        }

        .review-item p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--text-color);
        }

        .show-all-reviews {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
        }

        .show-all-reviews .btn {
            background-color: transparent;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding: 0.25rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .show-all-reviews .btn:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* 房间列表 */
        .room-section {
            padding: 2rem 0;
        }

        .room-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .room-image {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }

        .room-details {
            padding: 1.5rem;
        }

        .room-type {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .room-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }

        .room-features {
            font-size: 1rem;
            line-height: 1.6;
            color: var(--text-color);
            margin-bottom: 1.5rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-size: 1rem;
            font-weight: bold;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        /* 预订弹窗样式 */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }
        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 350px;
            border-radius: 10px;
            text-align: center;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: black;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .submit-btn {
            background-color: #e67e22;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .submit-btn:hover {
            background-color: #d35400;
        }
    </style>
</head>
<body>

<!-- 导航栏 -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">悦住</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">首页</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="hotel.php">酒店</a>
                </li>
            </ul>
            <div class="d-flex">
                <div class="dropdown">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            用户中心
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="user.php">用户中心</a></li>
                        </ul>
                    <?php else: ?>
                        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            登录/注册
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="login.html">用户</a></li>
                            <li><a class="dropdown-item" href="admin_login.html">酒店</a></li>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- 酒店详情 -->
<div class="hotel-detail-section">
    <div class="container">
        <!-- 酒店信息栏 -->
        <div class="hotel-info-section">
            <div class="hotel-header">
                <h1 class="hotel-name" id="hotelName"></h1>
                <div class="hotel-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="hotelAddress"></span>
                </div>
                <div class="hotel-description">
                    <span id="hotelDescription"></span>
                </div>
            </div>

            <!-- 酒店图片轮播 -->
            <div class="hotel-carousel">
                <div id="hotelDetailCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" id="carouselInner">
                        <!-- 轮播图内容将动态加载 -->
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#hotelDetailCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#hotelDetailCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>

            <!-- 星级和地图合并区域 -->
            <div class="hotel-rating-map">
                <div class="hotel-score">
                    <div class="score-value" id="hotelRating"></div>
                    <div class="stars" id="starsSection">
                        <!-- 星星将动态加载 -->
                    </div>
                </div>
                <div class="hotel-map">
                    <img id="mapImage" src="" class="map-image" alt="酒店位置地图">
                </div>
            </div>

            <!-- 用户点评区域 -->
            <div class="review-section">
                <h4>用户点评</h4>
                <div class="show-all-reviews">
                    <button class="btn" onclick="showAllReviews()">显示所有<span id="reviewCount"></span>条点评</button>
                </div>
                <div id="reviewsContainer">
                    <!-- 初始显示随机三条评论 -->
                </div>
            </div>
        </div>

        <!-- 房间列表 -->
        <div class="room-section">
            <h3 class="text-center mb-4">可选房间</h3>
            <div class="row" id="roomList">
                <!-- 房间卡片将动态加载 -->
            </div>
        </div>
    </div>
</div>

<!-- 显示所有评论的弹窗 -->
<div id="allReviewsModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeAllReviewsModal()">&times;</span>
        <h3>所有用户点评</h3>
        <div id="allReviewsContainer">
            <!-- 所有评论将在这里显示 -->
        </div>
    </div>
</div>

<!-- 预订弹窗 -->
<div id="bookingModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeBookingModal()">&times;</span>
        <h3>预订信息</h3>
        <form id="bookingForm">
            <div class="form-group">
                <label for="guestName">入住人姓名</label>
                <input type="text" id="guestName" name="guestName" required>
            </div>
            <div class="form-group">
                <label for="checkInDate">入住日期</label>
                <input type="date" id="checkInDate" name="checkInDate" required>
            </div>
            <div class="form-group">
                <label for="checkOutDate">退房日期</label>
                <input type="date" id="checkOutDate" name="checkOutDate" required>
            </div>
            <div class="form-group">
                <label for="guestCount">入住人数</label>
                <input type="number" id="guestCount" name="guestCount" min="1" required>
            </div>
            <div class="form-group">
                <label for="guestIdCard">入住人身份证号</label>
                <input type="text" id="guestIdCard" name="guestIdCard" required>
            </div>
            <div class="form-group">
                <label for="guestPhone">联系电话</label>
                <input type="tel" id="guestPhone" name="guestPhone" required>
            </div>
            <button type="submit" class="submit-btn">提交预订并支付</button>
        </form>
    </div>
</div>

<!-- 引入Bootstrap JS -->
<script src="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<script>
    // 获取 URL 中的 hotel_id
    const urlParams = new URLSearchParams(window.location.search);
    const hotelId = urlParams.get('hotel_id');

    // 加载酒店详情
    async function loadHotelDetails() {
        if (!hotelId) {
            alert('未找到酒店信息');
            return;
        }

        try {
            console.log(`Fetching hotel details for hotel_id: ${hotelId}`);
            const response = await fetch(`get_hotel_details.php?hotel_id=${hotelId}`);
            if (!response.ok) throw new Error('加载酒店详情失败');
            
            const data = await response.json();
            console.log('Hotel data:', data);

            // 填充酒店详情
            document.getElementById('hotelName').textContent = data.name;
            document.getElementById('hotelAddress').textContent = data.address;
            document.getElementById('hotelDescription').textContent = data.description;

            // 填充轮播图
            const carouselInner = document.getElementById('carouselInner');
            carouselInner.innerHTML = data.images.map((image, index) => `
                <div class="carousel-item ${index === 0 ? 'active' : ''}">
                    <img src="${image}" class="d-block w-100" alt="酒店图片">
                </div>
            `).join('');

            // 填充评分
            document.getElementById('hotelRating').textContent = `${data.rating}星级`;
            const starsSection = document.getElementById('starsSection');
            starsSection.innerHTML = '';
            for (let i = 1; i <= 5; i++) {
                starsSection.innerHTML += `<i class="fas fa-star star ${data.rating >= i ? 'active' : ''}"></i>`;
            }

            // 填充地图图片
            document.getElementById('mapImage').src = data.map_image;

            // 加载评论
            loadReviews();

            // 填充房间列表
            const roomSection = document.getElementById('roomList');
            roomSection.innerHTML = data.rooms.map(room => `
                <div class="col-md-4">
                    <div class="room-card">
                        <img src="${room.image}" class="room-image" alt="${room.type}">
                        <div class="room-details">
                            <h4 class="room-type">${room.type}</h4>
                            <p class="room-price">¥${room.price} /晚</p>
                            <p class="room-features">${room.features}</p>
                            <button class="submit-btn" onclick="openBookingModal(${room.room_id}, ${data.hotel_id}, ${room.price})">立即预订</button>
                        </div>
                    </div>
                </div>
            `).join('');
        } catch (error) {
            console.error('Error:', error);
            alert('加载酒店详情失败，请稍后重试');
        }
    }

        // 加载评论
        async function loadReviews() {
        try {
            const response = await fetch(`get_reviews.php?hotel_id=${hotelId}`);
            if (!response.ok) throw new Error('加载评论失败');
            const reviews = await response.json();
            console.log('Reviews:', reviews);

            if (reviews.error) {
                alert(reviews.error);
                return;
            }

            // 显示随机三条评论
            const randomReviews = getRandomReviews(reviews, 3);
            const reviewsContainer = document.getElementById('reviewsContainer');
            reviewsContainer.innerHTML = randomReviews.map(review => `
                <div class="review-item">
                    <div class="comment-user">${review.user_name}</div>
                    <div class="comment-date">${formatDate(review.created_at)}</div>
                    <div class="comment-content">${review.review_text}</div>
                </div>
            `).join('');

            // 显示评论总数
            document.getElementById('reviewCount').textContent = reviews.length;
        } catch (error) {
            console.error('Error:', error);
            alert('加载评论失败，请稍后重试');
        }
    }
    // 获取随机评论
    function getRandomReviews(reviews, count) {
        // 使用 Fisher-Yates 洗牌算法实现随机排序
        for (let i = reviews.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [reviews[i], reviews[j]] = [reviews[j], reviews[i]];
        }
        return reviews.slice(0, count);
    }

    // 格式化日期
    function formatDate(timestamp) {
        const date = new Date(timestamp);
        if (isNaN(date.getTime())) {
            return timestamp; // 如果解析失败，返回原始值
        }
        return date.toLocaleDateString('zh-CN', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    }

    // 显示所有评论
    function showAllReviews() {
        const modal = document.getElementById('allReviewsModal');
        modal.style.display = 'block';
        loadAllReviews();
    }

    // 加载所有评论
    async function loadAllReviews() {
        try {
            const response = await fetch(`get_reviews.php?hotel_id=${hotelId}`);
            if (!response.ok) throw new Error('加载评论失败');
            const reviews = await response.json();
            console.log('All Reviews:', reviews);

            const allReviewsContainer = document.getElementById('allReviewsContainer');
            allReviewsContainer.innerHTML = reviews.map(review => `
                <div class="review-item">
                    <div class="comment-user">${review.user_name}</div>
                    <div class="comment-date">${formatDate(review.created_at)}</div>
                    <div class="comment-content">${review.review_text}</div>
                </div>
            `).join('');
        } catch (error) {
            console.error('Error:', error);
            alert('加载评论失败，请稍后重试');
        }
    }

    // 关闭所有评论弹窗
    function closeAllReviewsModal() {
        document.getElementById('allReviewsModal').style.display = 'none';
    }

     // 打开预订弹窗
    let currentRoomId = null;
    let currentHotelId = null;
    let currentPrice = null;

    function openBookingModal(roomId, hotelId, price) {
        currentRoomId = roomId;
        currentHotelId = hotelId;
        currentPrice = price;

        const modal = document.getElementById('bookingModal');
        modal.style.display = 'block';
    }

    // 提交表单
    document.getElementById('bookingForm').onsubmit = async (e) => {
        e.preventDefault();

        const formData = {
            roomId: currentRoomId, // 房间 ID
            hotelId: currentHotelId, // 酒店 ID
            price: currentPrice, // 房间价格
            guestName: document.getElementById('guestName').value, // 入住人姓名
            checkInDate: document.getElementById('checkInDate').value, // 入住日期
            checkOutDate: document.getElementById('checkOutDate').value, // 退房日期
            guestCount: document.getElementById('guestCount').value, // 入住人数
            guestIdCard: document.getElementById('guestIdCard').value, // 身份证号
            guestPhone: document.getElementById('guestPhone').value, // 联系电话
        };

        try {
            const response = await fetch('create_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData),
            });

            const result = await response.json();
            if (result.success) {
                alert('预订成功！');
                closeBookingModal();
            } else {
                alert(`预订失败：${result.message}`);
            }
        } catch (error) {
            console.error('请求失败:', error);
            alert('网络错误，请稍后重试');
        }
    };

    // 关闭预订弹窗
    function closeBookingModal() {
        document.getElementById('bookingModal').style.display = 'none';
    }

    // 页面加载完成后调用
    document.addEventListener('DOMContentLoaded', loadHotelDetails);
</script>
</body>
</html>