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
<body class="darkmode">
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
          $sql1 = mysqli_query($conn, "SELECT * FROM communities WHERE unique_id = {$_SESSION['unique_id']} AND c_unique_id =  {$_GET['c_id']} ");
          if(mysqli_num_rows($sql) > 0){
          $raw = mysqli_fetch_assoc($sql1);
          }
          else{
            header("location: ../");
          }
        ?>

   <div class="responds">
        <div class="cover">
            <img src="../test.jpg" alt="" class="cover">
        </div>
        <div class="community-name">
            <p class="comun"><?php echo $raw['c_name']?></p>
        </div>
        <div class="description">
            <p class="description">
                welcome every body for the technplogy commmunity where we share everything we know and help each oth
            </p>
        </div>
        <div class="community-population">
            <div class="container">
                <i class="mdi mdi-account-multiple"></i>
                <div class="i">
                    <p class="i">Members</p>
                    <span class="i">12M+</span>
                </div>
            </div>
            <div class="container">
                <i class="mdi mdi-bowl"></i>
                <div class="i">
                    <p class="i">feeds</p>
                    <span class="i">1B+</span>
                </div>
            </div>
            <div class="container">
                <i class="mdi mdi-video"></i>
                <div class="i">
                    <p class="i">Media</p>
                    <span class="i">12M+</span>
                </div>
            </div>
        </div>
        <div class="join">
            <button class="join">Join</button>
        </div>
   </div>
   <div class="header">
        <a href="../"><i class="mdi mdi-arrow-left"></i></a>
    </div>
</body>
</html>
<style>
.responds {
    padding: 2%;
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
