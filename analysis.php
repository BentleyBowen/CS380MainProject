<!DOCTYPE HTML>
<html>
<head> <!--I used this website to make this analysis https://canvasjs.com/php-charts/bar-chart/-->
<script>
window.onload = function() {
 
var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
        backgroundColor : '#101010',
	title:{
		text: <?php //The title changes depending on what we are analysing
                    if($analysis=='category'){
                        echo '"Category Analysis By Shows Watched"';
                    }
                    else if ($analysis=='movie'){
                        echo '"Movie Analysis By Shows Watched"';
                    }
                    else if ($analysis=='actor'){
                        echo '"Actor Analysis By Shows Watched"';
                    }
                    else if($analysis=='director'){
                        echo '"Director Analysis By Shows Watched"';
                    }
                    else{
                        echo '"Error Fetching Title By Shows Watched"';
                    }
                ?>,
                fontColor : "White"
                                
	},
        axisX : {
                labelFontColor : "white",
                interval : 1
        },
	axisY: {
		title: "Number of Shows in " +<?php echo $timeFrame;?> + " months",
                titleFontColor : "white",
                labelFontColor : "white",
                interval : 1
	},
	data: [{
		type: "bar",
		yValueFormatString: "# shows",
		indexLabel: "{y}",
		indexLabelPlacement: "inside",
		indexLabelFontWeight: "bolder",
		indexLabelFontColor: "white",
		dataPoints: <?php echo json_encode($analysisData, JSON_NUMERIC_CHECK); ?>
	}]
});
chart.render();
 
}
</script>
<link rel="stylesheet" href="./styles/main.css">
</head>
<?php 
    include "./view/header.php";
    include "./view/navbar.php";
    
?>
<br><br><br>
<body>
<div id="chartContainer" style="height: 370px; width: 100%;"></div>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
Settings:
<form> <!--The settings allow the user to pick between times, groups, and amount of entries.-->
    <input type='hidden' name='action' value='analytics'>
    <input type='hidden' name='admin' value = '1'>
    <select name='timeFrame' onchange='this.form.submit()'>
        <option value = 1 <?php if($timeFrame==1){echo 'selected';}?>>1 month</option>
        <option value = 2 <?php if($timeFrame==2){echo 'selected';}?>>2 months</option>
        <option value = 3 <?php if($timeFrame==3){echo 'selected';}?>>3 months</option>
        <option value = 12 <?php if($timeFrame==12){echo 'selected';}?>>1 year</option>
    </select>
    <select name='analysis' onchange='this.form.submit()'>
        <option value = 'category' <?php if($analysis=='category'){echo 'selected';}?>>Category</option>
        <option value = 'movie' <?php if($analysis=='movie'){echo 'selected';}?>>Movie</option>
        <option value = 'actor' <?php if($analysis=='actor'){echo 'selected';}?>>Actor</option>
        <option value = 'director' <?php if($analysis=='director'){echo 'selected';}?>>Director</option>
    </select>
    <select name='analysisLimit' onchange='this.form.submit()'>
        <option value = 5 <?php if($limit==5){echo 'selected';}?>>5 entries</option>
        <option value = 10 <?php if($limit==10){echo 'selected';}?>>10 entries</option>
        <option value = 20 <?php if($limit==20){echo 'selected';}?>>20 entries</option>
        <option value = 100 <?php if($limit==100){echo 'selected';}?>>100 entries</option>
    </select>
</form>
</body>
</html>                              