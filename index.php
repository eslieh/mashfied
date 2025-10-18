<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="logo.png" type="image/x-png">
    <title>mashfied</title>
</head>
<body class="mashfied">
  
    <div class="mash">
        <div class="outer">
            <div class="inner"></div>
        </div>
    </div>
</body>
<style>
.outer {
    width: 64px;
    height: 64px;
    background: linear-gradient(163deg, #01dcff, #0043ff);
    border-radius: 70px 70px 26px 70px;
    display: flex;
    justify-content: center;
    align-items: center;
}
.inner {
    width: 50px;
    height: 50px;
    background: white;
    border-radius: 55px 55px 20px 55px;
}
</style>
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
            location.href="web/squad/about.php?sq=<?php echo $_GET['squad']?>";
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
body.mashfied {
    display: flex;
    justify-content: center;
    width: 100%;
    height: 96vh;
    align-items: center;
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
    width: 92px;
    height: 64px;
    /* margin-left: -51%; */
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


}
</style>
