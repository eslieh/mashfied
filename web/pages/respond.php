<?php
    include('pheader.php')
?>
<body class="darkmode">

<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../accounts/w/");
  }
?> 
<?php 
        $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
        ?>
    <div class="feeds">
    <?php
        $fee_id = $_GET['fid'];
        $sqli = mysqli_query($conn, "SELECT * FROM responds WHERE feed_uid = '{$fee_id}' ORDER BY id asc");
        if(mysqli_num_rows($sqli) > 0){
          while($rew = mysqli_fetch_assoc($sqli)){
            ?>
            <div class="detailer">
              <div class="user-container">
                <a href="users.php?user_id=<?php echo $rew['unique_id']?>&entrypoint=../"><img src="../../sources/profiles/<?php
                  $he = $rew['unique_id'];
                  $sql0 = mysqli_query($conn, "SELECT *FROM users WHERE unique_id = '{$he}' ");
                  if(mysqli_num_rows($sql0) > 0){
                      $mew = mysqli_fetch_assoc($sql0);
                      echo $mew['p_image'];
                  }
              ?>
              " class="sende" alt=""></a>
                <p class="unamee"><?php
                  $user = $mew['unique_id'];
                  $me = $_SESSION['unique_id'];
                  if($user == $me){
                      echo "You";
                  }else{
                      echo $mew['uname'];
                  }
                 ?></p>
              </div>
              <div class="reply_text">
                <p class="reply_texts"><?php echo $rew['respond_text']?></p>
              </div>

            </div>

          <?php
          }
        }
      ?>
   </div>
    <?php include("controls.php");?>
</body>
</html>
<script src="javascript/videos.js"></script>
<style>
.containers  i {
    font-size: 40px;
}
button.join {
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    border: none;
    padding: 10px;
    font-size: 19px;
    color: white;
    border-radius: 27px;
    cursor: pointer;
}
.containers {
    display: flex;
    justify-content: center;
    align-items: center;
}
.community-population {
    display: flex;
    justify-content: space-evenly;
}
  img.cover {
    width: 100%;
}
.feeds {
    position: absolute;
    width: 33%;
    background: #e8e8e8;
    padding: 0px;
    margin-left: 30%;
    margin-top: 20px;
    border-radius: 19px;
}
p.comun {
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    width: fit-content;
    padding: 6px;
    color: white;
    border-radius: 24px;
    margin-top: -42px;
    position: absolute;
    font-size: 20px;
    margin-left: 3px;
}
img.cover {
    width: 100%;
    border-radius: 19px 19px 1px 1px;
    max-height: 50vh;
}


</style>