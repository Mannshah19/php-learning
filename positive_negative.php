
<?php

if(isset($_GET['submit']))
{
    $num = !empty($_GET['num']) ? $_GET['num'] : 0;

    if($num > 0)
    {
        echo "Number is Positive";
    }
    else if($num < 0)
    {
        echo "Number is Negative";
    }
    else
    {
        echo "Number is Zero";
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Number:</td>
    <td><input type="text" name="num"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Check">
    </td>
</tr>

</table>

</form>
