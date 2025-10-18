<?php
//$result = mysqli_query($conn, "DELETE FROM likes WHERE feed_uid = {$postid} and unique_id = {$user}");
session_start();
include_once "config.php";
$unique_id = $_SESSION['unique_id'];
$com = mysqli_real_escape_string($conn, $_POST['com']);
$result = mysqli_query($conn, "DELETE FROM join_communities WHERE c_unique_id = '{$com}' AND user_id = '{$unique_id}' ");
header("location: ../pages/communities.php?k-id=$com");
?>