<?php 
  if (isset($_COOKIE["unique_id"])) {
    $_SESSION['unique_id'] = $_COOKIE["unique_id"];
    header("location: ../../mobile");
}elseif(isset($_SESSION['unique_id'])){
  header("location: ../../mobile");
}
?>
<?php
    include_once "php/header.php";
?>
<body>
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
        Find spaces and communities of people you share your interests, gifts and passions
      </p>
    </div>
  </div>
  <div class="wrapper_login">
    <section class="form login">
      <header>Login</header>
      <form action="#" method="POST" enctype="multipart/form-data" autocomplete="off">
        <div class="error-text"></div>
        <div class="field input">
          <input type="text" name="email" placeholder="Enter your email or Phone" required>
        </div>
        <div class="field input">
          <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        <div class="field button">
          <input type="submit" name="submit" value="Continue to mashfied">
        </div>
        <div class="field button">
          <div class="link">Dont have an account ? <a class="linktext" href="signup.php">signup now</a></div> 
        </div> 
    </form>
      </div>
    </section>
  </div>
  <div class="footer">
    <o class="v">mashfied.com</o>
    <p class="c">copyright 2023</p>

  </div>
  <style>
    p.text {
    color: black;
}
  </style>
  
  <script src="javascript/pass-show-hide.js"></script>
  <script src="javascript/login.js"></script>

</body>
</html>
