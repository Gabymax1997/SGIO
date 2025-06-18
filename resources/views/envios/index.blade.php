<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Envíos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        a {
            display: inline-block;
            margin: 10px 0;
            text-decoration: none;
            color: #007BFF;
        }

        a:hover {
            text-decoration: underline;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 0 auto;
        }

        th, td {
            border: 1px solid #444;
            padding: 10px 14px;
            text-align: center;
        }

        th {
            background-color: #f5f5f5;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin: 10px auto;
            width: 80%;
            text-align: center;
            border-radius: 5px;
        }

        .button-recibido {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1em;
        }

        .add-link {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div style="text-align:center;">
        <a href="{{ url('/') }}">🏠 Volver a Inicio</a>
        |
        <a href="{{ route('envios.create') }}">📦 Agregar nuevo envío</a>
    </div>

    <h1 style="text-align:center;">Listado de Envíos</h1>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Detalle</th>
                <th>Cantidad</th>
                <th>Fecha</th>
                <th>Centro de Salud</th>
                <th>Recibido</th>
            </tr>
        </thead>
        <tbody>
            @forelse($envios as $envio)
                <tr>
                    <td>{{ ucfirst($envio->producto) }}</td>
                    <td>{{ $envio->detalle }}</td>
                    <td>{{ $envio->cantidad }}</td>
                    <td>{{ \Carbon\Carbon::parse($envio->fecha_envio)->format('d/m/Y H:i') }}</td>
                    <td>{{ $envio->servicio->nombre ?? 'N/A' }}</td>
                    <td>
                        <form method="POST" action="{{ route('envios.toggleRecibido', $envio->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="button-recibido" title="Cambiar estado">
                                {{ $envio->recibido === 1 ? '✅ Sí' : '❌ No' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">No hay envíos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="text-align:center; margin-top: 20px;">
        {{ $envios->links() }}
    </div>

</body>
</html>
