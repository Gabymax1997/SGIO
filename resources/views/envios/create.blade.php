<form method="POST" action="{{ route('envios.store') }}">
    @csrf
    <label>Producto:</label>
    <select name="producto" required>
        @foreach($productos as $producto)
            <option value="{{ $producto->nombre }}">{{ $producto->nombre }} (Stock: {{ $producto->stock }})</option>
        @endforeach
    </select>

    <label>Detalle:</label>
    <input type="text" name="detalle" required>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" min="1" required>

    <label>Centro de Salud:</label>
    <input type="text" name="destino" required>

    <button type="submit">Agregar Envío</button>
</form>
