<?php
while($not = mysqli_fetch_assoc($s)){
    ?>
    <?php 
        $q = mysqli_query($conn, "SELECT* FROM users WHERE unique_id = '{$not['unique_id']}' ");
        $user = mysqli_fetch_assoc($q);
    ?>
    <a href="../pages/users.php?user_id=<?php echo $user['unique_id']?>" class="">
    <div class="containerrrrr" id=<?php echo $not['id']?>>
        <img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="imag">
        <div class="vontent">
            <p class="textxx"><span class="unamee"><?php 
            if($_SESSION['unique_id'] == $user['unique_id']){
                echo "You";
            }else{
                echo $user['uname'];
            }
            
            ?></p>
            <span class="vic"><?php echo $user['knowledge'] ?></span>
        </div>
    </div>
    </a>
<?php
}
?>
<style>
span.vic {
    color: grey;
    position: absolute;
}
.vontent {
    display: block;
    align-items: center;
    padding: 13px;
    margin-top: -16px;
}



</style>