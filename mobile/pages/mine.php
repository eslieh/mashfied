<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="../../logo.png" type="image/x-png">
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
            <?php 
include "../php/alive/config.php"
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
    
   <div class="responds">
        <!--<a href="c+.php">
            <div class="app-containere" id="add">
                <i class="mdi mdi-plus-circle"></i>
                <p class="appnme">Create a comunity</p>
            </div>
        </a>-->
        <div class="comunes-list">
        <?php
            $com=mysqli_query($conn, "SELECT *FROM communities WHERE unique_id = '{$_SESSION['unique_id']}'ORDER BY id  DESC");
            while($raw = mysqli_fetch_assoc($com)){
                ?>
                <a href="admin/?k-id=<?php echo $raw['c_unique_id']?>&entrypoint=mine.php"><div class="app-container">
                    <img src="../../sources/profiles/<?php echo $raw['img_url']?>" alt="" class="profile">
                    <div class="community">
                        <p class="asppname"><?php echo $raw['c_name']?></p>
                        <div class="famer">
                        <?php
                        $sqlo = mysqli_query($conn, "SELECT* FROM join_communities WHERE c_unique_id = '{$raw['c_unique_id']}'");
                        $co = mysqli_num_rows($sqlo);
                        $sqlp = mysqli_query($conn, "SELECT* FROM feeds WHERE community = '{$raw['c_unique_id']}'");
                        $io = mysqli_num_rows($sqlp);
                        ?>
                        <span class="members"><?php echo $co?>+ Members</span>
                        <span class="fee"><?php echo $io?>+ Feeds</span>
                        
                    </div>
                    </div>
                    
                </div></a>
            <?php
            }
        ?>
        </div>
   </div>
   <div class="header">
        <a href="menu.php"><i class="mdi mdi-arrow-left"></i></a>
    </div>
    <div class="headers">
        <a href="../search.php"><img src="../../backend/sources/search.png" alt="" class="search"></a>
    </div>
</body>
</html>
<style>
a{
    color: inherit;
}
.logooos {
    background: #8080803b;
    display: flex;
    align-items: center;
    padding: 45px;
    font-size: 25px;
    color: inherit;
}
img.s {
    width: 79px;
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
    display: flex;
    align-items: center;
    font-size: 17px;
    padding: 4px;
    border-radius: 44px;
    margin-top: 7px;
    font-weight: 600;
}
.community {
    padding: 11px;
    display: block;
    height: 16vh;
}

p.appname {
    font-size: 30px;
    width: 98%;
    border-radius: 20px;
    color: white;
    background: linear-gradient(1deg, #121212, transparent);
    padding: 8px;
    margin-top: -66px;
    position: absolute;
}
img.profile {
    width: 57%;
    border-radius: 19px;
    height: 16vh;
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
img.search {
    width: 43px;
    height: 43px;
    object-fit: cover;
}
.headers {
    position: fixed;
    padding: 4px;
    background: no-repeat;
    display: flex;
    width: 51px;
    justify-content: start;
    top: 2vh;
    border-radius: 27px;
    height: 56px;
    right: 5%;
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
    width: fit-content;
    color: inherit;
    padding: 9px;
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
