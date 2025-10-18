<?php
            $com=mysqli_query($conn, "SELECT *FROM communities ORDER BY id  DESC LIMIT 10");
            ?>
            <div class="jj">
                <?php 
                include_once("../get5/data.php");
                ?>
            </div>
           <?php 
?>
    <script src="../javascript/jquery.js"></script>
<script type="text/javascript">
$(window).scroll(function() {
        if($(window).scrollTop() + $(window).height() >= $(document).height()) {
            var lastId = $(".app-container:last").attr("id");
            $.ajax({
                        url: '../get5/more.php?last_id=' + lastId,
                        type: "get",
                        beforeSend: function (){
                            $('.ajax-loader').show();
                        },
                        success: function (data) {
                                 $(".jj").append(data);
                        },
                        fail: function (data){
                            $('.ajax-loader').hide();
                        }
            });
        }
    });
</script>