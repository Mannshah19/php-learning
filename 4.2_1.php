<?php

function fact($n)
{
    if($n<=1)
    {
        return 1;
    }

    return $n * fact($n-1);
}

$num = 5;

echo "Factorial = ".fact($num);

?>