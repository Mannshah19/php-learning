<?php

$marks = array(45, 60, 75, 80, 90);

for($i=0; $i<5; $i++)
{
    if($marks[$i] % 2 == 0)
    {
        echo $marks[$i] . "<br>";
    }
}

?>