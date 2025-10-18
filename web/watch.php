<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>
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
    
    <?php
    $play = mysqli_query($conn, "SELECT * FROM play WHERE vunique_id = '{$_GET['v']}' ORDER BY date  DESC");
    $v = mysqli_fetch_assoc($play);
                      $uuu = $v["unique_id"];
                      $u = mysqli_query($conn, "SELECT*FROM users WHERE unique_id = '{$uuu}'");
                      $d = mysqli_fetch_assoc($u);
                      $uu = $v["community"];
                      $ui = mysqli_query($conn, "SELECT*FROM communities WHERE c_unique_id = '{$uu}'");
                      $de = mysqli_fetch_assoc($ui);
                    ?>
   <div class="responds">
        <div class="video-playere">
            <div class="box text-center" dir="ltr">
            <h4 class="display-2 text-center main">Neu player</h4>
            <div class="neo-video-player" id="popout-video-player">

                <div class="video-control-part">
                    <div class="video-control-general-part">
                        <div class="play-btn video-neu-btn"></div>
                        <div class="video-neu-btn drop-btn">
                            <div class="box-sound">
                                <div class="volume">
                                    <div class="bar-volume"></div>
                                </div>
                            </div>
                            <div class="sound-btn video-neu-btn"></div>
                        </div>
                    </div>
                    <div class="video-control-bar-part">
                        <div class="bar-bg">
                            <div class="bar-progress">
                                <div class="bar-time">
                                    <div class="bar-time-box"><span class="current">00:00</span><span> / </span><span class="duration">00:00</span></div>
                                    <div class="bar-pin"></div>
                                </div>
                            </div>
                            <div class="bar-buffer"></div>
                        </div>
                    </div>
                    <div class="video-control-nav-part">
                        <a id="download-video" href=""  rel="nofollow" download><div class="download-btn video-neu-btn"></div></a>
                        <div class="setting-btn video-neu-btn">
                            <div class="fastFwd-box">
                                <input class="btn fastFwd" type="button" value="Speed : 1x">
                            </div>
                        </div>
                        <div class="fullscreen-btn video-neu-btn"></div>
                    </div>
                </div>
                
                <video class="video-element" id="video-element" preload="auto" autoplay>
                <source src="../sources/watch/<?php echo $v['video_url']?>" >
                </video>
                
                </div>

                <!--thank-->
                <p class="mb-0 mt-3">Really thank <a href="https://codepen.io/JackT2">"Jack Thomas"</a> for <a href="https://codepen.io/JackT2/pen/PKvVoK">"Custom Video Controls - jQuery"</a></p>
                <h6>Designed by <a href="https://codepen.io/47vigen">47vigen</a></h6>
        </div>

        </div>
        <div class="video-info">
            <p class="video-name"><?php echo $v["v_name"]?></p>
            <span class="description"><?php echo $v["v_descrition"] ?></span>
        </div>
        <div class="user-info">
            <img src="../sources/profiles/<?php echo $d['p_image']?>" alt="" class="user">
            <div class="namevyfcsx">
            <p class="unamehh"><?php echo $d['uname']?></p>
            <p class="community"><?php echo $de['c_name']?></p>
            </div>
        </div>
   </div>
   <div class="header">
        <a href="../play.php"><i class="mdi mdi-arrow-left"></i></a>
    </div>
</body>
</html>
<style>
    
.neo-video-player {
    position: relative;
    overflow: hidden;
    width: 100%;
    margin: auto;
    border-radius: 10px;
    box-shadow:  15px 15px 29px #cbcccf, 
             -15px -15px 29px #ffffff;
}

.video-control-part, .video-control-part > div, .video-neu-btn {
    display: flex;
    align-items: center;
}

.video-control-part {
    justify-content: space-between;
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 5;
    opacity: 1;
    padding: 10px 15px;
    background-color: #EFF0F4;
    transition: all .25s ease;
}

