<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <link rel="shortcut icon" href="../../../logo.png" type="image/x-png">
    <link rel="stylesheet" href="../../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>
<?php 
  session_start();
  include_once "../../php/config.php";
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
          $sqls = mysqli_query($conn, "SELECT * FROM squad WHERE squad_id = {$_GET['sq']}");
          if(mysqli_num_rows($sqls) > 0){
          $raw = mysqli_fetch_assoc($sqls);
          $sq = mysqli_query($conn, "SELECT * FROM squad_membership WHERE squad_id = '{$raw['squad_id']}' ORDER BY dates DESC");
            
          ?>
          <body class="dark-mode ">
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
                @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
                *{
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                text-decoration: none;
                font-family: 'Poppins', sans-serif;
                }
            </style>
            <div class="responds">
                <title>Squads · mashfied</title>
                <div class="profile">
                    <img src="../../../sources/squad/<?php echo $raw['profile']?>" alt="" class="coveee">
                    <div class="anot">
                        <div class="profile">
                            <p class="namee"><?php echo $raw['title']?></p>
                            <?php
                                $sqr = mysqli_query($conn, "SELECT * FROM squad_membership WHERE squad_id = '{$raw['squad_id']}' AND unique_id = '{$_SESSION['unique_id']}'");
                                if($raw['admin'] == $_SESSION['unique_id']){
                                    ?>
                                       <a href="https://api.whatsapp.com/send/?text=http://192.168.100.34/mashfied/?squad=1551689012class="><button class="invite"><i class="mdi mdi-whatsapp"></i>Invite Members</button></a> 
                                <?php  
                                }elseif(mysqli_num_rows($sqr) > 0){
                                    ?>
                                    <button class="invite"><a href="../direct/?sq=<?php echo $raw['squad_id']?>"><i class="mdi mdi-whatsapp"></i>Go to Chat</a></button>
                                        
  
                                <?php  
                                }else{
                                    ?>
                                    <form action="../assets/join.php" method="post">
                                            <input type="text" name="squad" value="<?php echo $raw['squad_id'] ?>" hidden>
                                            <button class="invite" type="submit"><i class="mdi mdi-account-plus"></i>Join</button>
                                        </form>
                                    <?php
                                }
                            ?>
                            
                        </div>
                    </div>
                    <div class="userss">
                        <?php
                            $sq = mysqli_query($conn, "SELECT * FROM squad_membership WHERE squad_id = '{$raw['squad_id']}' ORDER BY dates DESC");
                            while($user = mysqli_fetch_assoc($sq)){
                                $st = $user['unique_id'];
                                $sw = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = '{$st}'");
                                $user = mysqli_fetch_assoc($sw);
                                ?>
                                    <img src="../../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="lists">
                                <?php
                            }
                            
                        ?>
                        
                    </div>
                    <div class="bios">
                        <span class="nn">About Squad</span>
                        <p class="tvjv">
                        <?php echo $raw['bio']?>
                        </p>
                    </div>

                </div>
            </div>
        
        <div class="header">
                <a href="../"><i class="mdi mdi-arrow-left"></i></a>
                <?php
                if($raw['admin'] == $_SESSION['unique_id']){
                ?>
                
                <?php
                }elseif(mysqli_num_rows($sqr) > 0){
                    ?>
                <form action="../assets/leave.php" method="post">
                    <input type="text" name="squad" value="<?php echo $raw['squad_id']?>" hidden>
                    <button class="more" type="submit"><i class="mdi mdi-logout"></i></button>
                </form>
                <?php
                }
                ?>
            </div>
        </body>

          <?php
          }else{
            header("location: ../../");
          }
        ?>
</html>
<style>
span.nn {
    font-size: 21px;
    font-weight: 600;
}
.more {
    position: absolute;
    right: 2%;
    top: 14%;
    font-size: 34px;
    color: inherit;
    background: no-repeat;
    border: none;
}
.bios {
    background: #9999992e;
    margin: 10px;
    padding: 7px;
    border-radius: 11px;
    width: 95%;
}
button.invite {
    width: 48vw;
    height: 37px;
    font-size: 19px;
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    border: none;
    border-radius: 34px;
    position: fixed;
    right: 23%;
    color: white;
    bottom: 3%;
}
.header {
    background: no-repeat;
    position: fixed;
    padding: 4px;
    display: flex;
    justify-content: start;
    font-size: 36px;
    color: white;
}

.responds {
    padding-top: 20%;
    width: 100%;
    position: absolute;
}
img.coveee {
    width: 100%;
    height: 61vh;
    object-fit: cover;
    margin-top: -13vh;
}
.Light-mode img.proo {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 50%;
    border: 7px solid white;
    margin-top: -5vh;
}
.dark-mode img.proo {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 50%;
    border: 7px solid black;
    margin-top: -5vh;
}
.dark-mode .anot {
    display: flex;
    background: linear-gradient(360deg, black, transparent);
    height: 35vh;
    margin-top: -35vh;
    position: absolute;
    width: 100%;
    padding-top: 27%;
}
.anot {
    display: flex;
    background: linear-gradient(360deg, white, transparent);
    height: 35vh;
    margin-top: -35vh;
    position: absolute;
    width: 100%;
    padding-top: 27%;
}
p.namee {
    font-size: 38px;
    font-weight: 600;
}
.userss {
    width: 100%;
    position: absolute;
    overflow: auto;
    margin-top: -19%;
}
img.lists {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
}
</style>
