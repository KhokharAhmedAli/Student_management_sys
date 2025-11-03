<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>



CREATE DATABASE student_db;

USE student_db;

CREATE TABLE students (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  course VARCHAR(50) NOT NULL
);
