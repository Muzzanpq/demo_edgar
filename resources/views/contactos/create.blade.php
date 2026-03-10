<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear contacto</title>
</head>
<body>
    <h1>Nuevo contacto</h1>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('contactos.store') }}" method="POST">
        @csrf

        <label for="nombre">Nombre</label><br>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}"><br><br>

        <label for="correo">Correo</label><br>
        <input type="email" name="correo" id="correo" value="{{ old('correo') }}"><br><br>

        <label for="mensaje">Mensaje</label><br>
        <textarea name="mensaje" id="mensaje">{{ old('mensaje') }}</textarea><br><br>

        <button type="submit">Guardar</button>
    </form>

    <br>
    <a href="{{ route('contactos.index') }}">Volver</a>
</body>
</html>