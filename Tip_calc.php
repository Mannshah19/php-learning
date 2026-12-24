
<?php

if(isset($_GET['submit']))
{
    $bill = !empty($_GET['bill']) ? $_GET['bill'] : 0;
    $tax = !empty($_GET['tax']) ? $_GET['tax'] : 0;
    $persons = !empty($_GET['persons']) ? $_GET['persons'] : 0;
    $tip = !empty($_GET['tip']) ? $_GET['tip'] : 0;

    $total = $bill + $tax;
    $tipAmount = ($total * $tip) / 100;
    $finalAmount = $total + $tipAmount;

    if($persons > 0)
    {
        $perPerson = $finalAmount / $persons;
    }
    else
    {
        $perPerson = 0;
    }

    echo "Total Bill = $total<br>";
    echo "Tip Amount = $tipAmount<br>";
    echo "Final Amount = $finalAmount<br>";
    echo "Amount Per Person = $perPerson<br>";
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Bill Amount:</td>
    <td><input type="text" name="bill"></td>
</tr>

<tr>
    <td>Enter Tax Amount:</td>
    <td><input type="text" name="tax"></td>
</tr>

<tr>
    <td>Enter Number of Persons:</td>
    <td><input type="text" name="persons"></td>
</tr>

<tr>
    <td>Enter Tip Percentage:</td>
    <td><input type="text" name="tip"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Calculate">
    </td>
</tr>

</table>

</form>
