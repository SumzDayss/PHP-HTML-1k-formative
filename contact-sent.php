<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Šie ir jūsu aizpildītie dati:</h1>
    <p>
    <?php
    echo "Lietotāja vārds: " . ($_POST["name"]) . "<br>";
    echo "Lietotāja e-pasts: " . ($_POST["email"]) . "<br>";
    echo "Lietotāja atziņa: " . ($_POST["feedback"]) . "<br>";

    ?>
    </p>
<div>
    <a href="/contact.html">Iet atpakaļ uz websiti<e/a>
</div>
</body>
</html>