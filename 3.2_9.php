<?php

$users = array(
    "Rahul" => "Admin",
    "Amit" => "User",
    "Jay" => "Manager",
    "Raj" => "Editor"
);

if(array_key_exists("Rahul", $users))
{
    echo "User Exists";
}
else
{
    echo "User Not Found";
}

?>
