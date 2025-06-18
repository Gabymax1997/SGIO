<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Servicios</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #444;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #ddd;
        }
        .btn-home {
            display: block;
            width: 150px;
            margin: 20px auto;
            padding: 10px 0;
            text-align: center;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-family: Arial, sans-serif;
        }
        .btn-home:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1 style="text-align:center;">Listado de Servicios</h1>

    <a href="{{ url('/') }}" class="btn-home">Volver a Página Principal</a>


    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Director</th>
                <th>Localidad</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($servicios as $servicio)
            <tr>
                <td>{{ $servicio->nombre }}</td>
                <td>{{ $servicio->director }}</td>
                <td>{{ $servicio->localidad }}</td>
                <td>
                    <a href="{{ route('servicios.stock', ['id_servicios' => $servicio->id_servicios]) }}">
                        Ver Stock
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
