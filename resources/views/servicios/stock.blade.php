<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Stock de {{ $servicio->nombre }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h1 {
            text-align: center;
        }
        ul {
            list-style-type: none;
            padding-left: 0;
        }
        li {
            background: #f2f2f2;
            margin: 5px 0;
            padding: 10px;
            border-radius: 4px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007BFF;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Stock de {{ $servicio->nombre }}</h1>

    @if ($stock->isEmpty())
        <p>No hay stock disponible.</p>
    @else
        <ul>
            @foreach ($stock as $item)
                <li>{{ $item->producto }}: {{ $item->total }}</li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('servicios.index') }}">← Volver al listado de servicios</a>
</body>
</html>
