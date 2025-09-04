<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Sida 5 - Servervariabler</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <h1>Servervariabler i PHP</h1>
    <p>Denna sida visar information om servern och klienten genom att använda PHP:s $_SERVER-variabler.</p>

    <?php
    // Visa serverinformation
    echo "<h2>Serverinformation:</h2>";
    echo "<p>Serverns namn: " . $_SERVER['SERVER_NAME'] . "</p>";
    echo "<p>Din IP-adress: " . $_SERVER['REMOTE_ADDR'] . "</p>";
    echo "<p>Denna fils namn: " . $_SERVER['PHP_SELF'] . "</p>";
    echo "<p>Din port: " . $_SERVER['REMOTE_PORT'] . "</p>";
    echo "<p>Använd metod: " . $_SERVER['REQUEST_METHOD'] . "</p>";
    ?>

    <?php include 'footer.php'; ?>
</body>
</html> 