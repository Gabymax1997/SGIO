<form method="POST" action="{{ route('stocks.store') }}">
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

    {{-- Datos generales de la carga --}}
    <label for="nombre">Proveedor:</label>
    <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}">

    <label for="cuit">CUIT:</label>
    <input type="number" name="cuit" id="cuit" value="{{ old('cuit') }}">

    <label for="fecha">Fecha:</label>
    <input type="date" name="fecha" id="fecha" value="{{ old('fecha', date('Y-m-d')) }}" required>

    <label for="observaciones">Observaciones:</label>
    <input type="text" name="observaciones" id="observaciones" value="{{ old('observaciones') }}">

    <hr>

    {{-- Contenedor de productos --}}
    <div id="productos">
        <div class="producto">
            <label>Producto:</label>
            <select name="productos[0][producto]" required>
                <option value="">Seleccionar producto</option>
                @foreach($productos as $producto)
                    <option value="{{ $producto->nombre_producto }}" @selected(old('productos.0.producto') === $producto->nombre_producto)>
                        {{ $producto->nombre_producto }}
                    </option>
                @endforeach
            </select>

            <label>Especialidad:</label>
            <select name="productos[0][especialidad]" required>
                <option value="">Seleccionar especialidad</option>
                @foreach(['Cirugía', 'Ortodoncia', 'Prótesis', 'Periodoncia'] as $especialidad)
                    <option value="{{ $especialidad }}" @selected(old('productos.0.especialidad') === $especialidad)>
                        {{ $especialidad }}
                    </option>
                @endforeach
            </select>

            <label>Detalle:</label>
            <input type="text" name="productos[0][detalle]" value="{{ old('productos.0.detalle') }}" placeholder="Descripción del producto">

            <label>Cantidad:</label>
            <input type="number" name="productos[0][cantidad]" min="1" value="{{ old('productos.0.cantidad') }}" placeholder="Ej: 10" required>

            <label>Fecha de vencimiento:</label>
            <input type="date" name="productos[0][fecha_vencimiento]" value="{{ old('productos.0.fecha_vencimiento') }}">

            <hr>
        </div>
    </div>

    <button type="button" id="agregarProducto">+ Agregar otro insumo</button>
    <button type="submit">Guardar Stock</button>
</form>

<script>
let index = 1;

const productos = @json($productos);
const especialidades = ['Cirugía', 'Ortodoncia', 'Prótesis', 'Periodoncia'];

document.getElementById('agregarProducto').addEventListener('click', function() {
    const contenedor = document.getElementById('productos');
    const nuevo = document.createElement('div');
    nuevo.classList.add('producto');

    const opcionesProducto = productos.map(producto =>
        `<option value="${producto.nombre_producto}">${producto.nombre_producto}</option>`
    ).join('');
    const opcionesEspecialidad = especialidades.map(especialidad =>
        `<option value="${especialidad}">${especialidad}</option>`
    ).join('');

    nuevo.innerHTML = `
        <label>Producto:</label>
        <select name="productos[${index}][producto]" required>
            <option value="">Seleccionar producto</option>
            ${opcionesProducto}
        </select>

        <label>Especialidad:</label>
        <select name="productos[${index}][especialidad]" required>
            <option value="">Seleccionar especialidad</option>
            ${opcionesEspecialidad}
        </select>

        <label>Detalle:</label>
        <input type="text" name="productos[${index}][detalle]" placeholder="Descripción del producto">

        <label>Cantidad:</label>
        <input type="number" name="productos[${index}][cantidad]" min="1" placeholder="Ej: 10" required>

        <label>Fecha de vencimiento:</label>
        <input type="date" name="productos[${index}][fecha_vencimiento]">

        <button type="button" onclick="this.parentElement.remove()">Eliminar</button>
        <hr>
    `;

    contenedor.appendChild(nuevo);
    index++;
});
</script>
