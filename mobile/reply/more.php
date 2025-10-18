<?php
    session_start();
    include_once("../php/config.php");
    $last_id = $_GET['last_id'];
    $post = $_GET['post'];
    $s = mysqli_query($conn, "SELECT * FROM responds WHERE feed_uid = '{$post}' AND id < '{$last_id}' ORDER BY id DESC limit 8 ");
        
            
    if(mysqli_num_rows($s) > 0){
        include_once("not-data.php");
    }else{
        exit();
    }
?>