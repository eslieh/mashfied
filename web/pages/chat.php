<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: login.php");
  }
?>
<link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
<?php include_once "header.php"; ?>
<body>
    <img src="../../backend/sources/chat.jpg" alt="" class="bg">
        <?php 
          $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$user_id}");
          if(mysqli_num_rows($sql) > 0){
            $row = mysqli_fetch_assoc($sql);
          }else{
            header("location: ../");
          }
        ?>
        
      <div class="chat-box">
          
      </div>
      <div class="header">
        <a href="<?php echo $_GET['entrypoint']?>" class="back-icon"><i class="mdi mdi-arrow-left"></i></a>
            <img src="../../sources/profiles/<?php echo $row['p_image']; ?>" alt="" class="img">
            <div class="details">
            <span><?php echo $row['uname']?></span>
            <p><?php echo $row['status']; ?></p>
            </div>  
      </div>
      <form action="#" class="typing-area">
        <input type="text" class="incoming_id" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
        <input type="text" name="message" class="input-field" placeholder="Type a message here..." autocomplete="off">
        <button class="input"><i class="mdi mdi-send"></i></button>
        
      </form>

  <script src="../javascript/chat.js"></script>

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
i.mdi.mdi-arrow-left {
    font-size: 37px;
    color: white;
}
body {
    padding: 0px;
    margin: 0px;
    font-family: po;
}
img.bg{
    position: fixed;
    width: 100%;
    height: 100vh;

}
form.typing-area {
    position: fixed;
    margin-top: 91vh;
    width: 95%;
    height: 8%;
    margin-left: 3%;
}

button.input {
    font-size: 20px;
    width: 17%;
    color: white;
    border: none;
    background: #3773e3;
    height: 90%;
    border-radius: 50%;
    font-size: 29px;
}
element.style {
}
.chat.autgoing .details p{
    color: red;
}
span {
    font-size: 25px;
    margin-left: 5px;
    color: white;
}


headr p {
    font-size: 19px;
    margin-left: 14px;
}
.headere {
    display: flex;
    align-items: center;
    padding: 8px;
}
input.input-field {
    width: 80%;
    border-radius: 33px;
    height: 76%;
    font-size: 21px;
    background: linear-gradient(45deg, #66c8f7, #0043ffb0);
    border: none;
    padding-left: 17px;
    color: white;
}
img.img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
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
.outgoing .details p{
  background: #0043ffd9;
  color: #fff;
  border-radius: 44px;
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
.chat-box .incoming img{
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
.incoming .details {
  background: #66c8f7;
  color: #2f4ebe;
  border-radius: 44px;
}
.incoming .details .img{
  border: 25px #fcff20;
  color: #333;
}
.incoming image .details p{
  width: 250px;
  height: 250px;
  border-radius: 18px;

}
</style>