
<?php

if(isset($_POST['submit']))
{
    $a = !empty($_POST['a']) ? $_POST['a'] : 0;
    $b = !empty($_POST['b']) ? $_POST['b'] : 0;
    $ch = !empty($_POST['ch']) ? $_POST['ch'] : 0;

    switch($ch)
    {
        case 1:
            $ans = $a + $b;
            echo "Addition = $ans";
            break;

        case 2:
            $ans = $a - $b;
            echo "Subtraction = $ans";
            break;

        case 3:
            $ans = $a * $b;
            echo "Multiplication = $ans";
            break;

        case 4:
            if($b != 0)
            {
                $ans = $a / $b;
                echo "Division = $ans";
            }
            else
            {
                echo "Cannot Divide by Zero";
            }
            break;

        default:
            echo "Invalid Choice";
    }
}

?>

<form method="POST">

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
    <td>Enter Choice (1-4):</td>
    <td><input type="text" name="ch"></td>
</tr>

<tr>
    <td><input type="submit" name="submit" value="Calculate"></td>
</tr>

</table>

</form>
