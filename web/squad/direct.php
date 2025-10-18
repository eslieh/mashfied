<?php
    include('../pages/pheader.php')
?>


<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../../accounts/m/");
  }
?>
        <?php 
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          $user_id = $row['unique_id'];
          }
        ?>
<body class="dark-mode">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  text-decoration: none;
  font-family: 'Poppins', sans-serif;
}
        body.Light-mode {
            background: white;
        }
        body.dark-mode {
            background: black;
            color: white;
        }
        a{
            color: inherit;
        }
    </style>
    <?php 
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
          $s = mysqli_query($conn, "SELECT * FROM squad WHERE squad_id = {$_GET['sq']}");
          $sq = mysqli_fetch_assoc($s);
        ?>
    <div class="feeds">
    <div class="vv">
            <div class="headdd">
                <p class="name"><?php echo $sq['title'] ?></p>
            </div>
            <div class="userrr">
            <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
        
            <?php
                    $squ = mysqli_query($conn, "SELECT * FROM squad_membership WHERE squad_id = '{$sq['squad_id']}' ORDER BY dates DESC");
                    while($user = mysqli_fetch_assoc($squ)){
                         $st = $user['unique_id'];
                        $sw = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = '{$st}'");
                        $user = mysqli_fetch_assoc($sw);
                        ?>
                        <div class="<?php echo $user['status']?>" id="cjncbs">
                            <img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="liss">
                           </div></break>
                        
                        <?php
                    }
                    
                ?>
            </div>
        </div>
        
        <div class="chatbot">
            <?php //include_once "assets/get-chat.php"?>
        </div>
        <div class="typingarea">
            <button class="victor" id="show"><i class="mdi mdi-plus"></i></button>
                <div class="popup">
                    <div class="wrapper">
                        <div class="image">
                            <img src="" alt="" class="preview" >
                            <p class="error"></p>
                        </div>
                        <div class="content">
                            <div class="icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                        </div>
                        <div id="cancel-btn">
                            <i class="mdi mdi-minus"></i>
                        </div>
                        <button onclick="defaultBtnActive()" id="custom-btn"><i class="mdi mdi-camera"></i></button>
                        <form action="#" method="post" enctype="multipart/form-data" class="create">
                            <div class="field input">
                                <input id="default-btn" type="file" hidden name="image">
                            </div>
                            <input type="text" value='<?php echo  $_GET["sq"]?>' class="" name="squad" hidden>
                            <button class="upload">Share</button>
                        </form>
                        <script src="assets/image.js"></script>
                    </div>
                </div>

                <title>Chat · <?php echo $sq['title']?> </title>
            
                <form action="#" method="post" class="former" enctype="multipart/form-data" >
                    <div class="field input">
                        <input id="default-btn" type="file" class="input-field" hidden name="image">
                    </div>
                    <input type="text" name="message" class="input-field" placeholder="Type..">
                    <input type="text" name="squad" class="squad_id" value="<?php  echo $_GET["sq"]?>" hidden>
                    <button class="sendeee"><i class="mdi mdi-send"></i></button>
                </form>     
        </div>
        <script src="../javascript/jquery.js"></script>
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
    </div>
    <script src="assets/chat.js"></script>
    

    </div>
    <?php include("../pages/controls.php");?>

</body>
</html>
<style>
.lastmess {
    margin-left: 19px;
}
.containers {
    display: flex;
    align-items: center;
    position: absolute;
    height: fit-content;
}
img.lists {
    width: 67px;
    height: 67px;
    border-radius: 37px;
    margin: 6px;
    object-fit: cover;
}
.userss {
    width: 100%;
    display: flex;
    height: 84px;
    overflow: auto;
}
img.coveee {
    border-radius: 19px;
    width: 100%;
}
img.profilers {
    width: 50px;
    height: 50px;
    border-radius: 55%;
    object-fit: cover;
}
img.jkbck {
    width: 100%;
    border-radius: 19px;
}
.profileb {
    display: flex;
}
.bios {
    padding: 15px;
    width: 55%;
}
span.nn {
    font-size: 19px;
    font-weight: 600;
}
button.invite {
    position: absolute;
    right: 3%;
    padding: 13px;
    border: none;
    border-radius: 28px;
    font-size: 20px;
    color: white;
    background: #06ff05;
    margin-top: 2%;
}

