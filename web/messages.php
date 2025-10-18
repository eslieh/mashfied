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
<title>messages</title>
<body class="<?php echo $row['mode']?>" id="load">
<style>
  p#d {
    font-weight: 600;
}
</style>
    <div class="feeds">
    <div class="boodyy">
    <?php include("php/mes.php")?>
    </div>  
    
    </div>

    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
<?php include("php/footer.php");?>
</html>
<script src="javascript/videos.js"></script>
<script src="javascript/users.js"></script>
<style>
    a#joy {
    background: #dbdbdb54;
    width: fit-content;
}
.boodyy {
    position: absolute;
    width: 100%;
    margin-top: 0vh;
    height: fit-content;
    padding: 11px;
    background: red;
    box-shadow: 0px 8px 16px 0px rgb(97 91 91 / 19%);
    background: #cbcbcb12;
    border-radius: 23px;
}
body.darkmode {
    background: #323232;
    color: white;
}
.feeds {
    position: absolute;
    width: 47%;
    padding: 0px;
    margin-left: 25%;
    border-radius: 19px;
    margin-top: 1vh;
    height: 100vh;
    box-shadow: 0 0 128px 0 rgb(0 0 0 / 10%), 0 32px 64px -48px rgb(0 0 0 / 50%);
}

</style>
<?php include("csi/responsive.php");?>