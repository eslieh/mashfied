<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Instagram Reels Clone</title>
    <link rel="stylesheet" href="../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="style.css" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
  </head>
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
  <body id="player3">
    <div class="app__videos">
    

    <?php
    $feeds = mysqli_query($conn, "SELECT * FROM play ORDER BY date  DESC  ");
    if(mysqli_num_rows($feeds) > 0){
      echo mysqli_num_rows($feeds);
      while($video = mysqli_fetch_assoc($feeds)){?>
        
        <div class="video">
        <!-- header starts -->
          <div class="videoHeader">
            <span class="material-icons"> <i class="mdi mdi-arrow-left"></i> </span>
            <h3>Fleez</h3>
          </div>
          <!-- header ends -->

          <video class="video__player"  src="../sources/watch/<?php echo $video['video_url']?>"></video>
          <div class="video-sides">
            <button class="side"><i class="mdi mdi-heart-outline"></i></button>
            <button class="side"><i class="mdi mdi-share-variant"></i></button>
            <button class="side"><i class="mdi mdi-send"></i></button>
          </div>
          <!-- footer starts -->
          <div class="videoFooter">
            <?php 
              $uu = $video['unique_id'];
              $co = $video['community'];
              $sql = mysqli_query($conn, "SELECT * FRom users WHERE unique_id = '{$uu}' ");
              $user = mysqli_fetch_assoc($sql);
              $a = mysqli_query($conn, "SELECT * FROM communities WHERE c_unique_id = '{$co}'");
              $community = mysqli_fetch_assoc($a);
            ?>
            <div class="profiless">
              <img src="../sources/profiles/<?php echo $user['p_image']?>" alt="" class="sssss">
              <div class="holder">
                <p class="unammme"><?php echo $user['uname']?><span class="coo">@<?php echo $community['c_name']?></span></p>
                <span class="videona">
                  <?php echo $video['v_name']?>
                </span>
              </div>
            </div>
          </div>
          <!-- footer ends -->
        
      </div>
        
        <?php
      }
    }else{
      echo " hello";
    }
        ?>
      
    </div>

    <script>
      const videos = document.querySelectorAll('video');

      for (const video of videos) {
        video.addEventListener('click', function () {
          if (video.paused) {
            video.play();
          } else {
            video.pause();
          }
        });
      }
    </script>
  </body>
</html>
<script defer src="https://cdn.jsdelivr.net/npm/@finsweet/attributes-autovideo@1/autovideo.js"></script>
<style>
*:fullscreen, *:-webkit-full-screen, *:-moz-full-screen {
    background-color: rgba(255,255,255,0)!important;
    padding: 20px;
}
p.unammme {
    font-size: 25px;
}
span.coo {
    color: gray;
}
span.videona {
    font-size: 24px;
}
::backdrop
{
    background-color: white;
    
}
</style>
<script>
var elem = document.getElementById("player3");
function openFullscreen() {
  if (elem.requestFullscreen) {
    elem.requestFullscreen();
  } else if (elem.webkitRequestFullscreen) { /* Safari */
    elem.webkitRequestFullscreen();
  } else if (elem.msRequestFullscreen) { /* IE11 */
    elem.msRequestFullscreen();
  }
}
</script>
<style>
  * {
  margin: 0;
  box-sizing: border-box;
}
img.sssss {
    width: 83px;
    border-radius: 21px;
    height: 83px;
    object-fit: cover;
}
.profiless {
    display: flex;
    align-items: center;
}

.video-sides {
    position: absolute;
    display: block;
    right: 11%;
    bottom: 14vh;
    width: 22px;
}
button.side {
    font-size: 50px;
    background: no-repeat;
    border: none;
    color:white;
    padding: 5px;
}

html {
  scroll-snap-type: y mandatory;
}

body {
  color: white;
  background-color: black;
  height: 100vh;
  display: grid;
  place-items: center;
}

.app__videos {
    position: relative;
    height: 100vh;
    background-color: white;
    overflow: scroll;
    width: 100%;
    max-width: 100%;
    scroll-snap-type: y mandatory;
}


.app__videos::-webkit-scrollbar {
  display: none;
}

.app__videos {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.video {
  position: relative;
  height: 100%;
  width: 100%;
  background-color: white;
  scroll-snap-align: start;
}

.video__player {
    width: 100%;
    object-fit: cover;
    height: 100%;
    background: linear-gradient(45deg, #ee7752, #008abf);
}
@media (max-width: 425px) {
  .app__videos {
    width: 100%;
    height: 100%;
    max-width: 100%;
    border-radius: 0;
  }
}

/* video header */

.videoHeader {
  position: absolute;
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.videoHeader * {
  padding: 20px;
}

/* video footer */

.videoFooter {
  position: relative;
  bottom: 100px;
  margin-left: 20px;
}

.videoFooter__text {
  position: absolute;
  bottom: 0;
  color: white;
  display: flex;
  align-items: center;
  margin-bottom: 45px;
}

.user__avatar {
  border-radius: 50%;
  width: 50px;
  height: 50px;
}

.videoFooter__text h3 {
  margin-left: 10px;
}

.videoFooter__text h3 button {
  color: white;
  font-weight: 900;
  text-transform: inherit;
  background: rgba(0, 0, 0, 0.5);
  border: none;
  padding: 5px;
}

.videoFooter__ticker {
  width: 60%;
  margin-left: 30px;
  margin-bottom: 20px;
  height: fit-content;
}

.videoFooter__ticker marquee {
  font-size: 12px;
  padding-top: 7px;
  color: white;
}

.videoFooter__ticker .material-icons {
  position: absolute;
  left: 5px;
  color: white;
}

.videoFooter__actions {
  display: flex;
  position: absolute;
  width: 95%;
  justify-content: space-between;
  color: white;
}

.videoFooter__actionsLeft .material-icons {
  padding: 0 7px;
  font-size: 1.6em;
}

.videoFooter__actionsRight .material-icons {
  font-size: 25px;
}

.videoFooter__actionsRight {
  display: flex;
}

.videoFooter__stat {
  display: flex;
  align-items: center;
  margin-right: 10px;
}

.videoFooter__stat p {
  margin-left: 3px;
}
</style>