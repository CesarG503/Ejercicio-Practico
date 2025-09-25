<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Formulario de Contacto</h1>
    <form action="" method="post">
        <label for="email">Correo electrónico:</label><br>
        <input type="text" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"><br><br>

        <label for="telefono">Número de teléfono:</label><br>
        <input type="text" id="telefono" name="telefono" value="<?php echo isset($telefono) ? htmlspecialchars($telefono) : ''; ?>"><br><br>

        <label for="dui">Número de DUI:</label><br>
        <input type="text" id="dui" name="dui" value="<?php echo isset($dui) ? htmlspecialchars($dui) : ''; ?>"><br><br>

        <input type="submit" value="Enviar">
    </form>

    <?php
        if (isset($errores)) {
            echo $errores;
        }
        if (isset($mensaje)) {
            echo $mensaje;
        }
    ?>

</body>
</html>