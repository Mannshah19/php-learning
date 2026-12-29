<?php

$marks = array(
    array(70, 80, 90),
    array(65, 75, 85),
    array(60, 70, 80)
);

for($i=0; $i<3; $i++)
{
    echo "Student ".($i+1)."<br>";

    for($j=0; $j<3; $j++)
    {
        echo $marks[$i][$j]." ";
    }

    echo "<br><br>";
}

?>