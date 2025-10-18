
<?php 
  session_start();
  include_once "php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../index.php");
  }
?>
<!DOCTYPE html>
<!-- Created By CodingNepal -->
<html lang="en" dir="ltr">
   <head>
      <meta charset="utf-8">
      <title>mashfied</title>
      <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
   </head>
   <body>
      <div class="container">
         <div class="wrapper">
            <div class="image">
               <img src="" alt="">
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
              <input type="text" placeholder="enter name here" class="name" name="name">
              <input type="text" placeholder="Enter your interests, Passions or profession" name="profession" required>
            <textarea name="bio" id="" cols="30" placeholder="Enter your bio, a little bit about yourself" rows="10" required></textarea>
            
            </div>
            <div class="field input">
              <input type="text" value='<?php echo $_SESSION['unique_id']?>' class="name" name="id" hidden>
            </div>
            <div class="field button">
              <input type="submit" name="submit" name="send" value="Continue">
            </div>
            <div class="error-text"></div>
          </form>
         </section>
         <script src="javascript/image.js"></script>
      </div>
      <script>
         const wrapper = document.querySelector(".wrapper");
         const fileName = document.querySelector(".file-name");
         const defaultBtn = document.querySelector("#default-btn");
         const customBtn = document.querySelector("#custom-btn");
         const cancelBtn = document.querySelector("#cancel-btn i");
         const img = document.querySelector("img");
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
   </body>
</html>

<style>
    @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}
input[type="submit"] {
    font-size: 42px;
    padding: 34px;
    border-radius: 61px;
    margin-left: -85px;
    background: linear-gradient(45deg, #0115ff, #7e09ff7d);
    color: white;
    margin: 52px;
}
html,body{
  height: 100%;
  place-items: center;
  text-align: center;
}
input.name {
    font-size: 54px;
    border-radius: 1px;
    padding: 33px;
    background: #cfcfcf66;
    width: 76%;
    border: none;
    padding-left: 8%;
    border-radius: 84px;
}
form {
    display: block;
    align-items: center;
}
.container {
    height: 100%;
    width: 100%;
    position: relative;
}
.container .wrapper {
    position: relative;
    height: 65%;
    width: 100%;
    border-radius: 29px;
    background: #fff;
    border: 2px dashed #c2cdda;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.wrapper.active{
  border: none;
}
img {
    width: 100%;
    height: 100%;
    border-radius: 63%;
    object-fit: cover;
    border: 2px solid #4986fe;
}
.image {
    /* background: red; */
    padding: 15%;
    height: 86%;
    width: 100%;
}
.wrapper .icon{
  font-size: 100px;
  color: #9658fe;
}
.wrapper .text{
  font-size: 20px;
  font-weight: 500;
  color: #5B5B7B;
}
.wrapper #cancel-btn i{
  position: absolute;
  font-size: 20px;
  right: 15px;
  top: 15px;
  color: #9658fe;
  cursor: pointer;
  display: none;
}
.wrapper.active:hover #cancel-btn i{
  display: block;
}
.wrapper #cancel-btn i:hover{
  color: #e74c3c;
}.container #custom-btn {
    margin-top: -41%;
    display: block;
    width: 17%;
    height: 9%;
    font-size: 17px;
    border: none;
    outline: none;
    border-radius: 33px;
    color: #fff;
    font-size: 131px;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    margin-left: 64%;
    position: absolute;
    background: linear-gradient(135deg,#3a8ffe 0%,#9658fe 100%);
    padding: 9px;
}
</style>