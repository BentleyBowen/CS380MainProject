<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>ClineTrend</title>
        <link rel="stylesheet" href="./styles/main.css">
    </head>
    <?php 
    include "./view/header.php";
    include "./view/navbar.php";
    ?>
    <body>
        <br><br><br>
        <form method = "GET" class='swapAccess'>
            <input type='hidden' name = "admin" value = <?php if($admin==1){echo 0;} else{echo 1;}?>>
            <button type = 'submit' ><?php if($admin==1){echo "view customer";} else{echo "view admin";}?></button>
        </form>
        <aside> <!--User simulator-->
            The user simulator will delete all previous simulations and create new simulations equal to the amount specified. This is for testing ClineTrends and should be replaced with real data before development finishes. 
            <br><br>
            
            How many users would you like to simulate? (WARNING HIGH VALUES TAKE TIME)
            <form method = "POST">
                <input type='text' name='currentSimulationCount' value=<?php echo $simulationCount;?>>
                <input type='submit' value ="Simulate">
            </form>
            <br>
            Current number of users being simulated: <?php echo $simulationCount;?> 
            <br>
            <form method = "GET">
                <input type='hidden' name = "admin" value = <?php if($admin==0){echo 0;} else{echo 1;}?>>
                <input type='hidden' name = 'simUser' value = <?php echo rand(1,$simulationCount)?>>
                <input type='submit' value='View Random User'>
            </form>
        </aside>
        <section> <!--View a random simulated user-->
            Current user being viewed: <?php if($viewRandUser==-1){echo 'none';}else{echo $viewRandUser;}?>
            <br><br>
            User recommendations
            <form method = "GET"> 
                <input type='hidden' name='action' value='found'>
                <?php
                if($userRecommendations!=null){
                for($i = 0; $i<5; $i++){
                    echo '<button type = \'submit\' name = \'show\' value= \'' . $userRecommendations[$i][0] . '\'>'. $userRecommendations[$i][1] .'</button>';
                }
                }  
                ?>
            </form>
            <br>
        </section>
    </body>
    
</html>
