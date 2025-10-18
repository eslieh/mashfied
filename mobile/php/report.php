<?php
    session_start();
        include_once "config.php";
        $reporter = mysqli_real_escape_string($conn ,$_POST["reporter"]);
        $reported = mysqli_real_escape_string($conn ,$_POST["reported"]);
        $statement = mysqli_real_escape_string($conn ,$_POST["statement"]);
        $from = mysqli_real_escape_string($conn ,$_POST["from"]);
        $subjec = mysqli_real_escape_string($conn ,$_POST["subject"]);
        $subject2 = mysqli_real_escape_string($conn ,$_POST["subject2"]);
        $report_id = rand(time(), 100000000);
        $sql = mysqli_query($conn, "INSERT INTO reports (report_id, reported, reporter, statement)
        VALUES ('{$report_id}', '{$reported}', '{$reporter}', '{$statement}')");
        //$subjec = "A user has posted complaines about your respond to a feed on a community you follow, please take care or your account will black listed";
       // $insert = mysqli_query($conn, "INSERT INTO notifications (unique_id, link, not_text)
        //VALUES ('{$reported}', '{$from}', '{$subjec}'");
        //$subjess = "Your statement has been recieved, the admin will duscuss the action and of the respondent, Thank you for your contribution";
        $sql3 = mysqli_query($conn, "INSERT INTO notifications (unique_id, to_id, not_text, link)
        VALUES ('{$reporter}', '{$reporter}', '{$subjec}', '{$from}')");
        $sql4 = mysqli_query($conn, "INSERT INTO notifications (unique_id, to_id, not_text, link)
        VALUES ('{$reported}', '{$reporter}', '{$subject2}', '{$from}')");

        header("location: ../pages/notification.php");
?>