<?php

$host="localhost";
$user="root";
$pass="";
$db="incidentmanagement";
$conn=new mysqli($host,$user,$db);
if($conn->connect_error){
    echo"Failed to connect DB".$conn->connecrt_error;
}



?>