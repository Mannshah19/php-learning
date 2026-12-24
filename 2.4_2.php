
<?php

if(isset($_GET['submit']))
{
    $ch = !empty($_GET['ch']) ? $_GET['ch'] : 0;
    $l = !empty($_GET['l']) ? $_GET['l'] : 0;
    $h = !empty($_GET['h']) ? $_GET['h'] : 0;
    $r = !empty($_GET['r']) ? $_GET['r'] : 0;

    switch($ch)
    {
        case 1:
            $ans = $l * $h;
            echo "Rectangle Area = $ans";
            break;

        case 2:
            $ans = ($l * $h) / 2;
            echo "Triangle Area = $ans";
            break;

        case 3:
            $ans = 3.14 * $r * $r;
            echo "Circle Area = $ans";
            break;

        default:
            echo "Invalid Choice";
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Choice (1-3):</td>
    <td><input type="text" name="ch"></td>
</tr>

<tr>
    <td>Enter Length:</td>
    <td><input type="text" name="l"></td>
</tr>

<tr>
    <td>Enter Height:</td>
    <td><input type="text" name="h"></td>
</tr>

<tr>
    <td>Enter Radius:</td>
    <td><input type="text" name="r"></td>
</tr>

<tr>
    <td><input type="submit" name="submit" value="Calculate"></td>
</tr>

</table>

</form>
