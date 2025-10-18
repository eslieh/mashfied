<?php 
    session_start();
	include_once "config.php";
	$outgoing_id = $_SESSION['unique_id'];
	$incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
	$message = mysqli_real_escape_string($conn, $_POST['message']);
	if(!empty($message)){
		$sql = mysqli_query($conn, "INSERT INTO messages (incoming_msg_id, outgoing_msg_id, msg)
									VALUES ({$incoming_id}, {$outgoing_id}, '{$message}') ") or die() ;
	}
	$image = mysqli_real_escape_string($conn, $_POST['image']);
	if(isset($_FILES['image'])){
	$img_name = $_FILES['image']['name'];
	$img_type = $_FILES['image']['type'];
	$tmp_name = $_FILES['image']['tmp_name'];
					
	$img_explode = explode('.',$img_name);
	$img_ext = end($img_explode);
	
	$extensions = ["jpeg", "png", "jpg"];
	if(in_array($img_ext, $extensions) === true){
		$types = ["php/netimages/jpeg", "php/netimages/jpg", "php/netimages/png"];
		if(in_array($img_type, $types) === true){
		$time = time();
		$new_img_name = $time.$img_name;
		if(move_uploaded_file($tmp_name,"php/netimages/".$new_img_name)){
			$insert_query = mysqli_query($conn, "INSERT INTO messages (image) VALUES ('{$new_img_name}'ORDER BY msg_id");
		}else{
		echo "All input fields are required!";
		}
		}else{
		echo "All input fields are required!";
		}
	}else{
	echo "All input fields are required!";
	}
	}else{
	echo "All input fields are required!";
	}
	$sender = $row['unique_id'];
	$me = $_SESSION['unique_id'];
	$l = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$row['unique_id']}' AND outgoing_msg_id = '{$_SESSION['unique_id']}' OR outgoing_msg_id = '{$row['unique_id']}' AND incoming_msg_id = '{$_SESSION['unique_id']}' ORDER BY msg_id DESC");
	$last_id = mysqli_fetch_assoc($l);
	if(mysqli_num_rows($l) > 0){
	  $id = $last_id['msg_id'];
	  echo $id;
	  $e = mysqli_query($conn, "SELECT * FROM lastmess WHERE user_id = '{$row['unique_id']}' AND unique_id = '{$_SESSION['unique_id']}' ORDER BY l_id DESC");
	  $resu = mysqli_fetch_assoc($e);
	  if(mysqli_num_rows($e) > 0){
		$l = mysqli_query($conn, "UPDATE lastmess SET last_id = '{$id}' WHERE unique_id = '{$_SESSION['unique_id']}' AND user_id = '{$sender}'");
	  }else{
		$insert = mysqli_query($conn, "INSERT INTO lastmess (unique_id, user_id, last_id)
		VALUES ('{$me}','{$sender}','{$id}') ");
	  }
	}
    


    
?>
