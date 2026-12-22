
<?php

if(isset($_GET['submit']))
{
    $r = !empty($_GET['r']) ? $_GET['r'] : 0;

    $ans = 2 * 3.14 * $r * $r;

    echo "Circle Area = $ans<br>";
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Radius:</td>
    <td><input type="text" name="r"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Calculate">
    </td>
</tr>

</table>

</form>
