<?php

$products = array(
    array("name"=>"Laptop", "price"=>50000, "quantity"=>2),
    array("name"=>"Mobile", "price"=>20000, "quantity"=>3),
    array("name"=>"Mouse", "price"=>500, "quantity"=>5)
);

foreach($products as $p)
{
    echo "Name = ".$p['name']."<br>";
    echo "Price = ".$p['price']."<br>";
    echo "Quantity = ".$p['quantity']."<br><br>";
}

?>