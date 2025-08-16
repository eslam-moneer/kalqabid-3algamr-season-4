<?php 
$conn = mysqli_connect('localhost', 'root', 'root', 'eslam');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Successfully connected to the database<br>";
}