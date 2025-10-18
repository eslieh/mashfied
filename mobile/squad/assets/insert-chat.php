<?php 
    session_start();
	include_once "../../php/config.php";
	$unique_id = $_SESSION['unique_id'];
	$squad = mysqli_real_escape_string($conn, $_POST['squad']);
	$message = mysqli_real_escape_string($conn, $_POST['message']);
    $msg_id = rand(time(), 100000000);
    $sql = mysqli_query($conn, "INSERT INTO squadmes (msg_id, unique_id, squad, messeage)
    VALUES ({$msg_id}, {$unique_id}, '{$squad}', '{$message}') ") or die() ;
    
?>
