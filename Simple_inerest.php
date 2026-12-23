
<?php

if(isset($_GET['submit']))
{
    $p = !empty($_GET['p']) ? $_GET['p'] : 0;
    $n = !empty($_GET['n']) ? $_GET['n'] : 0;
    $r = !empty($_GET['r']) ? $_GET['r'] : 0;

    $interest = ($p * $n * $r) / 100;

    echo "Interest Amount = $interest<br>";
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Principal Amount:</td>
    <td><input type="text" name="p"></td>
</tr>

<tr>
    <td>Enter Number of Years:</td>
    <td><input type="text" name="n"></td>
</tr>

<tr>
    <td>Enter Rate of Interest:</td>
    <td><input type="text" name="r"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Calculate">
    </td>
</tr>

</table>

</form>
