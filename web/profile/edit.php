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
       
          $sql1 =  mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
            if(mysqli_num_rows($sql) > 0){
          $raw = mysqli_fetch_assoc($sql1);
          }
          else{
            header("location: ../");
          }
        ?>
    <body class="<?php echo $row['mode']?>"  id="load">
    <div class="feeds">
        <div class="cover">
        <div class="covers">
            jdgsdjb
        </div>
        <?php
                if($raw['c_image'] > 0){
                    ?>
                    <img src="../../sources/profiles/<?php echo $raw['c_image']?>"  alt="" class="cover">
                    <?php
                }else{
                    ?>
                    <img src="https://images.pexels.com/photos/1323206/pexels-photo-1323206.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"  alt="" class="cover">
                    <?php
                }
            ?>
        </div>
        
        <div class="ckncdncd">
          <div class="community-name">
            <img src="../../sources/profiles/<?php echo $raw['p_image']?>"  alt="" class="prooh">
            <button id="menuu"><i class="mdi mdi-camera"></i></button>
            <div class="menushh">
            <div class="wrappers">
                        <div class="image">
                            <img src="" alt="" class="previe" >
                        </div>
                        <div class="content">
                        <div class="icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        </div>
                        <div id="cancel-btn">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                    </div>
                    <button onclick="defaultBtnActive()" id="custom-btn"><i class="mdi mdi-camera"></i></button>
                        <section class="form login">
                            <form action="../php/edits/pro.php" method="post" enctype="multipart/form-data" class="create">
                                <div class="field input">
                                     <input id="default" type="file" hidden name="pro">
                                </div>
                                <button type="submit" name="upload" class="upload">upload</button>
                                
                            </form>
                        </section>
                        <script>
                            const wrapper = document.querySelector(".wrappers");
                            const fileName = document.querySelector(".file-name");
                            const defaultBtn = document.querySelector("#default");
                            const customBtn = document.querySelector("#custom-btn");
                            const cancelBtn = document.querySelector("#cancel-btn i");
                            const img = document.querySelector(".previe");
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
            <div class="pppppps">
                <p class="comun"><?php echo $raw['uname']?> </p>
             
             
                        <a href="../profile/?user_id=<?php echo $raw['unique_id'] ?>&entrypoint=kirklanman"><button class="meessd">Done</button></a>
    
               
                
            </div>
       
        </div>
        <style>
button#menuu {
    background: linear-gradient(45deg, #0043ff, hsl(200, 20%, 70%));
    border: none;
    color: inherit;
    color: white;
    font-size: 38px;
    position: absolute;
    left: 15%;
    margin-top: 9vh;
    padding: 3px;
    border-radius: 11px;
}
img.previe {
    width: 100%;
    border-radius: 22px 22px 2px 2px;
}
.menushh {
    display: none;
    position: absolute;
    background: #66c8f7;
    width: 37vw;
    height: 68vh;
    margin-top: -13vh;
    top: 0;
    left: 5px;
    border-radius: 20px;
}
button#covers {
    background: no-repeat;
    border: none;
    color: inherit;
    font-size: 38px;
    position: absolute;
    right: 0;
    top: 5vh;
}
.covers {
    display: none;
    position: absolute;
    background: #66c8f7;
    width: 37vw;
    height: 68vh;
    top: 0;
    left: 5px;
    border-radius: 20px;
}
        </style>
        <div class="cla">
        <div class="description">
            <p class="namee">Change Your Name</p>
            <form action="../php/edits/name.php" method="post" class="intree">
                <input name="int" type="text" placeholder="<?php echo $row['uname']?>">
            <button class="suu" type="submit">Save</button>
            </form>
        </div>
        <div class="description">
            <p class="namee">Change Your Interests</p>
            <form action="../php/edits/int.php" method="post" class="intree">
                <textarea name="int" id="" cols="30" rows="2"><?php echo $row['knowledge']?></textarea>
            <button class="suu" type="submit">Save</button>
            </form>
        </div>
        
        <div class="description">
            <p class="namee">Edit your bio</p>
            <form  class="bioo" action="../php/edits/bio.php" method="post">
                <textarea name="bio"  cols="30" rows="2" ><?php echo $row['bio']?></textarea>
                <button class="suu" type="submit">Save</button>
            </form>
        </div>
     
        </div>
             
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
$(document).ready(function(){
    $('#menuu').click(function() {
      $('.menushh').toggle("slide");
    });
});
$(document).ready(function(){
    $('#covers').click(function() {
      $('.covers').toggle("slide");
    });
});
</script>
<script src="javascript/videos.js"></script>
<style>
input[type="text"] {
    background: transparent;
    border: none;
    font-size: 16px;
    width: fit-content;
}
textarea {
    background: none;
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
img.prooh {
    width: 110px;
    height: 110px;
    object-fit: cover;
    border-radius: 55%;
}
button.suu {
    background: linear-gradient(45deg, #3272fd, #66c8f7);
    padding: 7px;
    color: white;
    border: none;
    border-radius: 29px;
    cursor: pointer;
}
button.meessd {
    padding: 5px 13px 5px 13px;
    font-size: 18px;
    margin: 5px;
    border: none;
    border-radius: 12px;
    width: 10vw;
    height: 44%;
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
    padding-top: 16vh;
    padding-left: 10px;
    display: flex;
}
.Light-mode .community-name {
    position: absolute;
    margin-top: -28vh;
    background: linear-gradient(357deg, white, transparent);
    width: 100%;
    height: 28vh;
    padding-top: 16vh;
    padding-left: 10px;
    
    display: flex;
}
button#custom-btn {
    font-size: 50px;
    color: inherit;
    background: no-repeat;
    position: absolute;
    bottom: 0%;
    border: none;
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
    background: linear-gradient(45deg, #66c8f7, #0043ffd9);
    border: none;
    padding: 10px;
    position: absolute;
    margin-top: -63vh;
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
    height: 100vh;
    box-shadow: 0 0 128px 0 rgb(0 0 0 / 10%), 0 32px 64px -48px rgb(0 0 0 / 50%);
}
p.comun {
    width: fit-content;     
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