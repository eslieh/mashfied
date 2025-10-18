<?php
    include('../php/header.php')
?>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
<link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
<body class="darkmode">
<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../../accounts/m/");
  }
?>
    <?php 
      $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
      if(mysqli_num_rows($sql) > 0){
        $row = mysqli_fetch_assoc($sql);
      }
    ?>
    <div class="welcome">
        <p class="welcome">
            Hi <?php echo $row['uname']?>,
            welcome to mashfied,
            we value your presence,
            Please tell us a little bit about yourself
        </p>
        <form action="../php/action.php" method="post" class="action" enctype="multipart/form-data" autocomplete="off">
            <input type="text" name="u_id"value="<?php echo $row['unique_id']?>" hidden>
            <input type="text" placeholder="Enter your interests, Passions or profession" name="profession">
            <textarea name="bio" id="" cols="30" placeholder="Enter your bio, a little bit about yourself" rows="10"></textarea>
            <input type="submit" name="submit" value="done">
        </form>
        </div>
    </div>
    <div class="communities">
        
    </div>
    <div class="uder">
        <a href="../"><button class="done">Skip</button></a>
    </div>
</body>
</html>