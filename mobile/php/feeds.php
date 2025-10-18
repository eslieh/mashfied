
<?php
    $user_id = $_SESSION['unique_id'];
    $feeds = mysqli_query($conn, "SELECT * FROM feeds WHERE community IN (SELECT c_unique_id  FROM join_communities WHERE user_id = '{$user_id}' ) ORDER BY datetime  DESC LIMIT 10");
    if(mysqli_num_rows($feeds) > 0){?>
        <div class="ro" style="display: none;">
            <?php
            include("feed-data.php");
            ?>
        </div>
        
        
        <?php
    }else{
        ?>
        
        <div class="welcomeco">
            <div class="welcommmmeer">
                <p class="welcomer">
                    Welcome <?php echo $row['uname']?>, find communities of poeple you share your interest
                </p>
            </div>
            <img src="../backend/sources/community.jpg" alt="" class="ba">
            <img src="../backend/sources/gifs.jpg" alt="" class="bas">
            <img src="../sources/profiles/<?php echo $row['p_image']?>" alt="" class="bar">
        </div>

        <div class="cocmocdn">
            <a href="pages/comunes.php?user_id=<?php echo $row['unique_id']?>&entrypoint=../">
                <button id="fubvufdbv">
                    Go to communities
                </button>
            </a>
        </div>
        
    <?php
    }

    
?>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="javascript/jquery.js"></script>
<script type="text/javascript">
$(window).scroll(function() {
        if($(window).scrollTop() + $(window).height() >= $(document).height()) {
            var lastId = $(".f:last").attr("id");
            $.ajax({
                        url: 'php/more-feed.php?last_id=' + lastId,
                        type: "get",
                        beforeSend: function (){
                            $('.ajax-loader').show();
                        },
                        success: function (data) {
                                 $(".ro").append(data);
                        },
                        fail: function (data){
                            $('.ajax-loader').hide();
                        }
            });
        }
    });
</script>
<script src="javascript/videos.js"></script>
<style>

    .reccccccc {
    width: 100%;
}
p.prefeeeee {
    width: fit-content;
    font-size: 21px;
}
.communesmore {
    margin-top: 20px;
    overflow: auto;
    display: flex;
    width: 96vw;
}
img.jxnjjbs {
    width: 16pc;
    height: 159px;
    object-fit: cover;
    border-radius: 18px;
}
img.ba {
    width: 124px;
    height: 124px;
    margin-top: 22%;
    border-radius: 50%;
    object-fit: cover;
    position: absolute;
    margin-left: 16%;
}
.apppp {
    display: block;
    margin-left: 11px;
}
button#fubvufdbv {
    margin-top: 24vh;
    margin-left: 22%;
    font-size: 19px;
    padding: 11px;
    border-radius: 53px;
    background: #55a5f5;
}
img.bas {
    width: 98px;
    height: 98px;
    border-radius: 50%;
    object-fit: cover;
    position: absolute;
    margin-left: 44%;
    margin-top: 18%;
}
img.bar {
    width: 114px;
    height: 114px;
    border-radius: 50%;
    object-fit: cover;
    margin-left: 16%;
}
p.welcomer {
    font-size: 21px;
    padding: 26px;
}
</style>