
<?php

if(isset($_GET['submit']))
{
    $sum = 0;

    for($i=1; $i<=10; $i++)
    {
        $sum = $sum + $i;
    }

    echo "Sum = $sum";
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Find Sum:</td>
    <td><input type="submit" name="submit" value="Calculate"></td>
</tr>

</table>

</form>
