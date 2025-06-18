<form method="POST" action="{{ route('envios.store') }}">
    @csrf

    {{-- Mostrar errores --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Producto --}}
    <label for="producto">Producto:</label>
    <select name="producto" id="producto" required>
        <option value="">Seleccionar producto</option>
        @foreach($productos as $producto)
            <option value="{{ $producto->nombre }}" {{ old('producto') == $producto->nombre ? 'selected' : '' }}>
                {{ $producto->nombre ? ucfirst($producto->nombre) : '[Sin nombre]' }} ({{ $producto->total ?? 0 }} disponibles)
            </option>
        @endforeach
    </select>

    {{-- Detalle --}}
    <label for="detalle">Detalle:</label>
    <input type="text" id="detalle" name="detalle" value="{{ old('detalle') }}" required>

    {{-- Cantidad --}}
    <label for="cantidad">Cantidad:</label>
    <input type="number" id="cantidad" name="cantidad" min="1" value="{{ old('cantidad') }}" required>

    {{-- Centro de Salud (id_servicios) --}}
    <label for="id_servicios">Centro de Salud:</label>
    <select name="id_servicios" id="id_servicios" required>
        <option value="">Seleccionar centro de salud</option>
        @foreach($servicios as $servicio)
            <option value="{{ $servicio->id_servicios }}" {{ old('id_servicios') == $servicio->id_servicios ? 'selected' : '' }}>
                {{ $servicio->nombre }}
            </option>
        @endforeach
    </select>

    {{-- Botón --}}
    <button type="submit">Agregar Envío</button>
</form>
