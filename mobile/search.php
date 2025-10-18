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
        <div class="search-container">
            <div class="searcher">
            <i onclick="history.back()" class="fas fa-arrow-left"></i>
            <i class="fas fa-search ch"></i>
                <input type="text" class="search" placeholder="Search Mashfied">
                <div class="result">
                </div>
                <div class="community-result">
                </div>
            </div>
        </div>

        <script src="javascript/jquery.js"></script>
        <script>
          $(document).ready(function(){
              $('.searcher .search').on("keyup input", function(){
                  /* Get input value on change */
                  var inputVal = $(this).val();
                  var resultDropdown = $(this).siblings(".result");
                  var community = $(this).siblings(".community-result");
                  if(inputVal.length){
                      $.get("php/live-search.php", {term: inputVal}).done(function(data){
                          // Display the returned data in browser
                          resultDropdown.html(data);
                      });
                      $.get("php/c-search.php", {term: inputVal}).done(function(data){
                          // Display the returned data in browser
                          community.html(data);
                      });
                }else{
                      resultDropdown.empty();
                      community.empty();
                      
                  }
              });
              
              // Set search input value on click of result item
              $(document).on("click", ".result p", function(){
                  $(this).parents(".searcher").find('.search').val($(this).text());
                  $(this).parent(".result").empty();
                  $(this).parent(".community").empty();
              });
          });
        </script>
    
    </div>
    <?php include("php/controls.php");?>
</body>
</html>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="javascript/videos.js"></script>
<script src="javascript/jquery.js"></script>
<script>
//$('#skele').append('<div  class="skeletons" id="loadingDiv"> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> <div class="consta"> <div class="roes"> <div class="commm"></div> <div class="commsk"></div> </div> <div class="rosaa"> <div class="comnsj"></div> <div class="udedjj"></div> <div class="hghhghg"></div> </div> </div> </div>');
$(window).on('load', function(){
  setTimeout(removeLoader, 1500);
   //wait for page load PLUS two seconds.
});
function removeLoader(){
    /$( "#loadingDiv" ).fadeOut(1000, function() {
 //makes page more lightweight 
      $('.ro').show();
      $( "#loadingDiv" ).remove(); 
      
  });  
}
</script>
<style>
    .add-space {
    position: fixed;
    right: 1%;
    width: 36%;
    background: #8080803d;
    height: fit-content;
    border-radius: 10px;
    top: 1%;
}
</style>
<style>
  img.search {
    width: 22px;
}
.exprol {
    background: #95959540;
    margin-top: 6vh;
}
i.mdi.mdi-magnify {
    position: absolute;
    color: white;
    font-size: 34px;
    padding: 1px;
}
img.explore {
    width: 48%;
    border-radius: 21px;
}
video#video {
    width: 48%;
    border-radius: 21px;
}
.dark-mode .searcher {
    position: absolute;
    border-radius: 28px;
    width: 96%;
    margin-left: 2.1%;
    transition: height 2s;
}
.Light-mode .searcher {
    position: absolute;
    border-radius: 28px;
    width: 96%;
    margin-left: 2.1%;
    transition: height 2s;
}

i.fas.fa-search.ch {
    margin-right: -12%;
    font-size: 21px;
    padding: 5px;
}
img.search {
    width: 32px;
    position: absolute;
    margin-top: 5px;
    margin-left: 2%;
}
input.search {
    width: 86%;
    height: 41px;
    font-size: 19px;
    background: linear-gradient(45deg, #8080804d, #6b6666b8);
    border: none;
    border-radius: 30px;
    padding-left: 13%;
    color: inherit;
}
.feeds {
    position: absolute;
    width: 100%;
    height: 94vh;
    margin: 4% 1% 1% 1%;
}
</style>