
<?php

if(isset($_GET['submit']))
{
    $l = !empty($_GET['l']) ? $_GET['l'] : 0;
    $h = !empty($_GET['h']) ? $_GET['h'] : 0;

    $ans = ($l * $h) / 2;

    echo "Triangle Area = $ans<br>";
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Length:</td>
    <td><input type="text" name="l"></td>
</tr>

<tr>
    <td>Enter Height:</td>
    <td><input type="text" name="h"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Calculate">
    </td>
</tr>

</table>

</form>
