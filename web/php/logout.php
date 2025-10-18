<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "config.php";
        $logout_id = mysqli_real_escape_string($conn, $_GET['logout_id']);
        if(isset($logout_id)){
            $status = "Offline now";
            $sql = mysqli_query($conn, "UPDATE users SET status = '{$status}' WHERE unique_id={$_SESSION['unique_id']}");
            if($sql){
                setcookie("unique_id", "", time()+ (86400 * 30* 30 * 12 ), "/");
                session_unset();
                session_destroy();
                header("location: ../../");
            }
        }else{
            header("location: ../../");
        }
    }else{  
        header("location: ../../");
    }
?>