<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Sida 1 - Stränghantering</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <h1>Stränghantering i PHP</h1>
    <p>Denna sida demonstrerar olika sätt att hantera strängar i PHP. 
       Här kan du mata in ett namn och se olika strängoperationer utföras på det.</p>
    
    <?php
    // Skriver ut text med PHP
    echo "<p>Denna text är genererad med utskriftskommandot i PHP</p>";

    // Hantera formulärdata
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $strName = !empty($_POST['name']) ? $_POST['name'] : "Filip Andersson"; 
        
        echo "<p>Hej " . $strName . "</p>";
        echo "<p>Baklänges: " . strrev($strName) . "</p>";
        echo "<p>Gemener: " . strtolower($strName) . "</p>";
        echo "<p>Versaler: " . strtoupper($strName) . "</p>";
        echo "<p>Antal tecken: " . strlen($strName) . "</p>";
    }
    ?>

    <form method="post">
        <label for="name">Ange ditt namn:</label><br>
        <input type="text" id="name" name="name"><br>
        <input type="submit" value="Skicka">
    </form>

    <?php include 'footer.php'; ?>
</body>
</html> 