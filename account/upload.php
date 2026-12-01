<?php

session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "forumprojekt";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Hiba a kapcsolódáskor: " . $conn->connect_error);
}
$success = "success";
$error = "error";


$uploadDir = "";
$fileName = basename($_FILES['fileUpload']['name']);
$uploadFile = $uploadDir . $fileName;

if(move_uploaded_file($_FILES['fileUpload']['tmp_name'], $uploadFile)){
    echo "!!\n";
} else {
    echo "??\n";
}

$insertquery = "INSERT INTO filenev(fileName, username) VALUES('$fileName', 'p')";

$iquery = mysqli_query($conn, $insertquery);
?>