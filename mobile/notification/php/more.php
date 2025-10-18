<?php
    session_start();
    include_once("../../php/config.php");
    $last_id = $_GET['last_id'];
    $user_id = $_SESSION['unique_id'];
    $s = mysqli_query($conn, "SELECT * FROM notifications WHERE to_id = '{$_SESSION['unique_id']}' AND not_id < '{$last_id}' ORDER BY date Desc LIMIT 5");
            
    if(mysqli_num_rows($s) > 0){
        include_once("not-data.php");
    }else{
        exit();
    }
?>