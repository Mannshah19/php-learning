
<?php

if(isset($_GET['submit']))
{
    $a = !empty($_GET['a']) ? $_GET['a'] : 0;
    $b = !empty($_GET['b']) ? $_GET['b'] : 0;

    $ans = $a*$a + (2*$a*$b) + ($b*$b);

    echo "Answer = $ans<br>";
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter A Value:</td>
    <td><input type="text" name="a"></td>
</tr>

<tr>
    <td>Enter B Value:</td>
    <td><input type="text" name="b"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Calculate">
    </td>
</tr>

</table>

</form>
