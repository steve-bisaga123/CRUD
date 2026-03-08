<?php
 $host='localhost'; 
 $user='root';
 $pass=''; 
 $dbname='crud';
 $conn=new mysqli($host,$user,$pass,$dbname);
 if($conn->connect_error){
    die("connection echouee:".$conn->connect_error);

 }
$conn->set_charset("utf8");
?>