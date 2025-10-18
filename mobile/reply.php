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
body.Light-mode {
    background: white;
}
body.dark-mode {
    background: black;
    color: white;
}
</style>
<?php
$sq = mysqli_query($conn, "SELECT * FROM feeds WHERE feed_uid = '{$_GET['feed']}' ");
$feed = mysqli_fetch_assoc($sq);
$sqi = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = '{$feed['unique_id']}' ");
$user = mysqli_fetch_assoc($sqi);
$community = $feed['community'];
$sqw = mysqli_query($conn, "SELECT * FROM responds WHERE feed_uid = '{$_GET['feed']}'  ");
$res = mysqli_num_rows($sqw);
$sqli4 = mysqli_query($conn, "SELECT * FROM communities WHERE c_unique_id = {$community} ");
if(mysqli_num_rows($sqli4) > 0){
    $com = mysqli_fetch_assoc($sqli4);
    
}
?>
    <div class="feeds" id="pageContent">
    <div class="boodyyy">
        <div class="cjj">
            <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
            <p class="commcsc">Replying to <?php echo $user['uname']?></p>
        </div>
    
            <style>
                .cjj {
                    display: flex;
                    align-items: center;
                }
                button.backb {
                    background: no-repeat;
                    left: 4%;
                    top: 8px;
                    width: 44px;
                    font-size: 22px;
                    cursor: pointer;
                    border-radius: 12px;
                    color: inherit;
                    border: none;
                }
            </style>
        
        <div class="chch">

            <a href="pages/communities.php?k-id=<?php echo $community?>" class=""><img src="../sources/profiles/<?php echo $com['img_url'] ?>" alt="" class="gggg"></a>
            <a href="pages/users.php?user_id=<?php echo $user['unique_id']?>" class=""><img src="../sources/profiles/<?php echo $user['p_image'] ?>" alt="" class="as"></a>
            <div class="othe">
            <a href="pages/communities.php?k-id=<?php echo $community?>" class=""><p class="uname"><?php echo $com['c_name']?></p></a>
                <div class="jkshcusj">
                <a href="pages/users.php?user_id=<?php echo $user['unique_id']?>" class=""><p class="unam">
                        <?php 
                        echo $user['uname'];
                        echo ".";
                        $start_date = new DateTime();
                        $since_start = $start_date->diff(new DateTime($feed['datetime']));
                        $minutes = $since_start->days * 24 * 60;
                        $minutes += $since_start->h * 60;
                        $minutes += $since_start->i;
                        if($minutes > 10079){
                            $calc = $minutes / 10080;
                            echo round($calc, 0);
                            echo "w";
                        }elseif($minutes > 1439){
                            $calc = $minutes / 1440;
                            echo round($calc, 0);
                            echo "d";
                        }elseif($minutes > 59){
                            $calc = $minutes / 60;
                            echo round($calc, 0);
                            echo "h";
                        }else{
                            $calc = 60 - $minutes;
                            echo round($calc, 0);
                            echo "m";
                        }

                        ?>
                    </p></a>
                </div>
                <p class="bibibi"> <?php

    // The Regular Expression filter
                $reg_exUrl = "/(http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/";

                // The Text you want to filter for urls
                $text = $feed['feed_text'];

                // Check if there is a url in the text
                if(preg_match($reg_exUrl, $text, $url)) {

                    // make the urls hyper links
                    echo preg_replace($reg_exUrl, "<a href='{$url[0]}' class='viv' target='_blank'>{$url[0]}</a> ", $text);

                } else {

                    // if no urls in the text just return the text
                    echo $text;

                }
                ?></p>
            <?php
                if($feed['feed_video_url'] > 0){
                    ?>
                    <video src="../sources/feeds/<?php echo $feed['feed_video_url']?>" class="feed" loop id="video"  ></video>
            
                   <?php
                    }elseif($feed['feed_img_url'] > 0){
                ?>
                 <img src="../sources/feeds/<?php echo $feed['feed_img_url']?>" alt="" class="feed">
               
           <?php
               }else {
                # code...
               }
            ?>
            <div class="foooooo">
                <div class="like">
                <span class="hii" data-id="<?php echo $user['unique_id']?>"></span>
                
                <?php 
					// determine if user has already liked this post
                    $sq2 = mysqli_query($conn, "SELECT * FROM likes WHERE feed_uid = '{$feed['feed_id']}' AND unique_id = '{$_SESSION['unique_id']}'");
                    $likes = $feed['likes'];
                    if($likes == 1){?>
                        <i class="fa-solid fa-heart unlike" data-id="<?php echo $raw['feed_uid']; ?>" data-class="<?php echo $rew['unique_id']?>"></i>
                        <i class="fa-regular fa-heart like hide" data-id="<?php echo $raw['feed_uid']; ?>" data-class="<?php echo $rew['unique_id']?>"></i>
                    <?php
                   }else{
                    ?>  
                        <i class="fa-solid fa-heart unlike hide" data-id="<?php echo $raw['feed_uid']; ?>" data-class="<?php echo $rew['unique_id']?>"></i>
                        <i class="fa-regular fa-heart like" data-id="<?php echo $raw['feed_uid']; ?>" alt="" data-class="<?php echo $rew['unique_id']?>"></i>
                  <?php }
                ?>
                <i class="fa-regular fa-message"></i>
                <div class="rrrrr">
                    <span class="likes_count"><?php echo $likes ?></span><span class="edd"> Likes</span>
                </div>
                <div class="input">
                    <form action="reply/php/responds.php" method="post">
                        <input type="text"  class="name" name="community" value="<?php echo $feed['community']?>" hidden>
                        <input type="text"  class="name" name="sender" value="<?php echo $user['unique_id']?>" hidden>
                        <input type="text"  class="name" name="feed" value="<?php echo $feed['feed_uid']?>" hidden>
                        <input type="text"  class="name" name="you" value="<?php echo $_SESSION['unique_id']?>" hidden>
                        <input type="text" class="rreepp" name="text" placeholder="Respond to <?php echo $user['uname']?>">
                        <button type="submit" class="submit"><i class="fa fa-paper-plane"></i></button>
                    </form>
                </div>
                <script src="javascript/jquery.js"></script>
                
        <?php
          $user = $user['unique_id']; 
        ?>
         
        <script>
           $(document).ready(function(){
                // when the user clicks on like
                $('.like').on('click', function(){
                    var postid = $(this).data('id');
                        $post = $(this);
                    
                    
                    $.ajax({
                        url: 'reply/php/like.php?user=<?php echo $user?>&postid=<?php echo $feed['feed_uid']?>',
                        type: 'post',
                        data: {
                            'liked': 1,
                            'postid': postid,

                            
                        },
                        success: function(response){
                            $post.parent().find('span.likes_count').text(response);
                            $post.addClass('hide');
                            $post.siblings().removeClass('hide');
                        }
                    });
                });

                // when the user clicks on unlike
                $('.unlike').on('click', function(){
                    var postid = $(this).data('id');
                    $post = $(this);

                    $.ajax({
                        url: 'reply/php/unlike.php?user=<?php echo $user?>&postid=<?php echo $feed['feed_uid']?>',
                        type: 'post',
                        data: {
                            'unliked': 1,
                            'postid': postid
                        },
                        success: function(response){
                            $post.parent().find('span.likes_count').text(response);
                            $post.addClass('hide');
                            $post.siblings().removeClass('hide');
                        }
                    });
                });
            });
           
           
        </script>
    <script type="text/javascript">
        function active() {
            like = document.querySelector(".like");
            like.classList.add("active");
        }
    </script>
                </div>
            </div>
            </div>
            
        </div>
    </div>
    <?php
        include('reply/respond.php');
    ?>
    </div>
