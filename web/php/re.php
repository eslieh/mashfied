<?php
    session_start();
    include_once "config.php";

    $community = mysqli_real_escape_string($conn, $_POST['community']);
    $respond = mysqli_real_escape_string($conn, $_POST['text']);
    $feed = mysqli_real_escape_string($conn, $_POST['feed']);
    $you = mysqli_real_escape_string($conn, $_POST['you']);
    $r_unique_id = rand(time(), 100000000);
    $insert_text = mysqli_query($conn, "INSERT INTO responds (r_unique_id, feed_uid, unique_id, c_unique_id, respond_text)
        VALUES  ({$r_unique_id}, '{$feed}', '{$you}', '{$community}' , '{$respond}')");
    echo "error";
?>