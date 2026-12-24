
<?php

if(isset($_POST['submit']))
{
    $day = !empty($_POST['day']) ? $_POST['day'] : 0;

    switch($day)
    {
        case 1:
            echo "Monday";
            break;

        case 2:
            echo "Tuesday";
            break;

        case 3:
            echo "Wednesday";
            break;

        case 4:
            echo "Thursday";
            break;

        case 5:
            echo "Friday";
            break;

        case 6:
            echo "Saturday";
            break;

        case 7:
            echo "Sunday";
            break;

        default:
            echo "Invalid Day";
    }
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter Day (1-7):</td>
    <td><input type="text" name="day"></td>
</tr>

<tr>
    <td><input type="submit" name="submit" value="Check Day"></td>
</tr>

</table>

</form>
