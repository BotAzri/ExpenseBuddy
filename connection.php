<?php

$conn = mysqli_connect(
    "localhost",   // host - always localhost for XAMPP
    "root",        // username - default XAMPP username
    "",            // password - default XAMPP has no password
    "expensebuddy" // your database name
);

if (!$conn) {
    die("Connection failed. Check XAMPP is running.");
}

?>