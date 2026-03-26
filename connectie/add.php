<?php
require "database.php"; 

//check of het formulier is verzonden via POST en of de benodigde gegevens zijn meegegeven
// check op een submit van het formulier en of de benodigde gegevens zijn meegegeven
if (isset($_POST["submit"])) {
    if (!empty($_POST["Voornaam"]) && !empty($_POST["Achternaam"])) {
    $query = "INSERT INTO Student (Voornaam, Achternaam) VALUES (?, ?)";
    $stmt = $connection->prepare($query);
    $stmt->execute([$_POST["Voornaam"], $_POST["Achternaam"]]);
    header("Location: index.php");
    }
    else 
    {
            echo "Beide velden moeten worden ingevuld.";
    }
}

echo "<h1>Nieuwe student toevoegen</h1>";
echo "<form method='post' action='add.php'>";
echo "<label for='Voornaam'>Voornaam:</label>";
echo "<input type='text' id='Voornaam' name='Voornaam' ><br><br>";
echo "<label for='Achternaam'>Achternaam:</label>";
echo "<input type='text' id='Achternaam' name='Achternaam' ><br><br>";
echo "<input type='submit' name='submit' value='Toevoegen'>";
echo "</form>";

?>
