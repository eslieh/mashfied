<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "../../php/config.php";
        $title = mysqli_real_escape_string($conn ,$_POST["c_name"]);
        $bio = mysqli_real_escape_string($conn ,$_POST["bio"]);
        $admin = $_SESSION['unique_id'];
        $squad_id = rand(time(), 100000000);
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
                        if(move_uploaded_file($tmp_name,"../../../sources/squad/".$new_img_name)){
                            $sql = mysqli_query($conn, "INSERT INTO squad (squad_id, title, bio, admin, profile)
                                VALUES ({$squad_id}, '{$title}', '{$bio}', '{$admin}','{$new_img_name}')");
                            $invite_id = rand(time(), 100000000);
                            $sqle = mysqli_query($conn, "INSERT INTO squad_membership (squad_id, unique_id)
                                VALUES ({$squad_id}, '{$admin}')");
                            $msg_id = rand(time(), 100000000);
                            $alert = "Created the squad";
                            $sqle = mysqli_query($conn, "INSERT INTO squadmes (msg_id, unique_id, squad, alart)
                            VALUES ({$msg_id}, '{$admin}', '{$squad_id}', '{$alert}')");
                            $invite_id = rand(time(), 100000000);
                            $insert = mysqli_query($conn, "INSERT INTO invite (invite_id, squad_id, unique_id)
                                VALUES('{$invite_id}', '{$squad_id}', '{$admin}')");
                            header("location: ../about/?sq=$squad_id");
                    
                        }
                    }else{
                        echo "Please upload an image file - jpeg, png, jpg";
                    }
                }

        }else{
            echo "error";
        }
        

    }
?>