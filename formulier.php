<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulier</title>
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
    <h1>Formulier</h1>
    <form method="get" action="verzend.php">
        <input type="text" name="name" placeholder="Naam" >
        <input type="text" name="email" placeholder="Email" >
        <button type="submit">Versturen</button>
    </form>
</body>
</html> 