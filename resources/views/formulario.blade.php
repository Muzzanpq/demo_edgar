<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>
    <h2>Formulario</h2>

    @if(session('success'))
        <div style = "padding:10px background:#d4edda; border:1px solid #c3e6cb; margin-bottom:10px" >
            {{ session('success') }}
        </div>
@endif
    @if(seccion('success'))
    <div style = "padding:10px background:#d4edda; border:1px solid #c3e6cb; margin-bottom:10px">
        
    </div>
    
    </body>
</html>