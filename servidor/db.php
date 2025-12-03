<?php

function connectDB($name){
$hostname = "localhost";
$user = "root";
$password = "";
$dbname = $name;

try{
    $connect = new mysqli ($hostname,$user,$password,$dbname);
    return $connect;
} catch(Exception $err){
    return $err;
}
}
?>