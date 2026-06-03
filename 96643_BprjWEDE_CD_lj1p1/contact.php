<?php
$melding = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    if (isset($_POST['reset']))
    {
        // Als er op reset wordt geklikt, leeg de melding
        $melding = "<p> Vul onderstaand formulier in om hier je antwoorden te zien: </p>";
    }
    else if (isset($_POST['submit'])) 
    {
    // Hier kun je de formuliergegevens verwerken, bijvoorbeeld opslaan in een database of verzenden via e-mail
    $gender = $_POST['gender'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $day = $_POST['day'];
    $month = $_POST['month'];   
    $year = $_POST['year'];
    $favoritewebsite = $_POST['favoritewebsite'];

    $melding = "<h3>Bedankt $firstname, hier zijn je gegevens!</h3>
        <p><strong>Naam:</strong> $firstname $lastname</p>
        <p><strong>E-mail:</strong> $email</p>
        <p><strong>Geboorte datum:</strong> $day-$month-$year</p>
        <p><strong>favoriete website:</strong> $favoritewebsite</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="total-border">
        <h1>Dit is de Contact pagina</h1>
        <div class="top-section">
            <?php
            if ($melding)
            {
                echo $melding;
            } 
            else if (!$melding)
            {
            echo "<p> Vul het naast staande formulier in om hier je antwoorden te zien: </p>";
            }  
            ?>
        </div>
        <div class="contact-container">
        <h2 class="form-title">Contactformulier</h2>
            <form action="" method="post">
                <label class="label" for="gender">geslacht:</label>
                <select class="text" type="dropbox" id="gender" name="gender" required>
                    <option value="male">Man</option>
                    <option value="female">Vrouw</option>
                    <option value="confused">In de war</option>
                </select>

                <br><br>

                <label class="label" for="firstname">Voornaam:</label>
                <input class="text" type="text" id="firstname" name="firstname" required>
                <br>
                <label class="label"for="lastname">Achternaam:</label>
                <input class="text" type="text" id="lastname" name="lastname" required>
                
                <br><br>

                <label class="label" for="email">E-mail:</label>
                <input class="text" type="email" id="email" name="email" required>
                
                <br><br>

                <label class="label" for="date of birth">Geboortedatum:</label>
                <br><br>
                Dag: <input class="text" type="number" id="day" name="day" required>
                Maand: <input class="text" type="number" id="month" name="month" required>
                Jaar: <input class="text" type="number" id="year" name="year" required>

                <br><br>

                <label class="label" for="message">favoriete website:</label>
                <input class="text" type= "url" id="favoritewebsite" name="favoritewebsite">
                
                <br><br>

                <input class="button" type="submit" name="submit" value="Verzenden">
                <input class="button" type="submit" name="reset" value="Resetten" formnovalidate>
            </form>
        </div>
        <footer>
            <nav>
                <h3> Navigatie</h3>
                <ul>
                    <li><a href="index.php">Homepage</a></li>
                    <li><a href="projects.php">Projecten</a></li>
                    <li><a href="converter.php">Converter</a></li>
                    <li><a href="calculator.php">Calculator</a></li>
                </ul>
            </nav>
        </footer>
    </div>
</body>
