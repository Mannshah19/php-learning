
<?php

if(isset($_GET['submit']))
{
    $weight = !empty($_GET['weight']) ? $_GET['weight'] : 0;

    if($weight >= 50)
    {
        echo "Weight is 50 kg or Above";
    }
    else
    {
        echo "Weight is Below 50 kg";
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Weight:</td>
    <td><input type="text" name="weight"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Check">
    </td>
</tr>

</table>

</form>
