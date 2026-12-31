<?php

function reverseStr($str)
{
    if(strlen($str)==0)
    {
        return "";
    }

    return reverseStr(substr($str,1)).$str[0];
}

$str = "HELLO";

echo "Reverse = ".reverseStr($str);

?>