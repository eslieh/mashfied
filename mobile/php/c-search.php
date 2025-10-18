<?php
include("config.php");
if(isset($_REQUEST["term"])){
    // Prepare a select statement
    $search_string = $_REQUEST["term"];
    $sqlt = mysqli_query($conn, "SELECT * FROM communities WHERE c_name LIKE '%$search_string%' OR c_description LIKE '%$search_string%' ORDER BY ID DESC LIMIT 5 ");
    if(mysqli_num_rows($sqlt) > 0){
        while($q = mysqli_fetch_assoc($sqlt)){
            ?>
            <a href="pages/communities.php?k-id=<?php echo $q['c_unique_id']?>&entrypoint=../search.php">
            <div class="user-dater" >
                <img src="../sources/profiles/<?php echo $q['img_url']?>" alt="" class="usrsss">
                <div class="usss">
                <p class="psro"><?php echo $q['c_name'];
                ?></p>
                </div>
            
            </div>
            </a>
        <?php
    }
        
    }


}
 
// close connection
mysqli_close($conn);
?>
<div></div>
<style>
p.error{
    display: none;
}
.user-dater {
    display: flex;
}
img.usrsss {
    width: 69%;
    height: 135px;
    border-radius: 14px;
    object-fit: cover;
}
p.psro {
    font-size: 19px;
}
.usss {
    display: block;
    padding: 11px;
}
p.pro {
    font-size: 36px;
}
p.pr {
    font-size: 19px;
}
.community-result {
    padding: 13px;
    width: 86%;
    margin-left: 4%;
    border-radius: 51px;
}
.user-dater {
    display: flex;
    margin-top: 11px;
}
</style>