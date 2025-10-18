
        <?php
             $s = mysqli_query($conn, "SELECT * FROM notifications WHERE to_id = '{$_SESSION['unique_id']}' ORDER BY date Desc LIMIT 9 ");
            if(mysqli_num_rows($s) > 0 ){
                ?>
                <div class="boodyy">
                <div class="cjj">
                    <button onclick="history.back()" class="backb"><i class="fa-solid fa-chevron-left"></i></button>
                    <p class="commcsc">Notifications</p>
                </div>
                <?php
                $last = $row['lastnotid'];
                $s = mysqli_query($conn, "SELECT * FROM notifications WHERE to_id = '{$_SESSION['unique_id']}' ORDER BY date Desc LIMIT 12 ");
             $count = mysqli_num_rows($s);
                ?>
                <title>Notification (<?php echo $count?>)</title>
                    <style>
                        .cjj {
                            display: flex;
                            align-items: center;
                        }
                        button.backb {
                            background: no-repeat;
                            left: 4%;
                            top: 8px;
                            width: 44px;
                            font-size: 22px;
                            cursor: pointer;
                            border-radius: 12px;
                            color: inherit;
                            border: none;
                        }
                        p.commcsc {
                            font-size: 25px;
                            font-weight: 600;
                        }
                    </style>

                <?php
                    $last = $_GET['last'];
                    include_once("not-data.php");
                    ?>
                </div>
                <?php
                $s = mysqli_query($conn, "SELECT * FROM notifications WHERE to_id = '{$_SESSION['unique_id']}' ORDER BY not_id Desc");
                $last = mysqli_fetch_assoc($s);
                $i = $last['not_id'];
                $l = mysqli_query($conn, "UPDATE users SET lastnotid = '{$i}' WHERE unique_id = '{$_SESSION['unique_id']}'");
            }
            
            
        ?>
        
        
 
    <script src="javascript/jquery.js"></script>
<script type="text/javascript">
$(window).scroll(function() {
        if($(window).scrollTop() + $(window).height() >= $(document).height()) {
            var lastId = $(".containerrrrr:last").attr("id");
            $.ajax({
                        url: 'get/more.php?last=<?php echo "victor"?>&last_id=' + lastId,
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