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
    header("location: ../../accounts/w/");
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
        <img src="../../sources/profiles/<?php echo $row['p_image']?>" alt="" class="jcjhc">
            Hi <?php echo $row['uname']?>,
            welcome to mashfied,
            we value your presence,
            Please tell us a little bit about yourself
        </p>
        <form action="../php/action.php" method="post" class="action" enctype="multipart/form-data" autocomplete="off">
            <div class="cc">
            <input type="text" name="u_id"value="<?php echo $row['unique_id']?>" hidden required>
            <input type="text" placeholder="Enter your interests, Passions or profession" name="profession" required>
            <textarea name="bio" id="" cols="30" placeholder="Enter your bio, a little bit about yourself" rows="10" required></textarea>
            <input type="submit" name="submit" value="done">    
            </div>
            
        </form>
        </div>
    </div>
    <div class="communities">
        
    </div>

</body>
</html>
<style>
img.jcjhc {
    width: 81px;
    height: 81px;
    border-radius: 49px;
    object-fit: cover;
}
    form.action {
    display: flex;
    justify-content: center;
    margin-top: 22vh;
}
.cc {
    display: block;
    height: 65vh;
}
input[type="text"] {
    width: 100%;
    height: 7vh;
    padding: 20px;
    border: none;
    border-radius: 26px;
    background: #d9d8d8;
    font-size: 17px;
}
textarea {
    width: 94%;
    border-radius: 21px;
    padding: 9px;
    font-size: 16px;
    margin-top: 7px;
    background: #bfbaba8c;
}
input[type="submit"] {
    padding: 10px;
    border-radius: 2px 25px 25px 25px;
    background: yellow;
    border: none;
    font-size: 18px;
}
p.welcome{
    display: flex;
    align-items: center;
}
</style>