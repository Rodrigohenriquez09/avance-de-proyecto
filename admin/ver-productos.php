<?php 
session_start(); 

//SOLO ADMIN 
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') { 
header("Location: ../index.php"); 
exit(); 
} 
?> 