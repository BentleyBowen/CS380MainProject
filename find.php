<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Show Found</title>
        <link rel="stylesheet" href="./styles/main.css">
    </head>
    <?php 
    include "./view/header.php";
    include "./view/navbar.php";
    ?>
    <body>
        <br><br><br>
        <?php
            if($noFound){
                echo "No movies found with those restrictions";
            }
            else{ 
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