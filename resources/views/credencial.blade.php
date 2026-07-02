<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Credencial</title>
</head>
<body>
    <h1>{{ $competidor->nombre_completo }}</h1>
    <p>Categoría: {{ $competidor->categoria->nombre ?? '-' }}</p>
    <p>Academia: {{ $competidor->institucion->nombre ?? '-' }}</p>
    <img src="data:image/png;base64,{{ base64_encode(file_get_contents(storage_path('app/public/'.$competidor->qr_imagen_path))) }}" alt="QR">
    <p>UUID: {{ $competidor->qr_uuid }}</p>
</body>
</html>
