<?php
    include('../pages/pheader.php')
?>


<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../accounts/w/");
  }
?> 
<?php 
        $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
          else{
            header("location: ../");
          }
        ?>
    <body class="<?php echo $row['mode']?>"  id="load">
    <div class="feeds">
    <div class="wrapper">
                                        <div class="image">
                                            <img src="" alt="" class="cover" >
                                            <video src="" autoplay  loop class="preview"></video>
                                        </div>
                                        <div class="content">
                                        <div class="icon">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        </div>
                                        <div id="cancel-btn">
                                            <i class="mdi mdi-"></i>
                                        </div>
                                    </div>
                                    <button onclick="defaultBtnActive()" id="custom-btn"><i class="mdi mdi-camera"></i></button>
                                        <section class="form login">
                                            <form action="../php/event.php" method="post" enctype="multipart/form-data" class="create">
                                                <div class="field input">
                                                    <input id="default-btn" type="file" hidden name="image">
                                                </div>
                                                <input type="text" placeholder="enter your event name here" required name="event name">
                                                <input type="text" value='<?php echo $_GET['community']?>' class="name" name="community" hidden>
                                                <input type="text" value='<?php echo $row['unique_id']?>' class="" name="unique_id" hidden>
                                                <p class="bcbc">Set the date here</p>
                                                <input type="date" class="date" name="date" required>
                                                <input type="text" name="location" placeholder="enter location eg; west-side mall, nakuru" required>
                                                <textarea name="text" id="" class="cbhjsvcs" cols="30" rows="3" placeholder="Enter a description for your event here" required></textarea>
                                                <button type="submit" name="upload" class="upload">Post</button>
                                                
                                            </form>
                                        </section>
                                        <script>
                                            const wrapper = document.querySelector(".wrapper");
                                            const fileName = document.querySelector(".file-name");
                                            const defaultBtn = document.querySelector("#default-btn");
                                            const customBtn = document.querySelector("#custom-btn");
                                            const cancelBtn = document.querySelector("#cancel-btn i");
                                            const img = document.querySelector(".cover");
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
                                </div>
    </div>
    <?php include("../pages/controls.php");?>
</body>
</html>
<script src="../javascript/jquery.js"></script>
<script>
$(document).ready(function(){
    $('#show').click(function() {
      $('.dropdown-content').toggle("slide");
    });
});
</script>
<script src="javascript/videos.js"></script>
<style>
section.form.login {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
form.create {
    display: block;
    width: 59%;
    border: 2px solid #3272fd;
    padding: 12px;
    border-radius: 21px;
}
input[type="text"] {
    width: 96%;
    padding: 9px;
    border-radius: 13px;
    margin: 5px;
    background: #8080806e;
    border: none;
}
textarea {
    width: 96%;
    padding: 9px;
    border-radius: 13px;
    margin: 5px;
    background: #8080806e;
    border: none;
}
.ckncdncd {
    position: absolute;
    background: #353535;
    width: 100%;
}
.Light-mode .ckncdncd {
    position: absolute;
    background: white;
    width: 100%;
}
input[type="date"] {
    border: 2px solid blue;
    border-radius: 23px;
    background: no-repeat;
    padding: 5px;
}
.loader {
  opacity: .7;
  animation: skeleton-loading 1s linear infinite alternate;
}

@keyframes skeleton-loading {
  0% {
    background-color: hsl(200, 20%, 70%);
  }

  100% {
    background-color: hsl(200, 20%, 95%);
  }
}


button.upload {
    background: linear-gradient(53deg, #0b6dff, #1bffffad);
    font-size: 22px;
    padding: 6px;
    border: none;
    border-radius: 14px;
    color: white;
    position: absolute;
    right: 6%;
    bottom: 6%;
}
.community-name {
    position: absolute;
    margin-top: -28vh;
    background: linear-gradient(357deg, #353535, transparent);
    width: 100%;
    height: 28vh;
    padding-top: 18vh;
    padding-left: 10px;
}
.Light-mode .community-name {
    position: absolute;
    margin-top: -28vh;
    background: linear-gradient(357deg, white, transparent);
    width: 100%;
    height: 28vh;
    padding-top: 18vh;
    padding-left: 10px;
}
button#custom-btn {
    background: no-repeat;
    border: none;
    font-size: 48px;
    width: 100%;
}
textarea.text {
    position: absolute;
    bottom: 17%;
    width: 99%;
    padding: 8px;
    border: 2px solid #127ef7;
    color: inherit;
    background: no-repeat;
    font-size: 24px;
}

img.preview {
    border-radius: 18px 18px 1px 1px;
    width: 100%;
    max-height: 42vh;
    position: absolute;
    object-fit: cover;
}
video.preview {
    border-radius: 18px 18px 1px 1px;
    width: 100%;
    max-height: 42vh;
    min-height: 42vh;
    position: absolute;
    object-fit: cover;
}

.dropdown {
    position: absolute;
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
.dark-mode .dropdown-content {
    display: none;
    position: fixed;
    background-color: #6c6c6c;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
    z-index: 1;
    width: 29vw;
    height: 73vh;
    margin-top: -101vh;
    margin-left: 2vw;
    border-radius: 25px;
}
.Light-mode .dropdown-content {
    display: none;
    position: fixed;
    background-color: #e1dfdf;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
    z-index: 1;
    width: 29vw;
    height: 73vh;
    margin-top: -101vh;
    margin-left: 2vw;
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
button#hiddem {
    font-size: 24px;
    padding: 4px;
    background: linear-gradient(159deg, #0a7aff, #16fbf2);
    margin-top: 2px;
    color: white;
    width: 54vw;
    border-radius: 10px;
    border: none;
    margin-left: auto;
    margin-top: -77vh;
    right: 3%;
    position: fixed;
}
</style>
<style>
input.join {
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    border: none;
    padding: 10px;
    position: absolute;
    margin-top: -62vh;
    font-size: 19px;
    color: white;
    border-radius: 16px;
    right: 52%;
    cursor: pointer;
}
.containers i {
    font-size: 24px;
}
button.join {
    border: none;
    background: no-repeat;
}
button.evenrt {
    border: none;
    background: no-repeat;
}
.vicccds i {
    font-size: 46px;
    color: white;
}
.rdcaghfhfgdc{
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    border: none;
    padding: 10px;
    position: absolute;
    margin-top: -73vh;
    font-size: 19px;
    color: white;
    border-radius: 16px;
    right: 11%;
    cursor: pointer;
}
.description {
    background: #b1b1b13b;
    padding: 11px;
    margin-top: 9px;
    border-radius: 16px;
    width: 100%;
}
.controls {
    background: #7e7a7a29;
    width: 24vw;
    height: 100vh;
    position: fixed;
}
span.abou {
    font-size: 19px;
    font-weight: 600;
}
.containers {
    display: flex;
    align-items: center;
}
.community-population {
    display: flex;
    justify-content: space-evenly;
}
.feeds {
    position: absolute;
    width: 42%;
    padding: 0px;
    margin-left: 30%;
    border-radius: 19px;
    margin-top: 3vh;
    height: fit-content;
    box-shadow: 0 0 128px 0 rgb(0 0 0 / 10%), 0 32px 64px -48px rgb(0 0 0 / 50%);
}
p.comun {
    width: fit-content;
    color: white;
    font-size: 36px;
    margin-left: 3px;
    font-weight: 800;
}
img.cover {
    width: 100%;
    max-height: 58vh;
    object-fit: cover;
    border-radius: 17px 17px 1px 1px;
    min-height: 53vh;
}


.cla {
    padding: 31px;
}
</style>