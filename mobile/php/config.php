<?php
  $hostname = "localhost:3306";
  $username = "lqzluuep_mashfied";
  $password = "2298Vic@2004";
  $dbname = "lqzluuep_mash";

  $conn = mysqli_connect($hostname, $username, $password, $dbname);
  if(!$conn){
    echo "Database connection error".mysqli_connect_error();
  }
?>  

  <!-- 
  $hostname = "localhost";
  $username = "root";
  $password = ""; 
  -->