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
        Narrow down search by entering values into tables
        <form method="GET">
            <input type = 'hidden' name = 'action' value = 'search'>
            <input type = 'hidden' name = 'admin' value = <?php if($admin==1){echo "'1'";} else{echo "'0'";}?>>
            <input type = 'text' list = 'titleList' placeholder = 'Title' id = 'searchBar'>
            <datalist id='titleList'>
                <?php
                foreach ($generalInfo as $info){
                    echo "<option value ='" . $info['show_id'] . "'>".$info['title']."</option>";
                }
                ?>
                
            </datalist>
            <input type = 'text' list = 'categoryList' placeholder = 'category'>
            <datalist id='categoryList'>
                <?php
                foreach ($categories as $info){
                    echo "<option value ='" . $info['category'] . "'>".$info['category']."</option>";
                } 
                ?>
            </datalist>
            <button type='submit' name = 'find' value = '1'>Search</button>
        </form>
        <!--<script>
            document.getEventByID('searchBar').addEventListener('blur', (event)=>{
                querySelectorAll()
            });
        
        </script>-->
    </body>
    
</html>


