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
        Search by a bunch of different things
        <form method="POST">
            <input type = 'text' list = 'searchList' placeholder = 'Seperate line items by and'>
            <datalist id='searchList'>
                <?php
                //for items in list
                    echo "<option value ='" . "Apple" . "'>";
                   //Have multiple inputs and then put them into two demensional array like ('title'=>'titleofmovie', director=>'directorofmovie')
                   //Each input has a datalist with all potential options in that entry
                   
                ?>
                
            </datalist>
        </form>
        
    </body>
    
</html>


