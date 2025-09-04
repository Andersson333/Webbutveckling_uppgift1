<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Sida 6 - Resultat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <h1>Mottagen Data</h1>
    <p>Här visas den data som skickades från formulären.</p>

    <?php
    // Kontrollera om data skickats via GET-metoden
    if ($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET)) {
        // Säker utskrift av GET-data med htmlspecialchars för att förhindra XSS
        echo "<h2>Data mottagen via GET:</h2>";
        echo "<p>Namn: " . htmlspecialchars($_GET['name']) . "</p>";
        echo "<p>Telefon: " . htmlspecialchars($_GET['phone']) . "</p>";
    }
    
    // Kontrollera om data skickats via POST-metoden
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {
        // Säker utskrift av POST-data med htmlspecialchars för att förhindra XSS
        echo "<h2>Data mottagen via POST:</h2>";
        echo "<p>Namn: " . htmlspecialchars($_POST['name']) . "</p>";
        echo "<p>Telefon: " . htmlspecialchars($_POST['phone']) . "</p>";
    }
    ?>

    <p><a href="sida6.html">Tillbaka till formulären</a></p>

    <?php include 'footer.php'; ?>
</body>
</html> 