<?php
    session_start();
    include_once "config.php";
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $id = mysqli_real_escape_string($conn, $_POST['id']);
        if(isset($_FILES['image'])){
                    $img_name = $_FILES['image']['name'];
                    $img_type = $_FILES['image']['type'];
                    $tmp_name = $_FILES['image']['tmp_name'];
                    
                    $img_explode = explode('.',$img_name);
                    $img_ext = end($img_explode);
    
                    $extensions = ["jpeg", "png", "jpg", "JPEG", "PNG", "JPG"];
                    if(in_array($img_ext, $extensions) === true){
                        $types = ["image/jpeg", "image/jpg", "image/png", "image/PNG"];
                        if(in_array($img_type, $types) === true){
                            $time = time();
                            $new_img_name = $time.$img_name;
                            if(move_uploaded_file($tmp_name,"../../../sources/profiles/".$new_img_name)){
                                $image_query= mysqli_query($conn, "UPDATE users SET p_image = '{$new_img_name}' WHERE unique_id = '{$id}'");
                                $insert_query = mysqli_query($conn, "UPDATE users SET uname = '{$name}' WHERE unique_id = '{$id}' ");
                                
                                $u_id = mysqli_real_escape_string($conn ,$_POST["u_id"]);
                                $prof = mysqli_real_escape_string($conn ,$_POST["profession"]);
                                $bio = mysqli_real_escape_string($conn ,$_POST["bio"]);
                                $sql= mysqli_query($conn, "UPDATE users SET knowledge = '{$prof}' WHERE unique_id = '{$id}'");
                                $bio= mysqli_query($conn, "UPDATE users SET bio = '{$bio}' WHERE unique_id = '{$id}'");
                                $mode = "dark-mode";
                                $bio= mysqli_query($conn, "UPDATE users SET mode = '{$mode}' WHERE unique_id = '{$id}'");
                                header("location: ../../../web/profile/?user_id=$id");
                            }
                        }else{
                            echo "Please upload an image file - jpeg, png, jpg";
                        }
                    }else{
                        echo "Please upload an image file - jpeg, png, jpg";
                    }
                }
?>