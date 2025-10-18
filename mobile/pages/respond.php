<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="../../logo.png" type="image/x-png">
    <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <title>mashfied</title>
</head>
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
<body class="<?php echo $row['mode']?>">
    <style>
        body.Light-mode {
            background: white;
        }
        body.dark-mode {
            background: #323233;
            color: white;
        }
        a{
            color: inherit;
        }
    </style>
        <?php 
include "../php/alive/config.php"
?>
   <div class="responds">
      <?php
        $fee_id = $_GET['fid'];
        $sqli = mysqli_query($conn, "SELECT * FROM responds WHERE feed_uid = '{$fee_id}' ORDER BY id asc");
        if(mysqli_num_rows($sqli) > 0){
          while($rew = mysqli_fetch_assoc($sqli)){
            ?>
            <div class="detailer">
              <div class="user-container">

                <a href="users.php?user_id=<?php echo $rew['unique_id']?>&entrypoint=../"><img src="../../sources/profiles/<?php
                  $he = $rew['unique_id'];
                  $sql0 = mysqli_query($conn, "SELECT *FROM users WHERE unique_id = '{$he}' ");
                  if(mysqli_num_rows($sql0) > 0){
                      $mew = mysqli_fetch_assoc($sql0);
                      echo $mew['p_image'];
                  }
              ?>
              " class="sende" alt=""></a>
                <div class="ndcdb">
                <p class="unamee"><?php
                      echo $mew['uname'];
                
                 ?></p>
                 <p class="soss"><?php echo $mew['knowledge']?></p>
                </div>
              </div>

              <div class="reply_text">
                <div class="dropdown">
                    <a class="vi"></a><i class="mdi mdi-dots-horizontal"></i></a>
                    <div class="dropdown-content">
                        <button class="ad"><a href="report.php?user_id=<?php echo $mew['unique_id']?>"><p class="report-user">Report user</p></a></button>
                        <button class="ad"><a href="../php/chat.php?user_id=<?php echo $mew['unique_id']?>&entrypoint=jscbhscvhcvcviugutf mbe xugbf o victo rkuuuudgd" class="message">message</a></button>
                    </div>
                                    
                </div>
                <p class="reply_texts"><?php echo $rew['respond_text']?></p>
                
              </div>

            </div>

          <?php
          }
        }
      ?>
      <style>
        
        .dropdown {
          position: relative;
          display: inline-block;
          }

          button.ad {
    background: red;
    font-size: 24px;
    padding: 18px;
    border: none;
    border-radius: 36px;
    margin: 44px;
}
button.ad {
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    font-size: 24px;
    padding: 18px;
    border: none;
    border-radius: 36px;
    margin: 44px;
    color: white;
}
a{
  color: inherit;
}                          /* Dropdown Content (Hidden by Default) */
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f973;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
            z-index: 1;
            width: 77vw;
            height: 38vh;
            margin-left: -7vw;
            border-radius: 25px;
        }

                                          /* Links inside the dropdown */
          .dropdown-content a.vi {
          color: black;
          padding: 12px 16px;
          text-decoration: none;
          display: block;
          }

                                          /* Change color of dropdown links on hover */
          .dropdown-content a.vi:hover {background-color: #f1f1f1}

                                          /* Show the dropdown menu on hover */
          .dropdown:hover .dropdown-content {
          display: block;
          }

                                          /* Change the background color of the dropdown button when the dropdown content is shown */
          .dropdown:hover .dropbtn {
          background-color: #3e8e41;
          }
      </style>
    </div>
    <?php 
    $re = $_GET["ce"];
    $sw = mysqli_query($conn, "SELECT*FROM users WHERE unique_id='{$re}'");
    $e = mysqli_fetch_assoc($sw);
   ?>
    <div class="header">
        <a href="<?php echo $_GET['entrypoint']?>"><button class="back" ><i class="mdi mdi-arrow-left"></i></button></a>
        <p class="me">
        <?php 
                  echo "Replyng to ";
                  echo $e['uname'];
                  echo "'s feed";
          
              
            ?>
    </div>
   <div class="controlss">
          <form action="../php/responds.php" method="post" class="respoand">
            <input type="text" class="input"name="text" id="" name="responder" placeholder="respond">
            <input type="text"  class="community" name="community" value="<?php echo $_GET['k-id']?>" hidden>
            <input type="text"  class="sender" name="sender" value="<?php echo $_GET['ce']?>" hidden>
            <input type="text"  class="feed" name="feed" value="<?php echo $_GET['fid']?>" hidden>
              <input type="text"  class="you" name="you" value="<?php echo $_SESSION['unique_id']?>" hidden>
            <button class="button" type="submit"><i class="mdi mdi-send"></i></button>
            <div class="error-text"></div>
          </form>
         </section>
         
         
      </div>
   </div>
   <script src="../javascript/respond.js"></script>
   <script>
    $("textarea").keyup(function(e) {
        while($(this).outerHeight() < this.scrollHeight + parseFloat($(this).css("borderTopWidth")) + parseFloat($(this).css("borderBottomWidth"))) {
            $(this).height($(this).height()+1);
        };
    });
   </script>

</body>
</html>
<style>
form.respoand {
    bottom: 0%;
    position: absolute;
    display: flex;
    padding: 11px;
    background: no-repeat;
}
button.submit {
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    padding: 9px;
    font-size: 27px;
    border-radius: 50%;
    height: 51px;
    width: 51px;
    margin-left: 6px;
    border: none;
    color: white;
}
.ndcdb{
  display: block;
}
p.soss {
    font-size: 14px;
    margin-top: -16px;
    margin-left: 10px;
}
.reply_text {
    margin-left: 17vw;
    width: fit-content;
    color: inherit;
    margin-top: -16px;
    padding: 9px;
    font-size: 20px;
    border-radius: 15px;
    font-weight: 600;
    background: #80808038;
}
.user-container {
    align-items: center;
    display: flex;
}
p.unamee {
    padding: 6px;
    margin-top: -22px;
    font-size: 24px;
}
img.sende {
    width: 60px;
    margin-top: 0px;
    height: 60px;
    object-fit: cover;
    border-radius: 50%;
}
.body {
    position: absolute;
    margin-top: 16%;
    width: 100%;
    padding: 3px;
}

button.back {
    border: none;
    background: no-repeat;
    font-size: 32px;
    color: white;
}
img.preview {
    width: 78%;
    margin-top: -47vh;
    position: absolute;
    border-radius: 20px;
    margin-left: 3%;
}
button#custom-btn {
    width: 18%;
    font-size: 32px;
    height: 65px;
    color: white;
    background: no-repeat;
    border: none;
}
video.preview {
    width: 75%;
    margin-top: -68vh;
    position: absolute;
    border-radius: 20px;
    margin-left: 3%;
}
textarea {
    width: 100%;
    height: 62px;
    color: white;
    font-size: 25px;
    padding: 16px;
    border: none;
    background: no-repeat;
}


form.respond {
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    width: 96%;
    margin-left: 2%;
    height: fit-content;
    height: 82px;
    padding: 15px;
    border-radius: 51px;
    display: flex;
}
p.me {
    font-size: 19px;
    padding: 10px;
    color: white;
}
input[type="submit"] {
    background: blue;
    border-radius: 50%;
    height: 100%;
    width: 19%;
}
button.as {
    width: 18%;
    border-radius: 32px;
    font-size: 33px;
    border: none;
}


</style>
