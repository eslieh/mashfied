<div class="controls" class="play">
        <a href="./" class="home"> <i class="fa-solid fa-igloo"></i></a>
        <a href="search.php" class="search"><i class="fas fa-search vic"></i></a>
        <?php
            $sq = mysqli_query($conn, "SELECT * FROM squad WHERE squad_id IN (SELECT squad_id  FROM squad_membership WHERE unique_id = '{$_SESSION['unique_id']}' ) ORDER BY sid DESC");
            if(mysqli_num_rows($sq) > 0){?>
                <a href="squad/" ><i class="fa-solid fa-user-group"></i></a>
            <?php
            }
        ?>
        
        <a href="messages.php" class="chats"><i class="fa-regular fa-message" id=auto>
        </i></a>
        
    </div>
<script>
$(document).ready( function(){
$('#auto').load('php/loadmes.php');
refresh();
});
 
function refresh()
{
setTimeout( function() {
  $('#auto').load('php/loadmes.php').fadeIn('slow');
  refresh();
}, 2000);
}
</script>
    
<style>
    i {
    font-size: 27px;
    margin: 6px;
}

p.conhc {
    position: absolute;
    top: 21%;
    background: #0a7aff;
    padding: 5px;
    width: 12px;
    color: white;
    border-radius: 55%;
    font-weight: 600;
    right: 7%;
    height: 5px;
}
.dark-mode .controls {
    display: flex;
    justify-content: space-around;
    align-items: center;
    color: gray;
    height: 8vh;
    background: linear-gradient(360deg, black, transparent);
}
.dark-mode a.home {
    color: white;
}

.Light-mode .controls {
    display: flex;
    justify-content: space-around;
    align-items: center;
    height: 8vh;
    background: linear-gradient(360deg, white, transparent);
}


</style>