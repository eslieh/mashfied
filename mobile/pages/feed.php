<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="../../logo.png" type="image/x-png">
    <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>
<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../accounts/m/");
  }
?>
        <?php 
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
        ?>
        <?php 
include "../php/alive/config.php"
?>
<body class="darkmode">
    
   <div class="responds">
        <div class="logooo">
                <div class="conten">
                <p class="logo">.</p>
                <p class="mashfied">communities</p>
                
            </div>
        </div>

        <div class="wrapper">
            <div class="image">
               <img src="" alt="" class="preview" >
               <video src="" class="preview" autoplay muted ></video>
            </div>
            <div class="content">
               <div class="icon">
                  <i class="fas fa-cloud-upload-alt"></i>
               </div>
            </div>
            <div id="cancel-btn">
               <i class="mdi mdi-minus"></i>
            </div>
         </div>
         <button onclick="defaultBtnActive()" id="custom-btn"><i class="mdi mdi-camera"></i></button>
         <section class="form login">
          <form action="#" method="post">
            <div class="field input">
              <input id="default-btn" type="file" hidden name="image">
            </div>
            <div class="field input">
              <textarea name="text" id="" cols="30" rows="10"></textarea>
            </div>
            <div class="field input">
              <input type="text" value='<?php echo $row['unique_id']?>' class="" name="unique_id" hidden>
            </div>
            <div class="field input">
              <input type="text" value='<?php echo $_GET['cid']?>' class="name" name="community" hidden>
            </div>
            <input type="text" placeholder="paste or type link here" name="link">
            <div class="field button">
              <input type="submit" name="submit" name="send">
            </div>
            <div class="error-text"></div>
          </form>
         </section>
         <script src="../javascript/image.js"></script>
      </div>
      <script>
         const wrapper = document.querySelector(".wrapper");
         const fileName = document.querySelector(".file-name");
         const defaultBtn = document.querySelector("#default-btn");
         const customBtn = document.querySelector("#custom-btn");
         const cancelBtn = document.querySelector("#cancel-btn i");
         const img = document.querySelector("img");
         const video = document.querySelector("video");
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
               video.src = result;
               wrapper.classList.add("active");
             }
             cancelBtn.addEventListener("click", function(){
               img.src = "";
               video.src = "";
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
   </div>
   <div class="header">
        <a href="../"><i class="mdi mdi-arrow-left"></i></a>
    </div>
</body>
</html>
<style>
input[type="submit"] {
    padding: 12px;
    font-size: 27px;
    border-radius: 55px;
    width: 38%;
    margin: 8vw;
    border: none;
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    color: white;
}
form input[type="text"] {
    width: 100%;
    background: none;
    font-size: 23px;
    height: 90%;
    border-radius: 8px 35px 35px 35px;
    border: 2px solid blue;
    padding-left: 25px;
}
textarea {
    border: 2px solid blue;
    width: 100%;
    border-radius: 23px 23px 23px 3px;
    font-size: 25px;
    padding: 15px;
}
video.preview {
    width: 100%;
    border-radius: 22px;
}

button#custom-btn {
    background: no-repeat;
    border: none;
    margin-top: -4%;
}
div#cancel-btn {
    display: none;
}
.content {
    display: none;
}
.wrapper.active {
    width: 100%;
    padding: 8px;
}
img.preview {
    width: 100%;
    border-radius: 20px;
}
input.submit {
    border: none;
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    font-size: 27px;
    color: white;
    padding: 13px;
    margin-left: 7px;
    border-radius: 8px 26px 26px 26px;
}
form.create {
    display: block;
    width: 100%;
    padding: 21px;
    height: 81vh;
}
textarea.create {
    margin-left: 8px;
    width: 96%;
    margin-top: 21px;
    border: 3px solid #2f2f74;
    border-radius: 23px;
    padding: 10px;
    font-size: 24px;
}
input.create {
    width: 100%;
    height: 64px;
}
.responds i {
    font-size: 71px;
    width: 21%;
}
i.mdi.mdi-heart {
    color: red;
}

.app-container:hover {
    background: #0fa9fb78;
}
.app-container {
    width: 100%;
    display: flex;
    align-items: center;
    font-size: 27px;
    padding: 4px;
    border-radius: 44px;
    margin-top: 7px;
}
p.appname {
    margin-left: 11px;
    font-size: 33px;
}
img.profile {
    width: 71px;
    height: 71px;
    border-radius: 68%;
}
    .logooo {
    display: flex;
    padding: 15%;
    background: #2f2f74;
    color: white;
}
p.logo {
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    width: 46px;
    color: transparent;
    padding: 14px;
    border-radius: 42px 42px 8px 42px;
    height: 46px;
}
p.mashfied {
    font-size: 46px;
}
.conten{
    display: flex;
}
.responds {
    padding: 0%;
    width: 100%;
    position: absolute;
}
.header {
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    position: fixed;
    padding: 4px;
    display: flex;
    width: 56px;
    justify-content: start;
    border-radius: 27px;
    height: 56px;
    margin-left: 11px;
    margin-top: 18px;
}
i.mdi.mdi-arrow-left {
    font-size: 42px;
    color: white;
}
img.cover {
    width: 100%;
    max-height: 34vh;
    object-fit: cover;
    border-radius: 22px;
}
p.comun {
    font-size: 30px;
    font-weight: bold;
    background: linear-gradient(159deg, #0014ff, #16fbf2);
    width: fit-content;
    color: white;
    padding: 12px;
    border-radius: 33px;
}
p.description {
    font-size: 21px;
    margin-top: 10px;
    padding: 5px;
}
.community-population {
    display: flex;
    justify-content: space-evenly;
}
.container i {
    font-size: 42px;
}
.container {
    display: flex;
    align-items: center;
}
p.i {
    font-size: 21px;
}
span.i {
    font-size: 17px;
    font-weight: bolder;
}
button.join {
    font-size: 38px;
    padding: 8px;
    background: linear-gradient(319deg, #fe9500, #fe9500ad, #fe95005e);
    margin-top: 11px;
    color: white;
    width: 35%;
    border-radius: 39px;
    border: none;
}
</style>
