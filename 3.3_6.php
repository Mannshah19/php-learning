<?php

$a = array(
    array(10, 20),
    array(30, 40)
);

$b = array(
    array(5, 10),
    array(15, 20)
);

for($i=0; $i<2; $i++)
{
    for($j=0; $j<2; $j++)
    {
        $c[$i][$j] = $a[$i][$j] + $b[$i][$j];

        echo $c[$i][$j]." ";
    }

    echo "<br>";
}

?>