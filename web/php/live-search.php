<?php
include("config.php");
if(isset($_REQUEST["term"])){
    // Prepare a select statement
    $search_string = $_REQUEST["term"];
    $sqli = mysqli_query($conn, "SELECT * FROM users WHERE uname LIKE '%$search_string%' OR knowledge LIKE '%$search_string%' ORDER BY user_id DESC LIMIT 5");
    if(mysqli_num_rows($sqli) > 0){
        while($ruw = mysqli_fetch_assoc($sqli)){
            ?>
            <title>search: <?php echo $search_string ?></title>
            <a href="profile/?user_id=<?php echo $ruw['unique_id']?>"><div class="user-date" >
                <img src="../sources/profiles/<?php echo $ruw['p_image']?>" alt="" class="usrss " >
                <div class="usss">
                <p class="pro"><?php echo $ruw['uname'];
                ?></p>
                <p class="pr"><?php echo $ruw['knowledge'];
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
    padding: 7px;
    align-items: center;
    width: fit-content;
    height: 56px;
}
.user-date:hover {
    display: flex;
    background: #b3b0b052;
    align-items: center;
    border-radius: 45px;
    width: fit-content;
}
img.usrss {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    object-fit: cover;
}
.usss {
    display: block;
    padding: 11px;
}
p.pro {
    font-size: 17px;
    font-weight: 700;
}
p.pr {
    font-size: 12px;
    color: gray;
}
.result {
    margin-left: -9%;
    position: absolute;
    border-radius: 17px;
    min-height: 85vh;
    padding: 13px;
    background: #19181826;
    width: 37vw;
    transition: 0.6s;
}
</style>