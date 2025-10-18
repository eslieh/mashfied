<?php
    include('../pages/pheader.php')
?>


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
<body class="dark-mode">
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
          }
          ?>
    <div class="feeds">
    <img src="../../sources/squad/<?php echo $raw['profile']?>" alt="" class="coveee">
    <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
            <style>
button.backb {
    position: absolute;
    border: none;
    left: 1%;
    top: 17px;
    width: 44px;
    font-size: 30px;
    border-radius: 12px;
    color: inherit;
    background: no-repeat;
}
            </style>
        <div class="profile">       
            
        <title><?php echo $raw['title']?> · squad</title>
                    <div class="anot">
                        <div class="profileb">
                            <p class="namee"><?php echo $raw['title']?></p>
                            <?php
                                $sqr = mysqli_query($conn, "SELECT * FROM squad_membership WHERE squad_id = '{$raw['squad_id']}' AND unique_id = '{$_SESSION['unique_id']}'");
                                if($raw['admin'] == $_SESSION['unique_id']){
                                    ?>
                                        <a href="https://api.whatsapp.com/send/?text=http://192.168.100.34/mashfied/?squad=1551689012" class=""><button class="invite"><i class="mdi mdi-whatsapp"></i>Invite Members</button></a>
                                <?php  
                                }elseif(mysqli_num_rows($sqr) > 0){
                                    ?>
                                    <button class="invite"><a href="direct.php?sq=<?php echo $raw['squad_id']?>"><i class="mdi mdi-whatsapp"></i>Go to Chat</a></button>
                                        
  
                                <?php  
                                }else{
                                    ?>
                                    <form action="assets/join.php" method="post">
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
                                    <a href="../profile/?user_id=<?php echo $user['unique_id'] ?>" class=""><img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="lists"></a>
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
                <i class="mdi mdi-arrow-left"></i></a>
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

    </div>
    <?php include("../pages/controls.php");?>

</body>
</html>
<style>
.lastmess {
    margin-left: 19px;
}
.containers {
    display: flex;
    align-items: center;
    position: absolute;
    height: fit-content;
}
img.lists {
    width: 67px;
    height: 67px;
    border-radius: 37px;
    margin: 6px;
    object-fit: cover;
}
.userss {
    width: 100%;
    display: flex;
    height: 84px;
    overflow: auto;
}
img.coveee {
    border-radius: 19px;
    width: 100%;
    max-height: 93vh;
    object-fit: cover;
}
img.profilers {
    width: 50px;
    height: 50px;
    border-radius: 55%;
    object-fit: cover;
}
img.jkbck {
    width: 100%;
    border-radius: 19px;
}
.profileb {
    display: flex;
}
.bios {
    padding: 15px;
    width: 55%;
}
span.nn {
    font-size: 19px;
    font-weight: 600;
}
button.invite {
    position: absolute;
    right: 3%;
    padding: 13px;
    border: none;
    border-radius: 28px;
    font-size: 20px;
    color: white;
    background: #06ff05;
    margin-top: 2%;
}

p.namee {
    font-size: 47px;
    padding: 10px;
    font-weight: 600;
}
.profile {
    position: absolute;
    width: 100%;
    background: linear-gradient(0deg, #131313, transparent);
    margin-top: -43%;
    height: 71vh;
    padding-top: 22vh;
}
.boody {
    background: linear-gradient(0deg, #131313, transparent);
    position: absolute;
    width: 100%;
    margin-top: -46%;
    height: 71%;
    padding-top: 31%;
    padding-left: 11px;
}
.Light-mode .boody {
    background: linear-gradient(0deg, #ececec, transparent);
    position: absolute;
    width: 100%;
    margin-top: -46%;
    height: 71%;
    padding-top: 31%;
    padding-left: 11px;
}
.feeds {
    position: absolute;
    width: 73%;
    background: #80808026;
    margin-left: 25%;
    margin-top: 4px;
    border-radius: 19px;
    height: 99vh;
    padding: 1px;
}
span.labelsys {
    position: absolute;
    margin-top: -7%;
    color: inherit;
    font-size: 44px;
    font-weight: 800;
}
img.hv {
    width: 37px;
}

.headerss {
    display: flex;
    font-size: 29px;
    align-items: center;
    position: fixed;
    background: inherit;
    width: 100%;
    top: 0;
    font-weight: bold;
    padding: 7px;
    color: inherit;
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
