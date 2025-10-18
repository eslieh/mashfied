<?php
    include('php/header.php')
?>


<?php 
  session_start();
  include_once "php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../accounts/w/");
  }
?>
        <?php 
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
          }
        ?>
<body class="<?php echo $row['mode']?>" id="load">
    <div class="feeds" id="pageContent">
          <div class="boodyy">
            <div class="cjcjdj">
                <img src="https://images.pexels.com/photos/17827647/pexels-photo-17827647/free-photo-of-ijsland.jpeg?auto=compress&cs=tinysrgb&w=600&lazy=load" alt="" class="commmunityjbcd">
            </div>
            <div class="cjbjsjbca">
            <div class="wrapper">
                                        <div class="image">
                                
                                        </div>
                                        <div class="content">
                                        <div class="icon">
                                            <i class=""></i>
                                        </div>
                                        </div>
                                        <div id="cancel-btn">
                                            <i class="mdi mdi-"></i>
                                        </div>
                                    </div>
            </div>
            <button onclick="defaultBtnActive()" id="custom-btn"><i class="fas fa-camera"></i></button>
            <form action="php/c+.php" method="post" class="jkgccs" enctype="multipart/form-data">
                    
                    <input type="text" name="c_name" class="commmunityname" placeholder="Enter your community name">
                    <textarea name="desc" id="" cols="30" rows="10" placeholder="What is your commmunity all about" class="abourbkjbcs"></textarea>
                    <textarea name="rules" id="" cols="30" rows="10" class="abourbkjbcs" placeholder="set rules for your community"></textarea>
                    <input type="file" id="default-btn" name="image" hidden>
                    <button type="submit">Create</button>
                </form>
                <script>
                    const wrapper = document.querySelector(".wrapper");
                    const fileName = document.querySelector(".file-name");
                    const defaultBtn = document.querySelector("#default-btn");
                    const customBtn = document.querySelector("#custom-btn");
                    const cancelBtn = document.querySelector("#cancel-btn i");
                    const img = document.querySelector(".commmunityjbcd");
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
    </div>

    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
<?php include("php/footer.php");?>
</html>
<style>
span.date {
    color: grey;
}
img.commmunityjbcd {
    border-radius: 13px;
    width: 100%;
}
button#custom-btn {
    position: absolute;
    right: 5%;
    font-size: 43px;
    color: inherit;
    background: no-repeat;
    border: none;
    top: 48vh;
}
button {
    padding: 6px;
    width: 25%;
    border-radius: 49px;
    background: linear-gradient(45deg, #1a73e8, #ff2828);
    border: none;
    color: inherit;
    margin: 17px;
    font-size: 16px;
}
.cjbjsjbca {
    background: linear-gradient(358deg, #191818, transparent);
    width: 100%;
    margin-top: -41%;
    position: absolute;
    height: 39vh;
    padding-top: 24vh;
    display: block;
}
form.jkgccs {
    display: block;
    width: 100%;
}
textarea.abourbkjbcs {
    border: 2px solid gray;
    background: transparent;
    color: inherit;
    border-radius: 14px;
    padding: 8px;
    margin-top: 5px;
    width: 93%;
    margin-left: 3%;
    height: 83px;
}
.Light-mode .cjbjsjbca {
    background: linear-gradient(358deg, white, transparent);
    width: 100%;
    margin-top: -41%;
    position: absolute;
    height: 39vh;
    padding-top: 24vh;
}
input.commmunityname {
    background: no-repeat;
    color: inherit;
    border: none;
    font-size: 22px;
    border-bottom: 1px solid gray;
    width: 100%;
}
p.nott {
    font-size: 22px;
    margin-left: 4%;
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
}
span.unamee {
    font-weight: bold;
}
p.textxx {
    font-size: 19px;
    padding: 8px;
}
.containerrrrr {
    align-items: center;
    display: flex;
    border-radius: 37px;
    padding-top: 8px;
    padding-left: 8px;
    margin-top: 4px;
}
.containerrrrr.seen{
    background: #80808082;
}
.boodyy {
    position: absolute;
    width: 46vw;
    height: fit-content;
    box-shadow: 0px 8px 16px 0px rgb(97 91 91 / 19%);
    background: #cbcbcb12;
    border-radius: 12px;
    margin-top: 5px;
}
img.imag {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 54px;
}
.feeds {
    position: absolute;
    padding: 1px 1% 1% 1%;
    width: 33%;
    background: no-repeat;
    margin-left: 25%;
    margin-top: 1px;
    border-radius: 19px;
}
</style>
<?php include("csi/responsive.php");?>