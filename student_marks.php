
<?php

if(isset($_GET['submit']))
{
    $maths = !empty($_GET['maths']) ? $_GET['maths'] : 0;
    $science = !empty($_GET['science']) ? $_GET['science'] : 0;
    $english = !empty($_GET['english']) ? $_GET['english'] : 0;

    $sum = $maths + $science + $english;
    $percentage = $sum / 3;

    echo "Total Marks = $sum<br>";
    echo "Percentage = $percentage%<br>";
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Maths Marks:</td>
    <td><input type="text" name="maths"></td>
</tr>

<tr>
    <td>Enter Science Marks:</td>
    <td><input type="text" name="science"></td>
</tr>

<tr>
    <td>Enter English Marks:</td>
    <td><input type="text" name="english"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Calculate">
    </td>
</tr>

</table>

</form>
