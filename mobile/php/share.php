<?php
    session_start();
    include_once "config.php";
    $outgoing_msg_id = $_SESSION['unique_id'];
    $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
    $m_unique_id = rand(time(), 100000000);
    if(isset($_FILES['image'])){
        $img_name = $_FILES['image']['name'];
        $img_type = $_FILES['image']['type'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $img_explode = explode('.',$img_name);
        $img_ext = end($img_explode);
        $i_extensions = ["jpeg", "webp", "png", "jpg", "JPEG", "PNG", "JPG"];
        $v_extensions = ["mkv", "mp4"];
        if(in_array($img_ext, $i_extensions) === true){
            $types = ["image/jpeg", "image/jpg", "image/png", "image/PNG" , "image/webp"];
            if(in_array($img_type, $types) === true){
                $time = time();
                $new_img_name = $time.$img_name;
                if(move_uploaded_file($tmp_name,"../../sources/shares/".$new_img_name)){
                    $insert_query = mysqli_query($conn, "INSERT INTO messages (incoming_msg_id, outgoing_msg_id, m_unique_id, image_url)
                    VALUES ({$incoming_id}, {$outgoing_msg_id}, {$m_unique_id}, '{$new_img_name}') ");
                    echo "success";
                }
            }else{
                echo "Please upload an image file - jpeg, png, jpg";
            }
        }
    }else{
        echo "error";
    }
?>