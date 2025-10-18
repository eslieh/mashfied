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
    <title>dicovering :<?php echo  $_GET['request']?></title>
    <div class="feeds">
        <div class="cover">
            <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
            <p class="cvnnvcdds">dicovering <?php echo  $_GET['request']?></p>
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

        </div>
        <div class="kjccbsjmc">
             <div class="userss">
                <?php
                $search_string = $_GET["request"];
                $sqli = mysqli_query($conn, "SELECT * FROM users WHERE uname LIKE '%$search_string%' OR knowledge LIKE '%$search_string%' ORDER BY user_id DESC LIMIT 5");
                if(mysqli_num_rows($sqli) > 0){
                    while($ruw = mysqli_fetch_assoc($sqli)){?>
                    <div class="userscjkbks">
                        <a href="../profile/?user_id=<?php echo $ruw['unique_id']?>" ><img src="../../sources/profiles/<?php echo $ruw['p_image']?>" alt="" class="vijkbc">
                        <div class="klacbkac">
                        <a href="../profile/?user_id=<?php echo $ruw['unique_id']?>" ><p class="jhjs"><?php echo $ruw['uname']?></p></a>
                        <?php 
                             $sring = $ruw['knowledge'];
                             $separete = explode(",", $sring);
                             //print_r($separete);
                             $filter = implode($separete);
                             //for ($i=0; $i < count($separete) ; $i++) { 
                               // $filter = implode($separete);?>
                                <a href="discover.php?request=<?php echo $filter?>" ><span class="jbkc"><?php echo $filter?></span></a>
                             <?php
                             //}
                                
                             
                             
                        ?>
                        
                        </div>
                    </div>
                <?php
                    }
                }

                ?>
                
             </div>
             <div class="communitie">
                <?php
                $search_string = $_GET["request"];
                $sqlt = mysqli_query($conn, "SELECT * FROM communities WHERE c_name LIKE '%$search_string%' OR c_description LIKE '%$search_string%'   ORDER BY id DESC LIMIT 5 ");
                if(mysqli_num_rows($sqlt) > 0){
                    while($q = mysqli_fetch_assoc($sqlt)){
                        ?>
                        <a href="../community/?k-id=<?php echo $q['c_unique_id']?>"><div class="kckhdc">
                            <img src="../../sources/profiles/<?php echo $q['img_url']?>" alt="" class="kbhkbsc">
                            <div class="kbhacac">
                                <p class="kbcd"><?php echo $q['c_name']?></p>
                            </div>
                        </div>
                        </a>
                    <?php
                }
                    
                }
                ?>
                

             </div>
        </div>
        <div class="ferrefe">
            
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
.userscjkbks {
    display: flex;
    align-items: center;
    margin: 8px;
}
img.kbhkbsc {
    width: 290px;
    min-height: 155px;
    max-height: 155px;
    border-radius: 12px;
    object-fit: cover;
}
.communitie {
    width: 46%;
    border: 1px solid white;
    border-radius: 13px;
    padding: 10px;
    height: fit-content;
    margin: 5px;
}
p.kbcd {
    font-size: 21px;
    font-weight: 600;
}
p.jhjs {
    font-size: 19px;
    font-weight: 600;
}
.userss {
    width: 35%;
    margin: 7px;
    border: 1px solid white;
    height: fit-content;
    border-radius: 13px;
}
.kjccbsjmc {
    display: flex;
}
img.vijkbc {
    width: 46px;
    height: 46px;
    border-radius: 55px;
    object-fit: cover;
}
.userss {
    width: 55%;
    padding: 14px;
}
p.cvnnvcdds {
    font-size: 30px;
    font-weight: 600;
    padding: 5px;
    margin-left: 6%;
}
img.vijkbc {
    width: 58px;
    height: 58px;
    border-radius: 55px;
    object-fit: cover;
}
.ckncdncd {
    position: absolute;
    background: #cbcbcb12;
    width: 100%;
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
    border-radius: 14px;
    color: white;
    position: absolute;
    right: 6%;
    bottom: 6%;
}
.community-name {
    position: absolute;
    margin-top: -28vh;
    background: linear-gradient(360deg, #191818, transparent);
    width: 100%;
    height: 28vh;
    padding-top: 18vh;
    padding-left: 10px;
}
.Light-mode .community-name {
    position: absolute;
    margin-top: -28vh;
    background: linear-gradient(360deg, transparent, transparent);
    width: 100%;
    height: 28vh;
    padding-top: 18vh;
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
    width: 51%;
    padding: 0px;
    margin-left: 25%;
    border-radius: 19px;
    margin-top: 1vh;
    height: 100vh;
    background: linear-gradient(4deg, #f1dada00, #539777);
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