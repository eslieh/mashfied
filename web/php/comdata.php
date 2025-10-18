<?php
while($raw = mysqli_fetch_assoc($com)){
                ?>
            
                <a href="community/?k-id=<?php echo $raw['c_unique_id']?>">
                <div class="app-container" id="<?php $raw['id']?> ?>" style="display: none;">
                    <img src="../sources/profiles/<?php echo $raw['img_url']?>" alt="" class="profilea">
                    <div class="community">
                        <p class="asppname"><?php echo $raw['c_name']?></p>
                        <div class="famer">
                        <?php
                        $sqlo = mysqli_query($conn, "SELECT* FROM join_communities WHERE c_unique_id = '{$raw['c_unique_id']}'");
                        $co = mysqli_num_rows($sqlo);
                        $sqlp = mysqli_query($conn, "SELECT* FROM feeds WHERE community = '{$raw['c_unique_id']}'");
                        $io = mysqli_num_rows($sqlp);
                        ?>
                        <span class="members"><?php 
                            $counter =$co;
                            if($counter > 1000000000){
                                $calcl = $counter / 1000000000;
                                echo round($calcl, 1);
                                echo "B";
                            }elseif($counter > 1000000){
                                $calcl = $counter / 1000000;
                                echo round($calcl, 1);
                                echo "M";
                            }elseif($counter > 1000){
                                $calcl = $counter / 1000;
                                echo round($calcl, 1);
                                echo "K";
                            }else{
                                echo $counter;
                            }  
                        ?>+ Members</span>
                        <span class="fee"><?php 
                            $counter =$io;
                            if($counter > 1000000000){
                                $calcl = $counter / 1000000000;
                                echo round($calcl, 1);
                                echo "B";
                            }elseif($counter > 1000000){
                                $calcl = $counter / 1000000;
                                echo round($calcl, 1);
                                echo "M";
                            }elseif($counter > 1000){
                                $calcl = $counter / 1000;
                                echo round($calcl, 1);
                                echo "K";
                            }else{
                                echo $counter;
                            }  
                        ?>+ Posts
                        </span>
                        <form action="" method="post">
                            <input type="text" name="communiry" value="<?php echo $raw['c_unique_id']?>" hidden>
                            <button type="submit" class="joijnb">Join</button>
                        </form>
                    </div>
                    </div>
                    
                </div></a>
            <?php
            }
?>