
<?php

if(isset($_GET['submit']))
{
    $a = !empty($_GET['a']) ? $_GET['a'] : 0;
    $b = !empty($_GET['b']) ? $_GET['b'] : 0;

    if($a > $b)
    {
        echo "A is Maximum";
    }
    else if($b > $a)
    {
        echo "B is Maximum";
    }
    else
    {
        echo "Both are Equal";
    }
}

?>

<form method="GET">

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
    <td colspan="2">
        <input type="submit" name="submit" value="Check">
    </td>
</tr>

</table>

</form>
