<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php    
    echo "<h1>About</h1>";

    $indexedArray = ["Lorem ipsum dolor sit amet.","Lorem ipsum dolor sit amet, consectetur adipisicing.","Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam, iusto."];

    foreach($indexedArray as $lorem){
        echo "<p>$lorem</p>";
    };

    ?>
      <ul>
        <li><a href="/index.html">Iet uz homepage</a></li>
        <li><a href="/about.php">Iet uz about</a></li>
    </ul>
        
</body>
</html>