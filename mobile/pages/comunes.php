<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="../../assets/fonts/css/all.css" rel="stylesheet">
    <link rel="shortcut icon" href="../../logo.png" type="image/x-png">
    <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>
<?php 
  session_start();
  include_once "../php/config.php";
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
            background: black;
            color: white;
        }
    </style>
    
   <div class="responds">
        <div class="comunes-list" style>
        <?php
            include("../get5/communities.php");
        ?>
        
        
        </div>
        <style>
div#loadingDiv {
    width: 100%;
    height: 28vh;
    display: block;
}

.kcjbs {
    width: 100%;
    background: #80808059;
    height: 88%;
    margin-top: 6%;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
}
.kjcca {
    height: 19%;
    margin-top: 13px;
    display: block;
}
.kjcbkd {
    height: 62%;
    background: #80808059;
    margin: 6px;
    width: 45%;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
    border-radius: 10px;
}
.kjbscs {
    height: 62%;
    background: #80808059;
    margin: 6px;
    width: 35%;
    border-radius: 10px;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
}
.kjbsdskbh {
    width: 32%;
    background: #80808059;
    height: 21px;
    position: absolute;
    right: 3%;
    height: 22%;
    margin-top: -14%;
    border-radius: 55px;
    opacity: .7;
    animation: skeletons-loading 2s linear infinite alternate;
}


        </style>
   </div>
   <div class="headerss">
        <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
        <p class="nott"> Communities</p>
    </div>
</body>
</html>
<script src="../javascript/jquery.js"></script>
<script>
$('.comunes-list').append('<div id="loadingDiv" class="loasdedr"><div class="kcjbs"></div><div class="kjcca"><div class="kjcbkd"></div><div class="kjbscs"></div><div class="kjbsdskbh"></div></div><div class="kcjbs"></div><div class="kjcca"><div class="kjcbkd"></div><div class="kjbscs"></div><div class="kjbsdskbh"></div></div><div class="kcjbs"></div><div class="kjcca"><div class="kjcbkd"></div><div class="kjbscs"></div><div class="kjbsdskbh"></div></div><div class="kcjbs"></div><div class="kjcca"><div class="kjcbkd"></div><div class="kjbscs"></div><div class="kjbsdskbh"></div></div></div>');
$(window).on('load', function(){
  setTimeout(removeLoader, 2000); //wait for page load PLUS two seconds.
});
function removeLoader(){
    $( "#loadingDiv" ).fadeOut(1000, function() {
 //makes page more lightweight 
      $('.app-container').show();
      $( "#loadingDiv" ).remove(); 
      
  });  
}
</script>
<script src="javascript/videos.js"></script>
<style>
.loasder {
    opacity: .7;
    animation: skeletons-loading 5s linear infinite alternate;
    height: 6px;
}

@keyframes skeletons-loading {
  0% {
    background-color: grey;
}
100% {
    background-color: #80808059;
}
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
}
p.nott {
    font-size: 20px;
}
button.backb {
    font-size: 19px;
    padding: 5px;
    border: none;
    background: no-repeat;
    color: inherit;
}
a{
    color: inherit;
}
.famer {
    color: gray;
    font-size: 12px;
}
.logooos {
    background: #8080803b;
    display: flex;
    align-items: center;
    padding: 45px;
    font-size: 25px;
    color: inherit;
}
img.s {
    width: 79px;
}
.responds i {
    font-size: 71px;
    width: 21%;
}
i.mdi.mdi-heart {
    color: red;
}
button.joijnb {
    position: absolute;
    right: 2%;
    margin-top: -9%;
    width: 26%;
    font-size: 18px;
    padding: 5px;
    border: none;
    border-radius: 55px;
    background: linear-gradient(45deg, #aa3fe9, #fe9500);
    color: white;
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
    font-size: 17px;
    font-weight: 600;
    border-bottom: 1px solid gray;
}
.community {
    padding: 2px;
    display: block;
    height: 8vh;
}

p.appname {
    font-size: 30px;
    width: 98%;
    border-radius: 20px;
    color: white;
    background: linear-gradient(1deg, #121212, transparent);
    padding: 8px;
    margin-top: -66px;
    position: absolute;
}
img.profile {
    width: 100%;
    height: 28vh;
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
    margin-top: 6vh;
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
img.search {
    width: 43px;
    height: 43px;
    object-fit: cover;
}
.headers {
    position: fixed;
    padding: 4px;
    background: no-repeat;
    display: flex;
    width: 51px;
    justify-content: start;
    top: 2vh;
    border-radius: 27px;
    height: 56px;
    right: 5%;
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
    width: fit-content;
    color: inherit;
    padding: 9px;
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
