<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver contacto</title>
</head>
<body>
    <h1>Detalle del contacto</h1>

    <p><strong>ID:</strong> {{ $contacto->id }}</p>
    <p><strong>Nombre:</strong> {{ $contacto->nombre }}</p>
    <p><strong>Correo:</strong> {{ $contacto->correo }}</p>
    <p><strong>Mensaje:</strong> {{ $contacto->mensaje }}</p>

    <a href="{{ route('contactos.index') }}">Volver</a>
    <a href="{{ route('contactos.edit', $contacto->id) }}">Editar</a>
</body>
</html>