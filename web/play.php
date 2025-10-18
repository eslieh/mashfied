<?php
    include('php/header.php')
?>


<?php 
  session_start();
  include_once "php/config.php";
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
<body class="<?php echo $row['mode']?>">
    <div class="feeds" id="<?php echo empty($_GET['page'])?'pageContent':''; ?>">
          <div class="video-players">
            <?php
            $user_id = $_SESSION['unique_id'];
            $play = mysqli_query($conn, "SELECT * FROM play WHERE community IN (SELECT c_unique_id  FROM join_communities WHERE user_id = '{$user_id}' ) ORDER BY date  DESC");
            if(mysqli_num_rows($play) > 0){
                while($v = mysqli_fetch_assoc($play)){?>
                <div class="pll">

                
                <a href="watch.php?v=<?php echo $v['vunique_id']?>" class="vico">
                <div class="videoa">
                 
                  <div class="video-vontainer">
                    <video src="../sources/watch/<?php echo $v['video_url']?>" class="thumb"></video>
                  </div>
                  <div class="video-info">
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
                    <div class="name">
                      <img src="../sources/profiles/<?php echo $d['p_image']?>" alt="" class="profileeee">
                      <div class="chjdschdgcyv">
                        <div class="viidbdvd">
                          <p class="vieedsds"><?php echo $v["v_name"]?></p>
                          <p class="community"><?php echo $de['c_name']?></p>
                        </div>
                        <div class="imagerris">
                          154 views | 17 hours ago
                        </div>
                      </div>
                      
                    </div>
                    

                  </div>
                </a>
 
              </div>
              </div>
            <?php
          }
          }
          ?>
            
          </div>

    
    </div>

    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
<?php include("php/footer.php");?>
</html>
<script src="javascript/videos.js"></script>
<style>
body.darkmode {
    background: #323232;
    color: white;
}

.video-info {
    width: 41%;
}
.videoa {
    margin-top: 2vh;
}
.chjdschdgcyv{
  display: block;
}
  video.thumb {
    width: 40%;
    border-radius: 20px;
}
.feeds {
    position: absolute;
    padding: 1px 1% 1% 1%;
    width: 69%;
    background: #e8e8e8;
    margin-left: 30%;
    margin-top: 20px;
    border-radius: 19px;
    height: 100%;
}
.video-players{
  display: grid;
  column-gap: 50px;
}
p.vieedsds {
    font-size: 18px;
    font-weight: 600;
}
img.profileeee {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
}
.name{
  display: flex;
}
</style>