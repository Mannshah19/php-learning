<?php

$cities = array(
    array("city"=>"Surat", "day_temp"=>32, "night_temp"=>24),
    array("city"=>"Mumbai", "day_temp"=>30, "night_temp"=>22),
    array("city"=>"Delhi", "day_temp"=>35, "night_temp"=>20)
);

foreach($cities as $c)
{
    echo "City = ".$c['city']."<br>";
    echo "Day Temperature = ".$c['day_temp']."<br>";
    echo "Night Temperature = ".$c['night_temp']."<br><br>";
}

?>