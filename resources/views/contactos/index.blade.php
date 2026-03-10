<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de contactos</title>
</head>
<body>
    <h1>Lista de contactos</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('contactos.create') }}">Nuevo contacto</a>

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Mensaje</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contactos as $contacto)
                <tr>
                    <td>{{ $contacto->id }}</td>
                    <td>{{ $contacto->nombre }}</td>
                    <td>{{ $contacto->correo }}</td>
                    <td>{{ $contacto->mensaje }}</td>
                    <td>
                        <a href="{{ route('contactos.show', $contacto->id) }}">Ver</a>
                        <a href="{{ route('contactos.edit', $contacto->id) }}">Editar</a>

                        <form action="{{ route('contactos.destroy', $contacto->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este contacto?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay contactos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>