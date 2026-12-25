
<?php

if(isset($_GET['submit']))
{
    for($i=1; $i<=30; $i++)
    {
        if($i % 3 == 0)
        {
            echo $i . "<br>";
        }
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Print Numbers Divisible by 3:</td>
    <td><input type="submit" name="submit" value="Print"></td>
</tr>

</table>

</form>
