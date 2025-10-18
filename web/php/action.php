<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "config.php";
        echo "hello";
        $u_id = mysqli_real_escape_string($conn ,$_POST["u_id"]);
        $prof = mysqli_real_escape_string($conn ,$_POST["profession"]);
        $bio = mysqli_real_escape_string($conn ,$_POST["bio"]);
        $sql= mysqli_query($conn, "UPDATE users SET knowledge = '{$prof}' WHERE unique_id = '{$u_id}'");
        $bio= mysqli_query($conn, "UPDATE users SET bio = '{$bio}' WHERE unique_id = '{$u_id}'");
        $mode = "dark-mode";
        $bio= mysqli_query($conn, "UPDATE users SET mode = '{$mode}' WHERE unique_id = '{$u_id}'");
        header("location: ../pages/users.php?user_id=$u_id");
    }
?>