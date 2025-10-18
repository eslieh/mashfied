<?php
//$result = mysqli_query($conn, "DELETE FROM likes WHERE feed_uid = {$postid} and unique_id = {$user}");
session_start();
include_once "../../php/config.php";
$unique_id = $_SESSION['unique_id'];
$squad = mysqli_real_escape_string($conn, $_POST['squad']);
$sqlp = mysqli_query($conn, "SELECT * FROM squad_membership WHERE squad_id = {$squad} AND unique_id = {$unique_id}");
if (mysqli_num_rows($sqlp) > 0) {
    $sqls = mysqli_query($conn, "SELECT * FROM squad WHERE squad_id = {$squad}");
    $raw = mysqli_fetch_assoc($sqls);
    $amin = $raw['admin'];
    $not_text = "Left your squad";
    $sql = mysqli_query($conn, "INSERT INTO notifications (unique_id, to_id, not_text, squad_id)
    VALUES ({$unique_id}, '{$amin}', '{$not_text}', '{$squad}')");
    $msg_id = rand(time(), 100000000);
    $alert = "Left";
    $sqle = mysqli_query($conn, "INSERT INTO squadmes (msg_id, unique_id, squad, alart)
    VALUES ({$msg_id}, '{$unique_id}', '{$squad}', '{$alert}')");
    $result = mysqli_query($conn, "DELETE FROM squad_membership WHERE squad_id = '{$squad}' AND unique_id = '{$unique_id}' ");
    echo "fuck";

    header("location: ../about/?sq=$squad");
    
    
}else{
    echo "fuck";
    header("location: ../about/?sq=$squad");
}
?>