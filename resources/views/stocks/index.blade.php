<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Stocks</title>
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
    </style>
</head>
<body>
    <h1 style="text-align:center;">Listado de Stocks</h1>
    @if(session('success'))
    <p style="text-align:center; color: green;">{{ session('success') }}</p>
@endif

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Detalle</th>
                <th>Cantidad</th>
                <th>Fecha de Vencimiento</th>
                <th>Acciones</th>


            </tr>
        </thead>
        <tbody>
    @forelse($stocks as $stock)
    <tr>
        <td>{{ $stock->producto }}</td>
        <td>{{ $stock->detalle }}</td>
        <td>{{ $stock->cantidad }}</td>
        <td>{{ $stock->fecha_vencimiento }}</td>
        <td>
            <form action="{{ route('stocks.destroy', $stock->stock_id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" style="text-align:center;">No hay datos disponibles</td>
    </tr>
    @endforelse
</tbody>

    </table>
</body>
</html>
<h2 style="text-align:center;">Agregar nuevo producto</h2>
<form action="{{ route('stocks.store') }}" method="POST" style="width: 60%; margin: 0 auto; text-align: center;">
    @csrf
    <div style="margin-bottom: 10px;">
        <label for="producto">Producto:</label>
        <input type="text" name="producto" id="producto" required>
    </div>
    <div style="margin-bottom: 10px;">
        <label for="detalle">Detalle:</label>
        <input type="text" name="detalle" id="detalle">
    </div>
    <div style="margin-bottom: 10px;">
        <label for="cantidad">Cantidad:</label>
        <input type="number" name="cantidad" id="cantidad" required min="0">
    </div>
    <div style="margin-bottom: 10px;">
        <label for="fecha_vencimiento">Fecha de Vencimiento:</label>
        <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" required>
    </div>
    <button type="submit">Guardar</button>
</form>

<div style="text-align:center; margin: 20px;">
    <a href="{{ url('/') }}">
        <button type="button">Volver a Inicio</button>
    </a>
</div>
<h2 style="text-align:center;">Totales por Producto</h2>
<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @forelse($totalesPorProducto as $item)
        <tr>
            <td>{{ $item->producto }}</td>
            <td>{{ $item->total }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="2" style="text-align:center;">No hay datos disponibles</td>
        </tr>
        @endforelse
    </tbody>
</table>