p.namee {
    font-size: 47px;
    padding: 10px;
    font-weight: 600;
}
.profile {
    position: absolute;
    width: 100%;
    background: linear-gradient(0deg, #131313, transparent);
    margin-top: -43%;
    height: 71vh;
    padding-top: 22vh;
}
.boody {
    background: linear-gradient(0deg, #131313, transparent);
    position: absolute;
    width: 100%;
    margin-top: -46%;
    height: 71%;
    padding-top: 31%;
    padding-left: 11px;
}
.Light-mode .boody {
    background: linear-gradient(0deg, #ececec, transparent);
    position: absolute;
    width: 100%;
    margin-top: -46%;
    height: 71%;
    padding-top: 31%;
    padding-left: 11px;
}
.feeds {
    position: absolute;
    width: 42%;
    background: #80808026;
    margin-left: 25%;
    margin-top: 4px;
    border-radius: 19px;
    height: 99vh;
    padding: 1px;
}
span.labelsys {
    position: absolute;
    margin-top: -7%;
    color: inherit;
    font-size: 44px;
    font-weight: 800;
}
img.hv {
    width: 37px;
}

.headerss {
    display: flex;
    font-size: 29px;
    align-items: center;
    position: fixed;
    background: inherit;
    width: 100%;
    top: 0;
    font-weight: bold;
    padding: 7px;
    color: inherit;
}
i.mdi.mdi-arrow-left {
    font-size: 35px;
}
.listss {
    display: flex;
}
img.list {
    width: 39px;
    height: 39px;
    object-fit: cover;
    border: 5px solid green;
    border-radius: 50%;
    margin-left: -17px;
}
img.profile {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 50%;
}
.ifooo {
    margin: 7px;
}
.containerd {
    display: flex;
    width: 66%;
}
p.saa {
    font-size: 20px;
    font-weight: 700;
}

.listss {
    display: flex;
    justify-content: center;
    align-items: center;
    color: grey;
}

</style>
<style>
    
button.backb {
    background: no-repeat;
    border: none;
    color: white;
    font-size: 28px;
    margin-right: 12px;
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

p.jkgbhcac {
    width: 100%;
    display: flex;
    justify-content: center;
    font-weight: 600;
}
#cancel-btn{
    display: none;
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
.former{
    display: flex;
    width: 100%;
}
.content{
    display: none;
}
.vv {
    display: block;
    width: 100%;
    background: transparent;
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
img.preview {
    width: 100%;
    border-radius: 23px;
    object-fit: cover;
    min-height: 61vh;
    max-height: 61vh;
}
img.sedeeer {
    width: 100%;
    padding: 3px;
    border-radius: 21px;
}
.paragraph {
    padding: 7px;
    display: block;
}
.paragraphs {
    padding: 10px;
    display: block;
    background: #8080803b;
    border-radius: 18px;
    margin: 8px;
}
p.nammmm {
    font-weight: 600;
}
button.victor {
    position: absolute;
    width: 8vw;
    background: none;
    border: sienna;
    font-size: 26px;
    padding: 11px;
    color: white;
}
.typingarea input[type="text"] {
    width: 80vw;
    font-size: 23px;
    height: 50px;
    padding: 8px;
    color: inherit;
    border-radius: 35px;
    border: none;
    padding-left: 47px;
    background: transparent;
    color: white;
}
button.sendeee {
    font-size: 25px;
    background: linear-gradient(45deg, #00bbff, #2cff46);
    padding: 10px;
    width: 20vw;
    height: 50px;
    border-radius: 71px;
    color: white;
    border: none;
}
.headdd {
    width: 100%;
    justify-content: center;
    align-items: center;
    display: flex;
}
p.alart{
    color: inherit;
    margin-left: 30vw;
    width: fit-content;
    border-radius: 14px;
    padding:5px;
}
.typingarea {
    display: flex;
    width: 96%;
    border-radius: 37px;
    height: 8vh;
    position: absolute;
    bottom: 1%;
    background: linear-gradient(45deg, #aa3fe9, #12d2f6);
    margin: 7px;
}
textarea {
    background: no-repeat;
    font-size: 28px;
    width: 81%;
    border: none;
    padding: 10px;
}

img.sender {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 50%;
}
.chatbot {
    width: 100%;
    padding: 13px;
    overflow: auto;
    height: 71%;
}
.container {
    display: flex;
}
.userrr {
    display: flex;
    padding: 11px;
    width: 100%;
    overflow: auto;
}
img.liss {
    width: 100%;
    border-radius: 50%;
    height: 100%;
    object-fit: cover;
}

.Active.now {
    background: linear-gradient(45deg, #00bbff, #2cff46);
    width: 65px;
    border-radius: 50%;
    height: 65px;
    position: unset;
    margin-left: 2px;
    padding: 6px;
}
.Offline.now {
    background: linear-gradient(45deg, #ffffff, #ffccbc);
    width: 65px;
    border-radius: 50%;
    height: 65px;
    position: unset;
    margin-left: 2px;
    padding: 6px;
}
span.nn {
    width: 100%;
    font-size: 21px;
    font-weight: 600;
}
.more {
    position: absolute;
    right: 0%;
}
.responds {
    position: absolute;
    padding: 0%;
    width: 100%;
}
p.name {
    font-size: 27px;
    font-weight: 600;
    color: white;
}
p.nammmmdm {
    margin-left: 12px;
    color: gray;
    margin-bottom: -32px;
    position: sticky;
    padding-top: 13px;
}
</style>
