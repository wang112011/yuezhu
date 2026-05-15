<?php
session_start();  // 确保 session_start() 是在文件的最顶部
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>悦住 - 酒店</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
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
        }

        /* 导航栏 */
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

        /* 导航栏链接样式 */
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

        /* 下拉菜单按钮样式 */
        .dropdown-toggle {
            background-color: transparent;
            border: none;
            color: white !important;
            padding: 0;
            margin-left: 15px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .dropdown-toggle:hover {
            color: var(--secondary-color); /* 悬停时变为深金色 */
            transform: translateY(-2px); /* 添加轻微上浮效果 */
        }

        /* 下拉菜单样式 */
        .dropdown-menu {
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-top: 10px;
            min-width: 150px;
        }
        .dropdown-item {
            color: var(--text-color);
            padding: 0.5rem 1rem;
            transition: background-color 0.3s;
        }
        .dropdown-item:hover {
            background-color: rgba(183, 159, 0, 0.1);
            color: var(--primary-color);
        }

        /* 筛选条件栏 */
        .filter-section {
            padding: 2rem 0;
            background: rgba(183, 159, 0, 0.1); /* 半透明金色背景 */
            margin-top: 2rem;
        }
        .filter-box {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            margin: 2rem auto;
            max-width: 800px;
        }

         /* 酒店展示区域 */
         .hotel-section {
            padding: 4rem 0;
        }

        /* 统一卡片大小 */
        .hotel-card {
            height: 100%; /* 确保卡片高度一致 */
            display: flex;
            flex-direction: column;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .hotel-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.18);
        }

        .hotel-card .image-container {
            height: 220px; /* 固定图片区域高度 */
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--accent-color); /* 图片区域的黄色背景 */
        }

        .hotel-card img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* 确保图片比例不变 */
        }

        .hotel-card .card-body {
            padding: 1.5rem;
            flex: 1; /* 白色区域根据内容自适应 */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .hotel-card .card-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .hotel-card .card-text {
            color: #777;
            margin-bottom: 1rem;
        }

        .hotel-card .rating {
            color: #ffc107; /* 金色评分 */
            font-size: 1rem;
            margin-bottom: 0.5rem; /* 评分和价格之间的间距 */
        }

        .hotel-card .price {
            color: #28a745; /* 绿色价格 */
            font-size: 1rem;
            margin-bottom: 1rem; /* 价格和按钮之间的间距 */
        }

        .hotel-card .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            width: 100%;
        }

        .hotel-card .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">悦住</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">首页</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="hotel.html">酒店</a>
                </li>
            </ul>
            <div class="d-flex">
                <div class="dropdown">
                    <!-- 检查用户是否已登录 -->
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- 已登录，显示 "用户中心" 按钮 -->
                        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            用户中心
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="user.php">用户中心</a></li>
                        </ul>
                    <?php else: ?>
                        <!-- 未登录，显示 "登录/注册" 按钮 -->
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

<!-- 筛选条件栏 -->
<div class="filter-section">
    <div class="container">
        <div class="filter-box">
            <form class="row g-3">
                <div class="col-md-3">
                    <label for="sortRating" class="form-label">按评分排序</label>
                    <select class="form-select" id="sortRating">
                        <option selected>全部</option>
                        <option>5星</option>
                        <option>4星</option>
                        <option>3星</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="priceRange" class="form-label">价格范围</label>
                    <select class="form-select" id="priceRange">
                        <option selected>全部</option>
                        <option>¥0 - ¥500</option>
                        <option>¥500 - ¥1000</option>
                        <option>¥1000 - ¥1500</option>
                        <option>¥1500+</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="amenities" class="form-label">设施</label>
                    <select class="form-select" id="amenities">
                        <option selected>全部</option>
                        <option>带泳池</option>
                        <option>带健身房</option>
                        <option>免费Wi-Fi</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">应用筛选</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 酒店展示区域 -->
<div class="hotel-section">
    <div class="container">
        <h2 class="text-center mb-5">所有酒店</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4" id="hotelList">
            <!-- 酒店卡片将动态加载到这里 -->
        </div>
    </div>
</div>

<!-- 引入Bootstrap JS -->
<script src="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<script>
    // 从后端获取酒店数据并动态生成卡片
    async function loadHotels() {
        try {
            const response = await fetch('get_all_hotels.php'); // 调用后端接口
            if (!response.ok) throw new Error('加载酒店信息失败');
            const hotels = await response.json();

            const hotelList = document.getElementById('hotelList');
            hotelList.innerHTML = ''; // 清空现有内容

            hotels.forEach(hotel => {
                const hotelCard = `
                    <div class="col">
                        <div class="card hotel-card" onclick="window.location.href='hotel_info.php?hotel_id=${hotel.hotel_id}'">
                            <div class="image-container">
                                <img src="${hotel.images[0]}" alt="${hotel.name}">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">${hotel.name}</h5>
                                <p class="card-text">${hotel.address}</p>
                                <div class="d-flex flex-column">
                                    <div class="rating">${'★'.repeat(hotel.star_rating)}${'☆'.repeat(5 - hotel.star_rating)}</div>
                                </div>
                                <button class="btn btn-sm btn-primary mt-2">立即预订</button>
                            </div>
                        </div>
                    </div>
                `;
                hotelList.insertAdjacentHTML('beforeend', hotelCard);
            });
        } catch (error) {
            console.error('Error:', error);
            alert('加载酒店信息失败，请稍后重试');
        }
    }

    // 页面加载完成后调用
    document.addEventListener('DOMContentLoaded', loadHotels);
</script>
</body>
</html>