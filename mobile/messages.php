<?php
    include('php/header.php')
?>
<?php 
  session_start();
  include_once "php/config.php";
  if(!isset($_SESSION['unique_id'])){
    header("location: ../accounts/m/");
  }
?>
        <?php 
          $sql = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$_SESSION['unique_id']}");
          if(mysqli_num_rows($sql) > 0){
          $row = mysqli_fetch_assoc($sql);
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
    <div class="feeds">
    <div class="search">
          <button><i class="mdi mdi-magnify"></i></button>
          <input type="text" placeholder="Search Chats">
        </div>
        <div  class="users-list">

        </div>
    </div>

    <?php include("php/head.php");?>
    <?php include("php/controls.php");?>
</body>
</html>
<script src="javascript/videos.js"></script>
<script src="javascript/users.js"></script>
<style>

.search{
  display: none;
}
.search input[type="text"] {
    width: 90%;
    height: 44px;
    font-size: 24px;
    border-radius: 31px;
    border: 2px solid #3799e7;
    padding-left: 43px;
}
.content img{
  width: 66px;
  height: 66px;
  object-fit: cover;
  border-radius: 50%;
}
.feeds {
    position: absolute;
    margin-top: 7vh;
    width: 100%;
    padding: 13px;
}
.content .details{
  display: block;
  padding: 10px;
  font-size: 20px;
}
.content .details span{
  font-size: 17px;
  font-weight: bold;
}
.content .details p{
  font-size: 13px;
}
.content{
  display: flex;
  margin-top: 20px;
  align-items: center;

}
.search button {
    margin-left: 11px;
    font-size: 30px;
    border: none;
    position: absolute;
    background: no-repeat;
    color: #2994e1;
}
.feeds {
    position: absolute;
    margin-top: 7vh;
    padding-bottom: 11vh;
}

</style>

