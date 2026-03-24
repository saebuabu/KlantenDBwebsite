<?php

//var_dump($_POST);
$name = $_POST["name"];
$email = $_POST["email"];

if (empty($name) || empty($email)) {
    echo "<p class='success'>Vul alle velden in!<a href='index.php'> Terug naar het formulier</a></p>";
} else {
    echo "<p class='success'> Je hebt het formulier goed ingevuld</p>";
}
