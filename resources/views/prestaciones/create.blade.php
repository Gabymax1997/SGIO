


<div class="container">
    <h2>Registrar nueva prestación</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('prestaciones.store') }}">
        @csrf

        <div>
            <label for="codigo">Código de Prestación:</label>
            <input type="number" step="0.1" name="codigo" id="codigo" required value="{{ old('codigo') }}">

        </div>

        <div>
            <label for="cantidad">Cantidad:</label>
            <input type="number" name="cantidad" id="cantidad" min="1" required value="{{ old('cantidad') }}">
        </div>

        <div>
            <label for="mes">Mes:</label>
            <input type="text" name="mes" id="mes" placeholder="Ej: 2025-06" required value="{{ old('mes') }}">
        </div>

        <div>
            <label for="servicio_id">Centro de Salud / Servicio:</label>
            <select name="servicio_id" id="servicio_id" required>
                <option value="">Seleccionar...</option>
                @foreach($servicios as $servicio)
                    <option value="{{ $servicio->id_servicios }}">{{ $servicio->nombre }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit">Registrar Prestación</button>
        <a href="{{ route('prestaciones.index') }}">Volver al listado</a>
    </form>
</div>
