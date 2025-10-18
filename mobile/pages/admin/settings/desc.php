<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "../../../php/config.php";
        $community = mysqli_real_escape_string($conn, $_POST['community']);
        $decs = mysqli_real_escape_string($conn, $_POST['name']);
        $sql= mysqli_query($conn, "UPDATE communities SET c_description = '{$decs}' WHERE c_unique_id = '{$community}'");
        header("location: ../?k-id=$community&entrypoint=mine.php");
    }
?>