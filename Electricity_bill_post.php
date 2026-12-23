
<?php

if(isset($_POST['submit']))
{
    $unit = !empty($_POST['unit']) ? $_POST['unit'] : 0;

    $amount = $unit * 5;
    $facilityAmount = ($amount * 20) / 100;
    $totalAmount = $amount + $facilityAmount;

    echo "Amount = $amount<br>";
    echo "Facility Amount = $facilityAmount<br>";
    echo "Total Amount = $totalAmount<br>";
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter Units:</td>
    <td><input type="text" name="unit"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Calculate">
    </td>
</tr>

</table>

</form>
