
<?php
            $fee_id = $_GET['feed'];
            $s = mysqli_query($conn, "SELECT * FROM responds WHERE feed_uid = '{$fee_id}' ORDER BY id asc Limit 5");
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
        
        
 
    <script src="javascript/jquery.js"></script>
<script type="text/javascript">
$(window).scroll(function() {
        if($(window).scrollTop() + $(window).height() >= $(document).height()) {
            var lastId = $(".detailer:last").attr("id");
            $.ajax({
                        url: 'reply/more.php?post=<?php echo $fee_id ?>&last_id=' + lastId,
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

<style>
img.sende {
    width: 55px;
    height: 55px;
    border-radius: 35px;
    object-fit: cover;
}
.user-container {
    display: flex;
}
.detailer {
    display: flex;
    margin: 9px;
}
.reply_text {
    background: #80808061;
    padding: 9px;
    margin-left: 6px;
    width: fit-content;
    border-radius: 17px;
}
p.unamee {
    font-weight: 700;
}
</style>