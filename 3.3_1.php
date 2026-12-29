<?php

$students = array(
    array("name"=>"Rahul", "age"=>20, "city"=>"Surat"),
    array("name"=>"Amit", "age"=>21, "city"=>"Mumbai"),
    array("name"=>"Raj", "age"=>19, "city"=>"Delhi")
);

foreach($students as $s)
{
    echo "Name = ".$s['name']."<br>";
    echo "Age = ".$s['age']."<br>";
    echo "City = ".$s['city']."<br><br>";
}

?>