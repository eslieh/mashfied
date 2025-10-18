<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <link rel="shortcut icon" href="../../../logo.png" type="image/x-png">
    <link href="../../../assets/fonts/css/all.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>
<?php 
  session_start();
  include_once "../../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../accounts/m/");
  }
?>
        <?php 
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
          $s = mysqli_query($conn, "SELECT * FROM squad WHERE squad_id = {$_GET['sq']}");
          $sq = mysqli_fetch_assoc($s);
        ?>
<body class="dark-mode ">
    <style>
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
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
        *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        }
    </style>
    <div class="responds">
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
                            <img src="../../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="liss">
                        </div></break>
                        
                        <?php
                    }
                    
                ?>
            </div>
        </div>
        
        <div class="chatbot">
            <!--<div class="container">
                <div class="users">
                    <img src="../ad.png" alt="" class="sender">
                </div>
                <div class="paragraph">
                    <span class="nammmm">Wahothi</span>
                    <img src="../ad.png" alt="" class="sedeee">
                </div>
            </div>
            <div class="container">
                <div class="users">
                    <img src="../ad.png" alt="" class="sender">
                </div>
                <div class="paragraph">
                    <span class="nammmm">Victor</span>
                    <p class="textxt">
                        this is is ithe v ijcb b hccubv
                        bvfubvfbviyvuvv
                        vvojibyvojcijhudfvrnijvvt
                        buvuvfvbjvojvuhbv
                        vbijiv
                        v bvubububvfinibv ubv h
                    </p>
                    <img src="" alt="" class="sedeee">
                </div>
            </div>
            <div class="container">
                <div class="users">
                    <img src="../ad.png" alt="" class="sender">
                </div>
                <div class="paragraph">
                    <span class="nammmm">Wahothi</span>
                    <img src="../ad.png" alt="" class="sedeee">
                </div>
            </div>
            <div class="container">
                <div class="users">
                    <img src="../ad.png" alt="" class="sender">
                </div>
                <div class="paragraph">
                    <span class="nammmm">Victor</span>
                    <p class="textxt">
                        this is is ithe v ijcb b hccubv
                        bvfubvfbviyvuvv
                        vvojibyvojcijhudfvrnijvvt
                        buvuvfvbjvojvuhbv
                        vbijiv
                        v bvubububvfinibv ubv h
                    </p>
                    <img src="" alt="" class="sedeee">
                </div>
            </div>
            <div class="container">
                <div class="users">
                    <img src="../ad.png" alt="" class="sender">
                </div>
                <div class="paragraph">
                    <span class="nammmm">Wahothi</span>
                    <img src="../ad.png" alt="" class="sedeee">
                </div>
            </div>-->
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
                        <script src="../assets/image.js"></script>
                    </div>
                </div>
            
                <form action="#" method="post" class="former" enctype="multipart/form-data" >
                    <div class="field input">
                        <input id="default-btn" type="file" class="input-field" hidden name="image">
                    </div>
                    <input type="text" name="message" class="input-field" placeholder="Type..">
                    <input type="text" name="squad" class="squad_id" value="<?php  echo $_GET["sq"]?>" hidden>
                    <button  class="sendeee"><i class="mdi mdi-send"></i></button>
                </form>     
        </div>
        <script src="../../javascript/jquery.js"></script>
        <script>
        $(document).ready(function(){
            $('#show').click(function() {
            $('.popup').toggle("slide");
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
    <script src="../assets/chat.js"></script>
</body>
</html>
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
    position: fixed;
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

img.sedeee {
    width: 84%;
    padding: 3px;
    border-radius: 21px;
}
.paragraph {
    padding: 7px;
    display: block;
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
    padding: 3px;
    color: inherit;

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
    position: fixed;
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
p.textxt {
    width: fit-content;
    /* max-width: 40%; */
    /* overflow: auto; */
    /* max-width: 88%; */
    padding: 9px 19px 9px 19px;
    font-size: 16px;
    border-radius: 27px;
    color: inherit;
    background: linear-gradient(45deg, #0a7aff, #12d2f6b8);
    color: white;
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
    height: 63vh;
    margin-top: 20vh;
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
</style>
