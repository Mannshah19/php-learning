
<?php

if(isset($_GET['submit']))
{
    for($i=1; $i<=10; $i++)
    {
        echo $i . "<br>";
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
