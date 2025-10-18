<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="../../assets/fonts/css/all.css" rel="stylesheet">
    <link rel="shortcut icon" href="../../logo.png" type="image/x-png">
    <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
    <title>mashfied</title>
</head>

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
          }
        ?>
        <?php 
          $sql1 = mysqli_query($conn, "SELECT * FROM communities WHERE c_unique_id =  {$_GET['k-id']}");
          if(mysqli_num_rows($sql) > 0){
          $raw = mysqli_fetch_assoc($sql1);
          }
          else{
            header("location: ../");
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
        <div class="cover">
            <img src="../../sources/profiles/<?php echo $raw['img_url']?>" alt="" class="cover">
        </div>
        <div class="contents">
          <div class="community-name">
            <p class="comun"><?php echo $raw['c_name']?>
            <a class="vi"><button class="ksk" id="hiddzem">Post</button></a>
            <div class="join">
                    <?php
                        $comm = $raw['c_unique_id'];
                        $me = $_SESSION['unique_id'];
                        $sqli = mysqli_query($conn, "SELECT * FROM join_communities WHERE user_id = '{$me}' AND c_unique_id = '{$comm}'" );
                        if(mysqli_num_rows($sqli) == 1){
                            ?>                            
                            <div class="dropdown">  
                                
                                <div class="dropdown-content">
                                    <div class="wrapper">
                                        <div class="image">
                                            <img src="" alt="" class="preview" >
                                            <video src="" autoplay  loop class="preview"></video>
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
                                            <form action="../php/feed+.php" method="post" enctype="multipart/form-data" class="create">
                                                <div class="field input">
                                                    <input id="default-btn" type="file" hidden name="image">
                                                </div>
                                                <input type="text" value='<?php echo $raw['c_unique_id']?>' class="name" name="community" hidden>
                                                <input type="text" value='<?php echo $row['unique_id']?>' class="" name="unique_id" hidden>
                                                <textarea name="text" id="" class="text" cols="30" rows="3" placeholder="Enter a text here"></textarea>
                                                <button type="submit" name="upload" class="upload">Post</button>
                                                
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

                        <?php
                        }else{
                            ?>
                            <form action="../php/cjoin.php" method="post">
                                <input type="text" name="user" value="<?php echo $_SESSION['unique_id']?>" hidden>
                                <input type="text" name="community" value="<?php echo $raw['c_unique_id']?>" hidden>
                                <input type="text" name="admin" value="<?php echo $raw['unique_id']?>" hidden>
                                <button type="submit" name="submit" value="join" id="hiddemx">Join</button>
                            </form>
                        <?php
                        }
                        
                    ?>
                    <div class="create_community">
                        
                    </div>
                    
            </div>
        </p>
        </div>
        <div class="description">
            <span class="name">About Community</span>
            <p class="descriptsion">
            <?php echo $raw['c_description']?>
        </p>
        </div>
        <div class="description">
        <span class="name">Activity</span>
            <div class="container">
                <i class="mdi mdi-account-multiple"></i>
                <?php
                    $c = $raw['c_unique_id'];
                    $sqle = mysqli_query($conn, "SELECT * FROM join_communities WHERE c_unique_id = '{$c}'");
                    $sum = mysqli_num_rows($sqle);
                    
                ?>
                <a href="members.php?k=<?php echo $raw['c_unique_id']?>&entrypoint=communities.php?k-id=<?php echo $_GET['k-id']?>">
                    <div class="i">
                        <p class="i"><?php echo $sum?> Members</p>
                        <span class="i"></span>
                    </div>
                </a>
            </div>
            <div class="container">
                <i class="mdi mdi-bowl"></i>
                <?php
                    $c = $raw['c_unique_id'];
                    $sqlo = mysqli_query($conn, "SELECT * FROM feeds WHERE community = '{$c}'");
                    $sam = mysqli_num_rows($sqlo);
                    
                ?>
                <div class="i">
                    <p class="i"><?php echo $sam ?> Posts</p>
                </div>
            </div>
            <div class="container">
                
                <i class="mdi mdi-video"></i>
                <?php
                    $c = $raw['c_unique_id'];
                    $sqlp = mysqli_query($conn, "SELECT * FROM play WHERE community = '{$c}'");
                    $same = mysqli_num_rows($sqlo);
                    
                ?>
                
            </div>
        </div>
        <div class="description">
            <span class="name">Rules</span>
            <p class="descriptsion">
            <?php echo $raw['rules']?>
        </p>
        </div>
             <!--<a href="users.php?user_id=<?php echo $raw['unique_id'] ?>&entrypoint=communities.php&k-id=<?php echo $_GET['k-id']?>"><p class="admin">see admin</p></a>-->
           <div class="bootome">
            <a href="../posts/?comm=<?php echo $raw['c_unique_id']?>" class="href"><button class="ccc" id="hiddzem">All Posts</button></a>
           </div>
        </div>  
   </div>
   <div class="header">
    <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
    </div>
    <div class="header" id="fhf">
        <div class="s" id="vic"><i class="mdi mdi-dots-vertical"></i></div>
            <div class="menu" style="display: none;">
            <?php
            $sqli = mysqli_query($conn, "SELECT * FROM join_communities WHERE user_id = '{$me}' AND c_unique_id = '{$comm}'" );
            if(mysqli_num_rows($sqli) == 1){
                ?>
                <form action="../php/exit.php" method="post">
                    <input type="text" value="<?php echo $raw['c_unique_id']?>" hidden name="com">
                    <button type="submit" class="jbsb"><i class="mdi mdi-exit-to-app"></i><p class="exit">Exit Community</p></button>
                </form>
                <?php

            }
            ?>
                
                <a href="users.php?user_id=<?php echo $raw['unique_id'] ?>&entrypoint=communities.php&k-id=<?php echo $_GET['k-id']?>" ><div class="coooooo"><i class="mdi mdi-account"></i><p class="exit">View Admin</p></div></a>
                <?php
                    $me = $_SESSION['unique_id'];
                    $admin = $raw['unique_id'];
                    if($me == $admin){
                        ?>
                        <a href="admin/?k-id=<?php echo $raw['c_unique_id']?>&entrypoint=mine.php" ><div class="coooooo"><i class="mdi mdi-collage"></i><p class="exit">Admin Dashboard</p></div></a>
                        <?php
                    }
                ?>
            </div>
        </div>
        <script src="../javascript/jquery.js"></script>
        <script>
$(document).ready(function(){
    $('#vic').click(function() {
      $('.menu').toggle("slide");
    });
});
</script>
</body>
</html>
<style>
.coooooo {
    display: flex;
    font-size: 19px;
    padding: 8px;
}
button#hiddemx {
    padding: 6px;
    width: 63px;
    margin: 12px;
    border-radius: 55px;
    border: none;
    font-size: 14px;
    background: linear-gradient(45deg, red, #7a11e9);
    color: white;
}
button.jbsb {
    display: flex;
    padding: 11px;
    background: red;
    border: none;
    width: 96%;
    padding: 9px;
    font-size: 16px;
    border-radius: 55px;
    color: white;
}
.menu {
    background: linear-gradient(287deg, #0939f3, #881bc7);
    width: 58vw;
    position: absolute;
    right: 1vw;
    border-radius: 13px;
    padding: 21px;
    height: fit-content;
}
div#fhf {
    position: absolute;
    right: 7px;
    background: no-repeat;
    font-size: 33px;
    box-shadow: blue;
}
.bootome {
    justify-content: center;
    position: absolute;
    display: flex;
    align-items: center;
    width: 100%;
    padding: 3%;
}
button.upload {
    background: linear-gradient(53deg, #0b6dff, #1bffffad);
    font-size: 22px;
    margin: -11px;
    padding: 10px;
    border: none;
    border-radius: 5px 2px 25px 2px;
    color: white;
    position: absolute;
    right: 4%;
    bottom: 2%;
    width: 101px;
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
    width: 77vw;
    left: 12vw;
    top: 9vh;
    height: 73vh;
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
    left: 12vw;
    top: 9vh;
    height: 73vh;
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

element.style {
}
button#hiddem {
    font-size: 18px;
    padding: 8px 18px 8px 18px;
    background: linear-gradient(159deg, #fb2d16, #aa3fe9);
    color: white;
    border: none;
    border-radius: 21px;
    position: absolute;
    margin: 7px;
}
button#hiddzem {
    font-size: 16px;
    padding: 8px 18px 8px 18px;
    background: linear-gradient(159deg, #881bc7, #fb2d16);
    color: white;
    border: none;
    border-radius: 58px;
}

</style>
<style>
p.descriptsion {
    font-size: 17px;
}
    p.cretate {
    margin: 0px;
    padding: 5%;
    font-size: 19px;
}

    .cbc{
        display: flex;
    }
    .join {
    display: block;
}
.description {
    background: #80808029;
    border-radius: 16px;
    padding: 8px;
    margin: 6px;
}
span.name {
    font-size: 16px;
    font-weight: 600;
}
input.join {
    width: 33%;
    font-size: 19px;
    padding: 4px;
    border: none;
    border-radius: 15px;
    color: white;
    background: linear-gradient(45deg, #0072ff, #00e7dc);
    margin: 20px;
}
.responds {
    padding: 0%;
    width: 100%;
    position: absolute;
}
.header {
    background: transparent;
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
button.backb {
    border: none;
    background: no-repeat;
    color: white;
    font-size: 24px;
}
i.mdi.mdi-arrow-left {
    font-size: 42px;
    color: white;
}
.dark-mode .community-name {
    background: linear-gradient(359deg, black, transparent);
    position: absolute;
    margin-top: -33vh;
    height: 32vh;
    width: 100%;
    display: flex;
    padding-top: 17vh;
}
.community-name {
    background: linear-gradient(359deg, white, transparent);
    position: absolute;
    margin-top: -33vh;
    height: 32vh;
    width: 100%;
    display: flex;
    padding-top: 17vh;
}
img.cover {
    width: 100%;
    max-height: 58vh;
    object-fit: cover;
    height: 56vh;
}
p.comun {
    font-size: 25px;
    font-weight: bold;
    width: fit-content;
    color: inherit;
    padding: 9px;
    border-radius: 33px;
}
p.description {
    font-size: 16px;
    margin-top: 10px;
    padding: 5px;
}
.community-population {
    display: flex;
    justify-content: space-evenly;
}
.container i {
    font-size: 22px;
}
.container {
    display: flex;
    align-items: center;
}
.container {
    display: flex;
    place-items: center;
    width: 100vw;
    height: fit-content;
}
p.i {
    font-size: 18px;
    color: inherit;
}

</style>


<!--