
<?php

if(isset($_POST['submit']))
{
    $p = !empty($_POST['p']) ? $_POST['p'] : 0;
    $n = !empty($_POST['n']) ? $_POST['n'] : 0;
    $r = !empty($_POST['r']) ? $_POST['r'] : 0;

    $i = ($p * $n * $r) / 100;

    echo "Principal Amount = $p<br>";
    echo "Interest Amount = $i<br>";
    echo "Total Amount = " . ($p + $i);

}

?>

<form method="POST">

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
    <td><input type="submit" name="submit" value="Calculate"></td>
</tr>

</table>

</form>
