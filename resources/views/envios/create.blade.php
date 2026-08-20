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

    {{-- Centro de Salud --}}
    <label for="id_servicios">Centro de Salud:</label>
    <select name="id_servicios" id="id_servicios" required>
        <option value="">Seleccionar centro de salud</option>
        @foreach($servicios as $servicio)
            <option value="{{ $servicio->id_servicios }}" {{ old('id_servicios') == $servicio->id_servicios ? 'selected' : '' }}>
                {{ $servicio->nombre }}
            </option>
        @endforeach
    </select>

    <label for="nro_comprobante">N.º de comprobante:</label>
    <input type="text" name="nro_comprobante" id="nro_comprobante" value="{{ old('nro_comprobante') }}" inputmode="numeric" pattern="[0-9]*" maxlength="50" required>
    <label for="fecha_pedido">Fecha de Pedido:</label>
    <input type="date" name="fecha_pedido" id="fecha_pedido" value="{{ old('fecha_pedido') }}" required>
    <label for="observaciones">Observaciones:</label>
    <input type="text" name="observaciones" id="observaciones" value="{{ old('observaciones') }}" maxlength="255">

    <hr>

    {{-- Contenedor de productos --}}
    <div id="productos">
        <div class="producto">
            {{-- Producto --}}
            <label>Producto:</label>
            <select name="productos[0][producto]" required>
                <option value="">Seleccionar producto</option>
                @foreach($productosConStock as $producto)
                    <option value="{{ $producto->nombre_producto }}">
                        {{ $producto->nombre_producto }} 
                        @if($producto->total > 0)
                            ({{ $producto->total }} disponibles)
                        @else
                            (Sin stock)
                        @endif
                    </option>
                @endforeach
            </select>

            {{-- Detalle --}}
            <label>Detalle:</label>
            <input type="text" name="productos[0][detalle]" placeholder="Descripción del producto" >

            {{-- Cantidad --}}
            <label>Cantidad:</label>
            <input type="number" name="productos[0][cantidad]" min="1" placeholder="Ej: 10" required>

            <hr>
        </div>
    </div>

    {{-- Botón para agregar más productos --}}
    <button type="button" id="agregarProducto">+ Agregar otro producto</button>

    {{-- Botón de envío --}}
    <button type="submit">Guardar Envío</button>
</form>

<script>
let index = 1;

document.getElementById('agregarProducto').addEventListener('click', function() {
    const contenedor = document.getElementById('productos');
    const nuevo = document.createElement('div');
    nuevo.classList.add('producto');
    nuevo.innerHTML = `
        <label>Producto:</label>
        <select name="productos[${index}][producto]" required>
            <option value="">Seleccionar producto</option>
            @foreach($productosConStock as $producto)
                <option value="{{ $producto->nombre_producto }}">
                    {{ $producto->nombre_producto }} 
                    @if($producto->total > 0)
                        ({{ $producto->total }} disponibles)
                    @else
                        (Sin stock)
                    @endif
                </option>
            @endforeach
        </select>

        <label>Detalle:</label>
        <input type="text" name="productos[${index}][detalle]" placeholder="Descripción del producto" required>

        <label>Cantidad:</label>
        <input type="number" name="productos[${index}][cantidad]" min="1" placeholder="Ej: 10" required>

        <button type="button" onclick="this.parentElement.remove()">Eliminar</button>
        <hr>
    `;
    contenedor.appendChild(nuevo);
    index++;
});
</script>
