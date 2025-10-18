<div class="header">
    <?php
        $last = $row['lastnotid'];
        $s = mysqli_query($conn, "SELECT * FROM notifications WHERE to_id = '{$_SESSION['unique_id']}' AND not_id > '{$last}' ORDER BY not_id Desc");
        $count = mysqli_num_rows($s);
        ?>
        <a href="notification/?last=<?php echo $last ?>"><i class="fa-regular fa-bell"></i>
        <?php
        if($count > 0){
            ?>
            <span class="countr"><?php echo $count ?></span>
        <?php
        }
    ?></i></a>
    <a href="pages/menu.php?entrypoint=home.hpp"><i class="fa-solid fa-bars"></i></a>
    </div>
    <style>
        button.vicc {
            position: absolute;
            background: no-repeat;
            color: #8197c7;
            padding: 8px;
            font-size: 40px;
            left: 2%;
            border: none;
            top: -4px;
        }
        i#checker {
    position: absolute;
    font-size: 11px;
    color: red;
    left: 70%;
    top: 32%;
}
span.countr {
    position: absolute;
    right: 34px;
    margin: 7px;
    background: #0a7aff;
    padding-left: 6px;
    border-radius: 30px;
    font-size: 10px;
    width: 18px;
    font-weight: bold;
    height: 18px;
    padding-top: 1px;
}
i.mdi.mdi-menu{
    font-size: 33px;
}
i.mdi.mdi-bell {
    font-size: 33px;
    margin-right: 11vw;
    position: absolute;
    right: 0px;
    top: 5px;
}
.dark-mode .header {
    position: fixed;
    height: 7%;
    padding: 7px;
    justify-content: end;
    display: flex;
    align-items: flex-end;
    width: 100%;
    background: linear-gradient(180deg, black, transparent);
    padding-bottom: 8px;
}
.header {
    position: fixed;
    height: 7%;
    padding: 7px;
    justify-content: end;
    display: flex;
    align-items: flex-end;
    width: 100%;
    background: linear-gradient(180deg, white, transparent);
    padding-bottom: 8px;
}
    </style>