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
      <body class="<?php echo $row['mode']?>"  id="load">
<style>
  p#i {
    font-weight: 600;
}
</style>
    <div class="feeds" id="<?php echo empty($_GET['page'])?'pageContent':''; ?>">
      <div class="cjj">
        <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
      </div>
      <?php include("php/communities.php")?>
    
      <title>Communities | mashfied</title>
    </div>

    <?php include("php/left-side.php");?>
    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
</html>
<script src="javascript/videos.js"></script>
<style>
a#cate {
    background: #dbdbdb54;
    width: fit-content;
}
body.darkmode {
    background: #323232;
    color: white;
}
p.commcsc {
    font-size: 27px;
}
button.backb {
    background: no-repeat;
    border: none;
    color: inherit;
    font-size: 25px;
    margin-right: 12px;
}
.cjj {
    display: flex;
    width: 37%;
    padding: 9px;
    border-radius: 14px 14px 1px 1px;
    position: fixed;
}
.feeds {
    position: absolute;
    width: 37%;
    padding: 0px;
    margin-left: 25%;
    background: #44434330;
    border-radius: 19px;
    margin-top: 1vh;
    height: fit-content;
    box-shadow: 0 0 128px 0 rgb(0 0 0 / 10%), 0 32px 64px -48px rgb(0 0 0 / 50%);
}

</style>
<?php include("csi/responsive.php");?>