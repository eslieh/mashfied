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
<style>
  p#s {
    font-weight: 600;
}
</style>
    <div class="feeds" id="pageContent">
    <?php
        include('get/notification.php');
    ?>
    </div>

    <?php include("php/left-side.php");?>
    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
<?php include("php/footer.php");?>
<script>
$('.feeds').append('<div class="ss" id="loadingDiv"></div>')
$(window).on('load', function(){
  setTimeout(removeLoader, 500); //wait for page load PLUS two seconds.
});
function removeLoader(){
    $( "#loadingDiv" ).fadeOut(500, function() {
 //makes page more lightweight 
      $('.vic').toggle("slide");
      $( "#loadingDiv" ).remove();       
 });  
}
</script>
</html>
<style>
span.date {
    color: grey;
}
p.nott {
    font-size: 22px;
    margin-left: 4%;
}
.feeds {
    position: absolute;
    width: 37%;
    padding: 0px;
    margin-left: 25%;
    border-radius: 19px;
    margin-top: 1vh;
    height: fit-content;
    box-shadow: 0 0 128px 0 rgb(0 0 0 / 10%), 0 32px 64px -48px rgb(0 0 0 / 50%);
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
    border-radius: 19px;
}
img.imag {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 54px;
}
</style>
<?php include("csi/responsive.php");?>