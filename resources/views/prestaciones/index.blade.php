<h2>Listado de Prestaciones</h2>

<a href="{{ route('prestaciones.create') }}" style="margin-bottom: 10px; display: inline-block;">
    + Registrar Nueva Prestación
</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Servicio</th>
            <th>Mes</th>
            <th>Código</th>
            <th>Cantidad</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($prestaciones as $prestacion)
        <tr>
            <td>{{ $prestacion->servicio->nombre ?? 'Sin servicio' }}</td>
            <td>{{ $prestacion->mes }}</td>
            <td>{{ $prestacion->codigo }}</td>
            <td>{{ $prestacion->cantidad }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ url('/') }}">Volver a inicio</a>
