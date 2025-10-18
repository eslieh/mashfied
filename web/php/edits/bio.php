<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "../config.php";
        $bio = mysqli_real_escape_string($conn, $_POST['bio']);
        $unique_id = $_SESSION['unique_id'];
        $sql= mysqli_query($conn, "UPDATE users SET bio = '{$bio}' WHERE unique_id = '{$unique_id}'");
        header("location: ../../profile/edit.php");
    }
?>