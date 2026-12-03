<?php
include "./model/databaseCommands.php";

use PHPUnit\Framework\TestCase;
class indexTest extends TestCase
{
    function test(){ //Test simulation with random values between -30 and 30. Change numTest to amount you want to do
        $numTests = 10;
        for($i =0; $i<$numTests;$i++){
            //Code copied from index.php slightly modified for testing
            $simulationCount = random_int(-30,30); //limited numbers to 30 max cause anything too large takes forever to test.
            if($simulationCount==null){
                $simulationCount=getSimCount()[0];
            }
            else if($simulationCount>=500||$simulationCount<1){
                echo '<script>alert("Abnormal simulation detected. Please insert a real number less than 500")</script>';
                $simulationCount=getSimCount()[0];
            }
            else{ //If simulation data meets expectations start simulating
                clearUsers();
                addRandomUserCount($simulationCount, 5);
            }
            if($simulationCount==getSimCount()[0]){
                $this->assertTrue(true);
            }
            else{
                $this->assertTrue(false);
            }
        }
        return 0;
    }
}
?>


