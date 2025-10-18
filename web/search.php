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
<style>
  p#o {
    font-weight: 600;
}
</style>
        <div class="feeds" id="<?php echo empty($_GET['page'])?'pageContent':''; ?>">
            <form action="search/" class="searcher" >
                <i class="fas fa-arrow-left"></i>
                <input type="text" class="search" name="search_query" placeholder="search mashfied">
                <div class="result">
                </div>
                <div class="community-result">
                </div>
                <button type="submit" Hidden></button>
                </form>
            
                <title><?php echo "Search | mashfied" ?></title>
        </div>
        <script src="../mobile/javascript/jquery.js"></script>
        <script>
          $(document).ready(function(){
              $('.searcher input').on("keyup input", function(){
                  var inputVal = $(this).val();
                  var resultDropdown = $(this).siblings(".result");
                  var community = $(this).siblings(".community-result");
                  if(inputVal.length){
                      $.get("php/live-search.php", {term: inputVal}).done(function(data){
                          resultDropdown.html(data);
                      });
                      $.get("php/c-search.php", {term: inputVal}).done(function(data){
                          community.html(data);
                      });
                }else{
                      resultDropdown.empty();
                      community.empty();
                      
                  }
              });
              $(document).on("click", ".result p", function(){
                  $(this).parents(".searcher").find('textarea').val($(this).text());
                  $(this).parent(".result").empty();
                  $(this).parent(".community").empty();
              });
          });
        </script>
<?php include("php/left-side.php")?>  
<?php include("php/controls.php")?>        
</body>
</html>
<script src="javascript/videos.js"></script>
<style>
i.fas.fa-arrow-left {
    font-size: 22px;
}
input.search {
    width: 27%;
    height: 41px;
    border-radius: 64px;
    font-size: 17px;
    padding-left: 2%;
    background: linear-gradient(45deg, #8080804d, #6b6666b8);
    border: none;
    color: inherit;
}
.feeds {
    width: 69vw;
    height: 96vh;
    border-radius: 23px 0px 0px 0px;
}
textarea.search {
    border-radius: 23px;
    width: 24vw;
    border: none;
    padding: 8px 8px 8px 37px;
    margin-top: 15px;
    font-size: 18px;
    color: inherit;
    background: linear-gradient(45deg, #c9c9c94f, #afafaf33);
}
i.fa-solid.fa-search {
    color: #3f9ceb;
    font-size: 25px;
}
img.search {
    width: 26px;
    position: absolute;
    margin-left: 9px;
    margin: 10px;
}
.skeleton {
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

</style>
<?php include("csi/responsive.php");?>