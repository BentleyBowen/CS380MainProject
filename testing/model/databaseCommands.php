<?php

//Returns the amount of customers that are being simulated
function getSimCount(){
    include '../model/database.php';
    $query = 'SELECT COUNT(*) 
              FROM customers'; 
    $statement = $db->prepare($query);
    $statement->execute();
    return $statement->fetch();
}

//Clears all customer watch and customer data
function clearUsers(){
    include './model/database.php';
    
    $query1 = 'DELETE FROM customers_watch;';
    $statement1 = $db->prepare($query1);
    $statement1->execute();
    $statement1->closeCursor();
    $query2 = 'DELETE FROM customers;';
    $statement2 = $db->prepare($query2);
    $statement2->execute();
    $statement2->closeCursor();
}

//Adds a random user equal to amount and gives it history equal to historyamount
function addRandomUserCount($amount, $historyAmount){
    include './model/database.php';
    
    for($i = 1; $i<=$amount; $i++){
        $query = 'INSERT INTO customers (customer_id)
            VALUES (' . strval($i) . ");";
        $statement = $db->prepare($query);
        $statement->execute();
        $statement->closeCursor();
        giveUsersHistory($i, $historyAmount);
    }
    
}

//Works with addRandomUserCount
//Gives a user based on $customerID a number of random history entires equal to $historyAmount
function giveUsersHistory($customerID, $historyAmount){
    include './model/database.php';
    $query = 'SELECT COUNT(*) FROM shows;'; //Get current shows
    $statement1 = $db->prepare($query);
    $statement1->execute();
    $numShows = $statement1->fetch();
    $statement1->closeCursor();
    $loopError = 0;
    if($numShows[0]<$historyAmount){//Check to see if we are tying to add more shows to a users history then we have.
        return 0;
    }
    //Add show history equal to history amount.
    for($i = 0; $i<$historyAmount; $i++){
        if($loopError>10){
            return 0;
        }
        $show_id = random_int(1, $numShows[0]);//Get current show being added
        //Check to see if show already exists in database
        $query = 'SELECT 1 FROM customers_watch WHERE customer_id = '.strval($customerID).' AND show_id = '.strval($show_id).' LIMIT 1;';
        $statement2 = $db->prepare($query);
        $statement2->execute();
        $alreadyExist = $statement2->fetch();
        $statement2->closeCursor();
        if ($alreadyExist){ 
            $i--;
            $loopError++;
        }
        else{ //Insert value into customer watch
            $loopError=0;
            $query = 'SELECT date_added FROM shows WHERE show_id='.strval($show_id); //Get show date published
            $statement3 = $db->prepare($query);
            $statement3->execute();
            $showDateAdded = $statement3->fetchall()[0];
            $statement3->closeCursor();
            $randomWatchTime = rand(strtotime($showDateAdded[0]), strtotime(date('Y-m-d')));
            $query = 'INSERT INTO customers_watch (customer_id, show_id, date_watched)VALUES ('. strval($customerID) .', '.strval($show_id) .', \'' . date('Y-m-d',$randomWatchTime) . '\');';
            $statement4 = $db->query($query);
            $statement4->closeCursor();
            
        }
        
    }
    return 1;
    
}

//Uses categories and derectors to determine movies that the user might like.
function getRecommendations($customerID){
    include './model/database.php';
    $query = 'SELECT DISTINCT s.show_id, s.title
FROM(
SELECT c.category, 
	COUNT(*) 			AS watched
FROM customers_watch 	AS cw
	JOIN category 		AS c
		ON cw.show_id=c.show_id
WHERE cw.customer_id = '.strval($customerID).'
GROUP BY c.category
) cc
	JOIN category 		AS c
		ON c.category=cc.category
	JOIN shows 			AS s
		on c.show_id=s.show_id
	LEFT JOIN (
    SELECT DISTINCT dom.director_id, directorcount, s.show_id
FROM(
SELECT dom.director_id, COUNT(*) 		AS directorcount
FROM customers_watch 					AS cw
	JOIN directors_of_movie 			AS dom
		ON cw.show_id=dom.show_id
WHERE cw.customer_id = '.strval($customerID).'
GROUP BY dom.director_id
HAVING directorcount>directorcount/2
) dd
	JOIN directors_of_movie 			AS dom
		ON dd.director_id=dom.director_id
	JOIN shows 							AS s
		ON dom.show_id=s.show_id
    ) AS recdir
		ON c.show_id=recdir.show_id
ORDER BY directorcount DESC, 
	watched DESC';
    $statement = $db->query($query);
    $statement->execute();
    $recomendations = $statement->fetchAll();
    $statement->closeCursor();
    return $recomendations;
}

//Gets the categories of show_id
function getCategories($show_id){
    include './model/database.php';
    $query = 'SELECT category
FROM category
WHERE show_id = '.strval($show_id);
    $statement = $db->query($query);
    $statement->execute();
    $categories = $statement->fetchAll(); 
    $statement->closeCursor();
    return $categories;
}

//Takes a list of IDS and returns all categories that have ids in that list
function getCategoriesList($listOfIDS){
    include './model/database.php';
    $query = 'SELECT DISTINCT category
FROM category';
    if($listOfIDS!=NULL){
        $query.= 'WHERE show_id IN (';
        foreach($listOfIDS as $id){
            $query.= $id.', ';
        }
        $query .= '-1)'; //Impossible id to end array 
    }
    $statement = $db->query($query);
    $statement->execute();
    $categories = $statement->fetchAll(); 
    $statement->closeCursor();
    return $categories;
}

//Gets the first and last name of show_ids cast
function getCast($show_id){
    include './model/database.php';
    $query = 'SELECT actor_firstn, actor_lastn
FROM cast AS c
	JOIN actors AS a
		ON c.actor_id=a.actor_id
WHERE show_id = '.strval($show_id);
    $statement = $db->query($query);
    $statement->execute();
    $cast = $statement->fetchAll();
    $statement->closeCursor();
    return $cast;
}

//Gets the directors of the show
function getDirectors($show_id){
    include './model/database.php';
    $query = 'SELECT director_firstn, director_lastn
FROM directors_of_movie AS dom
	JOIN directors AS d
		ON dom.director_id=d.director_id
WHERE show_id = '.strval($show_id);
    $statement = $db->query($query);
    $statement->execute();
    $directors = $statement->fetchAll();
    $statement->closeCursor();
    return $directors;
}

//Gets all directors by the list of shows or all
function getDirectorsList($listOfIDS){
    include './model/database.php';
    $query = 'SELECT DISTINCT CONCAT(director_firstn, " ",director_lastn) AS director, d.director_id
FROM directors_of_movie AS dom
JOIN directors AS d
ON d.director_id=dom.director_id ';
    if($listOfIDS!=NULL){
        $query.= 'WHERE show_id IN (';
        foreach($listOfIDS as $id){
            $query.= $id.', ';
        }
        $query .= '-1)'; //Impossible id to end array 
        }
    $statement = $db->query($query);
    $statement->execute();
    $directors = $statement->fetchAll();
    $statement->closeCursor();
    return $directors;
}

//Gets the countries that the show is produced in
function getCountries($show_id){
    include './model/database.php';
    $query = 'SELECT country
FROM production_countries
WHERE show_id = '.strval($show_id);
    $statement = $db->query($query);
    $statement->execute();
    $countries = $statement->fetchAll();
    $statement->closeCursor();
    return $countries;
}

//Gets the shows duration in format (season, minute) if movie or tv show respectively value is null
function getDuration($show_id){
    include './model/database.php';
    $query = 'SELECT duration_min, duration_season
FROM shows AS s
LEFT JOIN movies AS m
ON m.show_id = s.show_id
LEFT JOIN tv_shows AS ts
ON ts.show_id=s.show_id
WHERE s.show_id = '.strval($show_id);
    $statement = $db->query($query);
    $statement->execute();
    $duration = $statement->fetchAll();
    $statement->closeCursor();
    return $duration;
}

//Get general data about the show that is not contained in a one to many relationship.
//show_id, type, title, date_added, release_year, rating 
function getGeneral($show_id){
    include './model/database.php';
    $query = 'SELECT *
FROM shows
WHERE show_id = '.strval($show_id);
    $statement = $db->query($query);
    $statement->execute();
    $general = $statement->fetch();
    $statement->closeCursor();
    return $general;
}

//Return all values in the shows table or in the shows table that has all of the ids supplied
function getGeneralList($listOfIDS){
    include './model/database.php';
    $query = 'SELECT *
FROM shows ';
    if($listOfIDS!=NULL){
        $query.= 'WHERE show_id IN (';
        foreach($listOfIDS as $id){
            $query.= $id.', ';
        }
        $query .= '-1)'; //Impossible id to end array 
    }
    $statement = $db->query($query);
    $statement->execute();
    $general = $statement->fetchAll();
    $statement->closeCursor();
    return $general;
}

//Returns all distinct release years represented in shows or listofids
function getReleaseYears($listOfIDS){
    include './model/database.php';
    $query = 'SELECT DISTINCT release_year
FROM shows ';
    if($listOfIDS!=NULL){
        $query.= 'WHERE show_id IN (';
        foreach($listOfIDS as $id){
            $query.= $id.', ';
        }
        $query .= '-1)'; //Impossible id to end array 
    }
    $query.='ORDER BY release_year DESC';
    $statement = $db->query($query);
    $statement->execute();
    $general = $statement->fetchAll();
    $statement->closeCursor();
    return $general;
}

//Works with find to supply potential movie ids and titles 
function getPotentialMovies($director, $category, $release_year){
    
    $numAnd = 0;
    include './model/database.php';
    $query = "SELECT DISTINCT title, s.show_id
FROM shows AS s
	JOIN directors_of_movie AS dom
		ON s.show_id =dom.show_id
	JOIN directors AS d
		ON dom.director_id = d.director_id
	JOIN category AS c
		ON s.show_id = c.show_id ";
    if($director!=NULL){

        $query .= "WHERE d.director_id=" . $director;
        $numAnd++;
    }
    if($category!=NULL){
        if($numAnd>0){
            $query .= " AND category='" . $category."'";
        }
        else{
            $query .= "WHERE category='" . $category."'";
        }
        $numAnd++;
    }
    if($release_year!=NULL){
        if($numAnd>0){
            $query .= " AND "."release_year=" . $release_year;
        }
        else{
            $query .= "WHERE release_year=" . $release_year;
        }

    }
    $statement = $db->query($query);
    $statement->execute();
    $potentialMovie = $statement->fetchAll();
    $statement->closeCursor();
    return $potentialMovie;
    
}
//Returns a sorted array with a limited number of the genres by amount watched sinceMonth into the past. For example, 
// If it was Febuary 1st and 1 was $sinceMonth it would select all dates till January 1st.
function mostWatchedGenre($sinceMonth, $limit){
    include './model/database.php';
    $query = 'SELECT c.category AS label, 
count(*) AS y	
FROM customers_watch		AS cw
	JOIN category			AS c
		ON cw.show_id=c.show_id
WHERE cw.date_watched>= DATE_SUB(CURDATE(), INTERVAL '.strval($sinceMonth).' MONTH)
GROUP BY c.category
ORDER BY y DESC LIMIT ' . strval($limit);
    $statement = $db->query($query);
    $statement->execute();
    $mostGenre = $statement->fetchAll();
    $statement->closeCursor();
    return $mostGenre;
}

//Returns a sorted array with a limited number of the movies by amount watched sincemonth into the past.
function mostWatchedMovie($sinceMonth, $limit){
    include './model/database.php';
    $query = 'SELECT title AS label, 
count(*)					AS y
FROM customers_watch		AS cw
	JOIN shows			AS s
		ON cw.show_id=s.show_id
WHERE cw.date_watched>= DATE_SUB(CURDATE(), INTERVAL '.strval($sinceMonth).' MONTH)
GROUP BY s.title
ORDER BY y DESC LIMIT ' . strval($limit);
    $statement = $db->query($query);
    $statement->execute();
    $mostMovie = $statement->fetchAll();
    $statement->closeCursor();
    return $mostMovie;
}

//Returns a sorted array with a limited number of the actors by amount watched sincemonth into the past
function mostWatchedActor($sinceMonth, $limit){
    include './model/database.php';
    $query = 'SELECT CONCAT(actor_firstn, " ",actor_lastn) AS label, 
	y
FROM actors		AS a
	JOIN (
		SELECT actor_id, 
        count(*)  AS y
		FROM customers_watch AS cw
			JOIN cast AS c
				ON  cw.show_id =  c.show_id
		WHERE cw.date_watched>= DATE_SUB(CURDATE(), INTERVAL '.strval($sinceMonth).' MONTH)
		GROUP BY c.actor_id
    ) AS c
	ON a.actor_id = c.actor_id
ORDER BY y DESC LIMIT ' . strval($limit);
    $statement = $db->query($query);
    $statement->execute();
    $mostActor = $statement->fetchAll();
    $statement->closeCursor();
    return $mostActor;
}

//Returns a sorted array with a limited number of the directors by amount watched sincemonth into the past.
function mostWatchedDirector($sinceMonth, $limit){
    include './model/database.php';
    $query = 'SELECT CONCAT(director_firstn, " ",director_lastn) AS label, 
	y
FROM directors		AS d
	JOIN (
		SELECT director_id, 
        count(*)  AS y
		FROM customers_watch AS cw
			JOIN directors_of_movie AS dom
				ON  cw.show_id =  dom.show_id
		WHERE cw.date_watched>= DATE_SUB(CURDATE(), INTERVAL '.strval($sinceMonth).' MONTH)
		GROUP BY dom.director_id
    ) AS dom
	ON d.director_id = dom.director_id
ORDER BY y DESC LIMIT ' . strval($limit);
    $statement = $db->query($query);
    $statement->execute();
    $mostDirector = $statement->fetchAll();
    $statement->closeCursor();
    return $mostDirector;
}

//Get the show id by title
function getID($title){
    include './model/database.php';
    $query = 'SELECT show_id
FROM shows
WHERE title = ' . $title;
    $statement = $db->query($query);
    $statement->execute();
    $id = $statement->fetchAll();
    $statement->closeCursor();
    return $id;
}