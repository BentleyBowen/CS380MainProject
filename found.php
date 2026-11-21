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
            echo '<h2>'.strval($generalInfo[2]).'</h2>'; //Title
            if($generalInfo[1]){ //Print TV series if tv series and movie if movie
                echo 'TV series';
            }
            else{
                echo 'Movie';
            }
            echo '<br>Director(s): '; // directors
            foreach($directors as $director){ //Create a list of directors using first and last name
                echo $director[0] .' '. $director[1]. ', ';
            }
            echo '<br>categories: '; // categories
            foreach($categories as $category){ //Create a list of categories seperated by commas
                echo $category[0] . ', ';
            }
            echo '<br>Duration: '. strval($duration[0][$generalInfo[1]]); //Determine duration by type seasons/minutes
            if($generalInfo[1]){ 
                echo ' Seasons';
            }
            else{
                echo ' Minutes';
            }
           echo '<br>Rating: ' . $generalInfo[5];//Rating
           echo '<br>Production Countries: '; //All countries movie got produced in
           foreach($productionCountries as $country){
                echo $country[0] . ', ';
           }
           echo '<br>Release year: '. $generalInfo[4]; //Release year
           echo '<br>Date added to Netflix: '. $generalInfo[3]; //Date the movie was added to netflix
           echo '<br> Cast: '; //All of the actors
           foreach($cast as $actor){
                echo $actor[0] . ' ' . $actor[1] . ', ';
           }
           echo '<br>Description:<br>' . $generalInfo[6]; //The description of the show
            
        ?>
    
</html>