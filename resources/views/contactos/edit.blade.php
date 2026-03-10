<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar contacto</title>
</head>
<body>
    <h1>Editar contacto</h1>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('contactos.update', $contacto->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nombre">Nombre</label><br>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $contacto->nombre) }}"><br><br>

        <label for="correo">Correo</label><br>
        <input type="email" name="correo" id="correo" value="{{ old('correo', $contacto->correo) }}"><br><br>

        <label for="mensaje">Mensaje</label><br>
        <textarea name="mensaje" id="mensaje">{{ old('mensaje', $contacto->mensaje) }}</textarea><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('contactos.index') }}">Volver</a>
</body>
</html>