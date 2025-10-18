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
        

        <?php
            if($raw['event_id'] > 0) {
                ?>

                <div class="eventbjcs">
                    <div class="vkv"><p class="jbjc">
                    <?php
                            echo $raw['event_date']
                        ?>
                    </p></div>
                    <div class="ckdsvsf">
                        <img src="../sources/feeds/<?php echo $raw['feed_img_url']?>" alt="" class="vkjcvjbc">
                        <div class="na"><p class="eventnv"><?php echo $raw['eventname']?></p></div>
                        <div class="chbc">
                            <div class="sate">
                                <i class="fa-solid fa-check"><p class="hcs">Remind Me</p></i>
                                
                            </div>
                            
                            <div class="loshcb">
                                <i class="fa-solid fa-location-dot"></i>
                                <?php echo $raw['location']?>
                            </div>
                            <div class="actoihcugjcjs">
                                <p class="acha">5m Likes· 5K Going</p>
                                
                            </div>
                        </div>
                    </div>

                </div>
   
                <style>
img.vkjcvjbc {
    width: 99%;
    border-radius: 15px;
}
.ckdsvsf {
    width: 84%;
}
.chbc {
    display: flex;
    justify-content: space-around;
    align-items: center;
}
.sender {
    display: flex;
}
p.acha {
    color: gray;
}
p.eventnv {
    font-weight: 900;
}
i.fa-solid.fa-check:hover {
    display: flex;
}
i.fa-solid.fa-check {
    display: none;
}
.sate {
    background: black;
    padding: 12px;
    border-radius: 9px;
    font-size: 15px;
    font-weight: 500;
    color: white;
}
                </style>
                <?php

            }else{
                ?>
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
            
            <a href="community/?k-id=<?php echo $raw['community'] ?>"><img src="../sources/profiles/<?php echo $community['img_url']?>" alt="" class="cender"></a>
            <a href="profile/?user_id=<?php echo $rew['unique_id']?>&entrypoint=../"><img src="../sources/profiles/<?php echo $rew['p_image']?>" alt="" class="gshfxghs"></a>
                <div class="names">
                <a href="community/?k-id=<?php echo $raw['community'] ?>"><p class="namess"><?php echo $community['c_name']?><i class="fas fa-certificate" style="color: #005eff;"></i></p></a>
                    <div class="oconscs">
                    <a href="profile/?user_id=<?php echo $rew['unique_id']?>&entrypoint=../"><p class="vvvvs"><?php echo $rew['uname']?> </p></a>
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

p.namess {
    font-size: 18px;
    font-weight: 600;
}
.names {
    display: block;
    margin-left: 16px;
}
img.gshfxghs {
    position: absolute;
    width: 32px;
    left: 10%;
    height: 32px;
    border-radius: 55px;
    margin-top: -8px;
    object-fit: cover;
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
            </style>
                                
                            </div>
                            
                        </div>
            <div class="context">

            
            <div class="feed-text">
                <p> <?php

    // The Regular Expression filter
                $reg_exUrl = "/(http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/";

                // The Text you want to filter for urls
                $text = nl2br($raw['feed_text']);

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
                    <video src="../sources/feeds/<?php echo $raw['feed_video_url']?>" class="feed" loop id="video"  ></video>
            
                   <?php
                    }elseif($raw['feed_img_url'] > 0){
                ?>
                 <img src="../sources/feeds/<?php echo $raw['feed_img_url']?>" alt="" class="feed">
               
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
                    
                            <a href="reply.php?feed=<?php  echo $raw['feed_uid'] ?>"><i class="fa-regular fa-message"></i></a> <span class="likes_count"><?php echo $likes ?> </span><span class="edd">Likes</span>.
                            <span class="likes_counts"><?php echo $res?></span><span class="edd"> replies</span>
                            </div>    

                            </div>
                        </div>
                    </div>
                <?php
            }
        ?>
                <?php
            }
        ?>
        <?php
          $user = $rew['unique_id']; 
        ?>
         <script src="javascript/jquery.js"></script>
        <script>
            $(document).ready(function(){
                // when the user clicks on like
                $('.like').on('click', function(){
                    var postid = $(this).data('id');
                        $post = $(this);
                    
                    
                    $.ajax({
                        url: 'php/like.php?user=<?php echo $user?>',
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
                        url: 'php/unlike.php?user=<?php echo $user?>',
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
<script>
    $('video').each(function(){
        if ($(this).is(":in-viewport")) {
            $(this)[0].play();
        } else {
            $(this)[0].pause();
        }
    })
</script>
<script>
    const videos = document.querySelectorAll('video');
    for (const video of videos) {
        fraction = 0.8;
        function checkScroll() {
            var x = video.offsetLeft, y = video.offsetTop, w = video.offsetWidth, h = video.offsetHeight, r = x + w, //right
            b = y + h, //bottom
            visibleX, visibleY, visible;

            visibleX = Math.max(0, Math.min(w, window.pageXOffset + window.innerWidth - x, r - window.pageXOffset));
            visibleY = Math.max(0, Math.min(h, window.pageYOffset + window.innerHeight - y, b - window.pageYOffset));

            visible = visibleX * visibleY / (w * h);

            if (visible > fraction) {
                video.play();
            } else {
                video.pause();
            }
        }

        checkScroll();
        window.addEventListener('scroll', checkScroll, false);
        window.addEventListener('resize', checkScroll, false);
        video.addEventListener('click', function () {
            if (video.paused) {
            video.play();
            } else {
            video.pause();
            }
            
        });
    
    }
</script>
<style>
i.hide{
    display: none;
}
i.fa-solid.fa-heart {
    color: #315ce1;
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
.consn i {
    font-size: 22px;
    padding: 5px;
    cursor: pointer;
}
span.likes_count {
    margin-left: 4px;
    color: gray;
}
span.likes_counts {
    margin-left: 4px;
    color: gray;
}
</style>
    <style>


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
    width: 51px;
    object-fit: cover;
    height: 51px;
    border-radius: 29px;
}
img.feed {
    width: 100%;
    height: 100%;
    border-radius: 19px;
}
.consn {
    display: flex;
    align-items: center;
    height: 51px;
    width: 44%;
    padding: 5px;
    border-radius: 11px;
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
    background: #d1d1d112;
    padding: 9px;
    border-radius: 18px;
    width: 104%;
}
video.feed {
    width: 100%;
    height: 100%;
    border-radius: 19px;
}
.feed-text {
    color: inherit;
    font-size: 15px;
    padding: 4px;
    margin-left: -5px;
}
.eventbjcs {
    margin-top: 20px;
    display: flex;
    width: 104%;
}
.vkv {
    width: 15%;
}
p.jbjc {
    background: black;
    width: 81%;
    padding: 7px;
    height: 24%;
    font-size: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    color: white;
    font-weight: 600;
}
.oconscs {
    display: flex;
    color: gray;
    margin-top: -7px;
}
.context {
    width: 30.7vw;
    margin-left: 14%;
    margin-top: -43px;
    overflow: auto;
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
}
p.name {
    font-size: 21px;
    margin-top: -27px;
    padding: 6px;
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