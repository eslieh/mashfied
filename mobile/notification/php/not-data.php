<?php
while($not = mysqli_fetch_assoc($s)){

    ?>
    <?php
      if($not['feed_id'] > 0){
        ?>
        <a href="../reply.php?feed=<?php echo $not['feed_id']?>" class="vic" >
        <?php 
                $q = mysqli_query($conn, "SELECT* FROM users WHERE unique_id = '{$not['unique_id']}'");
                $user = mysqli_fetch_assoc($q);
            ?>
            
            <div class="containerrrrr <?php
            if( $not['not_id'] > $_GET['last']){
                echo "seen";
            }
            
            ?>" id=<?php echo $not['not_id']?>>
                <div class="imageeee">
                    <img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="imag">
                </div>
                <div class="vontent">
                    <p class="textxx"><span class="unamee"><?php 
                    if($_SESSION['unique_id'] == $user['unique_id']){
                        echo "You";
                    }else{
                        echo $user['uname'];
                    }
                    
                    ?>  </span><?php echo $not['not_text']?>.<span class="date">
                        <?php
                            $start_date = new DateTime();
                            $since_start = $start_date->diff(new DateTime($not['date']));
                            $minutes = $since_start->days * 24 * 60;
                            $minutes = $since_start->days * 24 * 60;
                            $minutes += $since_start->h * 60;
                            $minutes += $since_start->i;
                            if($minutes > 10079){
                                $calc = $minutes / 10080;
                                echo round($calc, 0);
                                echo " w";
                            }elseif($minutes > 1439){
                                $calc = $minutes / 1440;
                                echo round($calc, 0);
                                echo " d";
                            }elseif($minutes > 59){
                                $calc = $minutes / 60;
                                echo round($calc, 0);
                                echo " h";
                            }else{
                                $calc = 60 - $minutes;
                                echo round($calc, 0);
                                echo " m";
                            }

                        

                        ?>
                        
                    </span></p>
                </div>
            </div>
            </a>
<?php
}elseif($not['community_id'] > 0){
    ?>
    <a href="pages/communities.php?k-id=<?php echo $not['community_id']?>" class="">
    <?php 
            $q = mysqli_query($conn, "SELECT* FROM users WHERE unique_id = '{$not['unique_id']}'");
            $user = mysqli_fetch_assoc($q);
        ?>
        
        <div class="containerrrrr <?php
        if( $not['not_id'] > $_GET['last']){
            echo "seen";
        }
        
        ?>" id=<?php echo $not['not_id']?>>
            <div class="imageeee">
                <img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="imag">
            </div>
            <div class="vontent">
                <p class="textxx"><span class="unamee"><?php 
                if($_SESSION['unique_id'] == $user['unique_id']){
                    echo "You";
                }else{
                    echo $user['uname'];
                }
                
                ?>  </span><?php echo $not['not_text']?>.<span class="date">
                    <?php
                        $start_date = new DateTime();
                        $since_start = $start_date->diff(new DateTime($not['date']));
                        $minutes = $since_start->days * 24 * 60;
                        $minutes = $since_start->days * 24 * 60;
                        $minutes += $since_start->h * 60;
                        $minutes += $since_start->i;
                        if($minutes > 10079){
                            $calc = $minutes / 10080;
                            echo round($calc, 0);
                            echo " w";
                        }elseif($minutes > 1439){
                            $calc = $minutes / 1440;
                            echo round($calc, 0);
                            echo " d";
                        }elseif($minutes > 59){
                            $calc = $minutes / 60;
                            echo round($calc, 0);
                            echo " h";
                        }else{
                            $calc = 60 - $minutes;
                            echo round($calc, 0);
                            echo " m";
                        }

                    

                    ?>
                    
                </span></p>
            </div>
        </div>
        </a>
<?php
}elseif($not['squad_id'] > 0){
    ?>
    <a href="../squad/about/?sq=<?php echo $not['squad_id']?>" class="">
    <?php 
            $q = mysqli_query($conn, "SELECT* FROM users WHERE unique_id = '{$not['unique_id']}'");
            $user = mysqli_fetch_assoc($q);
        ?>
        
        <div class="containerrrrr <?php
        if( $not['not_id'] > $_GET['last']){
            echo "seen";
        }
        
        ?>" id=<?php echo $not['not_id']?>>
            <div class="imageeee">
                <img src="../../sources/profiles/<?php echo $user['p_image']?>" alt="" class="imag">
            </div>
            <div class="vontent">
                <p class="textxx"><span class="unamee"><?php 
                if($_SESSION['unique_id'] == $user['unique_id']){
                    echo "You";
                }else{
                    echo $user['uname'];
                }
                
                ?>  </span><?php echo $not['not_text']?>.<span class="date">
                    <?php
                        $start_date = new DateTime();
                        $since_start = $start_date->diff(new DateTime($not['date']));
                        $minutes = $since_start->days * 24 * 60;
                        $minutes = $since_start->days * 24 * 60;
                        $minutes += $since_start->h * 60;
                        $minutes += $since_start->i;
                        if($minutes > 10079){
                            $calc = $minutes / 10080;
                            echo round($calc, 0);
                            echo " w";
                        }elseif($minutes > 1439){
                            $calc = $minutes / 1440;
                            echo round($calc, 0);
                            echo " d";
                        }elseif($minutes > 59){
                            $calc = $minutes / 60;
                            echo round($calc, 0);
                            echo " h";
                        }else{
                            $calc = 60 - $minutes;
                            echo round($calc, 0);
                            echo " m";
                        }

                    

                    ?>
                    
                </span></p>
            </div>
        </div>
        </a>
<?php
}
      }
    ?>
