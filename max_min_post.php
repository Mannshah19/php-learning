
<?php

if(isset($_POST['submit']))
{
    $a = !empty($_POST['a']) ? $_POST['a'] : 0;
    $b = !empty($_POST['b']) ? $_POST['b'] : 0;
    $c = !empty($_POST['c']) ? $_POST['c'] : 0;

    if($a > $b && $a > $c)
    {
        $max = $a;
    }
    else if($b > $c)
    {
        $max = $b;
    }
    else
    {
        $max = $c;
    }

    if($a < $b && $a < $c)
    {
        $min = $a;
    }
    else if($b < $c)
    {
        $min = $b;
    }
    else
    {
        $min = $c;
    }

    echo "Maximum Number = $max<br>";
    echo "Minimum Number = $min<br>";
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter A:</td>
    <td><input type="text" name="a"></td>
</tr>

<tr>
    <td>Enter B:</td>
    <td><input type="text" name="b"></td>
</tr>

<tr>
    <td>Enter C:</td>
    <td><input type="text" name="c"></td>
</tr>

<tr>
    <td><input type="submit" name="submit" value="Calculate"></td>
</tr>

</table>

</form>
