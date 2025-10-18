<?php 
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "config.php";
        $outgoing_id = $_SESSION['unique_id'];
        $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
        $message = mysqli_real_escape_string($conn, $_POST['message']);
		$m_unique_id = rand(time(), 100000000);
        if(!empty($message)){
            $sql = mysqli_query($conn, "INSERT INTO messages (incoming_msg_id, outgoing_msg_id, m_unique_id, msg)
                                        VALUES ({$incoming_id}, {$outgoing_id}, {$m_unique_id}, '{$message}') ") or die() ;
        }
	  //$image = mysqli_real_escape_string($conn, $_POST['image']);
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
	        if(move_uploaded_file($tmp_name,"../../sourced/shares".$new_img_name)){
	          $insert_query = mysqli_query($conn, "UPDATE  messages  SET image_url = '{$new_img_name}' WHERE m_unique_id = '{$m_unique_id}'");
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

    }else{
        header("location: ../login.php");
    }


    
?>
