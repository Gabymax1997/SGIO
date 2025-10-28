<h2>Listado de Prestaciones</h2>

<a href="{{ route('prestaciones.create') }}" style="margin-bottom: 10px; display: inline-block;">
    + Registrar Nueva Prestación
</a>

<style>
    .pagination-links a {
        font-size: 8px;          
        padding: 2px 4px;        
        margin: 0 1px;           
        text-decoration: none;
        color: #007BFF;
        border: 1px solid #ccc;
        border-radius: 3px;
        display: inline-block;
        min-width: 18px;         
        text-align: center;
    }
    .pagination-links a.active {
        background-color: #007BFF;
        color: white;
        border-color: #007BFF;
    }
</style>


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

<div class="pagination-links">
    @if ($prestaciones->lastPage() > 1)
        @for ($i = 1; $i <= $prestaciones->lastPage(); $i++)
            <a href="{{ $prestaciones->url($i) }}" class="{{ ($prestaciones->currentPage() == $i) ? 'active' : '' }}">
                {{ $i }}
            </a>
        @endfor
    @endif
</div>

<a href="{{ url('/') }}">Volver a inicio</a>
