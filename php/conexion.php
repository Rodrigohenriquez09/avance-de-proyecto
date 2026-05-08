<?php
   $host = "localhost";
   $user = "root";
   $PASSWORD = "";
   $dbname = "dontono_db";
   $conn = new mysqli($host, $user, $PASSWORD, $dbname);


   if ($conn->connect_error) {
      die("Error de conexion". $conn->connect_error);
   }

   $conn->set_charset("utf8mb4");
   
?>

