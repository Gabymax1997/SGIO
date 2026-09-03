<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Stock de {{ $servicio->nombre }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 12px; }
        h1 { color: #111827; margin-bottom: 6px; }
        .datos { margin-bottom: 22px; }
        .datos p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1f4e79; color: #fff; text-align: left; }
        th, td { border: 1px solid #d1d5db; padding: 8px; }
        .cantidad { text-align: right; }
        .stock-minimo { background: #fee2e2; color: #991b1b; }
        .resumen { margin-top: 22px; padding: 12px; background: #f3f4f6; }
        .vacio { padding: 12px; border: 1px solid #d1d5db; }
    </style>
</head>
<body>
    <h1>Stock del servicio</h1>
    <div class="datos">
        <p><strong>Servicio:</strong> {{ $servicio->nombre }}</p>
        <p><strong>Director/a:</strong> {{ $servicio->director ?? 'No especificado' }}</p>
        <p><strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    @php $stockMinimo = 100; @endphp

    @if ($resultado->isEmpty())
        <div class="vacio">No hay stock disponible.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Stock disponible</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($resultado as $item)
                    <tr class="{{ $item->stock_real < $stockMinimo ? 'stock-minimo' : '' }}">
                        <td>{{ $item->nombre_producto }}</td>
                        <td class="cantidad">{{ number_format($item->stock_real, 2, ',', '.') }}</td>
                        <td>{{ $item->stock_real < $stockMinimo ? 'Stock mínimo' : 'Disponible' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="resumen">
            <strong>Resumen:</strong>
            {{ $resultado->count() }} productos, 
            {{ $resultado->where('stock_real', '<', $stockMinimo)->count() }} con stock bajo.
            Stock mínimo configurado: {{ number_format($stockMinimo, 3, ',', '.') }}.
        </div>
    @endif
</body>
</html>
