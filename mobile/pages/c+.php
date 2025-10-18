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
<body class="<?php echo $row['mode']?>">
    <style>
        body.Light-mode {
            background: white;
        }
        body.dark-mode {
            background: black;
            color: white;
        }
    </style>
    
   <div class="responds">
    <img src="../../doma.png" alt="" class="gettt">
    <div class="welcomere">
            <h3 class="vv">Hi 😊<?php echo $row['uname']?></h3>
            <p class="v">welcome to mashfied community creator.
                create your space and help reach more people,
                </p>
                <p class="c">You can manage members, approve adverticements and activity of your community</p>
            
        </div>
        <div class="wrapper">
            <div class="image">
               <img src="" alt="" class="preview" >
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
            <form action="../php/c+.php" method="post" class="create" enctype="multipart/form-data">
                <div class="field input">
                <input id="default-btn" type="file" hidden name="image">
                </div>
                <input type="text" value="<?php echo $row['unique_id']?>" name="uniqe_id" hidden>
                <input type="text" class="create" name="c_name" placeholder="enter your community name">
                <textarea name="desc" class="create" id="" cols="30" rows="5" placeholder="enter a description of your community"></textarea>
                <textarea name="rules" class="create" id="" cols="30" rows="10" placeholder="Set rules for your community"></textarea>
                <div class="field button">
                    <input type="submit" name="submit" value="create" class="submit">
                </div>
                <div class="error-text"></div>
            </form>
        </section>
        <script>
         const wrapper = document.querySelector(".wrapper");
         const fileName = document.querySelector(".file-name");
         const defaultBtn = document.querySelector("#default-btn");
         const customBtn = document.querySelector("#custom-btn");
         const cancelBtn = document.querySelector("#cancel-btn i");
         const img = document.querySelector(".preview");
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
   </div>
   <div class="header">
        <a href="../"><i class="mdi mdi-arrow-left"></i></a>
    </div>
</body>
</html>
<style>
img.gettt {
    width: 93%;
    margin: 12px;
    border-radius: 17px;
}
h3.vv {
    display: flex;
    align-items: center;
    justify-content: center;
}
.field.button {
    display: flex;
    align-items: center;
    justify-content: center;
}
button#custom-btn {
    background: no-repeat;
    border: none;
    color: inherit;
    font-size: 6px;
}
i.mdi.mdi-camera {
    font-size: 34px;
    padding: 8px;
}
input.create {
    width: 100%;
    height: 64px;
}
input[type="text"] {
    width: 89%;
    background: #8080806b;
    font-size: 18px;
    height: 90%;
    padding: 10px;
    color: inherit;
    border-radius: 35px;
    border: none;
    padding-left: 25px;
}
textarea{
    background: transparent;
}
div#cancel-btn {
    display: none;
}
.content {
    display: none;
}
.welcomere p {
    padding: 6px;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
img.preview {
    width: 95%;
    margin-left: 3%;
    margin-top: 3%;
    border-radius: 20px;
}
video.preview {
    width: 95%;
    margin-left: 3%;
    margin-top: 3%;
    border-radius: 20px;
}
input.submit {
    border: none;
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    font-size: 21px;
    color: white;
    padding: 13px;
    margin-left: 7px;
    border-radius: 31px;
}
button#custom-btn {
    display: flex;
    align-items: center;
    width: 100%;
    justify-content: center;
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
    font-size: 18px;
    color: inherit;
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
