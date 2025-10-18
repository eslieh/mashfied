<?php
    include('../pages/pheader.php')
?>


<?php 
  session_start();
  include_once "../php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../../");
  }
?> 
<?php 
        $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
       
          $sql1 = mysqli_query($conn, "SELECT * FROM communities WHERE c_unique_id =  {$_GET['k-id']}");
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
            <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
            <style>
                button.backb {
    position: absolute;
    border: none;
    left: 1%;
    top: 8px;
    width: 44px;
    font-size: 30px;
    border-radius: 12px;
    color: inherit;
    background: no-repeat;
}
            </style>
            <img src="../../sources/profiles/<?php echo $raw['img_url']?>" alt="" class="cover">
        </div>
        <?php
            if($raw['unique_id'] == $_SESSION['unique_id']){
                ?>
                <a href="admin?community=<?php echo $raw['c_unique_id']?>"> <div class="adminpanl">Admin Panel</div></a>
                <?php
            }
            ?>
        <div class="ckncdncd">
        <div class="community-name">
            <title><?php echo $raw['c_name']?></title>
            <p class="comun">
                <?php echo $raw['c_name']?>
        </p>
        </div>

        <div class="cla">
        <div class="description">
            <span class="abou">About Community</span>
            <p class="desscription">
            <?php echo $raw['c_description']?>
        </p>
        </div>
        <div class="description">
            <span class="abou">Activity</span>
            <div class="containers">
                <i class="mdi mdi-account-multiple"></i>
                <?php
                    $c = $raw['c_unique_id'];
                    $sqle = mysqli_query($conn, "SELECT * FROM join_communities WHERE c_unique_id = '{$c}'");
                    $sum = mysqli_num_rows($sqle);
                    
                ?>
                <div class="i">
                    <p class="i"><?php echo $sum?> Members</p>
                    <span class="i"></span>
                </div>
            </div>
            <div class="containers">
                <i class="mdi mdi-bowl"></i>
                <?php
                    $c = $raw['c_unique_id'];
                    $sqlo = mysqli_query($conn, "SELECT * FROM feeds WHERE community = '{$c}'");
                    $sam = mysqli_num_rows($sqlo);
                    
                ?>
                <div class="i">
                    <p class="i"><?php echo $sam ?> Post</p>
                
                </div>
            </div>
        </div>
        <div class="description">
            <span class="abou">Rules</span>
            <p class="desscription">
                <?php echo $raw['rules']?>
            </p>

        </div>
        </div>
        
            <div class="join">
                    <?php
                        $comm = $raw['c_unique_id'];
                        $me = $_SESSION['unique_id'];
                        $sqli = mysqli_query($conn, "SELECT * FROM join_communities WHERE user_id = '{$me}' AND c_unique_id = '{$comm}'" );
                        if(mysqli_num_rows($sqli) == 1){
                            ?>
                            <div class="rdcaghfhfgdc">
                                <button class="join" id="show">
                              
                                       <p class="kcj">Post</p> 
                
                                </button>
                                <!--<button class="evenrt">
                                    <a href="event.php?community=<?php echo $comm?>" class="">
                                    <div class="vicccds">
                                        <i class="fa-solid fa-calendar-check"></i>
                                       <p class="vibcsj">Event</p> 
                                    </div>
                                    </a>
                                </button></a>-->
                            </div>
                           
                            <div class="dropdown">  
                                <div class="dropdown-content">
                                  
                                        <section class="form login">
                                            <form action="../php/feed+.php" method="post" enctype="multipart/form-data" class="create">
                                                <div class="field input">
                                                    <input id="default-btn" type="file" hidden name="image">
                                                </div>
                                                <input type="text" value='<?php echo $raw['c_unique_id']?>' class="name" name="community" hidden>
                                                <input type="text" value='<?php echo $row['unique_id']?>' class="" name="unique_id" hidden>
                                                <textarea name="text" id="" class="text" cols="30" rows="5" placeholder="Enter a text here"></textarea>
                                                <button type="submit" name="upload" class="upload">Post</button>
                                                
                                            </form>
                                        </section>
                                        <div class="wrapper">
                                        <div class="image">
                                            <img src="" alt="" class="preview " >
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
                                <div class="rdcaghfhfgdc">
                                <button class="join" type="submit">
                              
                                       <p class="kcj">Join</p> 
                
                                </button>
                                </div>
                            </form>
                        <?php
                        }
                        
                    ?>
                    <div class="jbdkjbvvd">
            <?php include("posts.php");?>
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
</script>
<script src="javascript/videos.js"></script>
<style>
    .adminpanl {
    position: absolute;
    top: 2%;
    right: 2%;
    background: #2196F3;
    padding: 9px;
    border-radius: 30px;
    width: 14%;
    display: flex;
    justify-content: center;
}
.ckncdncd {
    position: absolute;
    background: #cbcbcb12;
    width: 100%;
}
p.kcj {
    font-size: 27px;
}
.Light-mode .ckncdncd {
    position: absolute;
    background: white;
    width: 100%;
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

.feeds-row {
    width: 80%;
}

button.upload {
    background: linear-gradient(53deg, #0b6dff, #1bffffad);
    font-size: 22px;
    padding: 6px;
    border: none;
    border-radius: 23px;
    color: white;
    position: absolute;
    right: 6%;
    bottom: 6%;
    width: 14%;
}

button.upload:hover {
    background: rebeccapurple;
}
.community-name {
    position: absolute;
    margin-top: -37vh;
    background: linear-gradient(360deg, #191818, transparent);
    width: 100%;
    height: 37vh;
    padding-top: 22vh;
    padding-left: 10px;
}
.Light-mode .community-name {
    position: absolute;
    margin-top: -37vh;
    background: linear-gradient(360deg, transparent, transparent);
    width: 100%;
    height: 37vh;
    padding-top: 22vh;
    padding-left: 10px;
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
    bottom: 17%;
    width: 99%;
    padding: 15px;
    border: none;
    color: inherit;
    background: no-repeat;
    font-size: 18px;
}
.image {
    display: flex;
    width: 100%;
    justify-content: center;
    align-items: center;
    margin-top: 24%;
}

img.preview {
    border-radius: 30px;
    width: 85%;
    max-height: 42vh;
    min-height: 42vh;
    position: absolute;
    object-fit: cover;
}
video.preview {
    border-radius: 30px;
    width: 85%;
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
    background-color: #0b0a0a;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
    z-index: 1;
    width: 53vw;
    height: 88vh;
    margin-left: -6vw;
    border-radius: 25px;
    top: 5%;
}
.Light-mode .dropdown-content {
    display: none;
    position: fixed;
    background-color: #e1dfdf;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
    z-index: 1;
    width: 53vw;
    height: 88vh;
    margin-left: -6vw;
    border-radius: 25px;
    top: 5%;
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
    margin-top: -60vh;
    font-size: 19px;
    color: white;
    border-radius: 16px;
    right: 19%;
    cursor: pointer;
    width: 18%;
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
.rdcaghfhfgdc {
    margin-top: -46vh;
    font-size: 14px;
    color: white;
    border-radius: 61px;
    cursor: pointer;
    width: 13%;
    top: 43vh;
    display: flex;
    justify-content: center;
    position: absolute;
    height: 55px;
    left: 1%;
    border: 5px solid #006cff;
}
.rdcaghfhfgdc:hover{
    background: linear-gradient(6deg, #08cbff, #004cff);
    border: none;
}


.vicccds {
    padding: 15px;
}
.description {
    background: #b1b1b13b;
    padding: 11px;
    margin-top: 9px;
    border-radius: 16px;
    width: 42%;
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
    width: 74%;
    padding: 0px;
    margin-left: 25%;
    border-radius: 19px;
    margin-top: 1vh;
    height: 100vh;
    box-shadow: 0 0 128px 0 rgb(0 0 0 / 10%), 0 32px 64px -48px rgb(0 0 0 / 50%);
}
p.comun {
    width: fit-content;
    color: white;
    font-size: 45px;
    margin-left: 3px;
    font-weight: 900;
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
<?php include("../csi/responsive.php");?>