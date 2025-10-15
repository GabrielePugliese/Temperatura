<?php
    $gradi = isset($_POST["gradi"]) ? $_POST["gradi"] : "";
    $gradiConvertiti = "";
    $gPartenza = isset($_POST["grandezza"]) ? $_POST["grandezza"] : "";
    $gArrivo = isset($_POST["grandezza2"]) ? $_POST["grandezza2"] : "";

    if($gPartenza == "fahrenheit" && $gArrivo == "celsius") {
        $gradiConvertiti = ($gradi - 32) * 5/9;
    } else if($gPartenza == "fahrenheit" && $gArrivo == "kelvin"){
        $gradiConvertiti = ($gradi - 32) * 5/9 + 273.15;
    } else if($gPartenza == "kelvin" && $gArrivo == "celsius"){
        $gradiConvertiti = $gradi - 273.15;
    } else if($gPartenza == "kelvin" && $gArrivo == "fahrenheit") {
        $gradiConvertiti = ($gradi - 273.15) * 9/5 + 32;
    } else if($gPartenza == "celsius" && $gArrivo == "fahrenheit"){
        $gradiConvertiti = ($gradi - 9/5) + 32;
    } else if($gPartenza == "celsius" && $gArrivo == "kelvin"){
        $gradiConvertiti = $gradi + 273.15;
    }

    $ip = $_SERVER["REMOTE_ADDR"];
    date_default_timezone_set("Europe/Rome");
    $data = date_create();
    $dataFormattata = date_format($data, "d/m/Y - H:i:s");

    $file = fopen("log.txt", "a");
    fwrite($file, "[LOG] - [$dataFormattata] - $ip - From $gPartenza to $gArrivo - $gradi $gPartenza - $gradiConvertiti $gArrivo\n");
    fclose($file);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>convertitore_di_temperature</title>
</head>
<body>
    <form action="index.php" method="post">
        <h1>CONVERTITORE DI TEMPERATURE</h1>
        <label>Gradi da convertire:</label>
        <input type="number" name="gradi">
        <br>
        <label>Grandezza di partenza:</label>
        <select name="grandezza">
            <option value="celsius">Celsius</option>
            <option value="fahrenheit">Fahrenheit</option>
            <option value="kelvin">Kelvin</option>
        </select>
        <br>
        <label>Grandezza di arrivo:</label>
        <select name="grandezza2">
            <option value="celsius">Celsius</option>
            <option value="fahrenheit">Fahrenheit</option>
            <option value="kelvin">Kelvin</option>
        </select>
        <br><br>
        <input type="submit" value="CONVERTI">
        <br><br><br>
        <div>
            <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if($gPartenza == $gArrivo){
                        echo "I gradi che hai inserito in partenza sono già in " . $gPartenza;
                    } else {
                        echo $gradi . " gradi " . $gPartenza . " sono " . $gradiConvertiti . " gradi " . $gArrivo;
                    }
                }
            ?>
        </div>
    </form>
</body>
</html>