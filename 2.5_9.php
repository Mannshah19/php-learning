
<?php

if(isset($_GET['submit']))
{
    $i = 1;

    while($i <= 10)
    {
        echo $i . "<br>";

        $i++;
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Print Numbers:</td>
    <td><input type="submit" name="submit" value="Print"></td>
</tr>

</table>

</form>
