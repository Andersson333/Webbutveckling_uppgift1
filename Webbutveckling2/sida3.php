<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Sida 3 - Loopar och Villkor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <h1>Loopar och Villkorssatser i PHP</h1>
    <p>Denna sida demonstrerar användning av loopar och villkorssatser i PHP. 
       Skriv in några ord separerade med mellanslag och ett sökord för att se hur många gånger sökordet förekommer.</p>

    <form method="post">
        <label for="words">Skriv in ord (separera med mellanslag):</label><br>
        <input type="text" id="words" name="words" size="50"><br>
        <label for="search">Sökord:</label><br>
        <input type="text" id="search" name="search"><br>
        <input type="submit" value="Sök">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Skapa array av orden
        $words = explode(" ", $_POST['words']);
        $searchWord = $_POST['search'];
        
        // Skriv ut arrayen
        echo "<pre>";
        print_r($words);
        echo "</pre>";

        // Sök efter ordet och räkna förekomster
        $count = 0;
        $positions = array();
        
        foreach ($words as $index => $word) {
            if ($word == $searchWord) {
                $count++;
                $positions[] = $index + 1; // +1 för att visa mänsklig numrering
            }
        }

        // Skriv ut resultatet
        if ($count > 0) {
            echo "<p>Ordet " . $searchWord . " finns på plats: " . implode(" ", $positions) . "</p>";
            echo "<p>Ordet " . $searchWord . " hittades " . $count . " gånger</p>";
        } else {
            echo "<p>Ordet " . $searchWord . " hittades inte i texten.</p>";
        }
    }
    ?>

    <?php include 'footer.php'; ?>
</body>
</html> 