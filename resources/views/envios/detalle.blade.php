<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insumos del envío</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #444; padding: 10px 14px; text-align: center; }
        th { background: #f5f5f5; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <a href="{{ route('envios.index') }}">Volver al listado</a>
        <a href="{{ route('envios.detalle.pdf', $cabecera) }}" target="_blank">Descargar en PDF</a>
    </div>

    <h1 style="text-align:center; margin-top:18px;">Insumos del envío #{{ $cabecera->id_envio }}</h1>
    <p style="text-align:center;">
        Destino: {{ $cabecera->servicio->nombre ?? 'N/A' }} |
        Fecha de envío: {{ $fechaEnvio ? $fechaEnvio->format('d/m/Y') : 'Sin informar' }} |
        Fecha de pedido: {{ $fechaPedido ? $fechaPedido->format('d/m/Y') : 'Sin informar' }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Detalle</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @forelse($envios as $envio)
                <tr>
                    <td>{{ $envio->producto }}</td>
                    <td>{{ $envio->detalle }}</td>
                    <td>{{ $envio->cantidad }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No hay insumos asociados a este envío.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
