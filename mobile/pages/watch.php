<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>
<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../accounts/m/");
  }
?>
        <?php 
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
        ?>
<body class="<?php echo $row['mode']?>">
    <style>
        body.Light-mode {
            background: white;
        }
        body.dark-mode {
            background: #323233;
            color: white;
        }
    </style>
    
    <?php
    $play = mysqli_query($conn, "SELECT * FROM play WHERE vunique_id = '{$_GET['v']}' ORDER BY date  DESC");
    $v = mysqli_fetch_assoc($play);
                      $uuu = $v["unique_id"];
                      $u = mysqli_query($conn, "SELECT*FROM users WHERE unique_id = '{$uuu}'");
                      $d = mysqli_fetch_assoc($u);
                      $uu = $v["community"];
                      $ui = mysqli_query($conn, "SELECT*FROM communities WHERE c_unique_id = '{$uu}'");
                      $de = mysqli_fetch_assoc($ui);
                    ?>
   <div class="responds">
        <div class="video-player">
            <video src="../../sources/watch/<?php echo $v['video_url']?>" class="player" controls autoplay></video>
        </div>
        <div class="video-info">
            <p class="video-name"><?php echo $v["v_name"]?></p>
            <span class="description"><?php echo $v["v_descrition"] ?></span>
        </div>
        <div class="user-info">
            <img src="../..//sources/profiles/<?php echo $d['p_image']?>" alt="" class="user">
            <div class="namevyfcsx">
            <p class="unamehh"><?php echo $d['uname']?></p>
            <p class="community"><?php echo $de['c_name']?></p>
            </div>
        </div>
   </div>
   <div class="header">
        <a href="../play.php"><i class="mdi mdi-arrow-left"></i></a>
    </div>
</body>
</html>
<style>
p.unamehh {
    font-size: 22px;
}
.namevyfcsx{
    display: block;
}
.user-info {
    display: flex;
    align-items: center;
}
p.video-name {
    font-size: 28px;
}
img.user {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 50%;
}


video.player {
    width: 100%;
}
.responds i {
    font-size: 71px;
    width: 21%;
}
i.mdi.mdi-heart {
    color: red;
}
div#add {
    display: flex;
    align-items: center;
    font-size: 28px;
    border-radius: 44px;
    margin-top: 5px;
    border: 4px solid #1b5ded;
    padding-left: 16px;
}
.app-container:hover {
    background: #0fa9fb78;
}
.app-container#add{
    width: 100%;
    display: flex;
    align-items: center;
    font-size: 27px;
    padding: 4px;
    border-radius: 44px;
    margin-top: 7px;
}
.app-container {
    width: 100%;
    display: block;
    align-items: center;
    font-size: 27px;
    padding: 4px;
    border-radius: 44px;
    margin-top: 7px;
}
p.appname {
    margin-left: 11px;
    font-size: 30px;
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    width: fit-content;
    color: white;
    padding: 8px;
    margin-top: -66px;
    position: absolute;
    border-radius: 40px;
}
img.profile {
    width: 100%;
    height: 44vh;
    object-fit: cover;
}
    .logooo {
    display: flex;
    padding: 15%;
    background: #2f2f74;
    color: white;
}
p.logo {
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    width: 46px;
    color: transparent;
    padding: 14px;
    border-radius: 42px 42px 8px 42px;
    height: 46px;
}
p.mashfied {
    font-size: 40px;
}
.conten{
    display: flex;
}
.responds {
    padding: 0%;
    width: 100%;
    position: absolute;
}
.header {
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    position: fixed;
    padding: 4px;
    display: flex;
    width: 56px;
    justify-content: start;
    border-radius: 27px;
    height: 56px;
    margin-left: 11px;
    margin-top: 18px;
}
i.mdi.mdi-arrow-left {
    font-size: 42px;
    color: white;
}
img.cover {
    width: 100%;
    max-height: 34vh;
    object-fit: cover;
    border-radius: 22px;
}
p.comun {
    font-size: 30px;
    font-weight: bold;
    background: linear-gradient(159deg, #0014ff, #16fbf2);
    width: fit-content;
    color: white;
    padding: 12px;
    border-radius: 33px;
}
p.description {
    font-size: 21px;
    margin-top: 10px;
    padding: 5px;
}
.community-population {
    display: flex;
    justify-content: space-evenly;
}
.container i {
    font-size: 42px;
}
.container {
    display: flex;
    align-items: center;
}
p.i {
    font-size: 21px;
}
span.i {
    font-size: 17px;
    font-weight: bolder;
}
button.join {
    font-size: 38px;
    padding: 8px;
    background: linear-gradient(319deg, #fe9500, #fe9500ad, #fe95005e);
    margin-top: 11px;
    color: white;
    width: 35%;
    border-radius: 39px;
    border: none;
}
</style>
