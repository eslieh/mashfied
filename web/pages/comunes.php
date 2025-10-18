<?php
    include('header.php')
?>

<body class="darkmode">
<style>
a.a {
  display: flex;
  justify-content: flex-start;
  align-items: center;  
  width: fit-content;
  font-size: 26px;
  padding-left: 16px;
  border-radius: 49px;
  margin-top: 8px;
  padding-bottom: 18px;
}

.controls {
  position: fixed;
  justify-content: center;
  display: block;
  align-items: center;
  width: 25%;
  background: inherit;
  height: 100vh;
}
p.a {
  font-size: 23px;
  margin-top: 12px;
  margin-left: 21px;
}
.controls img {
  width: 10%;
  margin-left: 1%;
  margin-top: 4%;
}
</style>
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
<?php include('controls.php')?>
   <div class="responds">
        <div class="logooo">
                <div class="conten">
                <p class="logo">.</p>
                <p class="mashfied">communities</p>
            </div>
        </div>
        <a href="c+.php">
            <div class="app-container" id="add">
                <i class="mdi mdi-plus-circle"></i>
                <p class="appname">Create a comunity</p>
            </div>
        </a>

        <div class="comunes-list">
        <?php
            $com=mysqli_query($conn, "SELECT *FROM communities ORDER BY id  DESC");
            while($raw = mysqli_fetch_assoc($com)){
                ?>
                <a href="communities.php?k-id=<?php echo $raw['c_unique_id']?>&entrypoint=comunes.php"><div class="app-container">
                    <img src="../../sources/profiles/<?php echo $raw['img_url']?>" alt="" class="profile">
                    <p class="appname"><?php echo $raw['c_name']?></p>
                </div></a>
            <?php
            }
        ?>
        </div>
   </div>
   <div class="header">
        <a href="<?php echo $_GET['entrypoint']?>"><i class="mdi mdi-arrow-left"></i></a>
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
    font-size: 30px;
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    width: fit-content;
    border-radius: 2px 20px 20px 20px;
    color: white;
    padding: 9px;
}
img.profile {
    width: 100%;
    height: 100%;
    border-radius: 20px;
    /* border-radius: 68%; */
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
