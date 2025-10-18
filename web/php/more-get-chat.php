<?php 
session_start();
        include_once "config.php";
        $outgoing_id = $_SESSION['unique_id'];
        $incoming_id = mysqli_real_escape_string($conn, $_GET['user_id']);
        $output = "";
        $sql = "SELECT * FROM messages LEFT JOIN users ON users.unique_id = messages.outgoing_msg_id
                WHERE (outgoing_msg_id = {$outgoing_id} AND incoming_msg_id = {$incoming_id})
                OR (outgoing_msg_id = {$incoming_id} AND incoming_msg_id = {$outgoing_id}) ORDER BY msg_id";
        $query = mysqli_query($conn, $sql);
        if(mysqli_num_rows($query) > 0){
            while($row = mysqli_fetch_assoc($query)){
                if($row['outgoing_msg_id'] === $outgoing_id){?>
                    <div class="chat outgoing">

                                <div class="details">
                                    
                                    <p><?php echo $row['msg']?>
                                    <video src="../sources/shares/<?php echo $row['video_url']?>" class="share" id="video" muted  controls onerror="this.style.display = 'none'"></video>
                                    <img src="../sources/shares/<?php echo $row['image_url']?>" alt="" class="share" onerror="this.style.display = 'none'">
                                    </p>
                                </div>
                                </div>
                    <?php
                }else{
                    ?>
                    <div class="chat incoming">
                                <img src="../sources/profiles/<?php echo $row['p_image']?>" alt="">
                                <div class="details">
                                    <p><?php echo $row['msg']?>
                                    <video src="../sources/shares/<?php echo $row['video_url']?>" class="share" id="video" muted  controls onerror="this.style.display = 'none'"></video>
                                    <img src="../sources/shares/<?php echo $row['image_url']?>" alt="" class="share" onerror="this.style.display = 'none'">
                                    </p>
                                </div>
                                </div>
                <?php
                }
            }
        }else{
            $output .= '<div class="text">no messa</div>';
        }
        echo $output;

?>