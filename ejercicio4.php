<?php
$filas = 5;
$piramide = "";

for ($i = 1; $i <= $filas; $i++) {
    $piramide .= str_repeat(" ", $filas - $i);
    $piramide .= str_repeat("*", 2 * $i - 1);
    $piramide .= "\n";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4 - Pirámide</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <h1>Ejercicio 4: Pirámide de Asteriscos</h1>
    </header>
    <div class="resultado">
        <pre><?= $piramide ?></pre>
    </div>
    <a href="index.php"><button>Volver al inicio</button></a>
</body>
</html>
