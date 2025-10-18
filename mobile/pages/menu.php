<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../logo.png" type="image/x-png">
    <link rel="stylesheet" href="style.css">
    <link href="../../assets/fonts/css/all.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>
<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../../accounts/m/");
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
            background: black;
            color: white;
        }
        a{
            color: inherit;
        }
    </style>
   <div class="responds">
        <div class="bvjhv">
        <a href="users.php?user_id=<?php echo $row['unique_id']?>&entrypoint=menu.php" class="profilers">
            <img src="../../sources/profiles/<?php echo $row['p_image']?>" alt="" class="profiler">
        </a>
        <a href="edit.php" class="">
        <div class="eddit">

            <button class="editvjkv">Edit</button>
        </div>
        <i class="fa-duotone fa-lock" ></i>
        </a>
        <?php
            $sq = mysqli_query($conn, "SELECT * FROM communities WHERE unique_id = {$_SESSION['unique_id']}");
            if(mysqli_num_rows($sq) > 0 ){
                ?>
                 <a href="mine.php?entrypoint=menu.php">
                    <div class="app-container">
                        <i class="fa-solid fa-admin"></i>
                        <p class="appname">Manage your communities</p>
                    </div>
                </a>
           <?php }
        ?>
        <a href="comunes.php?entrypoint=menu.php">
            <div class="app-container">
                <i class="fa-solid fa-people-group"></i>
                <p class="appname">Communities</p>
            </div>
        </a>
        <!--<a href="../squad/">
            <div class="app-container">
                <img src="../../backend/sources/like.png" alt="" class="profile">
                <p class="appname">Squad</p>
            </div>
        </a>-->
        <a href="c+.php">
            <div class="app-container">
                <i class="fa-solid fa-plus"></i>
                <p class="appname">Create Community</p>
            </div>
        </a>
        <a href="../squad/create">
            <div class="app-container">
                <i class="fa-solid fa-plus"></i>
                <p class="appname">Create your squad</p>
            </div>
        </a>
            <div class="app-container">
                <?php
                    $mode = $row['mode'];
                    if($mode == "dark-mode"){
                        ?>
                        <form action="../php/l.php" method="post">
                            
                            <input type="text" value="<?php echo $row['unique_id']?>" name="me" hidden>
                            <button class="kk" type="submit"><i class="fa-solid fa-sun"></i> <p class="appname">Light</p></button>
                        </form>
                        
                    <?php
                    }else{
                        ?>
                        <form action="../php/mode.php" method="post">
                            <input type="text" value="<?php echo $row['unique_id']?>" name="me" hidden>
                            <button class="kk" type="submit"><i class="fa-solid fa-moon"></i> <p class="appname">Night</p></button>
                            
                        </form>
                    <?php
                    }
                ?>
                
            </div>
            <a href="../php/logout.php?logout_id=<?php echo $row['unique_id']; ?>" >
            <div class="app-container">
                <i class="fa-solid fa-right-from-bracket"></i>
                <p class="appname">Logout</p>
            </div>
        </a>
        <a href="about.php">
            <div class="app-container">
                <i class="fa-solid fa-circle-info"></i>
                <p class="appname">About</p>
            </div>
        </a>
        <a href="../../mashfied.apk">
            <div class="app-container">
                <img src="../../backend/sources/comun.png" alt="" class="profile">
                <p class="appname">Androud Apk</p>
            </div>
        </a>
        <div class="foote">
            <div class="conten">
                <p class="logo">.</p>
                <p class="mashfied">mashfied</p>
            </div>
            <span class="p">copytight 2023</span>
            <span class="p">victor eslieh production
                all right reserved
            </span>
        </div>
        </div>
        
   </div>
   <div class="header">
        <a href="../"><i class="fa-solid fa-chevron-left"></i></a>
    </div>
</body>
</html>
<style>
form {
    display: flex;
    align-items: center;
}

button.kk {
    border: none;
    background: no-repeat;
    color: inherit;
    display: flex;
    width: 99%;
    align-items: center;
}
input.vodsin {
    font-size: 21px;
    background: no-repeat;
    color: inherit;
    border: none;
}

img.cnover {
    width: 100%;
    min-height: 41vh;
    object-fit: cover;
}
.foote {
    padding: 67px;
}
.responds i {
    font-size: 33px;
    width: 21%;
}
i.mdi.mdi-heart {
    color: red;
}

.app-container:hover {
    background: #0fa9fb78;
}

.app-container {
    width: 100%;
    display: flex;
    font-size: 27px;
    padding: 4px;
    margin-top: 7px;
    align-items: center;
}

p.appname {
    font-size: 19px;
}

img.profile {
    width: 52px;
    object-fit: cover;
    height: 52px;
}
img.profiler {
    width: 29%;
    object-fit: cover;
    max-height: 16vh;
    min-height: 16vh;
    border-radius: 53%;
}
.profilers {
    display: flex;
    width: 100%;
    align-items: center;
    justify-content: center;
}
.eddit{
    display: flex;
    width: 100%;
    align-items: center;
    justify-content: center;
}
button.editvjkv {
    margin: 11px;
    width: 34%;
    height: 32px;
    border-radius: 16px;
    border: none;
    background: #21cbf3;
    font-size: 18px;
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
    font-size: 44px;
    margin-top: -4px;
}
.conten{
    display: flex;
}
.responds {
    padding: 0%;
    width: 100%;
    position: absolute;
    background: linear-gradient(179deg, #2196F3, transparent);
    height: 62%;
}
.bvjhv {
    margin-top: 18vh;
}
.header {
    position: fixed;
    padding: 4px;
    display: flex;
    width: 56px;
    justify-content: start;
    border-radius: 27px;
    height: 56px;
    margin-left: 11px;
    margin-top: 18px;
    background: no-repeat;
    font-size: 34px;
    color: white;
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