.video-control-part.playing {
    opacity: 0;
}

.neo-video-player:hover .video-control-part {
    opacity: 1;
}

.video-neu-btn {
    position: relative;
    justify-content: center;
    align-items: center;
    border-radius: 50px;
    background: #EFF0F4;
    box-shadow:  6px 6px 15px #cbcccf, 
                -6px -6px 15px #ffffff;
    width: 40px;
    height: 40px;
    margin: 5px;
}

.video-neu-btn::before {
    content: '';
    background: linear-gradient(145deg, #ffffff, #d7d8dc);
    border-radius: 100%;
    position: absolute;
    top: 3px;
    left: 3px;
    right: 3px;
    bottom: 3px;
    transition: all .25s ease;
}

.video-neu-btn::after {
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    -moz-osx-font-smoothing: grayscale;
    -webkit-font-smoothing: antialiased;
    display: inline-block;
    font-style: normal;
    font-variant: normal;
    text-rendering: auto;
    line-height: 1;
    z-index: 1;
    transition: all .25s ease;
}

.drop-btn > .video-neu-btn {
    background: none;
    box-shadow:  none;
}

.drop-btn > .video-neu-btn::before {
    background: none;
}

.video-neu-btn:hover::before {
    opacity: 0;
}

.video-neu-btn:hover::after {
    color: #FD9644;
}

/* toggle style */

.play-btn.pause {
    background: linear-gradient(145deg, #e4873d, #ffa149);
}

.play-btn.pause::before {
    opacity: 0;
}

.play-btn.pause::after {
    color: #EFF0F4;
}

.play-btn.pause:hover::after {
    color: #575757;
}

/* set icon */

.play-btn {
    width: 60px;
    height: 60px;
}

.play-btn::after {
    content: '\f04b';
}

.play-btn.pause::after {
    content: '\f04c';
}

.sound-btn::after {
    content: '\f028';
}

.sound-btn.low::after {
    content: '\f027';
}

.sound-btn.mute::after {
    content: '\f6a9';
}

.download-btn::after {
    content: '\f381';
}

.setting-btn::after {
    content: '\f013';
}

.fullscreen-btn::after {
    content: '\f065';
}

.video-control-bar-part, .bar-bg {
    width: 100%;
}

.bar-bg {
    border-radius: 50px;
    height: 10px;
    background: #EFF0F4;
    box-shadow: inset 2px 2px 4px #cbcccf, inset -2px -2px 4px #ffffff;
    margin: 0 10px;
}

.bar-time {
    position: relative;
    height: 10px;
    border-radius: 50px;
    background: #FD9644;
    box-shadow: inset 3px 3px 6px #d7803a, inset -3px -3px 6px #ffad4e;
    width: 0%;
}

.bar-progress {
    height: 10px;
    width: 100%;
}

.bar-pin {
    position: absolute;
    width: 20px;
    height: 20px;
    background: #EFF0F4;
    box-shadow: 4px 4px 10px #cbcccf, -4px -4px 10px #ffffff;
    border-radius: 50px;
    right: -10px;
    top: -5px;
}

.video-element {
    width: 100%;
    min-width: 100%;
    margin-bottom: -10px;
}

.box-sound {
    width: 0px;
    opacity: 0;
    overflow: hidden;
    background: #EFF0F4;
    height: 40px;
    padding: 17px 15px 0 40px;
    position: absolute;
    left: 0;
    z-index: 1;
    border-radius: 50px;
    box-shadow: 6px 6px 15px #cbcccf, -6px -6px 15px #ffffff;
    transition: all .25s ease;
}

.drop-btn:hover .box-sound {
    width: 120px;
    opacity: 1;
}

.volume {
    width: 100%;
    height: 5px;
    background: #EFF0F4;
    border-radius: 50px;
    box-shadow: inset 2px 2px 3px #cbcccf, inset -2px -2px 3px #ffffff;
}

.bar-volume {
    width: 100%;
    height: 5px;
    border-radius: 50px;
    background: #FD9644;
    box-shadow: inset 3px 3px 6px #d7803a, inset -3px -3px 6px #ffad4e;
}

.fastFwd-box {
    display: none;
    position: absolute;
    width: max-content;
    top: -40px;
    right: 0;
    background: #eff0f4;
    border: 1px solid #00000026;
    border-radius: 10px;
}

.setting-btn:hover .fastFwd-box {
    display: block;
}

.fastFwd-box::before {
    content: '';
    width: 10px;
    height: 10px;
    background: #eff0f4;
    display: block;
    position: absolute;
    bottom: -6px;
    right: 12px;
    transform: rotate(45deg);
    border: solid #00000026;
    border-width: 0 1px 1px 0;
}

.fastFwd:focus {
    box-shadow: none;
}

.bar-time-box {
    display: none;
    position: absolute;
    width: max-content;
    top: -65px;
    right: -55px;
    background: #eff0f4;
    border-radius: 10px;
    padding: 10px;
    border: 1px solid #00000026;
}

.bar-progress:hover .bar-time-box {
    display: block;
}

.bar-time-box::before {
    content: '';
    width: 10px;
    height: 10px;
    background: #eff0f4;
    display: block;
    position: absolute;
    bottom: -6px;
    right: 47%;
    transform: rotate(45deg);
    border: solid #00000026;
    border-width: 0 1px 1px 0;
}




</style>
<script src="javascript/jquery.js"></script>
<script>
    
$(".neo-video-player").each(function() {
  // Video
  var $video_container = $(this);
  var $video = $(this).find("#video-element");

  // set download link
  $('#download-video').attr('href', $('#video-element source').attr('src'));
  
  // Video Controls
  var $video_controls = $(this).find(".video-control-part");
  var $progress_bar = $(this).find(".bar-progress");
  var $progress = $(this).find(".bar-time");
  
  var $buffer_bar = $(this).find(".bar-buffer");
  var $play_button = $(this).find(".play-btn");
  var $sound_button = $(this).find(".sound-btn");

  var $volume_wrapper = $(this).find(".volume");
  var $volume_bar = $(this).find(".bar-volume");

  var $full_screen_btn = $(this).find(".fullscreen-btn");
  var $current = $(this).find(".current");
  var $duration = $(this).find(".duration");
  var $fast_fwd = $(this).find(".fastFwd");

  // Toggles play/pause for the video
  function playVideo() {
    if ($video[0].paused) {
      $video[0].play();
      $video_controls.addClass("playing");
      $play_button.addClass("pause");

      if ($video_container.parents(".video-header").length) {
        $video_container.parents(".video-header").addClass("playing");
      }
    } else {
      $video[0].pause();
      $video_controls.removeClass("playing");
      $play_button.removeClass("pause");
      $video_container.parents(".video-header").removeClass("playing");
    }
  }

  function updateVolume(x, vol) {
    if (vol) {
      $percentage = vol * 100;
    } else {
      $position = x - $volume_wrapper.offset().left;
      $percentage = 100 * $position / $volume_wrapper.width();
    }

    if ($percentage > 100) {
      $percentage = 100;
    }
    if ($percentage < 0) {
      $percentage = 0;
    }

    //update volume bar and video volume
    $volume_bar.css("width", $percentage + "%");
    $video[0].volume = $percentage / 100;

    if ($video[0].volume == 0) {
      $sound_button.addClass("mute");
    } else if ($video[0].volume > 0.5) {
      $sound_button.removeClass("mute").removeClass("low");
    } else {
      $sound_button.removeClass("mute").addClass("low");
    }
  }

  function changeSpeed() {
    if ($video[0].playbackRate === 1) {
      $video[0].playbackRate = 1.25;
      $fast_fwd.val("Speed : 1.25x");
    } else if ($video[0].playbackRate === 1.25) {
      $video[0].playbackRate = 1.5;
      $fast_fwd.val("Speed : 1.5x");
    } else if ($video[0].playbackRate === 1.5) {
      $video[0].playbackRate = 1.75;
      $fast_fwd.val("Speed : 1.75x");
    } else if ($video[0].playbackRate === 1.75) {
      $video[0].playbackRate = 2;
      $fast_fwd.val("Speed : 2x");
    } else if ($video[0].playbackRate === 2) {
      $video[0].playbackRate = 1;
      $fast_fwd.val("Speed : 1x");
    }
  }

  function launchFullscreen() {
    if ($video[0].requestFullscreen) {
      $video[0].requestFullscreen();
    } else if ($video[0].mozRequestFullScreen) {
      $video[0].mozRequestFullScreen();
    } else if ($video[0].webkitRequestFullscreen) {
      $video[0].webkitRequestFullscreen();
    } else if ($video[0].msRequestFullscreen) {
      $video[0].msRequestFullscreen();
    }
  }

  function time_format(seconds) {
    var m = Math.floor(seconds / 60) < 10
      ? "0" + Math.floor(seconds / 60)
      : Math.floor(seconds / 60);
    var s = Math.floor(seconds - m * 60) < 10
      ? "0" + Math.floor(seconds - m * 60)
      : Math.floor(seconds - m * 60);
    return m + ":" + s;
  }

  function startBuffer() {
    $current_buffer = $video[0].buffered.end(0);
    $max_duration = $video[0].duration;
    $perc = 100 * $current_buffer / $max_duration;
    $buffer_bar.css("width", $perc + "%");

    if ($current_buffer < $max_duration) {
      setTimeout(startBuffer, 500);
    }
  }

  function updatebar(x) {
    $position = x - $progress.offset().left;
    $percentage = 100 * $position / $progress_bar.width();
    if ($percentage > 100) {
      $percentage = 100;
    }
    if ($percentage < 0) {
      $percentage = 0;
    }
    $progress.css("width", $percentage + "%");
    $video[0].currentTime = $video[0].duration * $percentage / 100;
  }

  $video.on("loadedmetadata", function() {
    $current.text(time_format(0));
    $duration.text(time_format($video[0].duration));
    updateVolume(0, 0.7);
    setTimeout(startBuffer, 150);
  });

  // Play/pause on video click
  $video.click(function() {
    playVideo();
  });

  // Video duration timer
  $video.on("timeupdate", function() {
    $current.text(time_format($video[0].currentTime));
    $duration.text(time_format($video[0].duration));
    var currentPos = $video[0].currentTime;
    var maxduration = $video[0].duration;
    var perc = 100 * $video[0].currentTime / $video[0].duration;
    $progress.css("width", perc + "%");
  });

  /* VIDEO CONTROLS
		------------------------------------------------------- */

  // Hide button controls when video is playing
  $video_container.on("mouseleave", function() {
    if ($video[0].paused === false) {
      $video_container.addClass("playing");
    }
  });

  // Show button controls on hover
  $video_container.on("mouseover", function() {});

  // Play/pause on button click
  $play_button.click(function() {
    playVideo();
  });

  // Fast Forward Button
  $fast_fwd.click(function() {
    changeSpeed();
  });

  // Volume Drag
  var volumeDrag = false;
  $volume_wrapper.on("mousedown", function(e) {
    volumeDrag = true;
    $video[0].muted = false;
    $sound_button.removeClass("mute");
    updateVolume(e.pageX);
  });

  $(document).on("mouseup", function(e) {
    if (volumeDrag) {
      volumeDrag = false;
      updateVolume(e.pageX);
    }
  });

  $(document).on("mousemove", function(e) {
    if (volumeDrag) {
      updateVolume(e.pageX);
    }
  });

  // Mute video on button click
  $sound_button.click(function() {
    $video[0].muted = !$video[0].muted;
    $(this).toggleClass("mute");
    if ($video[0].muted) {
      $volume_bar.css("width", 0);
    } else {
      $volume_bar.css("width", $video[0].volume * 100 + "%");
    }
  });

  // Full Screen Button
  $full_screen_btn.click(function() {
    launchFullscreen();
  });

  // VIDEO PROGRESS BAR
  //when video timebar clicked
  var timeDrag = false; /* check for drag event */
  $progress_bar.on("mousedown", function(e) {
    timeDrag = true;
    updatebar(e.pageX);
  });
  $(document).on("mouseup", function(e) {
    if (timeDrag) {
      timeDrag = false;
      updatebar(e.pageX);
    }
  });
  $(document).on("mousemove", function(e) {
    if (timeDrag) {
      updatebar(e.pageX);
    }
  });
});
</script>
<style>
video.player {
    width: 63%;
}
p.unamehh {
    font-size: 22px;
}
.namevyfcsx{
    display: block;
}
.user-info {
    display: flex;
    align-items: center;
}
p.video-name {
    font-size: 28px;
}
img.user {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 50%;
}


video.playere {
    width: 100%;
}
.responds i {
    font-size: 71px;
    width: 21%;
}
i.mdi.mdi-heart {
    color: red;
}
div#add {
    display: flex;
    align-items: center;
    font-size: 28px;
    border-radius: 44px;
    margin-top: 5px;
    border: 4px solid #1b5ded;
    padding-left: 16px;
}
.app-container:hover {
    background: #0fa9fb78;
}
.app-container#add{
    width: 100%;
    display: flex;
    align-items: center;
    font-size: 27px;
    padding: 4px;
    border-radius: 44px;
    margin-top: 7px;
}
.app-container {
    width: 100%;
    display: block;
    align-items: center;
    font-size: 27px;
    padding: 4px;
    border-radius: 44px;
    margin-top: 7px;
}
p.appname {
    margin-left: 11px;
    font-size: 30px;
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    width: fit-content;
    color: white;
    padding: 8px;
    margin-top: -66px;
    position: absolute;
    border-radius: 40px;
}
img.profile {
    width: 100%;
    height: 44vh;
    object-fit: cover;
}
    .logooo {
    display: flex;
    padding: 15%;
    background: #2f2f74;
    color: white;
}
p.logo {
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    width: 46px;
    color: transparent;
    padding: 14px;
    border-radius: 42px 42px 8px 42px;
    height: 46px;
}
p.mashfied {
    font-size: 40px;
}
.conten{
    display: flex;
}
.responds {
    padding: 0%;
    width: 100%;
    position: absolute;
}
.header {
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    position: fixed;
    padding: 4px;
    display: flex;
    width: 56px;
    justify-content: start;
    border-radius: 27px;
    height: 56px;
    margin-left: 11px;
    margin-top: 18px;
}
i.mdi.mdi-arrow-left {
    font-size: 42px;
    color: white;
}
img.cover {
    width: 100%;
    max-height: 34vh;
    object-fit: cover;
    border-radius: 22px;
}
p.comun {
    font-size: 30px;
    font-weight: bold;
    background: linear-gradient(159deg, #0014ff, #16fbf2);
    width: fit-content;
    color: white;
    padding: 12px;
    border-radius: 33px;
}
p.description {
    font-size: 21px;
    margin-top: 10px;
    padding: 5px;
}
.community-population {
    display: flex;
    justify-content: space-evenly;
}
.container i {
    font-size: 42px;
}
.container {
    display: flex;
    align-items: center;
}
p.i {
    font-size: 21px;
}
span.i {
    font-size: 17px;
    font-weight: bolder;
}
button.join {
    font-size: 38px;
    padding: 8px;
    background: linear-gradient(319deg, #fe9500, #fe9500ad, #fe95005e);
    margin-top: 11px;
    color: white;
    width: 35%;
    border-radius: 39px;
    border: none;
}
</style>
