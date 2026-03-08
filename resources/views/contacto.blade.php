<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
</head>
<body>
    <h1>Formulario de contacto</h1>
    <form action="recibe-formulario" method="POST">
        <label for="name">Nombre</label>
        <input type="text" id="name" name="name">

        <label for="email">Correo electornico</label>
        <input type="text" id="email" name="email">

        <label for="message">Mensaje</label>
        <textarea name="message" id="message" rows="4" cols="50"></textarea>

        <input type="submit" value="Enviar">
    </form>
</body>
</html>