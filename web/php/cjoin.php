<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "config.php";
        $user = mysqli_real_escape_string($conn ,$_POST["user"]);
        $community = mysqli_real_escape_string($conn ,$_POST["community"]);
        $sql= mysqli_query($conn, "INSERT INTO join_communities (user_id, c_unique_id)
                            VALUES ('{$user}','{$community}')");
        header("location: ../community/?k-id=$community");
    }
?>