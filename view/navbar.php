<!DOCTYPE html>
<nav> <!--The nav bar only has analytics when admin=1-->
    <ul>
        <li><a href = './index.php?action=home<?php if($admin==1){echo "&admin=1";} else{echo "&admin=0";}?>'>Home</a></li>
        <li><a href = './index.php?action=search<?php if($admin==1){echo "&admin=1";} else{echo "&admin=0";}?>'>Search</a></li>
        <?php
        if ($admin){//change to check if administrator
        echo "<li><a href = './index.php?action=analytics&admin=1'>Analytics</a></li>";
        }
        ?>
    
    </ul>
</nav>
