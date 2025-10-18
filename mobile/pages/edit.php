<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../logo.png" type="image/x-png">
    <link rel="stylesheet" href="style.css">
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
    }else{
        header("location: users.php");
    }
        ?>
<body class="<?php echo $row['mode']?>">
    <style>
        body.Light-mode {
            background: white;
        }
        body.dark-mode {
            background: #323233;
            color: white;
        }
    </style>
   <div class="responds">
        <div class="cover">
            <?php
                if($row['c_image'] > 0){
                    ?>
                    <img src="../../sources/profiles/<?php echo $row['c_image']?>"  alt="" class="cover">
                    <?php
                }else{
                    ?>
                    <img src="../ad.png"  alt="" class="cover">
                    <?php
                }
            ?>
            
            <style>
            .cover .dropdown-content {
                position: fixed;
                left: 12px;
                top: 22vh;
            }
            </style>
            <div class="dropdown">
                <a class="vi"><button class="profile" id="hiddexm"><i class="mdi mdi-camera"></i></button></a>
                <div class="dropdown-content">
                    <div class="wrappe">
                        
                        <div class="image">
                            <img src="" alt="" class="previews" >
                        </div>
                        <p class="vdjnsd">Cover Photo</p>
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
                            <form action="../php/edits/cover.php" method="post" enctype="multipart/form-data" class="create">
                                <div class="field input">
                                     <input id="default-btns" type="file" hidden name="pro">
                                </div>
                                <button type="submit" name="upload" class="upload">upload</button>
                                
                            </form>
                        </section>
                        <script>
                            const wrappers = document.querySelector(".wrappe");
                            const defaultBtns = document.querySelector("#default-btns");
                            const customBtn = document.querySelector("#custom-btn");
                            const cancelBtn = document.querySelector("#cancel-btn i");
                            const img = document.querySelector(".previews");
                            let regExp = /[0-9a-zA-Z\^\&\'\@\{\}\[\]\,\$\=\!\-\#\(\)\.\%\+\~\_ ]+$/;
                            function defaultBtnActive(){
                            defaultBtns.click();
                            }
                            defaultBtns.addEventListener("change", function(){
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
                                wrappers.classList.remove("active");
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
        <div class="a-im">
            <img src="../../sources/profiles/<?php echo $row['p_image']?>" alt="" class="pro">
            
            <div class="dropdowns">
                <a class="vi"><button class="profile" id="hiddem"><i class="mdi mdi-camera"></i></button></a>
                <div class="dropdown-contents">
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
                            const customBtns = document.querySelector("#custom-btn");
                            const cancelBtns = document.querySelector("#cancel-btn i");
                            const imgs = document.querySelector(".previe");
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
                                imgs.src = result;
                                wrapper.classList.add("active");
                                }
                                cancelBtns.addEventListener("click", function(){
                                imgs.src = "";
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
            <div class="userss">
        
            <div class="join">
                   <a href="users.php?user_id=<?php echo $row['unique_id']?>&entrypoint=menu.php"><button class="join"><i class="mdi mdi-checkbox-marked"></i><p class="n">Done</p></button></a>
               
        </div>
            </div>
            
        </div>
        <div class="description">
            <p class="namee">Change Your Name</p>
            <form action="../php/edits/name.php" method="post" class="intree">
                <textarea name="int" id="" cols="30" rows="1"><?php echo $row['uname']?></textarea>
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
   <div class="header">
        <a href="menu.php?entrypoint=homr.pp"><i class="mdi mdi-arrow-left"></i></a>
    </div>
</body>
</html>
<style>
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

button#custom-btn {
    font-size: 50px;
    color: inherit;
    background: no-repeat;
    border: none;
}


img.previews {
    border-radius: 18px 18px 1px 1px;
    width: 100%;
    max-height: 52vh;
    object-fit: cover;
}
img.previe {
    border-radius: 18px 18px 1px 1px;
    width: 100%;
    max-height: 52vh;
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
button#hiddexm {
    background: no-repeat;
    color: white;
    border: none;
    position: fixed;
    right: 9px;
    top: 25vh;
    font-size: 33px;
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
    width: 77vw;
    height: 65vh;
    margin-top: -12vh;
    margin-left: 8vw;
    border-radius: 25px;
}
.Light-mode .dropdown-content {
    display: none;
    position: fixed;
    background-color: #e1dfdf;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
    z-index: 1;
    width: 77vw;
    height: 65vh;
    margin-top: -12vh;
    margin-left: 8vw;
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

                          /* Dropdown Content (Hidden by Default) */
.dark-mode .dropdown-contents {
    display: none;
    position: fixed;
    background-color: #6c6c6c;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
    z-index: 1;
    width: 77vw;
    height: 65vh;
    border-radius: 25px;
    left: 13vw;
    bottom: 13vh;
}
.Light-mode .dropdown-contents {
    display: none;
    position: fixed;
    background-color: #e1dfdf;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
    z-index: 1;
    width: 77vw;
    height: 65vh;
    border-radius: 25px;
    left: 13vw;
    bottom: 13vh;
}
                                          /* Links inside the dropdown */
          .dropdown-contents a.vi {
          color: black;
          padding: 12px 16px;
          text-decoration: none;
          display: block;
          }

                                          /* Change color of dropdown links on hover */
          .dropdown-contents a.vi:hover {background-color: #f1f1f1}

                                          /* Show the dropdown menu on hover */
          .dropdowns:hover .dropdown-contents {
          display: block;
          }

                                          /* Change the background color of the dropdown button when the dropdown content is shown */
          .dropdowns:hover .dropbtn {
          background-color: #3e8e41;
          }
          button#hiddem {
    width: 38px;
    height: 38px;
    font-size: 36px;
    border: none;
    padding: 2px;
    color: inherit;
    background: inherit;
    position: absolute;
    margin-left: 26vw;
    margin-top: 8vh;
    position: absolute;
    left: 0px;
}
button.suu {
    padding: 8px;
    border: none;
    background: linear-gradient(53deg, #0b6dff, #1bffffad);
    color: white;
    font-size: 20px;
    border-radius: 9px;
}
textarea {
    font-size: 24px;
    background: none;
    border: none;
    color: inherit;
    width: 100%;
}
.feeds {
    position: absolute;
    margin: 15% 1% 1% 1%;
}
img.feed {
    width: 100%;
    height: 100%;
    border-radius: 22px;
}
video.feed {
    width: 100%;
    height: 100%;
    border-radius: 22px;
}
.feed-text {
    background: linear-gradient(45deg, #308edfd4, #aa3fe9e3);
    width: 100%;
    color: white;
    font-size: 22px;
    padding: 10px;
    border-radius: 18px 18px 18px 12px;
}
img.cender {
    width: 75px;
    object-fit: cover;
    height: 75px;
    border-radius: 50%;
}
.sender {
    display: flex;
    align-items: center;
    margin-top: 5px;
    margin-bottom: 12px;
}
p.name {
    font-size: 25px;
    margin-top: -10px;
    padding: 6px;
}
.names{
    display: block;
}
span.names {
    margin-left: 7px;
    background: black;
    color: white;
    width: fit-content;
    padding: 4px;
    border-radius: 14px;
}
button.respond {
    background: #fe9500;
    padding: 11px;
    font-size: 23px;
    padding-left: 17px;
    border: none;
    border-radius: 26px;
    padding-right: 17px;
}
img.answer {
    width: 46px;
    height: 46px;
    border-radius: 27px;
    object-fit: cover;
}
.answerplate {
    display: flex;
    margin-top: 2px;
    align-items: flex-end;
    justify-content: flex-end;
}
p.answers {
    background: linear-gradient(45deg, #308edfd4, #aa3fe9e3);
    border-radius: 20px;
    padding: 10px;
    max-width: 82%;
    color: white;
    font-size: 19px;
}
.f {
    padding-bottom: 18px;
    margin-top: 11px;
    border-bottom: 2px solid #998bff;
}

img.pro {
    width: 134px;
    border-radius: 50%;
    height: 134px;
    object-fit: cover;
    margin-top: -9%;
}

.profesion {
    margin-top: 2%;
}
span.preofesion {
    background: #12d0f6;
    padding: 5px 13px 5px 13px;
    font-size: 22px;
    border-radius: 22px;
}
.responds {
    padding: 0%;
    width: 100%;
    position: absolute;
}
.a-im {
    display: flex;
}
p.uname {
    font-size: 25px;
    margin-top: 0%;
    font-weight: 500;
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
.description {
    background: #80808047;
    margin: 7px;
    padding: 12px;
    border-radius: 19px;
}
p.descriptions {
    font-size: 20px;
}

p.namee {
    font-size: 23px;
    font-weight: 600;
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
    font-size: 23px;
    background: linear-gradient(53deg, #0b6dff, #1bffffad);
    color: white;
    width: fit-content;
    border-radius: 14px;
    padding: 8px 21px 8px 19px;
    display: flex;
    border: none;
}

.join {
    display: flex;
    align-items: center;
    justify-content: space-around;
}
</style>
