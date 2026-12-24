
<?php

if(isset($_POST['submit']))
{
    $purchase = !empty($_POST['purchase']) ? $_POST['purchase'] : 0;
    $sell = !empty($_POST['sell']) ? $_POST['sell'] : 0;

    if($sell > $purchase)
    {
        $profit = $sell - $purchase;
        echo "Profit = $profit";
    }
    else if($purchase > $sell)
    {
        $loss = $purchase - $sell;
        echo "Loss = $loss";
    }
    else
    {
        echo "No Profit No Loss";
    }
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter Purchase Price:</td>
    <td><input type="text" name="purchase"></td>
</tr>

<tr>
    <td>Enter Selling Price:</td>
    <td><input type="text" name="sell"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Check">
    </td>
</tr>

</table>

</form>
