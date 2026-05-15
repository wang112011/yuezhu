<?php
require_once 'db.php';
set_time_limit(1800); 
// 设置返回内容为 JSON 格式
//header('Content-Type: application/json');
//header('Content-Type: text/html; charset=utf-8');
//POST请求，用命令行调用
header('Content-Type: text/html; charset=gbk');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$json = file_get_contents('php://input');
	$data = json_decode($json,true);
	$code = $data['code'] ?? ''; 	
	 
	if ($code=='0'){
		//单条评论分析
		$p1 = $data['p1'] ?? '';
		$command= escapeshellcmd("E:\ECPE-master\Tensorflow.exe $p1 predict.py E:/anaconda3/envs/py36/python.exe");
		exec($command, $output, $return_var);
		 if ($return_var === 0) {
			 $string = implode(', ', $output);
			 $newStr = "[".str_replace("'", '"', $string)."]"; 
			 $newStr=str_replace("\r", '', $newStr);
			 $newStr=str_replace("\n", '', $newStr);			 
			 $converted_string = mb_convert_encoding($newStr, 'UTF-8', 'ISO-8859-1');
			 $jsonObj = json_decode($converted_string,true);
			 if($jsonObj){	
				 $emotion=$jsonObj[0]["type"];
				 $is_cause=$jsonObj[1]["is_cause"];
				 $is_related=$jsonObj[2]["is_related"];
				  
				echo json_encode(["code" =>0,"msg"=>$converted_string]);
				 exit();
		    }else{
				//echo 'JSON解码错误: ' . json_last_error_msg();
				 echo json_encode(["code" =>1,"msg"=>json_last_error_msg()]);
			}
			exit();
			    
			   
		 }else{
			 echo json_encode(["code" =>1,"msg"=>"OTHER"]);
		 }
	}
	if ($code=='1'){
		//批量分析并写入数据库
		    $stmt = $conn->prepare("select A.*,replace(trim(review_text),' ','') as A1 from reviews A ");
			$stmt->execute();
			$result = $stmt->get_result();		   
			$hotels = [];
			while ($row = $result->fetch_assoc()) {
				  $review_id = $row['review_id'];
				  $review_text = $row['A1'];
				  //这里调用模型分析
				  $command= escapeshellcmd("E:\ECPE-master\Tensorflow.exe $p1 predict.py E:/anaconda3/envs/py36/python.exe");
				  exec($command, $output, $return_var);
				  if ($return_var === 0) {
					 $string = implode(', ', $output);
					 $newStr = "[".str_replace("'", '"', $string)."]"; 
					 $newStr=str_replace("\r", '', $newStr);
					 $newStr=str_replace("\n", '', $newStr);			 
					 $converted_string = mb_convert_encoding($newStr, 'UTF-8', 'ISO-8859-1');
					 $jsonObj = json_decode($converted_string,true);
					 if($jsonObj){	
						  $emotion=$jsonObj[0]["type"];
						  $is_cause=$jsonObj[1]["is_cause"];
						  $is_related=$jsonObj[2]["is_related"];
						  #echo $review_text . $converted_string ;	  
						  $sql = "UPDATE reviews SET emotion = '$emotion',cause= '$is_cause',relation= '$is_related' WHERE review_id = $review_id";
						  $conn->query($sql);
					   }			   
				}				 						     
			}
			#加以修正
			$conn->query('call Process_Reviews()');
		    $stmt->close();			
			echo json_encode(["code" =>0,"msg"=>"OK"]);
			exit();
	}
	if ($code=='2'){
		//获取负面评论统计信息 + 生成词云图
		$p1 = $data['p1'] ?? '';
		//这里过程修正 获取结果返回
		$sql="select A.*,a.item as name,(select name from hotels where hotel_id=a.hotel_id)  as hotel_name from reviews_static1 A where hotel_id='$p1' and type='0' order by item asc";
	   // $stmt = $conn->prepare("select A.* from reviews_static1 A where hotel_id='$p1'");
		//$stmt->execute();
		$result = $conn->query($sql);
		// echo json_encode($result);	 	 
		// exit();
		$results = array();
		while ($row =$result->fetch_assoc()) {
		    $results[] = $row;
		}		 
		$command= escapeshellcmd("E:\ECPE-master\Tensorflow.exe $p1 cloudword.py E:/anaconda3/envs/py38/python.exe  E:/xampp/htdocs/yuezhu/images/report2.png");
		exec($command, $output, $return_var);
		echo json_encode($results);	 	 
	}
	if ($code=='3'){
		$p1 = $data['p1'] ?? '';
		$command= escapeshellcmd("E:\ECPE-master\Tensorflow.exe $p1 cloudword.py E:/anaconda3/envs/py38/python.exe  E:/xampp/htdocs/yuezhu/images/report2.png");
		exec($command, $output, $return_var);
		if ($return_var === 0) {
			$string = implode(', ', $output);
			echo json_encode(["code" =>0,"msg"=>$string ]);
			exit();
		}else
		{
		    echo json_encode(["code" =>1,"msg"=>json_last_error_msg()]);
			exit();
		}
	}
	if($code=='4'){
		// 检查图像数据是否存在
		$p1 = $data['p1'] ?? '';
		
		if (isset($data['image'])) {
		    // 获取 Base64 字符串
		    $base64String = $data['image'];
		
		    // 将 Base64 解码为二进制数据
		    $imageData = base64_decode($base64String);
		
		    // 指定保存图像的路径和文件名
		    $filePath = 'images/report1.png';
		
		    // 确保 uploads 目录存在，并且有写入权限
		    if (!is_dir('images')) {
		        mkdir('images', 0777, true);
		    }
		
		    // 将图像数据保存为文件
		    if (file_put_contents($filePath, $imageData)) {
		        echo json_encode(['status' => 'success', 'message' => 'Image saved successfully.']);
		    } else {
		        echo json_encode(['status' => 'error', 'message' => 'Failed to save image.']);
		    }
		} else {
		    echo json_encode(['status' => 'error', 'message' => 'No image data received.']);
		}
	}
	if($code=='5'){	
		//保存成pdf
		$p1 = $data['p1'] ?? '';
		$command= escapeshellcmd("E:\ECPE-master\Tensorflow.exe 1 topdf.py E:/anaconda3/envs/py38/python.exe E:/xampp/htdocs/yuezhu/images/report.pdf");
		exec($command, $output, $return_var);
		if ($return_var === 0) {
			$string = implode(', ', $output);
			echo json_encode(["code" =>0,"msg"=>$string ]);
			exit();
		}else
		{
		    echo json_encode(["code" =>1,"msg"=>json_last_error_msg()]);
			exit();
		}
	}
 }
?>