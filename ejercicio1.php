<?php
$numeros = [1, 2, 3, 4, 5];
$invertida = array_reverse($numeros);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1 - Lista Invertida</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <h1>Ejercicio 1: Lista Invertida</h1>
    </header>
    <div class="resultado">
        <p><strong>Lista original:</strong> <?= implode(", ", $numeros) ?></p>
        <p><strong>Lista invertida:</strong> <?= implode(", ", $invertida) ?></p>
    </div>
    <a href="index.php"><button>Volver al inicio</button></a>
</body>
</html>
