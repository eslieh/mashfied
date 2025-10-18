
<?php
            $fee_id = $_GET['feed'];
            $s = mysqli_query($conn, "SELECT * FROM responds WHERE feed_uid = '{$fee_id}' ORDER BY id desc limit 6 ");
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
.dark-mode .cjj {
    display: flex;
    align-items: center;
    position: fixed;
    width: 100%;
    height: 9vh;
    background: linear-gradient(180deg, black, transparent);
    left: 0%;
    top: 0%;
}
.cjj {
    display: flex;
    align-items: center;
    position: fixed;
    width: 100%;
    height: 9vh;
    background: linear-gradient(180deg, white, transparent);
    left: 0%;
    top: 0%;
}

img.sende {
    width: 55px;
    height: 55px;
    border-radius: 35px;
    object-fit: cover;
}
p.commcsc {
    font-size: 19px;
    font-weight: 600;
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