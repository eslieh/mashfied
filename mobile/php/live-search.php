<?php
include("config.php");
if(isset($_REQUEST["term"])){
    // Prepare a select statement
    $search_string = $_REQUEST["term"];
    $sqli = mysqli_query($conn, "SELECT * FROM users WHERE uname LIKE '%$search_string%' OR knowledge LIKE '%$search_string%' OR bio LIKE '%$search_string%' ORDER BY user_id DESC LIMIT 5");
    if(mysqli_num_rows($sqli) > 0){
        while($ruw = mysqli_fetch_assoc($sqli)){
            ?>
            <a href="pages/users.php?user_id=<?php echo $ruw['unique_id']?>&entrypoint=../search.php"><div class="user-date" >
                <img src="../sources/profiles/<?php echo $ruw['p_image']?>" alt="" class="usrss">
                <div class="usss">
                <p class="prop"><?php echo $ruw['uname'];
                ?></p>
                <p class="pri"><?php echo $ruw['knowledge'];
                ?></p>
                </div>
            
            </div>
            </a>
            
        <?php
        }
        
    }else{
    
    }

}
 
// close connection
mysqli_close($conn);
?>
<style>
.errors{
    display: none;
}
.user-date {
    display: flex;
    align-items: center;
}
img.usrss {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    object-fit: cover;
}

.usss {
    display: block;
    padding: 11px;
}
p.prop {
    font-size: 22px;
    font-weight: 600;
}
p.pri {
    font-size: 15px;
    color: grey;
}
.result {
    margin-left: 7%;
    border-radius: 12px;
    padding: 6px;
}
</style>