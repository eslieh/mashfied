<?php
session_start();
include("config.php");
$vic = $_SESSION['unique_id'];
$q = mysqli_query($conn, "SELECT * FROM lastmess WHERE user_id = '{$_SESSION['unique_id']}' ORDER BY l_id DESC");
            //$resu = mysqli_fetch_assoc($e);
//$e = mysqli_query($conn, "SELECT * FROM lastmess WHERE unique_id = '{$me}' ORDER BY l_id DESC");
if(mysqli_num_rows($q) > 0){
    $resull = mysqli_fetch_assoc($q);
    $last = $resull['last_id'];
    $a = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$vic}' AND msg_id > '{$last}' ORDER BY msg_id DESC");
    if(mysqli_num_rows($a) > 0){
        ?>
        <p class="conhc"><?php echo mysqli_num_rows($a)?></p>
        <?php

    }
}else{
    
}
?>