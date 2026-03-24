<?php
require "database.php";

if (isset($_GET["StudentID"])) {
    //echo $_GET["StudentID"];
    $query = "DELETE FROM Student WHERE StudentID =".$_GET["StudentID"];
    $connection->exec($query);
    header("Location: index.php");
}
  else {
    echo "Geen StudentID meegegeven";
  }
?>