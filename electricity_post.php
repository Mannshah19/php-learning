
<?php

if(isset($_POST['submit']))
{
    $unit = !empty($_POST['unit']) ? $_POST['unit'] : 0;

    if($unit > 0)
    {
        $price = 5;
        $amount = $unit * $price;

        $interest = ($amount * 20) / 100;

        $total = $amount + $interest;

        echo "Total Units = $unit<br>";
        echo "Unit Price = $price<br>";
        echo "Amount = $amount<br>";
        echo "Interest = $interest<br>";
        echo "Total Bill = $total<br>";
    }
    else
    {
        if($unit == 0)
        {
            echo "No Units Used. Bill = 0";
        }
        else
        {
            echo "Invalid Units";
        }
    }
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter Units:</td>
    <td><input type="text" name="unit"></td>
</tr>

<tr>
    <td><input type="submit" name="submit" value="Calculate Bill"></td>
</tr>

</table>

</form>
