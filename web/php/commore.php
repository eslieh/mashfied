<?php
    session_start();
    include_once("config.php");
    $last_id = $_GET['last_id'];
    $user_id = $_SESSION['unique_id'];
    $com=mysqli_query($conn, "SELECT * FROM communities WHERE id < '{$last_id}' ORDER BY id  DESC LIMIT 10");
    if(mysqli_num_rows($com) > 0){
        include_once("comdata.php");
    }else{
        exit();
    }
?>