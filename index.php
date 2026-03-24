<?php
$leeftijd = 62;
$naam = "Abu Saebu";

$welkomtekst = "Welkom in de wereld van PHP, $naam!";
$startjaar = 2012;
$jaarnu = 2026;

// print een welkomstekst in een alinea
function sayHello() {
    echo "<p>hello today</p>";
}

//print een welkom met een naam
function sayHelloName($naam) {
    echo "<p>hello $naam today</p>";
}   


//returned een welkomstekst
function getWelcomeWithName($naam) {
    return "<p>hello $naam today</p>";
}

?>  
<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; }
        form { display: flex; flex-direction: column; gap: 15px; }
        input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .success { color: green; margin-bottom: 15px; }
    </style>
</head>
<body>
    <nav>
        <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="artikelnu.php">Artikel op nu.nl </a></li>
    <li><a href="formulier.php">Formulier </a></li>
    <li><a href="LeerlingenApp/">Leerlingen App </a></li>
    <li><a href="klantenwebsite/">Klanten Website </a></li>
    <li><a href="connectie/">Database Connectie</a></li>
    
        </ul>
    </nav>
<h1>
Homepagina van de PHP cursus bij het KW1C
</h1>  
<p>
Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a diam lectus. Sed sit amet ipsum mauris. Maecenas congue ligula ac quam viverra nec consectetur ante hendrerit. Donec et mollis dolor. Praesent et diam eget libero egestas mattis sit amet vitae augue. Nam tincidunt congue enim, ut porta lorem lacinia consectetur. Donec ut libero sed arcu vehicula ultricies a non tortor. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean ut gravida lorem.
</p>
<footer>
<a href="artikelnu.php">Artikel op nu.nl </a>
</footer>
</body>
</html>