<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de envíos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #444; padding: 10px 14px; text-align: center; }
        th { background-color: #f5f5f5; }
        .success { background: #d4edda; color: #155724; padding: 10px; margin: 10px auto; width: 80%; text-align: center; border-radius: 5px; }
        .pagination-container { margin: 30px 0; text-align: center; }
        .filters { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; align-items: end; margin: 20px auto; }
        .filters label { display: flex; flex-direction: column; gap: 4px; text-align: left; }
    </style>
</head>
<body>
    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div style="text-align:center;">
        <a href="{{ url('/') }}">Volver a Inicio</a>
        |
        <a href="{{ route('envios.create') }}">Agregar nuevo envío</a>
    </div>

    <h1 style="text-align:center;">Listado de envíos</h1>

    <form method="GET" action="{{ route('envios.index') }}" class="filters">
        <label>
            N.º de comprobante
            <input type="text" name="nro_comprobante" value="{{ request('nro_comprobante') }}" inputmode="numeric" pattern="[0-9]*" maxlength="50">
        </label>
        <label>
            Centro de Salud
            <select name="id_servicio">
                <option value="">Todos</option>
                @foreach($servicios as $servicio)
                    <option value="{{ $servicio->id_servicios }}" @selected(request('id_servicio') == $servicio->id_servicios)>
                        {{ $servicio->nombre }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Recibido
            <select name="recibido">
                <option value="">Todos</option>
                <option value="1" @selected(request('recibido') === '1')>Sí</option>
                <option value="0" @selected(request('recibido') === '0')>No</option>
            </select>
        </label>
        <label>
            Desde
            <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}">
        </label>
        <label>
            Hasta
            <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
        </label>
        <button type="submit">Filtrar</button>
        <a href="{{ route('envios.index') }}">Limpiar</a>
    </form>

    <table>
        <thead>
            <tr>
                
                <th>N.º de orden de entrega</th>
                <th>Fecha</th>
                <th>Centro de Salud</th>
                <th>Observaciones</th>
                <th>Recibido</th>
                <th>Insumos</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cabeceras as $cabecera)
                <tr>
                    
                    <td>{{ $cabecera->nro_comprobante }}</td>
                    <td>{{ \Carbon\Carbon::parse($cabecera->fecha_envio)->format('d/m/Y') }}</td>
                    <td>{{ $cabecera->servicio->nombre ?? 'N/A' }}</td>
                    <td>{{ $cabecera->observaciones }}</td>
                    <td>
                        <form method="POST" action="{{ route('envios.toggleRecibido', $cabecera->id_envio) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" title="Cambiar estado de recibido">
                                {{ $cabecera->recibido ? 'Sí' : 'No' }}
                            </button>
                        </form>
                    </td>
                    <td><a href="{{ route('envios.detalle', $cabecera) }}">Ver insumos</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No hay envíos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-container">
        {{ $cabeceras->appends(request()->query())->onEachSide(1)->links() }}
    </div>
</body>
</html>
