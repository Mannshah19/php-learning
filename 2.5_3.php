
<?php

if(isset($_GET['submit']))
{
    for($i=1; $i<=20; $i++)
    {
        if($i % 2 == 0)
        {
            echo $i . "<br>";
        }
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Print Even Numbers:</td>
    <td><input type="submit" name="submit" value="Print"></td>
</tr>

</table>

</form>
