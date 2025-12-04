<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Stocks</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f8f9fa;
        }

        h1, h2 {
            text-align: center;
            color: #2c3e50;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #dee2e6;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #2c3e50;
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        form {
            text-align: center;
            margin-top: 20px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 50%;
            margin-left: auto;
            margin-right: auto;
        }

        label {
            display: inline-block;
            width: 150px;
            text-align: right;
            margin-right: 10px;
            font-weight: bold;
        }

        input, select, button {
            padding: 8px 12px;
            margin: 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            padding: 10px 20px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .pagination {
            text-align: center;
            margin-top: 20px;
        }

        .success {
            text-align: center;
            color: #28a745;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 10px;
            border-radius: 4px;
            margin: 10px auto;
            width: 50%;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-volver {
            background-color: #6c757d;
            text-decoration: none;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            display: inline-block;
        }

        .btn-volver:hover {
            background-color: #545b62;
            color: white;
        }

        .btn-eliminar {
            background-color: #dc3545;
            padding: 5px 10px;
            font-size: 0.9em;
        }

        .btn-eliminar:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

    <h1>Gestión de Stocks</h1>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    {{-- Formulario para agregar nuevo producto --}}
    <h2>Agregar nuevo producto al stock</h2>
    <form action="{{ route('stocks.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="producto">Producto:</label>
            <select name="producto" id="producto" required style="width: 200px;">
                <option value="">Seleccionar producto...</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->nombre_producto }}">{{ $producto->nombre_producto }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="detalle">Detalle:</label>
            <input type="text" name="detalle" id="detalle" placeholder="Descripción adicional (opcional)" style="width: 200px;">
        </div>
        <div class="form-group">
            <label for="cantidad">Cantidad:</label>
            <input type="number" name="cantidad" id="cantidad" required min="1" placeholder="Ej: 10" style="width: 200px;">
        </div>
        <div class="form-group">
            <label for="fecha_vencimiento">Fecha de Vencimiento:</label>
            <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" required style="width: 200px;">
        </div>
        <button type="submit">Guardar Producto</button>
    </form>

    {{-- Botón de volver --}}
    <div style="text-align:center; margin: 20px;">
        <a href="{{ url('/') }}" class="btn-volver">
            Volver a Inicio
        </a>
    </div>

    {{-- Tabla de stocks --}}
    <h2>Listado de Stocks</h2>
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
                    <td><strong>{{ $stock->producto }}</strong></td>
                    <td>{{ $stock->detalle ?? 'Sin detalle' }}</td>
                    <td style="text-align: center;">
                        <span style="font-weight: bold; color: #28a745;">{{ $stock->cantidad }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($stock->fecha_vencimiento)->format('d/m/Y') }}</td>
                    <td style="text-align: center;">
                        <form action="{{ route('stocks.destroy', $stock->stock_id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto del stock?');" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-eliminar">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No hay productos en el stock</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Paginación --}}
    <div class="pagination">
        {{ $stocks->links() }}
    </div>

    {{-- Totales --}}
    <h2>Totales por Producto</h2>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Total en Stock</th>
            </tr>
        </thead>
        <tbody>
            @forelse($totalesPorProducto as $item)
                <tr>
                    <td><strong>{{ $item->producto }}</strong></td>
                    <td style="text-align: center;">
                        <span style="font-weight: bold; color: #007bff; font-size: 1.1em;">{{ $item->total }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="text-align:center;">No hay productos en el stock</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>