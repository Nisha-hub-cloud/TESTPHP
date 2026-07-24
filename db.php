<?php
$servername="localhost";
$username="root";
$password="";
$dbname="db_php";
     $conn= new mysqli($servername,$username,$password,$dbname); 
     if ($conn->connect_error) {
        echo "database is conneted...";
     }
//      } else {
//     echo "Database is connected successfully.";
// }  
?>