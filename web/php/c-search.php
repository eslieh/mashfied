<?php
include("config.php");
if(isset($_REQUEST["term"])){
    // Prepare a select statement
    $search_string = $_REQUEST["term"];
    $sqlt = mysqli_query($conn, "SELECT * FROM communities WHERE c_name LIKE '%$search_string%' OR c_description LIKE '%$search_string%' ORDER BY id DESC LIMIT 5 ");
    if(mysqli_num_rows($sqlt) > 0){
        while($q = mysqli_fetch_assoc($sqlt)){
            ?>
            <title>search: <?php echo $search_string ?></title>
            <a href="community/?k-id=<?php echo $q['c_unique_id']?>">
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
        ?>
        
        <?php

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
    width: 31%;
    height: 70px;
    border-radius: 10px;
    object-fit: cover;
}
p.psro {
    font-size: 19px;
}
.usss {
    display: block;
    padding: 11px;
}

.community-result {
    width: 40%;
    position: absolute;
    transition: 2s;
    margin-left: 15%;
    padding: 8px;
    border-radius: 19px;
    height: 84vh;
    overflow: auto;
}
.user-dater {
    display: flex;
    margin-top: 11px;
}
</style>