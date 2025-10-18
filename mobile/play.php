<?php
    include('php/header.php')
?>

<?php 
  session_start();
  include_once "php/config.php";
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
    <div class="feeds">
      <?php 
        $user_id = $_SESSION['unique_id'];
        $play = mysqli_query($conn, "SELECT * FROM play WHERE community IN (SELECT c_unique_id  FROM join_communities WHERE user_id = '{$user_id}' ) ORDER BY date  DESC");
        if(mysqli_num_rows($play) > 0){
            while($v = mysqli_fetch_assoc($play)){?>
            
            <?php
                      $uuu = $v["unique_id"];
                      $u = mysqli_query($conn, "SELECT*FROM users WHERE unique_id = '{$uuu}'");
                      $d = mysqli_fetch_assoc($u);
                    ?>
                    <?php
                      $uu = $v["community"];
                      $ui = mysqli_query($conn, "SELECT*FROM communities WHERE c_unique_id = '{$uu}'");
                      $de = mysqli_fetch_assoc($ui);
                    ?>
              <a href="pages/watch.php?v=<?php echo $v['vunique_id']?>" class="linkers">
                <div class="video-data">
                  <div class="cjdbchdycvdcu">
                    <div class="thumbnail-plate">
                      <video src="../sources/watch/<?php echo $v['video_url']?>" poster="../sources/profiles/<?php echo $d['p_image']?>" class="thumb"></video>
                    </div>
                  </div>
                  <div class="informadgfchfcd">
                    <img src="../sources/profiles/<?php echo $d['p_image']?>" alt="" class="hvcxc">
                    <div class="infodjd">
                      <p class="namerbb"><?php echo $v['v_name']?></p>
                      <p class="uname"><?php echo $d['uname']?>@<?php echo $de['c_name']?></p>
                    </div>
                  </div>
                </div>
              </a>
            <?php
            }
            
        }
      ?>
      
    
    </div>

    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
</html>
<script src="javascript/videos.js"></script>
<style>
.feeds{
  margin-top: 10vh;
}
button.sedhf {
    font-size: 36px;
    background: no-repeat;
    border: none;
    color: inherit;
    position: absolute;
    margin-left: 4%;
}
input[type="text"] {
    width: 85%;
    height: 52px;
    border-radius: 49px;
    border: 2px solid #198eda;
    background: none;
    color: inherit;
    font-size: 26px;
    padding-left: 14%;
}
  .searchervhhdv {
    padding: 3%;
}
video.thumb {
    width: 96%;
    max-height: 26vh;
    object-fit: cover;
    border-radius: 20px;
    margin: 5px;
}
img.hvcxc {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    object-fit: cover;
}
.infodjd {
    padding: 7px;
}
.informadgfchfcd {
    display: flex;
}
</style>