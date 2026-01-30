<?php
$servername="localhost";
$database="floria_project";
$username="root";
$password="";

try{
$conn= new PDO("mysql:host=$servername;dbname=$database",$username,$password);
$conn->setAttribute(PDO ::ATTR_ERRMODE, PDO ::ERRMODE_EXCEPTION);
echo "Connected Successfully";

}
catch(PDOException $e){
    echo"Connected Failed". $e->getMessage();


}
?>