
<?php

if(isset($_POST['submit']))
{
    $month = !empty($_POST['month']) ? $_POST['month'] : 0;

    switch($month)
    {
        case 1:
            echo "January";
            break;

        case 2:
            echo "February";
            break;

        case 3:
            echo "March";
            break;

        case 4:
            echo "April";
            break;

        case 5:
            echo "May";
            break;

        case 6:
            echo "June";
            break;

        case 7:
            echo "July";
            break;

        case 8:
            echo "August";
            break;

        case 9:
            echo "September";
            break;

        case 10:
            echo "October";
            break;

        case 11:
            echo "November";
            break;

        case 12:
            echo "December";
            break;

        default:
            echo "Invalid Month";
    }
}

?>

<form method="POST">

<table border="1">

<tr>
    <td>Enter Month (1-12):</td>
    <td><input type="text" name="month"></td>
</tr>

<tr>
    <td><input type="submit" name="submit" value="Check Month"></td>
</tr>

</table>

</form>
