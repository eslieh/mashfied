<?php
    session_start();
    include_once "config.php";

    $community = mysqli_real_escape_string($conn, $_POST['community']);
    $respond = mysqli_real_escape_string($conn, $_POST['text']);
    $feed = mysqli_real_escape_string($conn, $_POST['feed']);
    $sender = mysqli_real_escape_string($conn, $_POST['sender']);
    $feed = mysqli_real_escape_string($conn, $_POST['feed']);
    $you = mysqli_real_escape_string($conn, $_POST['you']);
    $r_unique_id = rand(time(), 100000000);
    $notification = "Responded to your feed";
        mysqli_query($conn, "INSERT INTO notifications(unique_id, to_id, not_text)
        VALUES ('{$you}','{$sender}','{$notification}')");
    $insert_text = mysqli_query($conn, "INSERT INTO responds (r_unique_id, feed_uid, unique_id, c_unique_id, respond_text)
        VALUES  ({$r_unique_id}, '{$feed}', '{$you}', '{$community}' , '{$respond}')");
    header("location: ../respond/?k-id=$community&ce=$sender&entrypoint=../&fid=$feed");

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