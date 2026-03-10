<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de contacto</title>
</head>
<body>
    <h1>Formulario de contacto</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('recibe-formulario') }}" method="POST">
        @csrf

        <label for="nombre">Nombre</label><br>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}"><br><br>

        <label for="correo">Correo electronico</label><br>
        <input type="email" name="correo" id="correo" value="{{ old('correo') }}"><br><br>

        <label for="mensaje">Mensaje</label><br>
        <textarea name="mensaje" id="mensaje">{{ old('mensaje') }}</textarea><br><br>

        <button type="submit">Guardar</button>
    </form>
</body>
</html>