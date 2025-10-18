<?php
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "config.php";
        
        $user = mysqli_real_escape_string($conn ,$_POST["user"]);
        $community = mysqli_real_escape_string($conn ,$_POST["community"]);
        $admin = mysqli_real_escape_string($conn ,$_POST["admin"]);
        $sql= mysqli_query($conn, "INSERT INTO join_communities (user_id, c_unique_id)
                            VALUES ('{$user}','{$community}')");
        $sq = mysqli_query($conn, "SELECT * FROM join_communities WHERE c_unique_id = '{$community}'");
        $coun = mysqli_num_rows($sq);
        $notification = "Joined your community";
        mysqli_query($conn, "INSERT INTO notifications(unique_id, to_id, not_text)
        VALUES ('{$user}','{$admin}','{$notification}')");
    
        header("location: ../pages/communities.php?k-id= $community  &entrypoint=comunes.php");
    }
?>