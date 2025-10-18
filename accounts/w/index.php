<?php 
  session_start();
  
  if (isset($_COOKIE["unique_id"])) {
      $_SESSION['unique_id'] = $_COOKIE["unique_id"];
      header("location: ../../web");
  }elseif(isset($_SESSION['unique_id'])){
    header("location: ../../web");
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
    width: 62px;
    height: 55px;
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
          <input type="text" name="email" placeholder="Enter Email or Phone" required  >
        </div>
        <div class="field input">
          <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        <div class="field button">
          <input type="submit" name="submit" value="Continue to Mashfied">
        </div>
        <div class="field button">
          <div class="link">Don't have an account? <a class="linktexht" href="signup.php">signup now</a></div> 
        </div> 
    </form>
      </div>
    </section>
    <div class="fooottttt">
      <div class="firts">
        <a href="../../about" class="hreee">about</a>
        <a href="../../contact" class="hreee">contact</a>
        <a href="../../lifeatmashfied" class="hreee">lifeatmashfied</a>
        <a href="../../bussiness" class="hreee">bussiness</a>
        <a href="../../developers" class="hreee">developers</a>
      </div>
      <div class="ssss">
          <p class="ff">© 2023</p>
      </div>
      <div class="ssss">
        <p class="ff">mashfied.com , a Victor Eslieh production</p>
      </div>
    </div>
  </div>
  
  
  <script src="javascript/pass-show-hide.js"></script>
  <script src="javascript/login.js"></script>

</body>
</html>

<style>
.fooottttt {
    position: absolute;
    background: linear-gradient(45deg, #53a9fa, #2965ff);
    width: 100%;
    height: 14%;
    bottom: 0%;
    padding-top: 13px;
}
.ccc{
  display: block;
}
.firts {
    width: 100%;
    display: flex;
    justify-content: space-evenly;
}
.ssss {
    display: flex;
    justify-content: center;
}
</style>