
<?php

if(isset($_POST['submit']))
{
    $num = !empty($_POST['num']) ? $_POST['num'] : 0;

    if($num % 2 == 0)
    {
        echo "Number is Even";
    }
    else
    {
        echo "Number is Odd";
    }
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter Number:</td>
    <td><input type="text" name="num"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Check">
    </td>
</tr>

</table>

</form>
