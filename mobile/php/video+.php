<?php
    session_start();
    include_once "config.php";
    $v_name = mysqli_real_escape_string($conn, $_POST['text']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $unique_id = mysqli_real_escape_string($conn, $_POST['unique_id']);
    $community = mysqli_real_escape_string($conn, $_POST['community']);
    $vunique_id = rand(time(), 100000000);
    $reported = "Thank you foy your contribution to the mashfied watch, here is the loonk to the video you published";
    if(isset($_FILES['image'])){
        $img_name = $_FILES['image']['name'];
        $img_type = $_FILES['image']['type'];
        $tmp_name = $_FILES['image']['tmp_name'];
        
        $img_explode = explode('.',$img_name);
        $img_ext = end($img_explode);

        $i_extensions = ["jpeg", "webp", "png", "jpg", "JPEG", "PNG", "JPG"];
        $v_extensions = ["mkv", "mp4"];
        if(in_array($img_ext, $v_extensions) === true){
            $types = ["video/mp4", "video/mkv"];
            if(in_array($img_type, $types) === true){
                $time = time();
                $new_img_name = $time.$img_name;
                if(move_uploaded_file($tmp_name,"../../sources/watch/".$new_img_name)){
                    $insert_text = mysqli_query($conn, "INSERT INTO play (vunique_id, v_name, v_descrition, community, unique_id, video_url)
                        VALUES  ('{$vunique_id}', '{$v_name}' , '{$description}' , '{$community}', '{$unique_id}' , '{$new_img_name}' )");
                    echo "success";
                }
            }else{
                echo "Please uplooad a video_file";
            }
        }
        else{
            echo "Please uplooad a video_file";
        }
    }else{
        echo "error";
    }

   /* if (isset($_POST['uploadfile'])) {
        $filename = $_FILES["choosefile"]["name"];
        $tempname = $_FILES["choosefile"]["tmp_name"];  
        $file_explode = explode('.',$file_name);
        $file_ext = end($file_explode);
        $folder = "image/".$filename;   
        $db = mysqli_connect("localhost", "root", "", "Image_Upload"); 
            $sql = "INSERT INTO image (filename) VALUES ('$filename')"
        
                mysqli_query($db, $sql);       
        
                // Add the image to the "image" folder"
        
                if (move_uploaded_file($tempname, $folder)) {
        
                    $msg = "Image uploaded successfully";
        
                }else{
        
                    $msg = "Failed to upload image";
        
            }
        
        }*/
/*
if(isset($_FILES['image'])){
        $file_name = $_FILES['image']['name'];
        $file_type = $_FILES['image']['type'];
        $tmp_name = $_FILES['image']['tmp_name'];            
        $file_explode = explode('.',$file_name);
        $file_ext = end($file_explode);
        $image_extensions = ["jpeg", "png", "jpg", "JPEG", "PNG", "JPG"];
        $video_extensions = ["mp4", "mkv"];
        if(in_array($file_ext, $image_extensions) === true){
            $types = ["image/jpeg", "image/jpg", "image/png", "image/PNG"];
            if(in_array($file_type, $types) === true){
                $time = time();
                $new_file_name = $time.$file_name;
                if(move_uploaded_file($tmp_name,"../../sources/feeds/".$new_file_name)){
                    $insert_query = mysqli_query($conn, "UPDATE feeds SET feed_img_url = '{$new_file_name}' WHERE feed_uid = '{$feed_uid}' ");
                }
            }else{
                echo "Please upload an image file - jpeg, png, jpg";
            }
        }elseif(in_array($file_ext, $video_extensions) === true){
            $types = ["video/mp4", "video/mkv"];
            if(in_array($file_type, $types) === true){
                $time = time();
                $new_file_name = $time.$file_name;
                if(move_uploaded_file($tmp_name,"../../sources/feeds/".$new_file_name)){
                    $insert_query = mysqli_query($conn, "UPDATE feeds SET feed_video_url = '{$new_file_name}' WHERE feed_uid = '{$feed_uid}' ");
                }
            }else{
                echo "Please upload an video file ";
            }
        }
        else{
                    echo "Please upload an image file - jpeg, png, jpg";
                }
    }else{
        echo "erroe";
    }
 */
?>