<!DOCTYPE html>
<html lang="en">
<?php
    session_start();
    include_once("../../php/config.php");
    $sq = mysqli_query($conn, "SELECT * FROM communities WHERE c_unique_id = '{$_GET['k-id']}' AND unique_id = {$_SESSION['unique_id']} ");
    $comm = mysqli_fetch_assoc($sq);
    $sql = mysqli_query($conn,  "SELECT *FROM users WHERE unique_id  = {$_SESSION['unique_id']}");
    $row = mysqli_fetch_assoc($sql);
    $community = $comm["c_unique_id"];
?>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin @<?php echo $comm['c_name']?></title>
</head>
<body class="<?php echo $row['mode']?>">
    <div class="infoo">
        <img src="../../../sources/profiles/<?php echo $comm['img_url']?>" alt="" class="pr">
    </div>
    <div class="">
        
        <div class="containers">
            <p class="header">Members</p>
            <?php 
                $m = mysqli_query($conn, "SELECT * FROM join_communities where c_unique_id  = {$community} ");
                $mo = mysqli_num_rows($m);
            ?>
            <span class="b"><?php echo $mo ?> +</span>
        </div>
        <div class="containers">
            <p class="header">Feed</p>
            <?php 
                $f = mysqli_query($conn, "SELECT * FROM feeds where community  = {$community} ");
                $fe = mysqli_num_rows($f);
            ?>
            <span class="b"><?php echo $fe?> +</span>
        </div>
        <div class="containers">
            <p class="header">Responds</p>
            <?php 
                $r = mysqli_query($conn, "SELECT * FROM responds where c_unique_id  = {$community} ");
                $re = mysqli_num_rows($r);
            ?>
            
            <span class="b"><?php echo $re ?> +</span>
        </div>
        <div class="containers">
            <p class="header">Videos</p>
            <?php 
                $p = mysqli_query($conn, "SELECT * FROM play where community  = {$community} ");
                $pl = mysqli_num_rows($p);
            ?>
            <span class="b"><?php echo $pl?> + </span>
        </div>
    </div>
    <div class="activity" id="v">
        <div class="label">Edit your community info</div>
        <form action="settings/name.php" method="post">
            <p class="l">community name</p>
            <input type="text" name="community" value="<?php echo $comm['c_unique_id']?>" hidden>
            <textarea name="name" id="" cols="30" rows="1"><?php echo $comm['c_name'] ?></textarea>
            <button type="submit">Save</button>
        </form>
        <form action="settings/desc.php" method="post">
            <p class="l">description</p>
            <input type="text" name="community" value="<?php echo $comm['c_unique_id']?>" hidden>
            <textarea name="name" id="" cols="30" rows="3"><?php echo $comm['c_description'] ?></textarea>
            <button type="submit">Save</button>
        </form>
        <form action="settings/rules.php" method="post">
            <p class="l">rules</p>
            <input type="text" name="community" value="<?php echo $comm['c_unique_id']?>" hidden>
            <textarea name="name" id="" cols="30" rows="5"><?php echo $comm['rules'] ?></textarea>
            <button type="submit">Save</button>
        </form>
    </div>
</body>
</html>