</body>
</html>
<style>
img.as {
    width: 38px;
    left: 9%;
    top: 9%;
    height: 39px;
    object-fit: cover;
    border-radius: 55%;
    margin-left: -37px;
    margin-top: 23px;
}
i.hide{
    display: none;
}
input.rreepp {
    padding: 10px;
    font-size: 20px;
    border-radius: 36px;
    border: none;
    width: 99%;
    margin-left: -5px;
}

.dark-mode input.rreepp {
    padding: 10px;
    font-size: 20px;
    border-radius: 36px;
    border: none;
    width: 99%;
    margin-left: -5px;
    background: black;
    color: inherit;
    padding-left: 23px;
}
input.rreepp {
    padding: 10px;
    font-size: 20px;
    border-radius: 36px;
    border: none;
    width: 99%;
    margin-left: -5px;
    background: white;
    color: inherit;
    padding-left: 23px;
}
.input {
    position: fixed;
    padding: 10px;
    height: 9vh;
    display: flex;
    transition: 1.3s;
    background: linear-gradient(45deg, #0043ff, #13db9e);
    box-shadow: 0px 8px 16px 0px rgb(97 91 91 / 19%);
    bottom: 0vh;
    width: 98%;
    margin-left: -69px;
    border-radius: 37px;
}

p.unam {
    color: grey;
}
button.submit {
    background: no-repeat;
    border: none;
    font-size: 35px;
}
form {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
}
.othe {
    display: block;
    padding: 3px;
}
img.unlike {
    transition: width 3s;
    width: 37px;
    height: 37px;
    cursor: pointer;
}
img.like {
    transition: width 3s;
    width: 37px;
    height: 37px;
    cursor: pointer;
}
img.ress{
    transition: width 3s;
    width: 37px;
    height: 37px;
    cursor: pointer;
}
img.unlike.hide {
    display: none;
    transition: width 3s;
}
img.like.hide {
    display: none;
} 
img.unlike {
    width: 40px;
    height: 40px;
    cursor: pointer;
}
img.unlike:hover {
    transition: width 1s;
    width: 39px;
    height: 39px;
    cursor: pointer;
}
img.like:hover {
    transition: width 1s;
    width: 39px;
    height: 39px;
    cursor: pointer;
}
img.hhhh {
    width: 8%;
}
p.uname {
    font-size: 18px;
    font-weight: 600;
}
img.feed {
    width: 99%;
    border-radius: 18px;
    height: fit-content;
}
video.feed {
    width: 99%;
    border-radius: 18px;
    height: fit-content;
}

.feeds {
    position: absolute;
    padding: 1px 1% 1% 1%;
    width: 100%;
    margin-top: 5vh;
    /* border-radius: 19px; */
}
span.date {
    color: grey;
}
p.nott {
    font-size: 22px;
    margin-left: 4%;
}
.chch {
    display: flex;
    width: 100%;
    margin-top: 6%;
}

img.gggg {
    width: 56px;
    height: 56px;
    border-radius: 42px;
    object-fit: cover;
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
a.viv {
    color: #00aaff;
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
.boodyyy {
    width: 100%;
    padding: 7px;
}

.boodyy {
    width: 100%;
    margin-top: 0vh;
    height: fit-content;
    padding: 11px;
    background: #cbcbcb12;
    border-radius: 23px;
    margin-bottom: 16vh;
}
img.imag {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 54px;
}
</style>