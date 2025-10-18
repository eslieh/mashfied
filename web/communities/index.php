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
    <div class="feeds" id="<?php echo empty($_GET['page'])?'pageContent':''; ?>">
    <?php include("php/communities.php")?>
    
    </div>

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


</style>