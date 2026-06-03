<?php

// Variabelen voor de inputwaarden van de gebruiker
$num1 = ""; 
$num2 = "";
// Array om de resultaten van de berekeningen in op te slaan
$results = []; 
// Variabele om straks alle resultaten als 1 string te tonen in de HTML
$result = "";  

// Controleer of het formulier is verzonden via de 'submit'-knop
if (isset($_POST['submit'])) 
{
    // Haal de ingevoerde getallen op uit het formulier
    $num1 = $_POST['number1'];
    $num2 = $_POST['number2'];

    // Controleer of beide invoeren numeriek zijn
    if (is_numeric($num1) && is_numeric($num2)) 
    {   
        // Controleer of er minstens één operator is aangeklikt
        if (!empty($_POST['operator'])) 
        {   
            // Loop door alle gekozen operators (om meerdere tegelijk te ondersteunen)
            foreach ($_POST['operator'] as $operation)
            {   
                // Kies de juiste berekening op basis van de operator
                switch ($operation) 
                {
                    case '+':   // Optellen
                        $results[] = "$num1 + $num2 = " . ($num1 + $num2);
                        break;
                    case '-':   // Aftrekken
                        $results[] = "$num1 - $num2 = " . ($num1 - $num2);
                        break;
                    case '*':   // Vermenigvuldigen
                        $results[] = "$num1 * $num2 = " . ($num1 * $num2);
                        break;
                    case '/':   // Delen (extra check om deling door 0 te vermijden)
                        $results[] = ($num2 == 0)
                            ? "Delen door 0 kan niet!"
                            : "$num1 / $num2 = " . ($num1 / $num2);
                        break;
                    case '^':   // Machtsverheffen
                        $results[] = "$num1 ^ $num2 = " . pow($num1, $num2);
                        break;
                    case '√':   // Wortel trekken (alleen toegestaan bij positieve getallen)
                        $results[] = ($num1 < 0)
                            ? "Geen wortel van negatief getal!"
                            : "√$num1 = " . sqrt($num1);
                        break;
                    default:    // Voor het geval een onbekende operator binnenkomt
                        $results[] = "Onbekende operatie";
                }
            }
        }   else 
            {   
                // Geen operator geselecteerd
                $results[] = "Kies minstens één operatie";
            }
     }   else 
        {   
            // De ingevoerde waarden zijn geen nummers
            $results[] = "Voer alleen numerieke waarden in";
        }

    // maak er één string van om te tonen in de HTML
    $result = implode("<br>", $results);
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Calculator++</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body id="calc-body">
        <h1>Calculator++</h1>
        <!--Content calculator!-->
        <div class="container">
            <form action="" method="post">
                <div class="top-part">
                <?php if (isset($result)) echo $result; ?>
                </div>
                <div class="bottom-part">   
                    <input class="text" type="text" name="number1" placeholder=" nummer 1" value="<?php if (isset($num1)) echo $num1; ?>" required>
                        
                    <input class="operator" type="checkbox" value="+" name="operator[]" <?php if(isset($operation) && $operation=='+') echo 'checked'; ?>>Plus
                    <input class="operator" type="checkbox" value="-" name="operator[]"<?php if(isset($operation) && $operation=='-') echo 'checked'; ?>>Min
                    <input class="operator" type="checkbox" value="*" name="operator[]" <?php if(isset($operation) && $operation=='*') echo 'checked'; ?>>Keer
                    <input class="operator" type="checkbox" value="/" name="operator[]" <?php if(isset($operation) && $operation=='/') echo 'checked'; ?>>Deel
                    <input class="operator" type="checkbox" value="^" name="operator[]" <?php if(isset($operation) && $operation=='^') echo 'checked'; ?>>Machten
                    <input class="operator" type="checkbox" value="√" name="operator[]" <?php if(isset($operation) && $operation=='√') echo 'checked'; ?>>Wortel

                    <br />

                    <input class="text" type ="text" name="number2" placeholder=" nummer 2" value="<?php if (isset($num2)) echo $num2; ?>" required>

                    <br />
                           
                    <button class="button" type="submit" name="submit" value="Calculate">Berekenen</button>
                    <button class="button" type="submit" name="reset" value="Reset">Reset</button>
                </div>
                
            </form>     
        </div>
        <footer>    
            <nav>
                <h3> Navigatie</h3>
                <ul>
                    <li><a href="index.php">Homepage</a></li>
                    <li><a href="projects.php">Projecten</a></li>
                    <li><a href="converter.php">Converter</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </footer> 
    </body>
</html>