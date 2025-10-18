<?php
 while($ex = mysqli_num_rows($explore)) {
    ?>
    <div class="conr">
        <img src="../sources/feeds/<?php echo $ex['image_url']?>" alt="" class="explore">
    </div>
 <?php
 }
?>