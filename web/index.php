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
<div class="slidddeer"></div>
<style>
    p#g {
    font-weight: 600;
}
</style>
<title>mashfied- Home of groups</title>
<body class="<?php echo $row['mode']?>"  id="load">
    <div class="feeds" id="skele">
       <?php include("php/feeds.php")?>
      
    </div>
    <?php include("php/left-side.php");?>
    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
<?php include("php/footer.php");?>

</html>

<style>
  i.fa-solid.fa-house {
    color: #3f9ceb;
    font-size: 25px;
}
.feeds {
    position: absolute;
    padding: 1px 1% 1% 1%;
    width: 38%;
    margin-left: 24%;
    margin-top: 0px;
    border-radius: 19px;
}
.jnjc{
  display: flex;
}
p.sh {
    width: 32vw;
    height: 45vh;
    animation: skeleto-loading 2s linear infinite alternate;
    margin: 6px;
    border-radius: 11px;
}
p.hc {
    animation: skeleto-loading 2s linear infinite alternate;
    width: 51px;
    height: 52px;
    border-radius: 52px;
    color: transparent;
}
p.hvs {
    animation: skeleto-loading 2s linear infinite alternate;
    width: 121px;
    height: 26px;
    border-radius: 5px;
    margin-left: 3%;
}
.ss {
    display: block;
}
.ss {
    left: 25vw;
    top: 2%;
    width: 37%;
    height: 97%;
    border-radius: 10px;
}
p.hcs {
    width: 55px;
    height: 55px;
}
.djkbcd {
    width: 55%;
}
</style>
<script>
$('#skele').append('<div  class="skeletons" id="loadingDiv"> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> </div>');
$(window).on('load', function(){
  setTimeout(removeLoader, 1500); 
  //wait for page load PLUS two seconds.
});
function removeLoader(){
    $( "#loadingDiv" ).fadeOut(1000, function() {
 //makes page more lightweight 
    $('.feed-row').show();
    $('#xm').show();
    $('#xo').show();
    $('#xp').show();
    $( "#loadingDiv" ).remove(); 
      
 });  
}
</script>

<style>

.ss{
  width: 
}
.addd-container {
    height: 62vh;
}
  .loasder {
    opacity: .7;
    animation: skeletons-loading 5s linear infinite alternate;
    height: 6px;
}

textarea.text {
    position: absolute;
    bottom: 17%;
    width: 99%;
    padding: 8px;
    border: 2px solid #127ef7;
    color: inherit;
    background: no-repeat;
    font-size: 18px;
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
    left: 4%;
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
    left: 4%;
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
<?php include("csi/responsive.php");?>