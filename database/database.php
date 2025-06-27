<?php

//Supports PDO and mysqli

$config = [
  'host' => 'localhost',
  'username' => 'root',
  'password' => '',
  'dbname' => 'repairsystem', // Ensure this matches your database name
];

//for PDO sa seeder
return $config;

//for mysqli productions
$mysqli = new mysqli(
    $config['host'],
    $config['username'],
    $config['password'],
    $config['dbname']
);

if ($mysqli->connect_error) {
  die("MySQLi Connection failed: " . $mysqli->connect_error);
}
