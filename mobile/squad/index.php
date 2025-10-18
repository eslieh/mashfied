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
    <title>squad | mashfied</title>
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
          $user_id = $row['unique_id'];
          }
        ?>
<body class="dark-mode ">
    
<title>Squads · mashfied</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  text-decoration: none;
  font-family: 'Poppins', sans-serif;
}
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
        <img src="ad.png" alt="" class="kjsdk">
        <div class="squadss">
            <span class="cjchd">Squads</span>
            <div class="jkk">
            
            <?php
                $sq = mysqli_query($conn, "SELECT * FROM squad WHERE squad_id IN (SELECT squad_id  FROM squad_membership WHERE unique_id = '{$user_id}' ) ORDER BY sid DESC");
                if(mysqli_num_rows($sq) > 0){
                    while($squad = mysqli_fetch_assoc($sq)){
                        ?>
                        <div class="container">
                                <a href="about/?sq=<?php echo $squad['squad_id']?>">
                                    <div class="profile">
                                        <img src="../../sources/squad/<?php echo $squad['profile']?>" alt="" class="profile">
                                    </div>
                                </a>
                                <a href="direct/?sq=<?php echo $squad['squad_id']?>">
                                    <div class="ifooo">
                                        <div class="sname">
                                            <p class="saa"><?php echo $squad['title']?></p>
                                        </div>
                                        <div class="listss">
                                            <p class="ccc">
                                            <?php

                                             $sqll = mysqli_query($conn, "SELECT * FROM squad_membership WHERE squad_id = '{$squad['squad_id']}' ORDER BY dates DESC");
                                             
                                             while($user = mysqli_fetch_assoc($sqll)){
                                                $st = $user['unique_id'];
                                                $sw = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = '{$st}'");
                                                $user = mysqli_fetch_assoc($sw);

                                                if($user['unique_id'] == $_SESSION['unique_id']){
                                                    
                                                }else{
                                                    echo $user['uname'];
                                                    echo ",";
                                                }
                                                
                                             }
                                             $count = mysqli_num_rows($sqll);
                                             $calcc = $count - 3 ;
                                             if($calcc == 0){
                                                echo "and You";
                                             }elseif($calcc == 1){
                                                echo "You";
                                                echo " and ";
                                                echo $calcc;
                                                echo " Other";
                                             }else{
                                                echo "You";
                                                echo " and ";
                                                echo $calcc;
                                                echo " Others";
                                             }
                                             
                                            ?>
                                            </p>
                                        </div>
                                    </div>
                                </a>
                        </div>
                  <?php
                    }
                }
            ?>
                
                </div>
            
    </div>
    </div>
    <div class="headerss">
        <a href="../" class=""><i class="mdi mdi-arrow-left"></i></a>
    </div>
</body>
</html>
<style>
.lastmess {
    margin-left: 19px;
}
.responds {
    position: absolute;
    width: 100%;
    padding: 0%;
}
img.hv {
    width: 37px;
}

span.cjchd {
    position: absolute;
    margin-top: -20%;
    font-size: 48px;
    font-weight: 600;
}
.squadss {
    background: linear-gradient(360deg, black, transparent);
    position: absolute;
    width: 100%;
    height: 53vh;
    padding-top: 34vh;
    margin-top: -53vh;
    padding-left: 7px;
}
.jkk {
    position: absolute;
    height: fit-content;
}
.headerss {
    display: flex;
    font-size: 29px;
    align-items: center;
    position: fixed;
    width: 100%;
    top: 0;
    font-weight: bold;
    padding: 7px;
    color: inherit;
    background: no-repeat;
}
i.mdi.mdi-arrow-left {
    font-size: 35px;
}
.listss {
    display: flex;
}
img.list {
    width: 39px;
    height: 39px;
    object-fit: cover;
    border: 5px solid green;
    border-radius: 50%;
    margin-left: -17px;
}
img.kjsdk {
    height: 56vh;
    width: 100%;
    object-fit: cover;
}
img.profile {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 50%;
}
.ifooo {
    margin: 7px;
}
.container {
    display: flex;
    align-items: center;
}
p.saa {
    font-size: 20px;
    font-weight: 700;
}

.listss {
    display: flex;
    justify-content: center;
    align-items: center;
    color: grey;
}

</style>
