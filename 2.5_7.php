
<?php

if(isset($_GET['submit']))
{
    for($i=1; $i<=10; $i++)
    {
        $ans = $i * $i;

        echo "Square of $i = $ans<br>";
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Print Squares:</td>
    <td><input type="submit" name="submit" value="Print"></td>
</tr>

</table>

</form>
