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
        Narrow down search by entering values into search bars.
        <form method="GET">
            <input type = 'hidden' name = 'action' value = 'search'>
            <input type = 'hidden' name = 'admin' value = <?php if($admin==1){echo "'1'";} else{echo "'0'";}?>>
            <input type = 'text' list = 'titleList' placeholder = 'Title' id = 'searchBar' name = 'searchT'>
            <datalist id='titleList'>
                <?php
                foreach ($generalInfo as $info){
                    echo "<option value ='" . $info['show_id'] . "'>".$info['title']."</option>";
                }
                ?>
                
            </datalist>
            <input type = 'text' list = 'categoryList' placeholder = 'genre' name='searchCat' id = 'categoryBar'>
            <datalist id='categoryList'>
                <?php
                foreach ($categories as $info){
                    echo "<option value ='" . $info['category'] . "'>".$info['category']."</option>";
                } 
                ?>
            </datalist>
            <input type = 'text' list = 'directorList' placeholder = 'Directors' name='searchDir' id ='directorBar'>
            <datalist id='directorList'>
                <?php
                foreach ($directors as $info){
                    echo "<option value ='" . $info['director_id'] . "'>".$info['director']."</option>";
                } 
                ?>
            </datalist>
             <input type = 'text' list = 'yearList' placeholder = 'Release Year' name='searchRY' id = 'ryBar'>
            <datalist id='yearList'>
                <?php
                foreach ($release_years as $info){
                    echo "<option value ='" . $info['release_year'] . "'>".$info['release_year']."</option>";
                } 
                ?>
            </datalist>
            <button type='submit' name = 'find' value = '1'>Search</button>
        </form>
        <script>
            id_title = 'searchBar';
            id_category = 'categoryBar';
            id_director = 'directorBar';
            id_ry = 'ryBar';
            
            document.getElementById(id_title).addEventListener('input', () => {
                const validOptions = Array.from(document.getElementById('titleList').options).map(opt => opt.value);
    
                if (document.getElementById(id_title).value && !validOptions.includes(document.getElementById(id_title).value)) {
                    document.getElementById(id_title).setCustomValidity('Incorrect option');} 
                else {
                    document.getElementById(id_title).setCustomValidity('');
                }
            });           
            document.getElementById(id_category).addEventListener('input', () => {
                const validOptions = Array.from(document.getElementById('categoryList').options).map(opt => opt.value);
    
                if (document.getElementById(id_category).value && !validOptions.includes(document.getElementById(id_category).value)) {
                    document.getElementById(id_category).setCustomValidity('Incorrect option');} 
                else {
                    document.getElementById(id_category).setCustomValidity('');
                }
            });            
            document.getElementById(id_director).addEventListener('input', () => {
                const validOptions = Array.from(document.getElementById('directorList').options).map(opt => opt.value);
    
                if (document.getElementById(id_director).value && !validOptions.includes(document.getElementById(id_director).value)) {
                    document.getElementById(id_director).setCustomValidity('Incorrect option');} 
                else {
                    document.getElementById(id_director).setCustomValidity('');
                }
            });
            document.getElementById(id_ry).addEventListener('input', () => {
                const validOptions = Array.from(document.getElementById('yearList').options).map(opt => opt.value);
    
                if (document.getElementById(id_ry).value && !validOptions.includes(document.getElementById(id_ry).value)) {
                    document.getElementById(id_ry).setCustomValidity('Incorrect option');} 
                else {
                    document.getElementById(id_ry).setCustomValidity('');
                }
            });
            
            
            document.addEventListener('submit', ()=>{
                document.getElementByName('input').dispatchEvent('input');
                
            });
        </script>
    </body>
    
</html>


