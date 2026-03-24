<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studenten beheer</title>
<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
</head>
<body>
    <h1> Beheer studenten</h1>
<?php
    require "database.php";

    //variabele $connection is nu beschikbaar vanuit database.php

$sql = "SELECT * FROM Student ORDER BY Achternaam ASC";
$result = $connection->query($sql);
echo "<table>";
echo "<tr><th>StudentID</th><th>Voornaam</th><th>Achternaam</th><th>Acties</th></tr>";
foreach ($result as $student) {
    echo "<tr><td>" . $student["StudentID"] . "</td><td>" . $student["Voornaam"] . "</td><td>" . $student["Achternaam"] . "</td><td><a href='delete.php?StudentID=".$student["StudentID"]."'>Verwijder</a></td></tr>";
}
echo "</table>";

?>

</body> 
</html>