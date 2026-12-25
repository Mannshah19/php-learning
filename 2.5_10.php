
<?php

if(isset($_GET['submit']))
{
    $i = 1;

    do
    {
        echo $i . "<br>";

        $i++;

    }while($i <= 10);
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
