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
<body class="<?php echo $row['mode']?>" id="load">
    <div class="feeds" id="pageContent">
          <div class="boodyy"></div>
    </div>

    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
<?php include("php/footer.php");?>
</html>
<style>
span.date {
    color: grey;
}
p.nott {
    font-size: 22px;
    margin-left: 4%;
}
.headerss {
    display: flex;
    font-size: 29px;
    align-items: center;
    position: fixed;
    background: inherit;
    width: 100%;
    top: 0;
    font-weight: bold;
    padding: 7px;
}
span.unamee {
    font-weight: bold;
}
p.textxx {
    font-size: 19px;
    padding: 8px;
}
.containerrrrr {
    align-items: center;
    display: flex;
    border-radius: 37px;
    padding-top: 8px;
    padding-left: 8px;
    margin-top: 4px;
}
.containerrrrr.seen{
    background: #80808082;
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
.boodyy {
    position: absolute;
    width: 100%;
    margin-top: 6vh;
    height: fit-content;
    padding: 11px;
    background: red;
    box-shadow: 0px 8px 16px 0px rgb(97 91 91 / 19%);
    background: #cbcbcb12;
    border-radius: 23px;
}
img.imag {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 54px;
}
</style>