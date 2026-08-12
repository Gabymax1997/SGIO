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
            text-align: center;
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
<a href="{{ url('/') }}" class="btn-volver">
        🏠 Volver al Inicio
    </a>
<body>
    {{-- Filtro por especialidad --}}

<h2>Filtrar Stock</h2>

<form action="{{ route('stocks.index') }}" method="GET">

    <div class="form-group">
        <label>Especialidad:</label>

        <select name="especialidad">

            <option value="">Todas</option>

            <option value="Cirugía" {{ request('especialidad') == 'Cirugía' ? 'selected' : '' }}>
                Cirugía
            </option>

            <option value="Ortodoncia" {{ request('especialidad') == 'Ortodoncia' ? 'selected' : '' }}>
                Ortodoncia
            </option>

            <option value="Prótesis" {{ request('especialidad') == 'Prótesis' ? 'selected' : '' }}>
                Prótesis
            </option>

            <option value="Periodoncia" {{ request('especialidad') == 'Periodoncia' ? 'selected' : '' }}>
                Periodoncia
            </option>

        </select>
    </div>

    <div class="form-group">
        <label>Producto:</label>

        <input type="text"
               name="producto"
               value="{{ request('producto') }}"
               placeholder="Nombre del producto">
    </div>

    <div class="form-group">
        <label>Proveedor:</label>

        <input type="text"
               name="nombre"
               value="{{ request('nombre') }}"
               placeholder="Proveedor">
    </div>

    <div class="form-group">
        <label>CUIT:</label>

        <input type="text"
               name="cuit"
               value="{{ request('cuit') }}"
               placeholder="CUIT">
    </div>

    <div class="form-group">
        <label>Fecha de ingreso:</label>

        <input type="date"
               name="fecha"
               value="{{ request('fecha') }}">
    </div>

    <div class="form-group">
        <label>Fecha de vencimiento:</label>

        <input type="date"
               name="fecha_vencimiento"
               value="{{ request('fecha_vencimiento') }}">
    </div>

    <button type="submit">
        Filtrar
    </button>

    <a href="{{ route('stocks.index') }}" class="btn-volver">
        Limpiar
    </a>

</form>
    
<a href="{{ route('stocks.create') }}"class="btn-volver">
    Agregar nuevo producto
</a>
</form>
    {{-- Tabla de stocks --}}
    <h2>Listado de Stocks</h2>
    <table>
        <thead>
                <tr>
                    <th>Producto</th>
                    <th>Especialidad</th>
                    <th>Detalle</th>
                    <th>Cantidad</th>
                    <th>Fecha de Vencimiento</th>
                    <th>Proveedor</th>
                    <th>CUIT</th>
                    <th>Fecha</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                </tr>
        </thead>
        <tbody>
            @forelse($stocks as $stock)
                <tr>
                    <td><strong>{{ $stock->producto }}</strong></td>
                    <td>{{ $stock->especialidad ?? 'Sin especialidad' }}</td>
                    <td>{{ $stock->detalle ?? 'Sin detalle' }}</td>
                    <td>
                        <span style="font-weight: bold; color: #28a745;">{{ $stock->cantidad }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($stock->fecha_vencimiento)->format('d/m/Y') }}</td>
                    <td>{{ $stock->nombre ?? 'Sin nombre' }}</td>
                    <td>{{ $stock->cuit ?? '-' }}</td>
                    <td>{{ isset($stock->fecha) ? \Carbon\Carbon::parse($stock->fecha)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $stock->observaciones ?? 'Sin observaciones' }}</td>
                    <td>
                        <form action="{{ route('stocks.destroy', $stock->stock_id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto del stock?');" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-eliminar">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">No hay productos en el stock</td>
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