<?php
while($rew = mysqli_fetch_assoc($s)){
    ?>
    
    <div class="detailer">
      <div class="user-container">

        <a href="profile/?user_id=<?php echo $rew['unique_id']?>&entrypoint=../"><img src="../sources/profiles/<?php
          $he = $rew['unique_id'];
          $sql0 = mysqli_query($conn, "SELECT *FROM users WHERE unique_id = '{$he}' ");
          if(mysqli_num_rows($sql0) > 0){
              $mew = mysqli_fetch_assoc($sql0);
              echo $mew['p_image'];
          }
      ?>
      " class="sende" alt=""></a>
        
      </div>

      <div class="reply_text">
      <div class="ndcdb">
        <p class="unamee"><?php
              echo $mew['uname'];
        
         ?></p>
        </div>
        <p class="reply_texts"><?php echo nl2br($rew['respond_text'])?></p>
       
        
      </div>

    </div>

  <?php
  }

?>
