<?php

function capturar($cantidad) {
    $suma = array_sum($cantidad);
    $cantidad = count($cantidad);
    return $suma / $cantidad;
}

$cantidad = [10, 8, 9, 7, 6];
$promedio = capturar($cantidad);

echo "La cantidad de alumnos es: " . $cantidad;


($_SERVER['REQUEST_METHOD'] === 'POST'){
    $matricula = trim ($_POST['matricula'] ?? '');
    $nombre = trim ($_POST['nombre'] ?? '');
    $sexo = trim ($_POST['sexo'] ?? '');
}

($matricula === '' || $nombre === '' || $sexo === ''){
    echo "Error: Todos los campos son obligatorios";
}

$stmt = $conexion->prepare('INSERT INTO alumnos (matricula, nombre, sexo) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $matricula, $nombre, $sexo);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    echo "Alumno agregado correctamente";
} else {
    echo "Error al agregar el alumno";
}

?>