<?php
session_start();
include("config.php");
$me = $_SESSION['unique_id'];
$e = mysqli_query($conn, "SELECT * FROM lastmess WHERE unique_id = '{$me}' ORDER BY l_id DESC");
if(mysqli_num_rows($e) > 0){
    $resu = mysqli_fetch_assoc($e);
    $lm = $resu['last_id'];
    //echo $sender;
    $r = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$me}' AND msg_id > '{$lm}' ORDER BY msg_id asc");
    if(mysqli_num_rows($r) > 0){
        ?>
        <p class="conhc"></p>
        <?php

    }
}else{
    
}
?>