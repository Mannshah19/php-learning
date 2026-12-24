
<?php

if(isset($_POST['submit']))
{
    $ch = !empty($_POST['ch']) ? $_POST['ch'] : 0;
    $l = !empty($_POST['l']) ? $_POST['l'] : 0;
    $h = !empty($_POST['h']) ? $_POST['h'] : 0;
    $r = !empty($_POST['r']) ? $_POST['r'] : 0;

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

<form method="POST">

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
