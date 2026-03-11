<?php

$total = 0;
$nombres = array();
$matriculas = array();
$sexos = array();

function redirigir($mensaje)
{
    header('Location: ' . $_SERVER['PHP_SELF'] . '?msg=' . urlencode($mensaje));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['total']) && !isset($_POST['guardar'])) {
        $total = $_POST['total'];
        if ($total == '' || $total <= 0) {
            redirigir('Debes escribir un numero valido de estudiantes.');
        }
    }

    if (isset($_POST['guardar'])) {
        $total = $_POST['total'];
        for ($i = 0; $i < $total; $i++) {
            $nombres[$i] = $_POST['nombre' . $i];
            $matriculas[$i] = $_POST['matricula' . $i];
            $sexos[$i] = $_POST['sexo' . $i];
        }
    }
}

if (isset($_POST['total']) && $total == 0) {
    $total = $_POST['total'];
}
?>

<html>
<body>

    <?php if (isset($_GET['msg'])): ?>
        <p><strong><?php echo htmlspecialchars($_GET['msg']); ?></strong></p>
    <?php
endif; ?>

    <h1>Captura de Estudiantes</h1>

    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        Cuantos estudiantes son: <input type="text" name="total">
        <input type="submit" value="ok">
    </form>

    <?php if ($total > 0 && !isset($_POST['guardar'])): ?>

    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="hidden" name="total" value="<?php echo (int)$total; ?>">

        <?php for ($i = 0; $i < $total; $i++): ?>

            <p>estudiante en la lista numero <?php echo $i + 1; ?></p>
            Matricula: <input type="text" name="<?php echo 'matricula' . $i; ?>"> <br>
            Sexo hombre o mujer: <input type="text" name="<?php echo 'sexo' . $i; ?>"> <br>
            Nombre: <input type="text" name="<?php echo 'nombre' . $i; ?>"> <br>
            <br>

        <?php
    endfor; ?>

        <input type="submit" name="guardar" value="ver mujeres">
    </form>

    <?php
endif; ?>

    <?php if (isset($_POST['guardar'])): ?>

        <h2>Nombres de mujeres:</h2>

        <?php for ($i = 0; $i < $total; $i++): ?>
            <?php if (strtolower($sexos[$i]) == "mujer"): ?>
                <p><?php echo htmlspecialchars($nombres[$i]); ?></p>
            <?php
        endif; ?>
        <?php
    endfor; ?>

    <?php
endif; ?>

</body>
</html>