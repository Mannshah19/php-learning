<?php

$employee = array(
    "Rahul" => 20000,
    "Amit" => 25000,
    "Raj" => 30000
);

foreach($employee as $name => $salary)
{
    echo $name . " = " . $salary . "<br>";
}

?>