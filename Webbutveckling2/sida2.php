<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Sida 2 - Arrayer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <h1>Hantering av Arrayer i PHP</h1>
    <p>Denna sida demonstrerar hur man kan arbeta med arrayer i PHP. 
       Här kan du mata in tre bondgårdsdjur och se olika array-operationer utföras.</p>

    <form method="post">
        <label for="animal1">Djur 1:</label><br>
        <input type="text" id="animal1" name="animal1"><br>
        <label for="animal2">Djur 2:</label><br>
        <input type="text" id="animal2" name="animal2"><br>
        <label for="animal3">Djur 3:</label><br>
        <input type="text" id="animal3" name="animal3"><br>
        <input type="submit" value="Hantera djur">
    </form>

    <?php
    // Hantera formulärdata
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Skapa array med de inmatade djuren
        $farmAnimals = array(
            $_POST['animal1'],
            $_POST['animal2'],
            $_POST['animal3']
        );

        // Skriv ut ursprunglig array
        echo "<p>Ursprunglig array:</p>";
        echo "<pre>";
        print_r($farmAnimals);
        echo "</pre>";

        // Ersätt tredje djuret med "Struts"
        $farmAnimals[2] = "Struts";

        // Lägg till "Alpacka" sist i arrayen
        array_push($farmAnimals, "Alpacka");

        // Ta bort första elementet
        array_shift($farmAnimals);

        // Skriv ut modifierad array
        echo "<p>Modifierad array:</p>";
        echo "<pre>";
        print_r($farmAnimals);
        echo "</pre>";

        // Skriv ut andra elementet (som nu är "Struts")
        echo "<p>Djuret på andra platsen är: " . $farmAnimals[1] . "</p>";
    }
    ?>

    <?php include 'footer.php'; ?>
</body>
</html> 