<?php

$host="localhost";
$user="root";
$pass="";
$db="hostel";
$conn=new mysqli($host,$user,$pass,$db);
if(!$conn){
    echo mysqli_error;
}
?>