<?php
    include('pheader.php')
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
       
          $sql1 = mysqli_query($conn, "SELECT * FROM users WHERE unique_id =  {$_GET['user_id']}");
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
        <?php
                if($raw['c_image'] > 0){
                    ?>
                    <img src="../../sources/profiles/<?php echo $raw['c_image']?>"  alt="" id="h" class="cover">
                    <?php
                }else{
                    ?>
                    <img src="https://images.pexels.com/photos/1323206/pexels-photo-1323206.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"  alt="" class="cover">
                    <?php
                }
            ?>
        </div>
        <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
            <style>
                button.backb {
                    position: absolute;
                    background: #91909080;
                    border: none;
                    left: 1%;
                    top: 8px;
                    width: 44px;
                    font-size: 22px;
                    border-radius: 12px;
                    color: inherit;
                }
            </style>
        <div class="ckncdncd">
          <div class="community-name">
            <img src="../../sources/profiles/<?php echo $raw['p_image']?>"  alt="" class="prooh">
            <div class="pppppps">
                <p class="comun"><?php echo $raw['uname']?> </p>
                <?php
                    if($_SESSION['unique_id'] == $_GET['user_id']){
                        ?>
                         <a href="edit.php"><button class="meessd">Edit profile</button></a>
                
                        <?php
                    
                    }else{
                        ?> 
                        <a href="../chat.php?user_id=<?php echo $raw['unique_id'] ?>&entrypoint=../messages.php"><button class="meessd">Message</button></a>
                        <?php
                    }
                ?>
               
                
            </div>
       
        </div>

        <div class="cla">
        <div class="description">
            <span class="abou">About user</span>
            <p class="desscription">
            <?php echo $raw['knowledge']?>
        </p>
        </div>
        <div class="description">
            <span class="abou">Bio</span>
            <p class="desscription">
            <?php echo $raw['bio']?>
        </p>
        </div>
     
        </div>
             
        </div>
   </div>
    </div>
    <?php include("controls.php");?>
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
.cover {
    height: 59vh;
}
.ckncdncd {
    position: absolute;
    background: #1e1d1d;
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
button.meessd {
    padding: 5px 13px 6px 13px;
    font-size: 19px;
    margin: 5px;
    border: none;
    border-radius: 12px;
    width: 10vw;
    height: 51%;
    background: linear-gradient(45deg, #1a73e8, #ff2828);
    color: white;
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
    background: linear-gradient(357deg, #1e1d1d, transparent);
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
    width: 47%;
    padding: 0px;
    margin-left: 25%;
    border-radius: 19px;
    margin-top: 1vh;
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
    display: none;
}


.cla {
    padding: 31px;
}
</style>
<script>
$(window).on('load', function(){
  setTimeout(removeLoader, 555); //wait for page load PLUS two seconds.
});
function removeLoader(){
    $( "#h" ).fadeOut(555, function() {
 //makes page more lightweight 
      $('#h').toggle("slide");   
 });  
}
</script>