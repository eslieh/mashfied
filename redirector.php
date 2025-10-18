<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="mashfied.png" type="image/x-png">
    <title>mashfied</title>
</head>
<body>
    <img src="mashf.png" alt="" class="img">
    <img src="Capture.JPG" alt="" class="imd">
    <img src="roller.gif" alt="" class="loader">
</body>
</html>
<?php
if(isset($_GET['community'])){
?>
<script type="text/javascript">
    if(screen.width <= 600){
        window.setTimeout(function(){
            location.href="mobile/pages/communities.php?k-id=<?php echo $_GET['community']?>";
        }, 5000);
    }
   else{
      window.setTimeout(function(){
        location.href="web/community/?k-id=<?php echo $_GET['community']?>";
        }, 5000);
    }
</script>
<?php
}elseif(isset($_GET['user'])){
    ?>
    <script type="text/javascript">
        if(screen.width <= 600){
            window.setTimeout(function(){
                location.href="mobile/pages/users.php?user_id=<?php echo $_GET['user']?>";
            }, 5000);
        }
       else{
          window.setTimeout(function(){
            location.href="web/profile/?user_id=<?php echo $_GET['user']?>";
            }, 5000);
        }
    </script>
    <?php
}elseif(isset($_GET['squad'])){
    ?>
    <script type="text/javascript">
        if(screen.width <= 600){
            window.setTimeout(function(){
                location.href="mobile/squad/about/?sq=<?php echo $_GET['squad']?>";
            }, 5000);
        }
       else{
          window.setTimeout(function(){
            location.href="web/squad/?=<?php echo $_GET['squad']?>";
            }, 5000);
        }
    </script>
    <?php
}else{
    ?>
    <script type="text/javascript">
        if(screen.width <= 600){
            window.setTimeout(function(){
                location.href="mobile/";
            }, 5000);
        }
       else{
          window.setTimeout(function(){
            location.href="web/";
            }, 5000);
        }
    </script>
    <?php
}
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  text-decoration: none;
  font-family: 'Poppins', sans-serif;
}
img.loader {
    position: absolute;
    background: no-repeat;
    width: 47px;
    height: 47px;
    margin-top: 85vh;
    margin-left: 58vh;
}
img.img{
    visibility: hidden;
}
img.imd {
    width: 100%;
    position: absolute;
    height: 100%;
    margin-left: -22%;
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
    font-size: 46px;
}
.conten{
    display: flex;
}
@media screen and (max-width: 600px) {
    body {
    display: flex;
    padding: 0px;
    margin-left: 0px;
}
img.img{
    visibility: visible;
    width: 100%;
    height: 100vh;
}
img.loader {
    position: absolute;
    background: no-repeat;
    width: 47px;
    height: 47px;
    margin-top: 85vh;
    margin-left: 43vw;
}
.conten {
    margin-top: 33vh;
    display: none;
}
img.imd{
    display: none;
}
}
</style>
