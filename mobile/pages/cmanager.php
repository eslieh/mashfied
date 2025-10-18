<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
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
<?php
    $u_id = $_SESSION['unique_id'];
    $c_id = $_GET['cid'];
    $admin= $_GET['adm'];
    if($admin = $u_id){
        $sqli = mysqli_query($conn, "SELECT * FROM communities WHERE c_unique_id = {'$c_id'} AND unique_id = {$_SESSION['unique_id']} ");
        if(mysqli_num_rows($sqli) > 0){
            $com = mysqli_fetch_assoc($sqli);
        }
    }
    else{
        header("location: comunes.php");
    }
?>
<body class="darkmode">
    
   <div class="responds">
        <div class="logooo">
                <div class="conten">
                <p class="logo">.</p>
                <p class="mashfied">admin</p>
            </div>
        </div>
        <a href="c+.php">
            <div class="app-container">
                <i class="mdi mdi-plus-circle"></i>
                <p class="appname">Create a comunity</p>
            </div>
        </a>

        <div class="comunes-list">
        <?php
            $com=mysqli_query($conn, "SELECT *FROM communities ORDER BY id  DESC");
            while($raw = mysqli_fetch_assoc($com)){
                ?>
                <a href="communities.php?k-id=<?php echo $raw['c_unique_id']?>"><div class="app-container">
                    <!--<img src="../../sources/profiles/<?php echo $row['p_image']?>" alt="" class="profile">-->
                    <i class="mdi mdi-plus-circle"></i>
                    <p class="appname"><?php echo $raw['c_name']?></p>
                </div></a>
            <?php
            }
        ?>
        </div>
   </div>
   <div class="header">
        <a href="../"><i class="mdi mdi-arrow-left"></i></a>
    </div>
</body>
</html>
<style>
.responds i {
    font-size: 71px;
    width: 21%;
}
i.mdi.mdi-heart {
    color: red;
}

.app-container:hover {
    background: #0fa9fb78;
}
.app-container {
    width: 100%;
    display: flex;
    align-items: center;
    font-size: 27px;
    padding: 4px;
    border-radius: 44px;
    margin-top: 7px;
}
p.appname {
    margin-left: 11px;
    font-size: 33px;
}
img.profile {
    width: 71px;
    height: 71px;
    border-radius: 68%;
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
    font-size: 46px;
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
