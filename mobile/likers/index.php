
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../pages/style.css">
    <link rel="icon" href="../../mashfied.png" type="image/x-png">
    <link href="../assets/fonts/css/all.css" rel="stylesheet">
    
    <link href="../../assets/fonts/css/all.css" rel="stylesheet">
    <link rel="stylesheet" href="../../admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <title>Likes</title>
</head>
<body class="<?php echo $row['mode']?>">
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
    </style>
    <?php
        include("php/likes.php")
    ?>
    <div class="headerss">
        <a href="../" class=""><i class="mdi mdi-arrow-left"></i></a>
        <a href="../" class=""><img src="../../backend/sources/like.png" alt="" class="lix"></i></a>
        <p class="nott"> Likes</p>
    </div>
</body>
<style>
span.date {
    color: grey;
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
}
.containerrrrr {
    margin-top: 1vh;
    align-items: center;
    display: flex;
}
.boodyy {
    position: absolute;
    width: 100%;
    margin-top: 6vh;
    padding: 12px;
    height: 100vh;
    background: content-box;
}
img.imag {
    width: 49px;
    height: 49px;
    object-fit: cover;
    border-radius: 54px;
}
</style>