<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="../../logo.png" type="image/x-png">
    <link href="../../assets/fonts/css/all.css" rel="stylesheet">
    <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>
<body class="darkmode">
<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../../accounts/m/");
  }
?>
    <?php 
include "../php/alive/config.php"
?>
   <div class="responds">
        <div class="users-lisst">
        <?php
            $con = $_GET['k'];
            $sq = mysqli_query($conn, "SELECT * FROM users WHERE unique_id IN (SELECT user_id  FROM join_communities WHERE c_unique_id = '{$con}' ) ORDER BY user_id  DESC LIMIT 14");
            while($user = mysqli_fetch_assoc($sq)){?>
                <a href="users.php?user_id=<?php echo $user['unique_id']?>&entrypoint=comunes.php">
                <div class="userrrr">
                    <img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="usus">
                    <div class="ingg">
                        <p class="unamed"><?php echo $user['uname']?></p>
                        <p class="prooo"><?php echo $user['knowledge']?></p>
                    </div>
                </div>
                </a>
            <?php
            }
        ?>
        </div>
   </div>
   <div class="headerss">
        <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
        <p class="nott"> Members</p>
    </div>
</body>
</html>
<script src="javascript/videos.js"></script>
<style>
  .headerss {
    display: flex;
    font-size: 25px;
    align-items: center;
    position: fixed;
    background: inherit;
    width: 100%;
    top: 0;
    font-weight: bold;
    padding: 7px;
}
button.backb {
    background: no-repeat;
    border: none;
    font-size: 24px;
    padding: 5px;
    font-weight: 900;
}
a{
    color: inherit;
}
    p.cretate {
    margin: 0px;
    padding: 5%;
    font-size: 27px;
}
img.usus {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 50%;
}
p.unamed {
    font-size: 23px;
    font-weight: 500;
}
p.prooo {
    font-size: 14px;
}
.users-lisst {
    padding: 19px;
}
.userrrr {
    display: flex;
    margin-top: 17px;
}
.ingg {
    margin-left: 1%;
}
.userrrr {
    display: flex;
}
    .cbc{
        display: flex;
    }
    .join {
    display: block;
}
input.join {
    width: 43%;
    font-size: 40px;
    padding: 10px;
    border: none;
    border-radius: 49px;
    color: white;
    background: linear-gradient(319deg, #fe9500, #fe9500ad, #fe95005e);
}
.responds {
    padding: 0%;
    width: 100%;
    position: absolute;
    margin-top: 4vh;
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
    font-size: 18px;
    padding: 5px;
    background: linear-gradient(319deg, #fe9500, #fe9500ad, #fe95005e);
    margin-top: 11px;
    color: white;
    width: 29vw;
    border-radius: 10px;
    border: none;
    margin-left: 5px;
}
</style>
