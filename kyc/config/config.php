<?php
$host = "localhost";
$db_user = "u645762023_kyc"; 
$db_pass = "tW!8h1eOi&1P"; 
$db_name = "u645762023_kyc";


$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
