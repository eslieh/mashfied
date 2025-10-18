<?php
    include('../../php/header.php')
?>
<?php 
  session_start();
  include_once "../../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../../../accounts/w/");
  }
  $sq = mysqli_query($conn, "SELECT * FROM communities WHERE c_unique_id = '{$_GET['community']}' ");
  $comm = mysqli_fetch_assoc($sq);
  $sql = mysqli_query($conn,  "SELECT *FROM users WHERE unique_id  = {$_SESSION['unique_id']}");
  $row = mysqli_fetch_assoc($sql);
  $community = $comm["c_unique_id"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>
    <Link:favicon scr="../../../mashfied.png"></Link:favicon>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img class="bahjs" src="../../../sources/profiles/<?php echo $comm['img_url']?>"alt="">
    <h1><?php echo $comm["c_name"]?></h1>
    <div class="boddy">
      <div class="counteres">
        <div class="spamkn">
          <spa class="mohcs">
          <?php 
                $m = mysqli_query($conn, "SELECT * FROM join_communities where c_unique_id  = {$community} ");
                $mo = mysqli_num_rows($m);
                echo $mo;
            ?>
          </spa>
          <p class="hbsgsa">Members</p>
        </div>
      </div>
      <div class="counteres">
        <div class="spamkn">
          <spa class="mohcs">
            <?php
              $f = mysqli_query($conn, "SELECT * FROM feeds where community  = {$community} ");
              $fe = mysqli_num_rows($f);
              echo $fe; 
            ?>
          </spa>
          <p class="hbsgsa">posts</p>
        </div>
      </div>
      <div class="counteres">
        <div class="spamkn">
          <spa class="mohcs">
          <?php 
                $r = mysqli_query($conn, "SELECT * FROM responds where c_unique_id  = {$community} ");
                $re = mysqli_num_rows($r);
                echo $re;
            ?>
          </spa>
          <p class="hbsgsa">Replies</p>
        </div>
      </div>
      <div class="counteres">
        <div class="spamkn">
          <spa class="mohcs">
            100K
          </spa>
          <p class="hbsgsa">Likes</p>
        </div>
      </div>
    </div>
    <div class="aboutkjhds">
      <h5>About your community</h5>
      <span class="aboutkf">
        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Aspernatur neque aliquid facilis alias blanditiis natus in minima veniam, perspiciatis explicabo ipsa, ullam iusto saepe sapiente quae. Ullam asperiores nulla eligendi.
      </span>
    </div>
    <div class="topcontetcns">
      <div class="repotrks">
        <span class="reports">Notifications</span>
      </div>
      <div class="rpojifr">
        <img src="../../../sources/profiles/<?php echo $row['p_image']?>" alt="" class="poopp">
        <span class="nam"><?php echo $row['uname']?></span>
      </div>
    </div>

</body>
</html>