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

        /* 右侧内容区样式 */
        .content {
            flex: 1;
            padding: 50px;
            text-align: center;
        }

        .content h1 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            color: #5d4037; /* 棕色标题 */
        }

        /* 表单样式 */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            text-align: left;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #5d4037;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Arial', sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: #d35400;
            box-shadow: 0 0 5px rgba(211, 84, 0, 0.2);
        }

        .save-btn {
            background-color: #d35400;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Arial', sans-serif;
            margin-top: 20px;
        }

        .save-btn:hover {
            background-color: #b04a00;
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
            <button class="nav-btn active" onclick="location.href='user_3.php'">个人信息</button>
            <!-- 返回首页按钮 -->
            <button class="back-to-home-btn" onclick="location.href='index.php'">返回首页</button>
        </div>

        <div class="content">
            <h1>个人信息</h1>
            <div class="form-container">
                <form id="userInfoForm">
                    <div class="form-group">
                        <label for="displayNameInput">用户名</label>
                        <input type="text" id="displayNameInput" name="display_name" placeholder="请输入您的用户名">
                    </div>
                    <div class="form-group">
                        <label for="phoneInput">手机号码</label>
                        <input type="tel" id="phoneInput" name="phone" placeholder="请输入您的手机号码">
                    </div>
                    <button type="button" id="saveButton" class="save-btn">保存信息</button>
                    <div id="responseMsg" class="response-message"></div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 修改5：使用更可靠的DOM元素获取方式
            const saveButton = document.getElementById('saveButton');
            const displayNameInput = document.getElementById('displayNameInput');
            const phoneInput = document.getElementById('phoneInput');
            const responseMsg = document.getElementById('responseMsg');
            
            // 检查元素是否存在
            if (!saveButton || !displayNameInput || !phoneInput || !responseMsg) {
                console.error('错误: 无法找到必要的页面元素');
                return;
            }

            // 加载用户信息
            loadUserInfo();

            // 保存按钮点击事件
            saveButton.addEventListener('click', function() {
                const displayName = displayNameInput.value.trim();
                const phone = phoneInput.value.trim();
                
                // 验证数据
                if (!displayName) {
                    showMessage('用户名不能为空', 'error');
                    return;
                }
                
                if (!phone) {
                    showMessage('手机号码不能为空', 'error');
                    return;
                }
                
                if (!/^1[3-9]\d{9}$/.test(phone)) {
                    showMessage('请输入有效的手机号码', 'error');
                    return;
                }
                
                // 发送数据到后端
                fetch('user_info.php?action=updateUserInfo', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `display_name=${encodeURIComponent(displayName)}&phone=${encodeURIComponent(phone)}`
                })
                .then(response => {
                    if (!response.ok) throw new Error('网络响应错误');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showMessage('信息保存成功', 'success');
                    } else {
                        showMessage(data.message || '保存失败', 'error');
                    }
                })
                .catch(error => {
                    showMessage('保存过程中发生错误: ' + error.message, 'error');
                    console.error('Error:', error);
                });
            });
            
            // 加载用户信息函数
            function loadUserInfo() {
                fetch('user_info.php?action=getUserInfo')
                .then(response => {
                    if (!response.ok) throw new Error('网络响应错误');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        displayNameInput.value = data.data.display_name || '';
                        phoneInput.value = data.data.phone || '';
                    } else {
                        showMessage(data.message || '加载用户信息失败', 'error');
                    }
                })
                .catch(error => {
                    showMessage('加载用户信息时发生错误: ' + error.message, 'error');
                    console.error('Error:', error);
                });
            }
            
            // 显示消息函数
            function showMessage(message, type) {
                if (!responseMsg) return;
                
                responseMsg.textContent = message;
                responseMsg.className = 'response-message ' + type;
                responseMsg.style.display = 'block';
                
                // 3秒后自动消失
                if (type === 'success') {
                    setTimeout(() => {
                        responseMsg.style.display = 'none';
                    }, 3000);
                }
            }
        });
    </script>
</body>
</html>