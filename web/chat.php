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
<title>chat · mashfied</title>
<link rel="stylesheet" href="../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  
        <?php 
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
        ?>
        <?php
          $sender = $row['unique_id'];
          $me = $_SESSION['unique_id'];
          $l = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$row['unique_id']}' AND outgoing_msg_id = '{$_SESSION['unique_id']}' ORDER BY msg_id DESC");
          $last_id = mysqli_fetch_assoc($l);
          if(mysqli_num_rows($l) > 0){
            $id = $last_id['msg_id'];
            $e = mysqli_query($conn, "SELECT * FROM lastmess WHERE user_id = '{$row['unique_id']}' AND unique_id = '{$_SESSION['unique_id']}' ORDER BY l_id DESC");
            $resu = mysqli_fetch_assoc($e);
            if(mysqli_num_rows($e) > 0){
              $l = mysqli_query($conn, "UPDATE lastmess SET last_id = '{$id}' WHERE unique_id = '{$_SESSION['unique_id']}' AND user_id = '{$sender}'");
            }else{
              $insert = mysqli_query($conn, "INSERT INTO lastmess (unique_id, user_id, last_id)
              VALUES ('{$me}','{$sender}','{$id}') ");
            }
          }
          
             
          //$l = mysqli_query($conn, "UPDATE lastmess SET last_id = '{$i}' WHERE unique_id = '{$_SESSION['unique_id']}' AND user_id = '{$_GET['user_id]}' ");
            
        ?>
  <body class="<?php echo $row['mode']?>">

    <div class="feeds" id="<?php echo empty($_GET['page'])?'pageContent':''; ?>">
      
        <div class="boodyy">
        <div class="chater">
            <?php include("php/chat.php")?>
        </div>
        
        </div>
   
    
    </div>

    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
    
</body>
<?php include("php/footer.php");?>
<script src="javascript/videos.js"></script>

<style>
.boodyy {
    position: absolute;
    width: 46vw;
    margin-top: 0vh;
    height: 98vh;
    padding: 11px;
    display: flex;
    box-shadow: 0px 8px 16px 0px rgb(97 91 91 / 19%);
    background: #cbcbcb12;
    border-radius: 15px;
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
body.dark-mode {
    background: black;
    color: white;
}
body.Light-mode {
    background: white;
    color: black;
}

    a#joy {
    background: #dbdbdb54;
    width: fit-content;
}
.chater {
    height: 93vh;
    position: absolute;
    right: 0%;
} 
.sidepan {
    width: 45%;
    padding: 12px;
    border-right: 2px solid grey;
}
</style>

<?php include("csi/responsive.php");?>