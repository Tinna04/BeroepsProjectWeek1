<?php
// We gebruiken één 'master-array'. 
// Elke groep (length, weight, currency) heeft een 'base' (basiseenheid)
// en alle 'units' hebben een 'factor' om naar die basis-eenheid te rekenen.
// Voorbeeld: 1 centimeter * 0.01 = 0.01 meter (de base).
    $conversions = 
    [
        'Valuta' => 
        [
            'base' => 'euro',
            'units' => 
            [
                'euro' => ['name' => 'Euro', 'factor' => 1],
                'kroon' => ['name' => 'Deense Kroon', 'factor' => 0.134], // 1 kroon = 0.134 euro
            ]
        ],
        'Lengte' => 
        [
            'base' => 'meter',
            'units' => 
            [
                'meter' => ['name' => 'Meter', 'factor' => 1],
                'centimeter' => ['name' => 'Centimeter', 'factor' => 0.01],
                'inch' => ['name' => 'Inch', 'factor' => 0.0254],
                'kilometer' => ['name' => 'Kilometer', 'factor' => 1000]
            ]
        ],
        'Gewicht' => 
        [
            'base' => 'kilogram',
            'units' => 
            [
                'kilogram' => ['name' => 'Kilogram', 'factor' => 1],
                'pond' => ['name' => 'Pond (lb)', 'factor' => 0.453592],
                'gram' => ['name' => 'Gram', 'factor' => 0.001]
            ]
        ]
    ];  

    function findUnitGroup($allConversions, $unitKey) 
    {
        foreach ($allConversions as $group => $groupData) 
        {
            if (isset($groupData['units'][$unitKey])) 
            {
                return $groupData;
            }
        }
        return null; // Eenheid niet gevonden
    }
    

  $result = ""; // Standaardwaarde voor het resultaat

    if (isset($_POST['reset'])) 
    {
    $_POST = []; // Hiermee verwijder je alle ingevulde waardes
    $result = ""; // Leeg resultaat
    }


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['convert'])) 
{
    $value = floatval($_POST['value']);
    $fromKey = $_POST['from'];
    $toKey = $_POST['to'];

    // Vind de groepen voor 'from' en 'to'
    $fromGroup = findUnitGroup($conversions, $fromKey);
    $toGroup = findUnitGroup($conversions, $toKey);

    // Check 1: Zijn beide eenheden wel geldig?
    if ($fromGroup === null || $toGroup === null) 
    {
        $result = "Fout: Een van de eenheden is niet gevonden.";
    } 
    // Check 2: Horen ze wel bij elkaar? (bv. 'Valuta' en 'Valuta')
    else if ($fromGroup['base'] !== $toGroup['base']) 
    {
        $result = "Ongeldige conversie: Je kunt geen eenheden uit verschillende groepen converteren (bv. valuta naar lengte).";
    }
    // Check 3: Zelfde eenheid (bv. 'euro' naar 'euro')
    else if ($fromKey === $toKey) 
    {
        $result = "$value " . $fromGroup['units'][$fromKey]['name'] . " = $value " . $toGroup['units'][$toKey]['name'] . ".";
    }
    else 
    {
        // Haal de data op
        $fromUnit = $fromGroup['units'][$fromKey];
        $toUnit = $toGroup['units'][$toKey];

        // 1. Reken de 'from' waarde om naar de basis-eenheid
        $valueInBase = $value * $fromUnit['factor'];

        // 2. Reken vanuit de basis-eenheid naar de 'to' waarde
        $convertedValue = $valueInBase / $toUnit['factor'];

        // Maak de resultaat-tekst
        $result = "$value " . $fromUnit['name'] . " = " . round($convertedValue, 2) . " " . $toUnit['name'] . ".";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Converter</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body id="converter-body">
        <div class="cb-top">
            <h1>Dit is de Converter pagina</h1>
            <p>Hier kun je 3 verschillende soorten groepen converten: "valuta, lengte & gewicht"</p>
        </div>
            <div class="converter-form">
                <form action="" method="post">
                    <label for="value">Waarde:</label>
                    <!-- used short if else notation -->
                    <input type="text" id="value" name="value" value="<?php echo isset($_POST['value']) ? htmlspecialchars($_POST['value']) : ''; ?>" required>

                    <label for="from">Van:</label>
                    <select id="from" name="from" required>
                        <?php
                        foreach ($conversions as $group) 
                        {
                            foreach ($group['units'] as $key => $unit) 
                            {
                                $selected = (isset($_POST['from']) && $_POST['from'] === $key) ? "selected" : "";
                                echo "<option value='$key' $selected>{$unit['name']}</option>";
                            }
                        }
                        ?>
                    </select>
                    
                    <label for="to">Naar:</label>
                    <select id="to" name="to" required>
                        <?php
                        foreach ($conversions as $group) 
                        {
                            foreach ($group['units'] as $key => $unit) 
                            {
                                $selected = (isset($_POST['to']) && $_POST['to'] === $key) ? "selected" : "";
                                echo "<option value='$key' $selected>{$unit['name']}</option>";
                            }
                        }
                        ?>
                    </select>

                    <br><br>
                    <textarea id="result" name="result" rows="4" cols="50" readonly><?php echo $result; ?></textarea>
                    <br><br>
                    <button type="submit" name="convert">Converteren</button>
                    <button type="submit" name="reset">Resetten</button>
                </form>
            </div>
        <footer>    
            <nav>
                <h3> Navigatie</h3>
                <ul>
                    <li><a href="index.php">Homepage</a></li>
                    <li><a href="projects.php">Projecten</a></li>
                    <li><a href="calculator.php">Calculator</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </footer>
    </body>
</html>