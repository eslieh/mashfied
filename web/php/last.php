<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "config.php";
        $unique_id = mysqli_real_escape_string($conn ,$_POST["unique_id"]);
        $last_id = mysqli_real_escape_string($conn ,$_POST["last_id"]);
        $user_id = $_SESSION['unique_id'];
        $sql= mysqli_query($conn, "INSERT INTO lastmess (unique_id, user_id, last_id)
                            VALUES ('{$unique_id}','{$user_id}' ,'{$last_id}')");
        header("location: ../messages.php");
    }
?>