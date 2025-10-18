<?php
    while($row = mysqli_fetch_assoc($query)){
        $sql2 = "SELECT * FROM messages WHERE (incoming_msg_id = {$row['unique_id']}
                OR outgoing_msg_id = {$row['unique_id']}) AND (outgoing_msg_id = {$outgoing_id} 
                OR incoming_msg_id = {$outgoing_id}) ORDER BY msg_id DESC LIMIT 1";
        $query2 = mysqli_query($conn, $sql2);
        $row2 = mysqli_fetch_assoc($query2);
          $sender = $row['unique_id'];
          $me = $_SESSION['unique_id'];
          $l = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$row['unique_id']}' AND outgoing_msg_id = '{$_SESSION['unique_id']}' ORDER BY msg_id DESC");
          $last_id = mysqli_fetch_assoc($l);
          if(mysqli_num_rows($l) > 0){
            $id = $last_id['msg_id'];
            $e = mysqli_query($conn, "SELECT * FROM lastmess WHERE user_id = '{$row['unique_id']}' AND unique_id = '{$_SESSION['unique_id']}' ORDER BY l_id DESC");
            $resu = mysqli_fetch_assoc($e);
            if(mysqli_num_rows($e) > 0){
              $l = mysqli_query($conn, "UPDATE lastmess SET last_id = '{$id}' WHERE unique_id = '{$_SESSION['unique_id']}' AND user_id = '{$sender}'");
            }else{
              $insert = mysqli_query($conn, "INSERT INTO lastmess (unique_id, user_id, last_id)
              VALUES ('{$me}','{$sender}','{$id}') ");
            }
          }
          
             
          //$l = mysqli_query($conn, "UPDATE lastmess SET last_id = '{$i}' WHERE unique_id = '{$_SESSION['unique_id']}' AND user_id = '{$_GET['user_id]}' ");
            
        if(mysqli_num_rows($query2) > 0){
            $result = $row2['msg'];
            $id = $row2['msg_id'];
            (strlen($result) > 28) ? $msg =  substr($result, 0, 28) . '...' : $msg = $result;
            if(isset($row2['outgoing_msg_id'])){
                ($outgoing_id == $row2['outgoing_msg_id']) ? $you = "You: " : $you = "";
            }else{
                $you = "";
            }
            ($row['status'] == "Offline now") ? $offline = "offline" : $offline = "";
            ($outgoing_id == $row['unique_id']) ? $hid_me = "hide" : $hid_me = "";
            
            ?>
            <a href="chat.php?user_id=<?php echo $row['unique_id']?>&entrypoint=messages.php" class="cleus" id="<?php echo $id?>">
                        <div class="contents">
                            <img src="../sources/profiles/<?php echo $row['p_image'] ?>" alt="" class="image">
                            <div class="detail">
                                <span><?php echo $row['uname'] ?></span>
                               <?php
                                    $sender = $row['unique_id'];
                                    $me = $_SESSION['unique_id'];
                                    $e = mysqli_query($conn, "SELECT * FROM lastmess WHERE user_id = '{$sender}' AND unique_id = '{$me}' ORDER BY l_id DESC");
                                    if(mysqli_num_rows($e) > 0){
                                        $resu = mysqli_fetch_assoc($e);
                                        $lm = $resu['last_id'];
                                        //echo $sender;
                                        $l = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$me}' AND outgoing_msg_id = '{$sender}' AND msg_id > '{$lm}' ORDER BY msg_id DESC");
                                        if(mysqli_num_rows($l) > 0){
                                            ?>
                                            <p class="vico"><?php echo $you?> <?php echo $msg ?></p>
                                            <?php
                                        }else{
                                            ?>
                                            <p class="vjch"><?php echo $you?> <?php echo $msg ?></p>
                                            <?php
                                        }
                                    }
                                            ?>
                            </div>
                            <div class="counter">
                                <?php
                                    $sender = $row['unique_id'];
                                    $me = $_SESSION['unique_id'];
                                    $e = mysqli_query($conn, "SELECT * FROM lastmess WHERE user_id = '{$sender}' AND unique_id = '{$me}' ORDER BY l_id DESC");
                                    if(mysqli_num_rows($e) > 0){
                                        $resu = mysqli_fetch_assoc($e);
                                        $lm = $resu['last_id'];
                                        //echo $sender;
                                        $l = mysqli_query($conn, "SELECT * FROM messages WHERE incoming_msg_id = '{$me}' AND outgoing_msg_id = '{$sender}' AND msg_id > '{$lm}' ORDER BY msg_id DESC");
                                        if(mysqli_num_rows($l) > 0){
                                            ?>
                                            <p class="con"><?php echo mysqli_num_rows($l)?></p>
                                            <?php
    
                                        }
                                    }else{
                                        
                                    }
                                    
                                ?>

                            </div>
                        </div>
                        </a>
       <?php

        } 
    }
?>

<script>
var divs = document.querySelectorAll('users-list');

divs.sort(function(a, b) {
  return a.textContent.localeCompare(b.textContent);
});
</script><style>
    p.re{
        background: red;
        padding: 5px;
        height: 26px;
        border-radius: 50%;
        position: absolute;
        width: 26px;
    }
    p.con{
        background: blue;
        padding-left: 9px;
        padding-right: 9px;
        border-radius: 55px;
        color: white;
        width: 26px;
        font-weight: bold;
        position: absolute;
        margin-top: -26px;
    }
    p.vjch{
        
        color: grey;
    }
    p.vico{
        font-weight: bold;
    }
</style>