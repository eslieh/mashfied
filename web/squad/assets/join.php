<?php
    session_start();
	include_once "../../php/config.php";
	$unique_id = $_SESSION['unique_id'];
	$squad = mysqli_real_escape_string($conn, $_POST['squad']);
    $sqlp = mysqli_query($conn, "SELECT * FROM squad_membership WHERE squad_id = {$squad} AND unique_id = {$unique_id}");
    if (mysqli_num_rows($sqlp) > 0) {
        header("location: ../about/sq=$squad");
    }else{
        $sqle = mysqli_query($conn, "INSERT INTO squad_membership (squad_id, unique_id)
            VALUES ({$squad}, '{$unique_id}')");
        $sqls = mysqli_query($conn, "SELECT * FROM squad WHERE squad_id = {$squad}");
        $raw = mysqli_fetch_assoc($sqls);
        $amin = $raw['admin'];
        $not_text = "Joined your squad following your invite link";
        $sql = mysqli_query($conn, "INSERT INTO notifications (unique_id, to_id, not_text, squad_id)
        VALUES ({$unique_id}, '{$amin}', '{$not_text}', '{$squad}')");
        echo "cool";
        $msg_id = rand(time(), 100000000);
        $alert = "Joined";
        $sqle = mysqli_query($conn, "INSERT INTO squadmes (msg_id, unique_id, squad, alart)
            VALUES ({$msg_id}, '{$unique_id}', '{$squad}', '{$alert}')");
        header("location: ../about.php?sq=$squad");
    }
    
    
    
    
    
?>