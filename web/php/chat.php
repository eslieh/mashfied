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
  
          $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$user_id}");
          if(mysqli_num_rows($sql) > 0){
            $ql = mysqli_fetch_assoc($sql);
          }else{
            header("location: users.php");
          }
        ?>
        <div class="headere">
            <input type="text" value="<?php echo $last_id['msg_id']?>" name="last_id" hidden>
            <input type="text" value="<?php echo $_GET['user_id']?>" name="unique_id" hidden>
            <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
      
            <img src="../sources/profiles/<?php echo $ql['p_image']; ?>" alt="" class="img">
            <div class="details">
            <span><?php echo $ql['uname']?></span>
            <p><?php echo $ql['status']; ?></p>
            </div>
            </div>
      <div class="chat-box"  id="latestData">
        
      </div> 
                <div class="popup">
                    <div class="wrapper">
                        <div class="image">
                            <img src="" alt="" class="preview" >
                            <p class="error"></p>
                        </div>
                        <div class="content">
                            <div class="icon">
                            </div>
                        </div>
                        <div id="cancel-btn">
                        </div>
                        <button onclick="defaultBtnActive()" id="custom-btn"><i class="mdi mdi-camera"></i></button>
                        <form action="#" method="post" enctype="multipart/form-data" class="create">
                            <div class="field input">
                                <input id="default-btn" type="file" hidden name="image">
                            </div>
                            <input type="text" class="incoming_id" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
                            <button class="upload">Share</button>
                        </form>
                        <script src="javascript/share.js"></script>
                    </div>
                </div>

      <form action="#" class="typing-area">
        <input type="text" class="incoming_id" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
        <input type="text" name="message" class="input-field" placeholder="Type a message here..." autocomplete="off">
        <button class="input"><i class="mdi mdi-send"></i></button>
      </form>
      <div class="image-share">
        <button class="img" id="show">
          <i class="fas fa-camera"></i>
        </button>
      </div><script src="javascript/jquery.js"></script>
        <script>
        $(document).ready(function(){
            $('#show').click(function() {
            $('.popup').show();
            });
        });
        </script>
        <script>
            const wrapper = document.querySelector(".wrapper");
            const fileName = document.querySelector(".file-name");
            const defaultBtn = document.querySelector("#default-btn");
            const customBtn = document.querySelector("#custom-btn");
            const cancelBtn = document.querySelector("#cancel-btn");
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

<script src="javascript/chat.js"></script>
<style>
button.v {
    border: none;
    background: no-repeat;
}
button#custom-btn {
    background: no-repeat;
    border: none;
    font-size: 36px;
    padding: 7px;
    position: absolute;
    bottom: 1%;
    color: rgb(225 255 0);
}
button.upload {
    right: 1%;
    padding: 8px;
    border-radius: 22px;
    border: none;
    font-size: 23px;
    position: absolute;
    bottom: 0%;
    width: 25%;
}
img.share {
    width: 80%;
    position: inherit;
    border-radius: 20px;
    margin-right: -26vw;
}
img.preview {
    width: 100%;
    border-radius: 23px;
    object-fit: cover;
    min-height: 61vh;
    max-height: 61vh;
}
button#custom-btn {
    font-size: 29px;
    position: absolute;
}
form.create {
    display: flex;
    justify-content: space-between;
}
.popup {
    display: none;
    position: absolute;
    height: 60vh;
    bottom: 15vh;
    width: 100%;
    border-radius: 23px;
    background: linear-gradient(126deg, #aa3fe9, #12d2f6);
}
button.backb {
    border: none;
    padding: 9px;
    font-size: 27px;
    background: none;
    color: inherit;
}
video.share {
    width: 100%;
    position: inherit;
    border-radius: 20px;
    margin-right: -26vw;
}
.feeds {
    position: absolute;
    padding: 1px 1% 1% 1%;
    width: 33%;
    background: no-repeat;
    margin-left: 30%;
    margin-top: 20px;
    border-radius: 19px;
}
.chater {
    height: 93vh;
    position: absolute;
    right: 0%;
    width: 100%;
}
.video {
    justify-content: flex-end;
    position: absolute;
    margin-left: 76%;
    cursor: pointer;
    font-size: 49px;
    color: white;
}
.headere {
    display: flex;
    align-items: center;
    border-radius: 2px 25px 0px 0px;
    padding: 8px;
}
.chat-box {
    /* background: blue; */
    height: 77vh;
    overflow: auto;
}
img.img {
    width: 87px;
    height: 87px;
    object-fit: cover;
    border-radius: 66%;
}
.details {
    margin-left: 8px;
    margin-top: 8px;
}
.headere  .details {
    margin-left: 14px;
    color: inherit;
    margin-top: -9px;
}
.details span {
    font-size: 24px;

}
.image-share {
    width: fit-content;
    padding: 2px;
    margin-top: -47px;
}
button.img {
    background: no-repeat;
    border: none;
    font-size: 34px;
    color: white;
    margin-top: -11px;
    height: 46px;
    padding: 7px;
    border-radius: 9px;
    padding-left: 38%;
}
input.input-field {
    margin-left: 37px;
    font-size: 21px;
    border: none;
    height: 64px;
    width: 66%;
    padding: 9px;
    border-radius: 51px;
    background: transparent;
    color: white;
} 
form.typing-area {
    padding-left: 14px;
    background: linear-gradient(45deg, #a346ea, #24f269);
    border-radius: 55px;
}
i.mdi.mdi-arrow-left {
    font-size: 33px;
    color: white;
}
button.input {
    font-size: 33px;
    padding: 12px;
    border: none;
    border-radius: 40px;
    position: absolute;
    right: 2%;
    background: no-repeat;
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
  max-width: 100%;

}
.outgoing .details p {
    background: linear-gradient(45deg, #ff0adf, #f24124);
    border-radius: 26px;
    margin: 9px;
    color: white;
}
.chat.incoming image img{
  width: 500px;
  height: 500px;
  border-radius: 18px 18px 18px 0;
}
.chat-box .incoming{
  display: flex;
  align-items: flex-end;
  margin-left: 5px;
}
img.img{
  height: 45px;
  width: 45px;
  object-fit: cover;
  border-radius: 50px;
}
.chat-box .incoming .details{
  margin-right: auto;
  margin-left: 10px;
  max-width: calc(100% - 130px);
}
.chat-box .incoming .details p {
    border-radius: 32px;
    color: inherit;
    background: #80808059;
}
.incoming .details .img{
  border: 25px #fcff20;
}
.incoming image .details p{
  width: 250px;
  height: 250px;
  border-radius: 18px;

}
</style>