<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../../");
  }
?>

<link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
<?php include_once "../php/header.php"; ?>

        <?php
        $sqla = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
        if(mysqli_num_rows($sqla) > 0){
          $rew = mysqli_fetch_assoc($sqla);
        }else{
          header("location: ../");
        } 
          $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$user_id}");
          if(mysqli_num_rows($sql) > 0){
            $row = mysqli_fetch_assoc($sql);
          }else{
            header("location: ../");
          }
        ?>
<body class="<?php echo $rew['mode']?>">
<?php
$sender = $row['unique_id'];
$me = $_SESSION['unique_id'];
$l = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$row['unique_id']}' AND outgoing_msg_id = '{$_SESSION['unique_id']}' OR outgoing_msg_id = '{$row['unique_id']}' AND incoming_msg_id = '{$_SESSION['unique_id']}' ORDER BY msg_id DESC");
$last_id = mysqli_fetch_assoc($l);
if(mysqli_num_rows($l) > 0){
  $id = $last_id['msg_id'];
  echo $id;
  $e = mysqli_query($conn, "SELECT * FROM lastmess WHERE user_id = '{$row['unique_id']}' AND unique_id = '{$_SESSION['unique_id']}' ORDER BY l_id DESC");
  $resu = mysqli_fetch_assoc($e);
  if(mysqli_num_rows($e) > 0){
    $l = mysqli_query($conn, "UPDATE lastmess SET last_id = '{$id}' WHERE unique_id = '{$_SESSION['unique_id']}' AND user_id = '{$sender}'");
  }else{
    $insert = mysqli_query($conn, "INSERT INTO lastmess (unique_id, user_id, last_id)
    VALUES ('{$me}','{$sender}','{$id}') ");
  }
}
?>
    <style>
        body.Light-mode {
            background: white;
            color: black;
        }
        body.dark-mode {
            background: black;
            color: white;
        }
        i.Light-mode{
          color: black;
        }
    </style>
      <div class="chat-box">
        <?php
          //include_once "../php/get-chats.php";
        ?>
      </div>
      <div class="header">
        <a href="../messages.php" class="back-icon"><i class="fa-solid fa-chevron-left"></i></a>
            <img src="../../sources/profiles/<?php echo $row['p_image']; ?>" alt="" class="img">
            <div class="details">
            <span><?php echo $row['uname']?></span>
            <p><?php echo $row['status']; ?></p>
            </div>
            <a href="profile.php" >
            <img src="icons/profile.png" alt="">
            </a>
      </div>
      
       <div class="typingarea">
       <button class="victor" id="show"><i class="mdi mdi-camera"></i></button>
        <div class="popup">
            <div class="wrapper">
                <div class="image">
                    <img src="" alt="" class="preview" >
                    <p class="error"></p>
                </div>
                <div class="content" style="display: none;">
                    <div class="icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>
                </div>
                <div id="cancel-btn" style="display: none;">
                    <i class="mdi mdi-minus"></i>
                </div>
                <button onclick="defaultBtnActive()" id="custom-btn"><i class="mdi mdi-camera"></i></button>
                <form action="#" method="post" enctype="multipart/form-data" class="create">
                    <div class="field input">
                        <input id="default-btn" type="file" hidden name="image">
                    </div>
                    <input type="text" class="incoming_id" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
                    <button  class="upload">Share</button>
                </form>
                <script src="../javascript/share.js"></script>
            </div>
        </div>
      <form action="#" class="typing-area">
        
        <input type="text" data-emoji-input="unicode" name="message" class="input-field" placeholder="Message" autocomplete="off">
        <input type="text" class="incoming_id" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
        <button class="input" onclick="play()"><i class="mdi mdi-send"></i></button>
        <audio id="audio" src="boo.mp3">
        
      </form>
       </div>
      <script src="../javascript/jquery.js"></script>
        <script>
        $(document).ready(function(){
            $('#show').click(function() {
            $('.popup').toggle("slide");
            });
        });
        </script>
        <script>
            const wrapper = document.querySelector(".wrapper");
            const fileName = document.querySelector(".file-name");
            const defaultBtn = document.querySelector("#default-btn");
            const customBtn = document.querySelector("#custom-btn");
            const cancelBtn = document.querySelector("#cancel-btn i");
            const img = document.querySelector(".preview");
            let regExp = /[0-9a-zA-Z\^\&\'\@\{\}\[\]\,\$\=\!\-\#\(\)\.\%\+\~\_ ]+$/;
            function defaultBtnActive(){
            defaultBtn.click();
            }
            defaultBtn.addEventListener("change", function(){
            const file = this.files[0];
            if(file){
                const reader = new FileReader();
                reader.onload = function(){
                const result = reader.result;
                img.src = result;
                wrapper.classList.add("active");
                }
                cancelBtn.addEventListener("click", function(){
                img.src = "";
                wrapper.classList.remove("active");
                })
                reader.readAsDataURL(file);
            }
            //if(this.value){
                //let valueStore = this.value.match(regExp);
                //fileName.textContent = valueStore;
            //}
            });
        </script>

  <script src="../javascript/chat.js"></script>
  <script type="text/javascript">
        function play() {
          var audio = document.getElementById("audio");
          audio.play();
        }
    </script>
</body>
</html>
<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  text-decoration: none;
  font-family: 'Poppins', sans-serif;
}

button#custom-btn {
    border: none;
    background: no-repeat;
    font-size: 39px;
    position: absolute;
    bottom: 1%;
    left: 3%;
    color: yellow;
}
button.upload {
    height: 11%;
    background: linear-gradient(45deg, #ef00ff, #ff0c00);
    position: absolute;
    right: 6px;
    border-radius: 29px;
    bottom: 4px;
    width: 29%;
    font-size: 17px;
}

img.preview {
    max-height: 60vh;
    width: 100%;
    border-radius: 15px;
    object-fit: cover;
    min-height: 60vh;
}
a.back-icon {
    color: inherit;
}
button#show {
    font-size: 28px;
    padding: 5px;
    height: 49px;
    width: 49px;
    border: none;
    color: white;
    position: absolute;
    background: transparent;
}
i.fa-solid.fa-chevron-left {
    padding: 7px;
    font-size: 39px;
    color: inherit;
}
.popup {
    display: none;
    position: absolute;
    height: 60vh;
    bottom: 14vh;
    width: 86%;
    border-radius: 13px;
    background: #d5d0d0;
    margin-left: 7vw;
}

