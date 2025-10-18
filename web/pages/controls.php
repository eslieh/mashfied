
<div class="controls" >

    <?php
        if(empty($_GET['page'])){
            
        ?>
        <a href=".././" id="gold"><i class="fa-solid fa-igloo"></i><p class="a">Home</p></a>
        <a href="../search.php" id="jewel"><i class="fas fa-search"></i><p class="a">Search</p></a>
        <a href="../messages.php" id="joy"><i class="fa-regular fa-message">
        <?php
            $me = $_SESSION['unique_id'];
            $e = mysqli_query($conn, "SELECT * FROM lastmess WHERE unique_id = '{$me}' ORDER BY l_id DESC");
            if(mysqli_num_rows($e) > 0){
                $resu = mysqli_fetch_assoc($e);
                $lm = $resu['last_id'];
                //echo $sender;
                $l = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$me}' AND msg_id > '{$lm}' ORDER BY msg_id DESC");
                if(mysqli_num_rows($l) > 0){
                    ?>
                    <p class="conhc"><?php echo mysqli_num_rows($l)?></p>
                    <?php

                }
            }else{
                
            }
            
        ?>
        </i><p class="a">Messages</p></a>
        <a href="../communities.php" id="cate"><i class="fa-solid fa-people-group"></i><p class="a">Communities</p></a>
        <?php
        $last = $row['lastnotid'];
        $s = mysqli_query($conn, "SELECT * FROM notifications WHERE to_id = '{$_SESSION['unique_id']}' AND not_id > '{$last}' ORDER BY not_id Desc");
        $count = mysqli_num_rows($s);
        ?>
        <a href="../notification.php?last=<?php echo $last?>" id="love"><i class="fa-regular fa-bell"></i>
        <?php
        if($count > 0){
            ?>
            <span class="countr"><?php echo $count ?></span>
        <?php
        }
    ?>
    <p class="a">Notifications</p></a>
        <?php
        }
    ?>
       
        <div class="s" id="<?php echo $row['unique_id']?>"><i class="fa-solid fa-gear"></i><p class="a">Settings</p></div>
        <div class="menu" style="display: none;">
                <?php
                    $mode = $row['mode'];
                    if($mode == "dark-mode"){
                        ?>
                        <form action="../php/l.php" method="post" class="a">
                            
                            <input type="text" value="<?php echo $row['unique_id']?>" name="me" hidden>
                            <button class="theaa" type="submit"><i class="mdi mdi-theme-light-dark"></i><p class="b">Switch Appearance</p></button>
                        </form>
                        
                    <?php
                    }else{
                        ?>
                        <form action="../php/mode.php" method="post" class="a">
                            
                            <input type="text" value="<?php echo $row['unique_id']?>" name="me" hidden>
                            <button class="theaa" type="submit"><i class="mdi mdi-theme-light-dark"></i><p class="b">Switch Appearance</p></button>
                            
                        </form>
                    <?php
                    }
                ?>
           <form action="../php/logout.php" method="post" class="a">
                            <button class="theaa" type="submit"><i class="fa-solid fa-right-from-bracket"></i><p class="b">logout</p></button>
                            
                        </form>
            <a href="../profile/?user_id=<?php echo $row['unique_id']?>&entrypoint=home" id="lover"><img src="../../sources/profiles/<?php echo $row['p_image']?>" alt="" id="lover"><p class="b"><?php echo $row['uname']?></p></a>
        </div>
        <div class="squadd">
            
        </div>
        
    </div>
    <div class="content">
      <img src="../../mashfied.png" alt="" class="xknc">
      <p class="mashfied">mashfied</p>
    </div>
    <style>
       img.xknc {
            width: 46px;
            height: auto;
            margin-top: 12px;
        }
    </style>
    <div class="controllffo">
        <div class="classs">
            <p class="copyright">copyright 2023</p>
            <p class="copyright">Mashfied.com </p>
            <p class="copyright">A Victor Eslieh production</p>
            
        </div>
    </div>
    <?php
   ini_set("error_reporting", 1);
   header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
   header("Cache-Control: pre-check=0, post-check=0", false);
   header("Pragma: no-cache");
?>

    <style>
p.b {
    font-size: 20px;
    margin-left: 5px;
}
.controls i {
    font-size: 23px;
    margin-top: 9px;
}

.menu {
    width: 19vw;
    position: absolute;
    padding: 17px;
    height: 44vh;
    top: 8vh;
    /* margin-top: -57vh; */

    left: 3vw;
    border-radius: 20px;
    transition: 1.3s;
    background: linear-gradient(45deg, #b9baef, #edebeb);
    
    box-shadow: 0px 8px 16px 0px rgb(97 91 91 / 19%);
}
p.copyright {
    display: flex;
    align-items: center;
    justify-content: center;
}
.dark-mode .menu {
    background: linear-gradient(45deg, #353535, #676464);
    box-shadow: 0px 8px 16px 0px rgb(97 91 91 / 19%);
}
.controls img {
    width: 10%;
    margin-left: 1%;
    margin-top: 4%;
    object-fit: cover;
}
.controls a {
    display: flex;
    border-radius: 42px;
    padding: 7px;
    align-items: center;
}
button.theaa {
    font-size: 33px;
    background: no-repeat;
    border: none;
    display: flex;
    justify-content: center;
    cursor: pointer;
    color: inherit;
    align-items: center;
}
form.kirk{
    display: flex;
}
button.theaa {
    font-size: 33px;
    background: no-repeat;
    border: none;
}
span.countr {
    position: absolute;
    background: #1151de;
    width: 14px;
    border-radius: 33px;
    padding: 2px;
    height: 16px;
    margin-left: 10px;
    font-size: 9px;
    margin-top: 2px;
    color: white;
    font-weight: bold;
    padding-left: 4px;
}
p.conhc {
    position: absolute;
    background: #1151de;
    width: 14px;
    border-radius: 33px;
    padding: 2px;
    height: 16px;
    margin-left: 10px;
    font-size: 9px;
    margin-top: -28px;
    color: white;
    font-weight: bold;
    padding-left: 4px;
}
.controllffo {
    position: fixed;
    bottom: 6px;
    display: flex;
    left: 13px;
    justify-content: center;
}
      .controls a:hover {
          display: flex;
          background: #dbdbdb54;
          
      }
      p.logo {
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    width: 35px;
    color: transparent;
    padding: 15px;
    border-radius: 42px 42px 8px 42px;
    height: 35px;
    margin-top: 7px;
}
p.a {
    font-size: 19px;
    margin-top: 12px;
    margin-left: 51px;
    font-weight: 300;
    position: absolute;
}
.controls {
    background: #cbcbcb12;
    width: 24vw;
    height: 100vh;
    position: fixed;
}
p.mashfied {
    font-size: 39px;
    margin-top: 13px;
}
img#lover {
    width: 41px;
    height: 41px;
    border-radius: 20px;
    object-fit: cover;
}
.s {
    display: flex;
}

.content {
    display: flex;
    padding: 8px;
    position: fixed;
    justify-content: center;
    align-items: center;
    bottom: 10vh;
}
a {
    text-decoration: none;
    color: inherit;
    cursor: pointer;
}
    </style>

<script src="../javascript/min.js"></script>
<script src="../javascript/jquery.js"></script>
<script>
$(document).ready(function(){
    $('#<?php echo $row['unique_id']?>').click(function() {
      $('.menu').toggle("slide");
    });
});
</script>
<script type="text/javascript">
    if(screen.width <= 720){
        window.setTimeout(function(){
            location.href="../mobile/";
        }, 1000);
    }
   
</script>