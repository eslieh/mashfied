<?php
include("../../php/config.php");
session_start();
if (isset($_POST['unliked'])) {
    $postid = $_GET['postid'];
    $result = mysqli_query($conn, "SELECT * FROM feeds WHERE feed_uid=$postid");
    $row = mysqli_fetch_array($result);
    $n = $row['likes'];
    $user = $_SESSION['unique_id'];
    $query = mysqli_query($conn, "SELECT * FROM likes WHERE feed_uid=$postid AND unique_id = $user ");
    if(mysqli_num_rows($query) == 1){
        $result = mysqli_query($conn, "DELETE FROM likes WHERE feed_uid = {$postid} and unique_id = {$user}");
        mysqli_query($conn, "UPDATE feeds SET likes=$n-1 WHERE feed_uid=$postid");
        echo $n-1;
        exit();
    }else{
        echo $n;
        exit();
    }
}
?>
