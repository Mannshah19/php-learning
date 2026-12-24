
<?php

if(isset($_GET['submit']))
{
    $marks = !empty($_GET['marks']) ? $_GET['marks'] : 0;

    if($marks >= 90)
    {
        echo "Grade = A+";
    }
    else if($marks >= 80)
    {
        echo "Grade = A";
    }
    else if($marks >= 70)
    {
        echo "Grade = B";
    }
    else if($marks >= 60)
    {
        echo "Grade = C";
    }
    else if($marks >= 50)
    {
        echo "Grade = D";
    }
    else
    {
        echo "Result = Fail";
    }
}

?>

<form method="GET">

<table border="1">

<tr>
    <td>Enter Marks:</td>
    <td><input type="text" name="marks"></td>
</tr>

<tr>
    <td><input type="submit" name="submit" value="Check Grade"></td>
</tr>

</table>

</form>
