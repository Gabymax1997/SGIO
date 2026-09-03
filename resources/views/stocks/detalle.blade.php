<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de la carga</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
        h1 { text-align: center; color: #2c3e50; }
        .datos-carga, table { width: 90%; margin: 20px auto; background: white; }
        .datos-carga { padding: 16px; box-sizing: border-box; }
        .datos-carga p { margin: 8px 0; }
        table { border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: center; }
        th { background: #2c3e50; color: white; }
        .acciones { width: 90%; margin: 20px auto; }
        a { color: #007bff; text-decoration: none; }
        button { background: #dc3545; color: white; border: none; padding: 7px 12px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="acciones">
        <a href="{{ route('stocks.index') }}">Volver al Stock</a>
    </div>

    <h1>Detalles de la carga #{{ $stock->id_stock_cabecera ?? $stock->stock_id }}</h1>

    <div class="datos-carga">
        <p><strong>Proveedor:</strong> {{ $stock->nombre ?? 'Sin nombre' }}</p>
        <p><strong>CUIT:</strong> {{ $stock->cuit ?? '-' }}</p>
        <p><strong>Fecha de ingreso:</strong> {{ $stock->fecha ? \Carbon\Carbon::parse($stock->fecha)->format('d/m/Y') : '-' }}</p>
        <p><strong>Observaciones:</strong> {{ $stock->observaciones ?? 'Sin observaciones' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Especialidad</th>
                <th>Detalle</th>
                <th>Cantidad</th>
                <th>Fecha de vencimiento</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stocks as $item)
                <tr>
                    <td>{{ $item->producto }}</td>
                    <td>{{ $item->especialidad ?? 'Sin especialidad' }}</td>
                    <td>{{ $item->detalle ?? 'Sin detalle' }}</td>
                    <td>{{ $item->cantidad }}</td>
                    <td>{{ $item->fecha_vencimiento ? \Carbon\Carbon::parse($item->fecha_vencimiento)->format('d/m/Y') : '-' }}</td>
                    <td>
                        <form action="{{ route('stocks.destroy', $item->stock_id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este insumo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay insumos asociados a esta carga.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
