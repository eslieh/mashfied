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

<body class="<?php echo $row['mode']?>" id="loggedIn">
    <style>
        body.Light-mode {
            background: white;
        }
        body.dark-mode {
            background:black;
            color: white;
        }
        .feeds {
    position: absolute;
    margin-top: 8vh;
    width: 94vw;
}
    </style>
    <div class="feeds" id="skele">
    <?php include("php/feeds.php")?>
      
    </div>
   

    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
</html>
<script src="javascript/videos.js"></script>
<script src="javascript/users.js"></script>

<script>
$('#skele').append('<div  class="skeletons" id="loadingDiv"> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> </div>');
$(window).on('load', function(){
  setTimeout(removeLoader, 1500);
   //wait for page load PLUS two seconds.
});
function removeLoader(){
    $( "#loadingDiv" ).fadeOut(1000, function() {
 //makes page more lightweight 
      $('.ro').show();
      $( "#loadingDiv" ).remove(); 
      
  });  
}
</script>
<script src="javascript/notification.js"></script>
<style>
.feeds {
    position: absolute;
    margin-top: 8vh;
    width: 100vw;
}
  .loasder {
    opacity: .7;
    animation: skeletons-loading 5s linear infinite alternate;
    height: 6px;
}

</style>
<style>
.skeletons {
    width: 100%;
    height: 142vh;
    margin-top: -6vh;
}
.consta {
    display: flex;
    width: 100%;
    margin-top: 28px;
}
.commm {
    width: 49px;
    height: 49px; 
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
    border-radius: 27px;
}
.commsk {
    width: 39px;
    height: 39px;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
    position: absolute;
    border: 3px solid white;
    border-radius: 55px;
    margin-top: -29px;
    left: 6%;
}
.dark-mode .commsk {
    width: 39px;
    height: 39px;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
    position: absolute;
    border: 3px solid #0c0b0b;
    border-radius: 55px;
    margin-top: -29px;
    left: 6%;
}
.rosaa {
    display: block;
    width: 86%;
    height: 28vh;
}
.comnsj {
    width: 55%;
    height: 20px;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
    margin: 5px;
    margin-left: 15px;
    border-radius: 9px;
}
.udedjj {
    width: 42%;
    height: 14px;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
    margin-left: 15px;
    border-radius: 9px;
}
.hghhghg {
    width: 94%;
    height: 24vh;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
    margin-left: 15px;
    margin-top: 6px;
    border-radius: 12px;
}

@keyframes skeletons-loading {
  0% {
    background-color: #8080804f;
}
100% {
    background-color: #3534346b;
}
}
</style>