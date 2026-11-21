<?php
    include "./model/databaseCommands.php";
    $action = filter_input(INPUT_GET, 'action');
    if($action==null){
        $action='home';
    }

    $simulationCount = filter_input(INPUT_POST, 'currentSimulationCount', FILTER_VALIDATE_INT);
    if($simulationCount==null){
        $simulationCount=getSimCount()[0];
    }
    else if($simulationCount>=500||$simulationCount<1){
        echo '<script>alert("Abnormal simulation detected. Please insert a real number less than 500")</script>';
        $simulationCount=getSimCount()[0];
    }
    else{
        clearUsers();
        addRandomUserCount($simulationCount, 5);
    }
    
    $viewRandUser = filter_input(INPUT_GET, 'simUser');
    if($viewRandUser==null){
        $viewRandUser=-1;
        $userRecommendations = NULL;
    }
    else{
        $userRecommendations = getRecommendations($viewRandUser);
    }
    
    
    $admin = filter_input(INPUT_GET, 'admin');
    if($admin==null){
        $admin=0;
    }
    $find = filter_input(INPUT_GET, 'find');
    
    //Change depending on get array
    if($action=='home'){
        include "./home.php";
    }
    else if($action=='search' && $find==NULL){
        $searchIDS = filter_input(INPUT_GET, 'searchIDS');
        $generalInfo = getGeneralList($searchIDS);
        $categories = getCategoriesList($searchIDS);
        $directors = getDirectorsList($searchIDS);
        $release_years = getReleaseYears($searchIDS);
        include "./search.php";
    }
    else if($action=='search' && $find){
        $title = filter_input(INPUT_GET, 'searchT');
        if($title!=null){
            //head straight there
        }
        $director = filter_input(INPUT_GET,'searchDir');
        $category = filter_input(INPUT_GET, 'searchCat');
        $release_year = filter_input(INPUT_GET, 'searchRY');
        $potentialMovies = getPotentialMovies($director, $category, $release_year);
        if($potentialMovies==NULL){
            $noFound = 1;
        }
        else{
            $noFound= 0;
        }
        include './find.php';
        
        
    }
    else if($action=='found'){
        $show_id = filter_input(INPUT_GET, 'show');
        if($show_id!=NULL){
            $generalInfo = getGeneral($show_id);
            $categories = getCategories($show_id);
            $cast = getCast($show_id);
            $directors = getDirectors($show_id);
            $productionCountries = getCountries($show_id);
            $duration = getDuration($show_id);
            include "./found.php";
        }
        else{
            echo 'failed to find';
        }
    }
    else if($action == 'analytics'){
        $analysis = filter_input(INPUT_GET, 'analysis');
        if($analysis==NULL){
            $analysis='category';
        }
        $timeFrame = filter_input(INPUT_GET, 'timeFrame', FILTER_VALIDATE_INT); //The time frame in months
        if($timeFrame==NULL){
            $timeFrame = 1;
        }
        $limit = filter_input(INPUT_GET, 'analysisLimit', FILTER_VALIDATE_INT);
        if($limit==NULL){
            $limit = 10; 
        }
        if($analysis=='category'){
            $analysisData = mostWatchedGenre($timeFrame, $limit);
        }
        else if($analysis=='movie'){
            $analysisData = mostWatchedMovie($timeFrame, $limit);
        }
        else if($analysis=='actor'){
            $analysisData = mostWatchedActor($timeFrame, $limit);
        }
        else if($analysis=='director'){
            $analysisData = mostWatchedDirector($timeFrame, $limit);
        }
        include './analysis.php';
    }
    else{
        echo 'error finding page';
    }
?>
