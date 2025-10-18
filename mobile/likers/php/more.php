<?php
    session_start();
    include_once("../../php/config.php");
    $last_id = $_GET['last_id'];
    $feed = $_GET['feed_uid'];
    $s = mysqli_query($conn, "SELECT * FROM likes WHERE feed_uid = '{$feed}'  AND id < '{$last_id}' ORDER BY id Desc LIMIT 5");
            
    if(mysqli_num_rows($s) > 0){
        include_once("not-data.php");
    }else{
        exit();
    }
?>