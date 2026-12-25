
<?php

if(isset($_GET['submit']))
{
    for($i=1; $i<=10; $i++)
    {
        echo "5 * $i = " . (5 * $i) . "<br>";
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Print Table of 5:</td>
    <td><input type="submit" name="submit" value="Print"></td>
</tr>

</table>

</form>
