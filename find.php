<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Find Show</title>
        <link rel="stylesheet" href="./styles/main.css">
    </head>
    <?php 
    include "./view/header.php";
    include "./view/navbar.php";
    ?>
    <body>
        <br><br><br>
        <?php
            if($noFound){ //Display if no shows are found
                echo "No movies found with those restrictions";
            }
            else{ //Display a button for every movie in list
        ?>
        Found:
        <form method='GET'>
            <input type='hidden' name='action' value='found'>
            <input type = 'hidden' name = 'admin' value = <?php if($admin==1){echo "'1'";} else{echo "'0'";}?>>
            <?php
                foreach($potentialMovies as $movie){
                    echo "<button type='submit' name = 'show' value = '" . $movie[1]."'>".$movie[0]."</button>";
                    
                }
            ?>
        </form>
            <?php }?>
        </body>
        
    
</html>