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
    <div class="feeds">
        <div class="covete">
            <img src="https://media.istockphoto.com/id/1216089555/vector/male-and-female-students-rest-study-in-campus-park.jpg?s=612x612&w=0&k=20&c=QBNjYj6jOi8apPOLprkxTbjbFn0HHZAcfxxY3Ve5Zcc=" alt="" class="jkbck">
            <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
       </div>
        <div class="boody">
             <span class="labelsys">Squads</span>
            <?php
                $sq = mysqli_query($conn, "SELECT * FROM squad WHERE squad_id IN (SELECT squad_id  FROM squad_membership WHERE unique_id = '{$user_id}' ) ORDER BY sid DESC");
                if(mysqli_num_rows($sq) > 0){
                    while($squad = mysqli_fetch_assoc($sq)){
                        ?>
                        <div class="containers">
                                <a href="about.php?sq=<?php echo $squad['squad_id']?>">
                                    <div class="profile">
                                        <img src="../../sources/squad/<?php echo $squad['profile']?>" alt="" class="profilers">
                                    </div>
                                </a>
                                <a href="direct.php?sq=<?php echo $squad['squad_id']?>">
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
.boody {
    background: linear-gradient(0deg, #131313, transparent);
    position: absolute;
    width: 100%;
    margin-top: -46%;
    height: 73%;
    padding-top: 31%;
    padding-left: 11px;
}
.Light-mode .boody {
    background: linear-gradient(0deg, #ececec, transparent);
    position: absolute;
    width: 100%;
    margin-top: -46%;
    height: 73%;
    padding-top: 31%;
    padding-left: 11px;
}
.feeds {
    position: absolute;
    width: calc(73% + 25px);
    background: #80808026;
    margin-left: 25%;
    margin-top: 4px;
    border-radius: 19px 19px 1px 1px;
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
