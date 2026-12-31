<?php

function sum($n)
{
    if($n==0)
    {
        return 0;
    }

    return $n + sum($n-1);
}

$num = 10;

echo "Sum = ".sum($num);

?>