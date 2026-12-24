
<?php

if(isset($_POST['submit']))
{
    $height = !empty($_POST['height']) ? $_POST['height'] : 0;

    if($height >= 170)
    {
        echo "You are Tall";
    }
    else
    {
        echo "You are Short";
    }
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter Height (cm):</td>
    <td><input type="text" name="height"></td>
</tr>

<tr>
    <td colspan="2">
        <input type="submit" name="submit" value="Check">
    </td>
</tr>

</table>

</form>
