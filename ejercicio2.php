<?php
$numeros = [1, 2, 3, 4, 5, 6, 7, 8];
$suma = 0;
foreach ($numeros as $n) {
    if ($n % 2 == 0) {
        $suma += $n;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 - Suma de Pares</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <h1>Ejercicio 2: Suma de Números Pares</h1>
    </header>
    <div class="resultado">
        <p><strong>Array:</strong> <?= implode(", ", $numeros) ?></p>
        <p><strong>Suma de números pares:</strong> <?= $suma ?></p>
    </div>
    <a href="index.php"><button>Volver al inicio</button></a>
</body>
</html>
