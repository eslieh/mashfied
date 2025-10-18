<?php
    session_start();
    include_once "config.php";
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $cpassword = mysqli_real_escape_string($conn, $_POST['cpassword']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    if($cpassword == $password){
        if( !empty($email) && !empty($password)){
            if(filter_var($email, FILTER_VALIDATE_EMAIL)){
                $sql = mysqli_query($conn, "SELECT * FROM users WHERE email = '{$email}'");
                if(mysqli_num_rows($sql) > 0){
                    echo "$email - This email already exist!";
                }else{
                    $ran_id = rand(time(), 100000000);
                    $mode = "Light-mode";
                    $encrypt_pass = md5($password);
                    $insert_query = mysqli_query($conn, "INSERT INTO users (unique_id, email, password, mode)
                    VALUES ({$ran_id}, '{$email}', '{$encrypt_pass}', '{$mode}')");
                    if($insert_query){
                        $select_sql2 = mysqli_query($conn, "SELECT * FROM users WHERE email = '{$email}'");
                        if(mysqli_num_rows($select_sql2) > 0){
                            $result = mysqli_fetch_assoc($select_sql2);
                            $_SESSION['unique_id'] = $result['unique_id'];
                            $unique_id = $result['unique_id'];
                            setcookie ("unique_id",$unique_id ,time()+ (86400 * 30* 30 * 12 ), "/");
                            echo "success";
                        }else{
                            echo "This email address not Exist!";
                        }
                    }else{
                        echo "Something went wrong. Please try again!";
                    }
                }
            }elseif(preg_match('/^[0-9]{10}+$/', $email)){
                $sql = mysqli_query($conn, "SELECT * FROM users WHERE phone = '{$email}'");
                if(mysqli_num_rows($sql) > 0){
                    echo "$email - This Phone already exist!";
                }else{
                    $ran_id = rand(time(), 100000000);
                    $mode = "Light-mode";
                    $encrypt_pass = md5($password);
                    $insert_query = mysqli_query($conn, "INSERT INTO users (unique_id, phone, password , mode)
                    VALUES ({$ran_id}, '{$email}', '{$encrypt_pass}' , '{$mode}')");
                    if($insert_query){
                        $select_sql2 = mysqli_query($conn, "SELECT * FROM users WHERE phone = '{$email}'");
                        if(mysqli_num_rows($select_sql2) > 0){
                            $result = mysqli_fetch_assoc($select_sql2);
                            $_SESSION['unique_id'] = $result['unique_id'];
                            $unique_id = $result['unique_id'];
                            setcookie ("unique_id",$unique_id ,time()+ (86400 * 30* 30 * 12 ), "/");echo "success";
                        }else{
                            echo "This phone address not Exist!";
                        }
                    }else{
                        echo "Something went wrong. Please try again!";
                    }
                }
            }
            else{
                echo "$email is a valid email or phone";
            }
        }else{
            echo "All input fields are required!";
        }
    }else{
        echo "the passwords do not match";
    }
    
?>