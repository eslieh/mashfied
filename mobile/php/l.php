<?php
    session_start();
    include_once "config.php";
    $me = mysqli_real_escape_string($conn, $_POST['me']);
    $mode = "Light-mode";
    mysqli_query($conn, "UPDATE users SET mode = '{$mode}' WHERE unique_id = '{$me}'");
    header("location: ../pages/menu.php?&entrypoint=@username+useridwherjewelisentrypoint");
?>