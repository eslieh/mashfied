<?php 
    session_start();
    if(isset($_SESSION['unique_id'])){
        include_once "../../php/config.php";
        $incoming_id = mysqli_real_escape_string($conn, $_POST['incoming_id']);
        $sql = mysqli_query($conn, "SELECT * FROM squadmes WHERE squad = '{$incoming_id}'");
        if(mysqli_num_rows($sql) > 0){
            while($row = mysqli_fetch_assoc($sql)){
            
            $s = mysqli_query($conn, "SELECT * FROM users WHERE unique_id = '{$row['unique_id']}'");
            $user = mysqli_fetch_assoc($s);
            
            if($row["image"] > 0){?>
                <div class="containerd">

                <div class="users">
                    <img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="sender">
                </div>
                <div class="paragraph">
                    <p class="nammmmdm">
                    <?php
                        if($_SESSION['unique_id'] == $user['unique_id']){
                            echo "you";
                        }else{
                            echo $user['uname'];
                        }

                     ?></p>
                    <img src="../../sources/sshare/<?php echo $row['image']?>" alt="" class="sedeeer">
                </div>
                </div>

            <?php
            }elseif($row['messeage'] > 0){
                ?>
                
                <div class="containerd">

                    <div class="users">
                        <img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="sender">
                    </div>
                    <div class="paragraphs">
                    <p class="nammmm">
                    <?php
                        if($_SESSION['unique_id'] == $user['unique_id']){
                            echo "you";
                        }else{
                            echo $user['uname'];
                        }

                     ?></p>
                        <p class="textxt">
                           <?php

    // The Regular Expression filter
                $reg_exUrl = "/(http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/";

                // The Text you want to filter for urls
                $text = $row['messeage'];

                // Check if there is a url in the text
                if(preg_match($reg_exUrl, $text, $url)) {

                    // make the urls hyper links
                    echo preg_replace($reg_exUrl, "<a href='{$url[0]}' target='_blank'>{$url[0]}</a> ", $text);

                } else {

                    // if no urls in the text just return the text
                    echo $text;

                }
                ?>
                        </p>
                    </div>
                </div>
                <?php
            }elseif($row['alart'] > 0){
                ?>
                <div class="alert">
                    <p>
                        <?php 
                            if($_SESSION['unique_id'] == $user['unique_id']){
                                echo "you";
                            }else{
                                echo $user['uname'];
                            }?>
                        <?php echo $row['alart'];
                        ?>
                    </p>
                </div>
                
            <?php
            }
                }
            }
        }else{
            echo "erroe";
        }

?>
<style>
    img.outgoing{
        width: 100%;
    }
    .alert{
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 5px;
    }
    img.sedeeer {
    width: 20%;
    position: inherit;
    border-radius: 20px;
    margin-right: -26vw;
}
</style>