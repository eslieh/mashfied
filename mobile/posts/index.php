<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="../assets/fonts/css/all.css" rel="stylesheet">
    
    <link href="../../assets/fonts/css/all.css" rel="stylesheet">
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
<body class="<?php echo $row['mode']?>">
    <style>
        body.Light-mode {
            background: white;
        }
        body.dark-mode {
            background: black;
            color: white;
        }
        .feeds {
    position: absolute;
    margin-top: 8vh;
}
    </style>
    <div class="feeds">
    <?php include("get/feeds.php")?>
    
    </div>
    <div class="headerss">
        <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
        <p class="nott"> posts</p>
    </div>
</body>
</html>
<script src="javascript/videos.js"></script>
<style>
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
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  text-decoration: none;
  font-family: 'Poppins', sans-serif;
}
p.nott {
    font-size: 24px;
    font-weight: 400;
}
button.backb {
    border: none;
    background: none;
    color: inherit;
    font-size: 22px;
    margin-right: 13px;
}

</style>