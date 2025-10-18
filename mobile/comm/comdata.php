<?php
while($raw = mysqli_fetch_assoc($com)){
                ?>
                <a href="community/?k-id=<?php echo $raw['c_unique_id']?>&entrypoint=comunes.php" class="row" id="<?php echo $raw['id']?>"><div class="app-container">
                    <img src="../sources/profiles/<?php echo $raw['img_url']?>" alt="" class="logoor">
                    <p class="c-nma"><?php echo $raw['c_name']?></p>
                    <div class="famer">
                        <?php
                        $sqlo = mysqli_query($conn, "SELECT* FROM join_communities WHERE c_unique_id = '{$raw['c_unique_id']}'");
                        $co = mysqli_num_rows($sqlo);
                        $sqlp = mysqli_query($conn, "SELECT* FROM feeds WHERE community = '{$raw['c_unique_id']}'");
                        $io = mysqli_num_rows($sqlp);
                        ?>
                        <span class="members"><?php echo $co?>+ Members</span>
                        <span class="fee"><?php echo $io?>+ Posts</span>
                    </div>
                </div></a>
            <?php
            }
    ?>