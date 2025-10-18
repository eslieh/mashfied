<?php
include("../../php/config.php");
session_start();
if (isset($_POST['liked'])) {
    $postid = $_GET['postid'];
    $users = $_GET['user'];
    $result = mysqli_query($conn, "SELECT * FROM feeds WHERE feed_uid=$postid");
    $row = mysqli_fetch_array($result);
    $n = $row['likes'];
    $me = $_SESSION['unique_id'];
    $query = mysqli_query($conn, "SELECT * FROM likes WHERE feed_uid=$postid AND unique_id = $me ");
    if(mysqli_num_rows($query) == 1){
        echo $n;
        exit();
    }else{
        mysqli_query($conn, "INSERT INTO likes (feed_uid, unique_id) 
        VALUES ('{$postid}','{$me}')");
        $notification = "Liked your feed";
        mysqli_query($conn, "INSERT INTO notifications(unique_id, to_id, not_text, feed_id)
        VALUES ('{$me}','{$users}','{$notification}','{$postid}')");
        mysqli_query($conn, "UPDATE feeds SET likes=$n+1 WHERE feed_uid=$postid");
        echo $n+1;
        }
    }
    
    
?>
