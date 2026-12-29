<?php

$fruit = array(
    "Apple" => 10,
    "Mango" => 20,
    "Banana" => 15
);

$fruit["Apple"] = 25;

foreach($fruit as $key => $value)
{
    echo $key . " = " . $value . "<br>";
}

?>