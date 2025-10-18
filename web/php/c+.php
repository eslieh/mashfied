<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "config.php";
        $c_name = mysqli_real_escape_string($conn ,$_POST["c_name"]);
        $c_description = mysqli_real_escape_string($conn ,$_POST["desc"]);
        $rules = mysqli_real_escape_string($conn ,$_POST["rules"]);
        $uniqe_id = $_SESSION['unique_id'];
        $c_unique_id = rand(time(), 10000000000000000);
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
                        if(move_uploaded_file($tmp_name,"../../sources/profiles/".$new_img_name)){
                            $sql = mysqli_query($conn, "INSERT INTO communities (c_unique_id, c_name, c_description, rules, unique_id, img_url)
                                VALUES ({$c_unique_id}, '{$c_name}', '{$c_description}', '{$rules}', '{$uniqe_id}', '{$new_img_name}')");
                            $s= mysqli_query($conn, "INSERT INTO join_communities (user_id, c_unique_id)
                            VALUES ('{$uniqe_id}','{$c_unique_id}')");
                            header("location: ../community/?k-id=$c_unique_id");
                    
                        }
                    }else{
                        echo "Please upload an image file - jpeg, png, jpg";
                    }
                }

        }
        else{
            echo "error";
        }
    }
?>