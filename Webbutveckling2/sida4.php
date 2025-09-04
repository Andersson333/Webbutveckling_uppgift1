<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Sida 4 - Funktioner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <h1>Funktioner i PHP</h1>
    <p>Denna sida demonstrerar användning av funktioner i PHP. 
       Här kan du mata in längd och bredd för en rektangel och få både omkrets och area beräknad.</p>

    <?php
    // Funktion som beräknar area av en rektangel
    // @param float $length - Rektangelns längd
    // @param float $width - Rektangelns bredd
    // @return float - Arean av rektangeln
    function calculateArea($length, $width) {
        return $length * $width;
    }

    // Funktion som beräknar och skriver ut både omkrets och area
    // @param float $length - Rektangelns längd
    // @param float $width - Rektangelns bredd
    // @return void
    function calculateCircumference($length, $width) {
        $circumference = 2 * ($length + $width);
        $area = calculateArea($length, $width);
        
        echo "<p>Omkrets: " . $circumference . " enheter</p>";
        echo "<p>Area: " . $area . " kvadratenheter</p>";
    }

    // Hantera formulärdata
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $length = floatval($_POST['length']);
        $width = floatval($_POST['width']);
        
        if ($length > 0 && $width > 0) {
            calculateCircumference($length, $width);
        } else {
            echo "<p>Vänligen ange positiva värden för längd och bredd.</p>";
        }
    }
    ?>

    <form method="post">
        <label for="length">Längd:</label><br>
        <input type="number" step="0.1" id="length" name="length" required><br>
        <label for="width">Bredd:</label><br>
        <input type="number" step="0.1" id="width" name="width" required><br>
        <input type="submit" value="Beräkna">
    </form>

    <?php include 'footer.php'; ?>
</body>
</html> 