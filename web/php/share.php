
<?php 
  session_start();
  include_once "config.php";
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
          <form action="share+.php" method="post" enctype="multipart/form-data" autocomplete="off">
            <div class="field input">
              <input id="default-btn" type="file" hidden name="image">
            </div>
            <div class="field input">
              <input type="text" value='<?php echo $_SESSION['unique_id']?>' class="name" name="id" hidden>
              <input type="text" value='<?php echo $_GET['user_id']?>' class="name" name="incoming_id" hidden>
            </div>
            <div class="field button">
              <input type="submit" name="submit" value="share">
            </div>
            <div class="error-text"></div>
          </form>
         </section>
         <script src="../javascript/sharse.js"></script>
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
    font-size: 19px;
    padding: 9px;
    cursor: pointer;
    background: linear-gradient(45deg, #5cf2ff, #3533ff);
    border-radius: 69px;
    color: white;
}
html,body{
  height: 100%;
  place-items: center;
  text-align: center;
}
input.name {
    width: 131%;
    font-size: 20px;
    padding: 9px;
    border-radius: 73px;
}

@import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}
form {
    display: flex;
    padding-left: 30%;
}
img {
    width: 46%;
    height: 100%;
    object-fit: cover;
    border-radius: 20px;
    margin-top: -31%;
    /* border-radius: 50%; */
}

body {
    padding: 21%;
}
button#custom-btn {
    font-size: 55px;
    border: none;
    background: no-repeat;
}
</style>