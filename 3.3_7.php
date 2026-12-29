<?php

$attendance = array(
    array("P","P","A","P","P"),
    array("P","A","P","P","P"),
    array("A","P","P","A","P")
);

for($i=0; $i<3; $i++)
{
    echo "Student ".($i+1)." : ";

    for($j=0; $j<5; $j++)
    {
        echo $attendance[$i][$j]." ";
    }

    echo "<br>";
}

?>