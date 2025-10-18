
<?php
            $s = mysqli_query($conn, "SELECT * FROM likes WHERE feed_uid = '{$_GET['feed_id']}' ORDER BY id Desc LIMIT 12");
            if(mysqli_num_rows($s) > 0 ){
                ?>
                <div class="boodyy">

                <?php
                    include_once("not-data.php");
                    ?>
                </div>
            
            <?php
            }
        ?>
        
        
 
    <script src="../javascript/jquery.js"></script>
<script type="text/javascript">
$(window).scroll(function() {
        if($(window).scrollTop() + $(window).height() >= $(document).height()) {
            var lastId = $(".containerrrrr:last").attr("id");
            $.ajax({
                        url: 'php/more.php?feed_uid=<?php echo $_GET['feed_id'] ?>&last_id=' + lastId,
                        type: "get",
                        beforeSend: function (){
                            $('.ajax-loader').show();
                        },
                        success: function (data) {
                                 $(".boodyy").append(data);
                        },
                        fail: function (data){
                            $('.ajax-loader').hide();
                        }
            });
        }
    });
</script>