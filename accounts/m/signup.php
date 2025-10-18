<?php 
  session_start();
  if(isset($_SESSION['unique_id'])){
    header("location: ../../mobile/index.php");
  }
?>
<?php
    include_once "php/header.php";
?>
  <div class="welcome-text">
    <div class="welcomer">
    <img src="../../mashfied.png" alt="" class="kbhcx">
      <p class="name">mashfied</p>
    </div>
<style>
  img.kbhcx {
    width: 59px;
    height: 51px;
    margin-top: 8px;
}

</style>
    <div class="text">
      <p class="text">
        welcome to mashfied. Find spaces and communities of people you share your interests, gifts and passions: From music, Art, Technology an so much more. Sign up for free
      </p>
    </div>
  </div>
  <div class="wrapper_login">
    <section class="form signup">
        <header>Sign up</header>
      <style>
        .menu_items{
          display: flex;
        margin-left: -106px
        }
      </style>
      <form action="#" method="POST" enctype="multipart/form-data" autocomplete="off">
        <div class="error-text"></div>
        <div class="field input">
          <input type="text" name="email" placeholder="Enter your email or Phone" >
        </div>
        <div class="field input">
          <input type="password" name="cpassword" placeholder="Enter a password" >
          <i class="fas fa-eye"></i>
        </div>
        <div class="field input">
          <input type="password" name="password" placeholder="Confirm your password" >
          <i class="fas fa-eye"></i>
        </div>
        <div class="field button">
          <input type="submit" name="submit" value="Continue to Mashfied">
        </div>
        <div class="field button">
          <div class="link">have an account alrady? <a class="linktext" href="index.php">Login now</a></div> 
        </div> 
      </form>
        

    </section>
  </div>

  <script src="javascript/signup.js"></script>

</body>

</html>
