<?php
$servername='localhost';
$username='root';
$password='';
$dbname='Chargepoint';
$conn = new mysqli ($servername,$username,$password,$dbname);
if(!$conn){
    echo " db is not connected";
}else{
    echo "db is connected";
}
?>