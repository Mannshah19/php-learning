<?php

$num = array(10, 50, 30, 80, 40);

$max = $num[0];

for($i=1; $i<5; $i++)
{
    if($num[$i] > $max)
    {
        $max = $num[$i];
    }
}

echo "Highest Number = " . $max;

?>