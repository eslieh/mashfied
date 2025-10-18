<?php
    session_start();
    include("../config.php");
    $unique_id = $_SESSION['unique_id'];
    if(isset($_FILES["pro"])){
        $img_name = $_FILES['pro']['name'];
        $img_type = $_FILES['pro']['type'];
        $tmp_name = $_FILES['pro']['tmp_name'];
        
        $img_explode = explode('.',$img_name);
        $img_ext = end($img_explode);

        $i_extensions = ["jpeg", "webp", "png", "jpg", "JPEG", "PNG", "JPG"];
        if(in_array($img_ext, $i_extensions) === true){
            $types = ["image/jpeg", "image/jpg", "image/png", "image/PNG" , "image/webp"];
            if(in_array($img_type, $types) === true){
                $time = time();
                $new_img_name = $time.$img_name;
                if(move_uploaded_file($tmp_name,"../../../sources/profiles/".$new_img_name)){
                    $insert_query = mysqli_query($conn, "UPDATE users SET p_image = '{$new_img_name}' WHERE unique_id = '{$unique_id}' ");
                    header("location: ../../profile/edit.php");
                
                }
            }else{
                echo "Please upload an image file - jpeg, png, jpg";
            }
        }
    }else{
        echo " what the fuck";
    }
?>