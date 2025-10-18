<?php
        session_start();
        include("config.php");
        $sqll = mysqli_query($conn, "SELECT * FROM users  WHERE unique_id = '{$_SESSION['unique_id']}'");
        $rows = mysqli_fetch_assoc($sqll);
        $last = $rows['lastnotid'];
        $s = mysqli_query($conn, "SELECT * FROM notifications WHERE to_id = '{$_SESSION['unique_id']}' AND not_id > '{$last}' ORDER BY not_id Desc");
        $count = mysqli_num_rows($s);
        ?>
        <?php
        if($count > 0){
            ?>
            <p class="conhc"><?php echo $count ?></p>
        <?php
        }
    ?>