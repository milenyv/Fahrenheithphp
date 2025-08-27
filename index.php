<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Temperatura</title>
    <link rel="stylesheet" href="conversor.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Conversor de Celsius para Fahrenheit</h2>

        <form method="post">
            <label>Temperatura em Celsius (°C):</label>
            <input type="number" step="0.01" name="celsius" required>

            <button type="submit">Converter</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $celsius = (float) $_POST["celsius"];
            $fahrenheit = ($celsius * 9/5) + 32;

            echo "<div class='resultado'>";
            echo "<h3>Resultado:</h3>";
            echo "Temperatura em Celsius: <strong>" . number_format($celsius, 2, ',', '.') . " °C</strong><br>";
            echo "Temperatura em Fahrenheit: <strong>" . number_format($fahrenheit, 2, ',', '.') . " °F</strong><br>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
