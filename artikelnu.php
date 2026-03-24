<?php
$datumvandaag = "vrijdag 13 februari 2026";
$urlfoto = "https://images.nu.nl/m/piexseza06xs_wd854/0/731/8255/4644/politie-bestempelt-vrouw-ten-onrechte-als-verdachte-en-verspreidt-haar-foto.jpg";
?>

<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<p class"koptekst">
<?php
echo "$datumvandaag | Het laatste nieuws het eerst op NU.nl";
?>
</p>
<div>
    <img src="<?php echo $urlfoto; ?>" alt="foto van een vrouw die ten onrechte als verdachte is bestempeld door de politie">
</div>
</body>
</html>