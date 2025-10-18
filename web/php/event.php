<?php
    session_start();
    include_once "config.php";
    $text = mysqli_real_escape_string($conn, $_POST['text']);
    $unique_id = mysqli_real_escape_string($conn, $_POST['unique_id']);
    $community = mysqli_real_escape_string($conn, $_POST['community']);
    $event_date = mysqli_real_escape_string($conn, $_POST['date']);
    $event_name = mysqli_real_escape_string($conn, $_POST['event_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $feed_uid = rand(time(), 100000000);
    $event_id = rand(time(), 10000000);
    $insert_text = mysqli_query($conn, "INSERT INTO feeds (feed_uid, unique_id, community, eventname, event_date, event_id, location, description)
        VALUES  ({$feed_uid}, '{$unique_id}', '{$community}' , '{$event_name}' , '{$event_date}' ,'{$event_id}' , '{$location}' , '{$description}'  )");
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
                if(move_uploaded_file($tmp_name,"../../sources/feeds/".$new_img_name)){
                    $insert_query = mysqli_query($conn, "UPDATE feeds SET feed_img_url = '{$new_img_name}' WHERE feed_uid = '{$feed_uid}' ");
                    header("location:  ../");
                }
            }else{
                echo "Please upload an image file - jpeg, png, jpg";
            }
        }
        elseif(in_array($img_ext, $v_extensions) === true){
            $types = ["video/mp4", "video/mkv"];
            if(in_array($img_type, $types) === true){
                $time = time();
                $new_img_name = $time.$img_name;
                if(move_uploaded_file($tmp_name,"../../sources/feeds/".$new_img_name)){
                    $insert_query = mysqli_query($conn, "UPDATE feeds SET feed_video_url = '{$new_img_name}' WHERE feed_uid = '{$feed_uid}' ");
                    header("location:  ../");
                }
            }else{
                echo "Please upload an image file - jpeg, png, jpg";
            }
        }
    }else{
        header("location:  ../");
    }header("location:  ../");
?>