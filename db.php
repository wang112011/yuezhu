<?php
$servername = "localhost";
$username = "root";
$password = "";
$db = "hotel_booking";
$conn = new mysqli($servername,$username,$password,$db);
if($conn ->connect_error){
    die("连接失败".$conn ->connect_error);
}
$conn->set_charset('utf-8');
?>