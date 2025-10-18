<?php
    session_start();
    include_once("config.php");
    $last_id = $_GET['last_id'];
    $user_id = $_SESSION['unique_id'];
    $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
    if(mysqli_num_rows($sql) > 0){
    $row = mysqli_fetch_assoc($sql);
    }
    $feeds = mysqli_query($conn, "SELECT * FROM feeds WHERE community IN (SELECT c_unique_id  FROM join_communities WHERE user_id = '{$user_id}' ) AND feed_id < '{$last_id}' ORDER BY datetime  DESC LIMIT 5");
    if(mysqli_num_rows($feeds)< 1){
        echo "No more feeds available";
    }else{
        include_once("feed-data.php");
        exit();
    }
?>
<script src="javascript/videos.js"></script>