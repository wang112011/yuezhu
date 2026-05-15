# yuezhu酒店预订系统

## 项目简介

本项目是一个基于 Web 的酒店预订系统，主要面向普通用户和酒店管理员两类角色。

系统支持用户注册登录、酒店信息浏览、房间预订、订单管理、评论提交等基础功能；管理员可以在后台进行酒店信息管理、房间信息管理、订单审核与评论管理。

在评论管理模块中，系统结合中文评论情绪原因识别方法，对用户评论中的情感倾向及其原因进行分析，并通过饼状图、词云等形式进行可视化展示，帮助酒店管理者更直观地了解用户反馈，从而提升酒店服务质量。

## 技术栈

- 前端：HTML、CSS、JavaScript
- UI 框架：Bootstrap 5
- 后端：PHP
- 数据库：MySQL
- 可视化：饼状图、词云
- 情绪原因识别：ECPE 相关方法
- 开发工具：VS Code / PyCharm / MySQL

## 项目功能

### 用户端

- 用户注册与登录
- 浏览酒店信息
- 查看酒店房间信息
- 创建酒店预订订单
- 查看个人订单
- 对已完成订单进行评论
- 查看其他用户评论

### 管理后台

- 管理员登录
- 酒店信息管理
- 房间信息管理
- 订单状态管理
- 用户评论查看
- 生成评论分析报告
- 评论情绪原因识别结果可视化展示

## 项目架构

<img  src="./README/images/3.png" alt="">

## 目录结构

```text
├── ECPe-master                  # 情绪原因识别相关模块
├── images                       # 项目图片资源
├── js                           # JavaScript 脚本文件
├── uploads                      # 上传文件目录
├── admin.html                   # 管理员首页
├── admin_login.html             # 管理员登录页面
├── admin_login.php              # 管理员登录接口
├── admin_sign.html              # 管理员注册页面
├── admin_sign.php               # 管理员注册接口
├── admin_hotels.html            # 酒店管理页面
├── admin_hotels.php             # 酒店管理接口
├── admin_rooms.html             # 房间管理页面
├── admin_rooms.php              # 房间管理接口
├── admin_order.html             # 订单管理页面
├── admin_comments.html          # 评论管理页面
├── create_order.php             # 创建订单接口
├── db.php                       # 数据库连接配置
├── get_all_hotels.php           # 获取全部酒店信息
├── get_hotel_by_admin.php       # 获取管理员所属酒店信息
├── get_hotel_details.php        # 获取酒店详情
├── get_hotels.php               # 获取酒店列表
├── get_orders_by_hotel.php      # 获取酒店订单
├── get_orders_by_user.php       # 获取用户订单
├── get_reviews.php              # 获取评论数据
├── hotel.php                    # 酒店相关页面
├── hotel_info.php               # 酒店详情页面
├── index.php                    # 系统首页
├── login.html                   # 用户登录页面
├── login.php                    # 用户登录接口
├── sign.html                    # 用户注册页面
├── sign.php                     # 用户注册接口
├── submit_review.php            # 提交评论接口
├── tensorflow.php               # 情绪原因识别调用接口
├── update_order_status.php      # 更新订单状态接口
├── report.html                  # 报告展示页面
├── report1.html                 # 报告相关页面
└── README.md                    # 项目说明文件
```

## 运行说明

1. 将项目文件放入本地 Web 服务器目录中，例如 phpStudy、WampServer、XAMPP 或 Apache 对应的网站根目录。

2. 启动 Apache 和 MySQL 服务。

3. 修改 `db.php` 中的数据库连接信息：

```php
$host = "localhost";
$user = "root";
$password = "数据库密码";
$dbname = "数据库名称";
```

4. 导入项目所需的 MySQL 数据表。

5. 在浏览器中访问：

```text
http://localhost/项目目录/index.php
```

## 项目截图


<img  src="./README/images/1.png" alt="">
<img  src="./README/images/2.png" alt="">

## 项目声明 Project Statement

本项目的作者及单位：
The author and affiliation of this project:

```
项目名称（Project Name） ：yuezhu
项目作者（Author）：jun wang
作者单位（Affiliation）：暨南大学网络空间安全学院（College of Cybersecurity, Jinan University）
```
