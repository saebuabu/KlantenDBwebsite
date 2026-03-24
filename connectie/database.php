<?php

$host = "db"; //localhost
$dbname = "workshopDb"; //database naam in de linkerkolom van phpmyadmin
$username = "root"; //root
$password = "MYSQL_ROOT_PASSWORD"; // in xampp is het leeg ""

try {
    $connection = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Databaseverbinding mislukt: " . $e->getMessage());
}
//echo "Databaseverbinding succesvol!";
?>