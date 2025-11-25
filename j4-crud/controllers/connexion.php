<?php
$host = "localhost";
$port = "8888";
$dbname = "sqlintro";
$connexionString = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";

$user = "root";
$password = "root";

$db = new PDO(
    $connexionString,
    $user,
    $password
);