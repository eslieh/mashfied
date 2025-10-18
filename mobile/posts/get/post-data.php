<!--<div class="feed-row">
    <div class="f" id="<?php echo $raw['feed_id']?>">
        <div class="sender">
            <div class="names">
                                <a href="pages/communities.php?k-id=<?php echo $raw['community'] ?>&entrypoint=../"><span class="names">
                            sponserd    
                            </a>
                            </div>
                            <div class="responder">
                                <a href="www.facebook.com"><button id=<?php echo $row['mode']?> class="respond">Visit page</button></a>
                            </div>
                        </div>
            <div class="context">

            
            <div class="feed-text">
                <p> advertise with mashfied</p>
            </div>
            <img src="ad.png" alt="" class="feed" onerror="this.style.display = 'none'">
            
    

                        </div>
                    </div>
-->
<?php
    while($raw = mysqli_fetch_assoc($feeds)){?>


        <div class="f" id="<?php echo $raw['feed_id']?>">
        <div class="sender">
                            <?php
                                $sql3 = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = {$raw['unique_id']}");
                                if(mysqli_num_rows($sql3) > 0){
                                $rew = mysqli_fetch_assoc($sql3);
                            }

                            ?>
                            <?php
                                $c_unique_id = $raw['community'];
                                $sqli4 = mysqli_query($conn, "SELECT * FROM communities WHERE c_unique_id = {$c_unique_id} ");
                                if(mysqli_num_rows($sqli4) > 0){
                                    $community = mysqli_fetch_assoc($sqli4);
                                    
                                }
                            ?>
            
            <a href="../pages/communities.php?k-id=<?php echo $raw['community'] ?>"><img src="../../sources/profiles/<?php echo $community['img_url']?>" alt="" class="cender"></a>
            <a href="../pages/users.php?user_id=<?php echo $rew['unique_id']?>&entrypoint=../"><img src="../../sources/profiles/<?php echo $rew['p_image']?>" alt="" class="gshfxghs"></a>
                <div class="namesbf">
                    <p class="namesss"><?php echo $community['c_name']?></p>
                    <div class="oconscs">
                        <p class="vvvvs"><?php echo $rew['uname']?> </p>
                        <p class="vvvvs"> · </p>
                        <p class="vvvvs"> <?php
                            $start_date = new DateTime();
                            $since_start = $start_date->diff(new DateTime($raw['datetime']));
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


                    
                        ?></p>
                        
                    </div>
            
            <style>
.names {
    display: flex;
    margin-top: -26px;
    justify-content: center;
    align-items: center;
}
p.vvvv {
    font-size: 15px;
    color: gray;
    margin-top: -23px;
}
p.vjb {
    margin-top: -24px;
    color: #817d7d;
    margin-left: -5px;
    padding-right: 5px;
}
.namesbf {
    display: block;
    margin-left: 2%;
    margin-top: -23px;
}
p.namesss {
    font-weight: 600;
}
            </style>
                                
                            </div>
                            
                        </div>
            <div class="context">

            
            <div class="feed-text">
                <p> <?php

    // The Regular Expression filter
                $reg_exUrl = "/(http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/";

                // The Text you want to filter for urls
                $text = $raw['feed_text'];

                // Check if there is a url in the text
                if(preg_match($reg_exUrl, $text, $url)) {

                    // make the urls hyper links
                    echo preg_replace($reg_exUrl, "<a href='{$url[0]}' target='_blank'>{$url[0]}</a> ", $text);

                } else {

                    // if no urls in the text just return the text
                    echo $text;

                }
                ?></p>
            </div>
            <?php
                if($raw['feed_video_url'] > 0){
                    ?>
                       <!--<video src="../sources/feeds/<?php echo $raw['feed_video_url']?>" class="feed" loop id="video"  ></video>-->
                       <video
                            class="feed"
                            id="video"
                            width="560"
                            data-setup='{}'
                            preload="auto"
                        >
                            <source src="../../ources/feeds/<?php echo $raw['feed_video_url']?>" type='video/mp4' label='SD' res='480' id="my-video1"/>
                            <source src="../../sources/feeds/<?php echo $raw['feed_video_url']?>" type='video/mp4' label='640p' res='640' id="my-video2"/>
                            <source src="../../sources/feeds/<?php echo $raw['feed_video_url']?>" type='video/mp4' label='720p' res='720' id="my-video3"/>
                            <source src="../../sources/feeds/<?php echo $raw['feed_video_url']?>" type='video/mp4' label='HD' res='1080' id="my-video4"/>
                        </video>
                    
                        <script>
                            videojs('video').videoJsResolutionSwitcher();
                        </script>
                   <?php
                    }elseif($raw['feed_img_url'] > 0){
                ?>
                 <img src="../../sources/feeds/<?php echo $raw['feed_img_url']?>" alt="" class="feed">
               
           <?php
               }else {
                # code...
               }
            ?>
            
            
            <div class="responder"></a>
                <div class="consn">

                
                <span class="hii" data-id="<?php echo $rew['unique_id']?>"></span>
                <?php 
					// determine if user has already liked this post
                    $sq2 = mysqli_query($conn, "SELECT * FROM likes WHERE feed_uid = '{$raw['feed_id']}' AND unique_id = '{$_SESSION['unique_id']}'");
                    $likes = $raw['likes'];
                    $sqw = mysqli_query($conn, "SELECT * FROM responds WHERE feed_uid = '{$raw['feed_uid']}'  ");
                    $res = mysqli_num_rows($sqw);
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
                    
                            <a href="../reply.php?feed=<?php  echo $raw['feed_uid'] ?>"><i class="fa-regular fa-message"></i></a>
                            <a href="../likers/?feed_id=<?php echo $raw['feed_uid']; ?>" class="scjs"><span class="likes_count"><?php 
                            $counter =$likes;
                            if($counter > 1000000000){
                                $calcl = $counter / 1000000000;
                                echo round($calcl, 1);
                                echo "B";
                            }elseif($counter > 1000000){
                                $calcl = $counter / 1000000;
                                echo round($calcl, 1);
                                echo "M";
                            }elseif($counter > 1000){
                                $calcl = $counter / 1000;
                                echo round($calcl, 1);
                                echo "K";
                            }else{
                                echo $counter;
                            }  
                        ?> </span><span class="edd">Likes</span></a> ·
                            <span class="likes_counts">
                            <?php 
                            $counter =$res;
                            if($counter > 1000000000){
                                $calcl = $counter / 1000000000;
                                echo round($calcl, 1);
                                echo "B";
                            }elseif($counter > 1000000){
                                $calcl = $counter / 1000000;
                                echo round($calcl, 1);
                                echo "M";
                            }elseif($counter > 1000){
                                $calcl = $counter / 1000;
                                echo round($calcl, 1);
                                echo "K";
                            }else{
                                echo $counter;
                            }  
                        ?></span><span class="edd"> replies</span>
                            </div>    

                            </div>
                        </div>
                    </div>
                <?php
            }
        ?>
        <?php
          $user = $rew['unique_id']; 
        ?>
         <script src="../javascript/jquery.js"></script>
        <script>
            $(document).ready(function(){
                // when the user clicks on like
                $('.like').on('click', function(){
                    var postid = $(this).data('id');
                        $post = $(this);
                    
                    
                    $.ajax({
                        url: '../php/like.php?user=<?php echo $user?>',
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
                        url: '../php/unlike.php?user=<?php echo $user?>',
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
    
<style>
a.scjs{
    display: flex;
}
i.hide{
    display: none;
}
i.fa-solid.fa-heart {
    color: #0a7aff;
}
.resspomd {
    display: none;
    position: absolute;
    background: linear-gradient(45deg, #1a73e8, #ff2828);
    width: 55vw;
    height: 73vh;
    top: 5vh;
    left: -7vw;
    border-radius: 21px;
}
span.likes_count {
    margin-left: 4px;
    color: gray;
}
span.likes_counts {
    margin-left: 4px;
    color: gray;
}
.consn i {
    font-size: 21px;
}
</style>
    <style>

.feeds {
    position: absolute;
    margin-top: 8vh;
    width: 100%;
}
    .feed-text a {
        color: #73c5d3;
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
img.cender {
    width: 45px;
    object-fit: cover;
    height: 45px;
    border-radius: 52px;
}
.oconscs {
    display: flex;
    color: gray;
    margin-top: -6px;
}
img.gshfxghs {
    position: absolute;
    left: 8%;
    object-fit: cover;
    width: 31px;
    height: 31px;
    border-radius: 57px;
    margin-top: -6px;
}

img.feed {
    width: 100%;
    height: 100%;
    border-radius: 16px;
}
.consn {
    display: flex;
    align-items: center;
    height: 19px;
    width: 44%;
    padding: 0px;
    border-radius: 11px;
}
p.namess {
    font-size: 19px;
    font-weight: 500;
}
button#dark-mode {
    padding: 8px;
    font-size: 21px;
    background: white;
    padding-left: 17px;
    border: none;
    border-radius: 13px;
    padding-right: 17px;
    cursor: pointer;
}
button#Light-mode {

    border-radius: 13px;
 
}
.f {
    padding-bottom: 18px;
    margin-top: 11px;
    padding: 9px;
    border-radius: 0px;
    width: 98%;
    background: no-repeat;
    border-bottom: 0.5px solid gray;   
}
video.feed {
    width: 100%;
    height: 100%;
    border-radius: 16px;
}
.feed-text {
    color: inherit;
    font-size: 15px;
    padding: 4px;
    margin-left: -3px;
}
.context {
    width: 79vw;
    margin-left: 16%;
    margin-top: -38px;
    overflow: hidden;
}
img.comm {
    width: 112px;
    max-height: 57px;
    object-fit: cover;
    border-radius: 13px;
}
.responder {
    display: flex;
    justify-content: space-between;
    padding: 0px;
    margin-left: 2px;
    align-items: center;
}
p.name {
    font-size: 21px;
    margin-top: -27px;
    padding: 6px;
    margin-left: 8px;
    font-weight: 500;
}
    span.nnn {
        position: absolute;
        font-size: 10px;
        right: 19%;
        margin-top: -7px;
    }
    .feed-row{
        transition: 4s;
    }


    </style>    
</div>