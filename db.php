<?php

$host = 'localhost';
$db_name = 'пункт выдачи заказов';
$username = 'root'; 
$password = '';     

try {
   
    $db = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    die("Ошибка подключения к phpMyAdmin: " . $e->getMessage());
}
?>