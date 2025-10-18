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
    $me = $_SESSION['unique_id'];
    $sqlq = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$me}");
    if(mysqli_num_rows($sqlq) > 0){
        $my = mysqli_fetch_assoc($sqlq);
    }
    $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
    $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_GET['user_id']}");
    if(mysqli_num_rows($sql) > 0){
        $row = mysqli_fetch_assoc($sql);
    }else{
        header("location: ../");
    }
        ?>
<body class="<?php echo $my['mode']?>">
    <style>
        body.Light-mode {
            background: white;
        }
        body.dark-mode {
            background:black;
            color: white;
        }
    </style>
   <div class="responds">
        <div class="cover">
        <?php
                if($row['c_image'] > 0){
                    ?>
                    <img src="../../sources/profiles/<?php echo $row['c_image']?>"  alt="" class="cover">
                    <?php
                }else{
                    ?>
                    <img src="../ad.png"  alt="" class="cover">
                    <?php
                }
            ?>
        </div>
        <div class="a-im">
            <img src="../../sources/profiles/<?php echo $row['p_image']?>" alt="" class="pro">
            <div class="userss">
            <p class="uname">
            <?php 
            $user = $row['unique_id'];
            $me = $_SESSION['unique_id'];
                echo $row['uname'];
           
            ?></p>
            <div class="join">
            <?php
                if($user == $me){?>
                   <a href="edit.php"><button class="join"><i class="mdi mdi-settings"></i><p class="n"> edit profile</p></button></a>
                <?php
                }else{
                    ?>
                    <!--<button class="join"><i class="mdi mdi-heart"></i><p class="n">like</p></button>-->
                    <a href="../direct/?user_id=<?php echo $row['unique_id'] ?>&entrypoint=../messages.php"><button class="join"><i class="mdi mdi-message-text-outline"></i><p class="n">Message</p></button></a>
                <?php
                }
            ?>
                                
        </div>
            </div>
            
        </div>
        <div class="description">
            <p class="descriptions"><?php echo $row['knowledge']?></p>
        </div>
        
        <div class="description">
            <p class="descriptions">
            <?php

// The Regular Expression filter
            $reg_exUrl = "/(http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/";

            // The Text you want to filter for urls
            $text = $row['bio'];

            // Check if there is a url in the text
            if(preg_match($reg_exUrl, $text, $url)) {

                // make the urls hyper links
                echo preg_replace($reg_exUrl, "<a href='{$url[0]}' target='_blank'>{$url[0]}</a> ", $text);

            } else {

                // if no urls in the text just return the text
                echo $text;

            }
            ?>
            </p>
        </div>
        <div class="lass">
                <a href="../posts/?user_id=<?php echo $row['unique_id']?> " class="href"><button class="join">Posts</button></a>
        </div>
        
   </div>
   
   <style>
    .description a{
        color: #00d0ff; 
    }
   </style>
   <div class="header">
    <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
    </div>
    <?php 
include "../php/alive/config.php"
?>
</body>
</html>
<style>
.lass {
    width: 100%;
    justify-content: center;
    align-items: po;
    position: absolute;
    align-items: center;
    display: flex;
    padding: 7%;
}
.feeds {
    position: absolute;
    margin: 15% 1% 1% 1%;
}
img.feed {
    width: 100%;
    height: 100%;
    border-radius: 22px;
}
video.feed {
    width: 100%;
    height: 100%;
    border-radius: 22px;
}
.feed-text {
    background: linear-gradient(45deg, #308edfd4, #aa3fe9e3);
    width: 100%;
    color: white;
    font-size: 22px;
    padding: 10px;
    border-radius: 18px 18px 18px 12px;
}
img.cender {
    width: 75px;
    object-fit: cover;
    height: 75px;
    border-radius: 50%;
}
.sender {
    display: flex;
    align-items: center;
    margin-top: 5px;
    margin-bottom: 12px;
}
p.uname {
    font-size: 32px;
    margin-top: 0%;
    font-weight: 600;
}
.names{
    display: block;
}
span.names {
    margin-left: 7px;
    background: black;
    color: white;
    width: fit-content;
    padding: 4px;
    border-radius: 14px;
}
button.respond {
    background: #fe9500;
    padding: 11px;
    font-size: 23px;
    padding-left: 17px;
    border: none;
    border-radius: 26px;
    padding-right: 17px;
}
img.answer {
    width: 46px;
    height: 46px;
    border-radius: 27px;
    object-fit: cover;
}
.answerplate {
    display: flex;
    margin-top: 2px;
    align-items: flex-end;
    justify-content: flex-end;
}
p.answers {
    background: linear-gradient(45deg, #308edfd4, #aa3fe9e3);
    border-radius: 20px;
    padding: 10px;
    max-width: 82%;
    color: white;
    font-size: 19px;
}
.f {
    padding-bottom: 18px;
    margin-top: 11px;
    border-bottom: 2px solid #998bff;
}

img.pro {
    width: 85px;
    border-radius: 50%;
    height: 85px;
    object-fit: cover;
    margin-top: 1%;
    margin-left: 3%;
}


.profesion {
    margin-top: 2%;
}
span.preofesion {
    background: #12d0f6;
    padding: 5px 13px 5px 13px;
    font-size: 22px;
    border-radius: 22px;
}
.responds {
    padding: 0%;
    width: 100%;
    position: absolute;
}
.a-im {
    display: flex;
    background: linear-gradient(358deg, white, transparent);
    margin-top: -26vh;
    position: absolute;
    height: 26vh;
    width: 100%;
    padding-top: 10vh;
}
.dark-mode .a-im {
    display: flex;
    background: linear-gradient(358deg, black, transparent);
    margin-top: -26vh;
    position: absolute;
    height: 26vh;
    width: 100%;
    padding-top: 10vh;
}
p.uname {
    font-size: 25px;
    margin-top: 0%;
    font-weight: 600;
}
.header {
    background: transparent;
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
button.backb {
    border: none;
    background: no-repeat;
    color: white;
    font-size: 24px;
}
i.mdi.mdi-arrow-left {
    font-size: 42px;
    color: white;
}
img.cover {
    width: 100%;
    max-height: 56vh;
    object-fit: cover;
    height: 50vh;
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
p.descriptions {
    font-size: 15px;
}

.description {
    margin: 7px;
    padding: 12px;
    border-radius: 19px;
}


p.namee {
    font-size: 18px;
    font-weight: 600;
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
    font-size: 16px;
    background: linear-gradient(53deg, #0b6dff, #1bffffad);
    color: white;
    width: fit-content;
    border-radius: 23px;
    padding: 8px 21px 8px 19px;
    display: flex;
    border: none;
}


.join {
    display: flex;
    align-items: center;
    justify-content: space-around;
}
</style>
