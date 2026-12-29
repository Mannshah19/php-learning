<?php

$employee = array(
    array("id"=>101, "name"=>"Rahul", "salary"=>25000),
    array("id"=>102, "name"=>"Amit", "salary"=>30000),
    array("id"=>103, "name"=>"Raj", "salary"=>35000)
);

foreach($employee as $e)
{
    echo "ID = ".$e['id']."<br>";
    echo "Name = ".$e['name']."<br>";
    echo "Salary = ".$e['salary']."<br><br>";
}

?>