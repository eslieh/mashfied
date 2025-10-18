<?php 
    session_start();
    include_once "config.php";
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    if(!empty($email) && !empty($password)){
        if(preg_match('/^[0-9]{10}+$/', $email)){
            $sql = mysqli_query($conn, "SELECT * FROM users WHERE phone = '{$email}'");
            if(mysqli_num_rows($sql) > 0){
                $row = mysqli_fetch_assoc($sql);
                $user_pass = md5($password);
                $enc_pass = $row['password'];
                if($user_pass === $enc_pass){
                    $status = "Active now";
                    $sql2 = mysqli_query($conn, "UPDATE users SET status = '{$status}' WHERE unique_id = {$row['unique_id']}");
                    if($sql2){
                        $_SESSION['unique_id'] = $row['unique_id'];
                        $unique_id = $row['unique_id'];
                        //setcookie ("email",$email ,time()+ (86400 * 30* 30 * 12 ), "/");
	                    //setcookie ("password",$password ,time()+ (86400 * 30* 30 * 12 ), "/");
                        setcookie ("unique_id",$unique_id ,time()+ (86400 * 30* 30 * 12 ), "/");
                        echo "success";
                    }else{
                        echo "Something went wrong. Please try again!";
                    }
                }else{
                    echo "Mobile or Password is Incorrect!";
                }
            }else{
                echo "$email - This mobile not Exist!";
            }
        }else{
            $sql = mysqli_query($conn, "SELECT * FROM users WHERE email = '{$email}'");
            if(mysqli_num_rows($sql) > 0){
                $row = mysqli_fetch_assoc($sql);
                $user_pass = md5($password);
                $enc_pass = $row['password'];
                if($user_pass === $enc_pass){
                    $status = "Active now";
                    $sql2 = mysqli_query($conn, "UPDATE users SET status = '{$status}' WHERE unique_id = {$row['unique_id']}");
                    if($sql2){
                        $_SESSION['unique_id'] = $row['unique_id'];
                        $unique_id = $row['unique_id'];
                        //setcookie ("email",$email ,time()+ (86400 * 30* 30 * 12 ), "/");
	                    //setcookie ("password",$password ,time()+ (86400 * 30* 30 * 12 ), "/");
                        setcookie ("unique_id",$unique_id ,time()+ (86400 * 30* 30 * 12 ), "/");
                        echo "success";
                    }else{
                        echo "Something went wrong. Please try again!";
                    }
                }else{
                    echo "Email or Password is Incorrect!";
                }
            }else{
                echo "$email - This email not Exist!";
            }
        }
    }else{
        echo "All input fields are required!";
    }
?>