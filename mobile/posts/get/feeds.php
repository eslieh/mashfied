
<?php
    if(isset($_GET['comm'])){
        $user_id = $_SESSION['unique_id'];
        $feeds = mysqli_query($conn, "SELECT * FROM feeds WHERE community = '{$_GET['comm']}' ORDER BY datetime  DESC LIMIT 5");
        if(mysqli_num_rows($feeds) > 0){?>
            <div class="ro">
                <?php
                include("post-data.php");
                ?>
            </div>
            <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="../javascript/jquery.js"></script>
            <script type="text/javascript">
            /*function loadMore(last_id){
            $.ajax({
                url: 'php/more-feed.php?last_id=' + last_id,
                type: "get",
                beforeSend: function(){
                    $('.ajax-load').show();
                }
            }).done(function(data){
                $('.ajax-load').hide();
                $(".f").append(data);
            }).fail(function(jqXHR, ajaxOptions, thrownError){
                alert('server not responding...');
            });
            }*/
            $(window).scroll(function() {
                    if($(window).scrollTop() + $(window).height() >= $(document).height()) {
                        var lastId = $(".f:last").attr("id");
                        $.ajax({
                                    url: 'get/com.php?comm=<?php echo $_GET['comm']?>&last_id=' + lastId,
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
            
            <?php
        }else{
        }
    }elseif(isset($_GET['user_id'])){
        $user_id = $_GET['user_id'];
        $feeds = mysqli_query($conn, "SELECT * FROM feeds WHERE unique_id = '{$user_id}' ORDER BY datetime  DESC LIMIT 5");
        if(mysqli_num_rows($feeds) > 0){?>
            <div class="ro">
                <?php
                include("post-data.php");
                ?>
            </div>
            <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="../javascript/jquery.js"></script>
            <script type="text/javascript">
            /*function loadMore(last_id){
            $.ajax({
                url: 'php/more-feed.php?last_id=' + last_id,
                type: "get",
                beforeSend: function(){
                    $('.ajax-load').show();
                }
            }).done(function(data){
                $('.ajax-load').hide();
                $(".f").append(data);
            }).fail(function(jqXHR, ajaxOptions, thrownError){
                alert('server not responding...');
            });
            }*/
            $(window).scroll(function() {
                    if($(window).scrollTop() + $(window).height() >= $(document).height()) {
                        var lastId = $(".f:last").attr("id");
                        $.ajax({
                                    url: 'get/more.php?user_id=<?php echo $_GET['user_id']?>&last_id=' + lastId,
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
            
            
            <?php
        }else{
        }
    }
    

    
?>

<script src="../javascript/videos.js"></script>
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
    margin-top: 44%;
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
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    position: absolute;
    margin-left: 44%;
    margin-top: 18%;
}

img.bar {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
}
p.welcomer {
    font-size: 21px;
    padding: 26px;
}
</style>