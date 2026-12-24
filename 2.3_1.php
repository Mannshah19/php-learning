
<?php

if(isset($_GET['submit']))
{
    $a = !empty($_GET['a']) ? $_GET['a'] : 0;
    $b = !empty($_GET['b']) ? $_GET['b'] : 0;
    $ch = !empty($_GET['ch']) ? $_GET['ch'] : 0;

    if($ch == '+')
    {
        $ans = $a + $b;
        echo "Addition = $ans";
    }
    else if($ch == '-')
    {
        $ans = $a - $b;
        echo "Subtraction = $ans";
    }
    else if($ch == '*')
    {
        $ans = $a * $b;
        echo "Multiplication = $ans";
    }
    else if($ch == '/')
    {
        if($b != 0)
        {
            $ans = $a / $b;
            echo "Division = $ans";
        }
        else
        {
            echo "Cannot Divide by Zero";
        }
    }
    else
    {
        echo "Invalid Choice";
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter A:</td>
    <td><input type="text" name="a"></td>
</tr>

<tr>
    <td>Enter B:</td>
    <td><input type="text" name="b"></td>
</tr>

<tr>
    <td>Enter Choice (+,-,*,/):</td>
    <td><input type="text" name="ch"></td>
</tr>

<tr>
    <td><input type="submit" name="submit" value="Calculate"></td>
</tr>

</table>

</form>
