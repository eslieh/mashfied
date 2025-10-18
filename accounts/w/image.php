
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
               <img src="" alt="" class="porrofj">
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
          <form action="php/image.php" method="post" enctype="multipart/form-data" autocomplete="off">
              <input id="default-btn" type="file" hidden name="image" required>
              <input type="text" placeholder="enter your name" class="name" name="name" required>
              <input type="text" placeholder="Enter your interests example: dancing, Skating" name="profession" required class="jkbck">
            <textarea name="bio" id="" cols="30" placeholder="Enter your bio, tell people more about you" rows="3" required></textarea>
              <input type="text" value='<?php echo $_SESSION['unique_id']?>' class="name" name="id" hidden>
              <input type="submit" name="submit" value="continue">
            </div>
            <div class="error-text"></div>
          </form>
         </section>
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
html, body {
    height: 100%;
    display: flex;
    text-align: center;
    justify-content: center;
    align-items: center;
}
input.name {
    width: 25%;
    font-size: 16px;
    padding: 7px;
    padding-left: 2%;
    position: absolute;
    margin-top: -9vh;
    border: none;
    border-bottom: 5px solid gray;
}
textarea {
    width: 94%;
    border-radius: 18px;
    padding: 11px;
    font-size: 13px;
    border: none;
}

@import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}
form {
    display: block;
}
input.jkbck {
    width: 94%;
    padding: 9px;
    margin: 9px;
    border: none;
    border-radius: 56px;
}
input[type="submit"] {
    background: white;
    padding: 13px;
    border-radius: 31px;
    width: 42%;
    font-size: 16px;
}button#custom-btn {
    font-size: 55px;
    border: none;
    background: no-repeat;
    position: absolute;
    margin-top: -17vh;
}
img.porrofj {
    width: 17vw;
    object-fit: cover;
    border-radius: 109px;
    height: 100%;
    min-height: 35vh;
    max-height: 35vh;
}
section.form.login {
    background: linear-gradient(45deg, #2196F3, #2138f3);
    width: 66%;
    display: block;
    height: fit-content;
    padding: 11px;
    border-radius: 19px;
    margin-left: 17%;
}
</style>