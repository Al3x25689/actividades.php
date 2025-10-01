<?php
$cadena = "programacion en php";
$frecuencia = [];
for ($i = 0; $i < strlen($cadena); $i++) {
    $char = $cadena[$i];
    if ($char != " ") {
        if (!isset($frecuencia[$char])) {
            $frecuencia[$char] = 0;
        }
        $frecuencia[$char]++;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 - Frecuencia de Caracteres</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <h1>Ejercicio 3: Frecuencia de Caracteres</h1>
    </header>
    <div class="resultado">
        <p><strong>Cadena:</strong> <?= $cadena ?></p>
        <p><strong>Frecuencia de caracteres:</strong></p>
        <ul>
            <?php foreach ($frecuencia as $char => $count): ?>
                <li><?= $char ?> → <?= $count ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <a href="index.php"><button>Volver al inicio</button></a>
</body>
</html>
