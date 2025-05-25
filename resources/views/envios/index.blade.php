<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Envíos</title>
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
            background-color: #eee;
        }
    </style>
</head>
<body>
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
                    <td>{{ $envio->producto }}</td>
                    <td>{{ $envio->detalle }}</td>
                    <td>{{ $envio->cantidad }}</td>
                    <td>{{ $envio->fecha_envio }}</td>
                    <td>{{ $envio->destino }}</td>
                    
                    <td>
                    <form method="POST" action="{{ route('envios.toggleRecibido', $envio->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit">
                            {{ $envio->recibido === 1 ? '✅ Sí' : '❌ No' }}
                        </button>
                    </form>
                </td>
            
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No hay envíos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="text-align:center;">
        {{ $envios->links() }}
    </div>
</body>
</html>
<div style="text-align:center; margin: 20px;">
    <a href="{{ route('envios.create') }}">Agregar nuevo envío</a>
</div>