audio#audio{
  display: none;
}
i.mdi.mdi-arrow-left {
    font-size: 37px;
    color: white;
}
.header {
    display: flex;
    align-items: center;
    position: fixed;
    width: 100%;
    padding-top: 6px;
    background: transparent;
    padding-bottom: 6px;
    height: 15vh;
    color: inherit;
}
.chat-box {
    height: 67vh;
    width: 100%;
    position: absolute;
    overflow: auto;
    padding: 4px;
    background: inherit;
    height: 76%;
    margin-top: 15vh;
}

img.img {
    width: 47px;
    height: 47px;
    object-fit: cover;
    border-radius: 66%;
    margin-left: 12px;
}
.details {
    margin-left: 8px;
    margin-top: 8px;
}
.header .details {
    margin-left: 15px;
    margin-top: -3px;
}
.details span {
    font-size: 20px;
    font-weight: 700;
}
.image-share {
    width: fit-content;
    padding: 2px;
    margin-top: -47px;
}

i.fa-solid.fa-arrow-left {
    font-size: 22px;
    margin-left: 6px;
    color: white;
    font-weight: bold;
}
button.img {
    background: no-repeat;
    border: none;
    font-size: 34px;
    color: white;
    background: linear-gradient(297deg, #3c42ff, #98bffd);
    margin-top: -11px;
    height: 46px;
    padding: 3px;
    border-radius: 9px;
}
input.input-field {
    background: none;
    font-size: 21px;
    border: none;
    padding: 10px;
    height: 52px;
    width: 80vw;
    border-radius: 51px;
    color: inherit;
    padding-left: 14%;
}
input.input-field:focus {
    border: none;
    background: none;
    transition: 1s;
}

i.mdi.mdi-arrow-left {
    font-size: 33px;
    color: white;
}
form button {
    font-size: 31px;
    padding: 0px;
    height: 49px;
    width: 49px;
    border: none;
    color: white;
    background: no-repeat;
}

.typingarea {
    display: flex;
    width: 99%;
    border-radius: 37px;
    height: 8vh;
    position: fixed;
    bottom: 0%;
    background: linear-gradient(45deg, #aa3fe9, #12d2f6);
    margin: 3px;
}
button.input.active {
    background: linear-gradient(297deg, #ef00ff, #9e98fd);
    height: 50px;
    border-radius: 24px;
    margin-bottom: -3px;
}

.chat-box .text{
  position: absolute;
  top: 45%;
  left: 50%;
  width: calc(100% - 50px);
  text-align: center;
  transform: translate(-50%, -50%);
}
.chat-box .chat{
  margin: 15px 0;
}
.chat-box .chat p{
  word-wrap: break-word;
  padding: 8px 16px;
  box-shadow: 0 0 32px rgb(0 0 0 / 8%),
              0rem 16px 16px -16px rgb(0 0 0 / 10%);
}
.chat-box .outgoing{
  display: flex;
  align-items: flex-end;
}

.chat-box .outgoing .details{
  margin-left: auto;
  max-width: 60%;

}
.outgoing .details p {
    background: linear-gradient(45deg, #ec0ffa, #ff0c00d9);
    color: #fff;
    border-radius: 25px;
    margin-right: 4px;
}
.chat.incoming image img{
  width: 500px;
  height: 500px;
  border-radius: 18px 18px 18px 0;
}
.chat-box .incoming{
  display: flex;
  align-items: flex-end;
}
.chat-box .incoming img.img{
  height: 45px;
  width: 45px;
  object-fit: cover;
  border-radius: 50px;
}
.chat-box .incoming .details{
  margin-right: auto;
  margin-left: 6px;
  max-width: calc(100% - 130px);
}
.incoming .details {
 
  color: white;
  border-radius: 25px;
}
.incoming .details .img{
  border: 25px #fcff20;
  color: #333;
}
.incoming .details p {
    color: inherit;
    border-radius: 18px;
    background: #808080ba;
}
</style>