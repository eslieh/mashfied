<?php 
    session_start();
	include_once "../../php/config.php";
	$unique_id = $_SESSION['unique_id'];
	$squad = mysqli_real_escape_string($conn, $_POST['squad']);
    $msg_id = rand(time(), 100000000);
    if(isset($_FILES['image'])){
        $img_name = $_FILES['image']['name'];
        $img_type = $_FILES['image']['type'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $img_explode = explode('.',$img_name);
        $img_ext = end($img_explode);
        $i_extensions = ["jpeg", "webp", "png", "jpg", "JPEG", "PNG", "JPG"];
        if(in_array($img_ext, $i_extensions) === true){
            $types = ["image/jpeg", "image/jpg", "image/png", "image/PNG" , "image/webp"];
                if(in_array($img_type, $types) === true){
                    $time = time();
                    $new_img_name = $time.$img_name;
                    if(move_uploaded_file($tmp_name,"../../../sources/sshare/".$new_img_name)){
                        $sql = mysqli_query($conn, "INSERT INTO squadmes (msg_id, unique_id, squad, image)
                        VALUES ({$msg_id}, {$unique_id}, '{$squad}', '{$new_img_name}') ") or die() ;
                        echo "success";
                    }
                }else{
                    echo "you can onlu share an image file - jpeg, png, jpg";
                }
            }

    }else{
        echo "error";
    }
    
?>
