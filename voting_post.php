
<?php

if(isset($_POST['submit']))
{
    $age = !empty($_POST['age']) ? $_POST['age'] : 0;

    if($age >= 18)
    {
        echo "You are Eligible for Voting";
    }
    else
    {
        echo "You are Not Eligible for Voting";
    }
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter Age:</td>
    <td><input type="text" name="age"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Check">
    </td>
</tr>

</table>

</form>
