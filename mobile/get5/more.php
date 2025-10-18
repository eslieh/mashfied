<?php
    session_start();
    include_once("../php/config.php");
    $last_id = $_GET['last_id'];
    $com=mysqli_query($conn, "SELECT * FROM communities WHERE id < '{$last_id }' ORDER BY id  DESC LIMiT 10");       
    if(mysqli_num_rows($com) > 0){
        include_once("../get5/data.php");
    }else{
        exit();
    }
?>