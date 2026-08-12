<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>Agregar Stock</title>

<style>

body {
    font-family: Arial, sans-serif;
    margin:20px;
    background:#f8f9fa;
}


h1 {
    text-align:center;
    color:#2c3e50;
}


form {
    background:white;
    width:50%;
    margin:auto;
    padding:20px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}


.form-group {

    display:flex;
    justify-content:center;
    align-items:center;
    margin-bottom:15px;

}


label {

    width:150px;
    font-weight:bold;
    text-align:right;
    margin-right:10px;

}


input, select {

    width:200px;
    padding:8px;

}


button {

    background:#007bff;
    color:white;
    border:none;
    padding:10px 20px;
    cursor:pointer;

}


.btn-volver {

    display:block;
    text-align:center;
    margin-top:20px;

}


</style>

</head>
<script>

function agregarProducto() {

    let contenedor = document.getElementById("productos-container");

    let primerProducto = document.querySelector(".producto-item");

    let nuevo = primerProducto.cloneNode(true);

    // Limpiar los input
    nuevo.querySelectorAll("input").forEach(input => {
        input.value = "";
    });

    // Reiniciar los select
    nuevo.querySelectorAll("select").forEach(select => {
        select.selectedIndex = 0;
    });

    contenedor.appendChild(nuevo);

}

</script>
<script>

function agregarProducto(){

    let contenedor = document.getElementById('productos-container');

    let bloque = document.querySelector('.producto-item');

    let copia = bloque.cloneNode(true);

    copia.querySelectorAll("input").forEach(function(input){

        input.value="";

    });

    copia.querySelectorAll("select").forEach(function(select){

        select.selectedIndex=0;

    });

    contenedor.appendChild(copia);

}


function eliminarProducto(boton){

    let bloques=document.querySelectorAll(".producto-item");

    if(bloques.length==1){

        alert("Debe existir al menos un insumo.");

        return;

    }

    boton.parentElement.parentElement.remove();

}

</script>
<body>


<h1>Agregar nuevo producto al stock</h1>


<form action="{{ route('stocks.store') }}" method="POST">
<div class="form-group">
    <label>Proveedor:</label>
    <input type="text" name="nombre" required>
</div>

<div class="form-group">
    <label>CUIT:</label>
    <input type="number" name="cuit" required>
</div>

<div class="form-group">
    <label>Fecha:</label>
    <input type="date" name="fecha" required>
</div>

<div class="form-group">
    <label>Observaciones:</label>
    <input type="text" name="observaciones">
</div>

<hr>

<h2 style="text-align:center;">Insumos</h2>
@csrf
<div id="productos-container">

    <div class="producto-item" style="border:1px solid #ccc; padding:15px; margin-bottom:20px;">

        <div class="form-group">
            <label>Producto:</label>

            <select name="producto[]" required>
                <option value="">Seleccionar...</option>

                @foreach($productos as $producto)
                    <option value="{{ $producto->nombre_producto }}">
                        {{ $producto->nombre_producto }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="form-group">
            <label>Especialidad:</label>

            <select name="especialidad[]" required>
                <option value="">Seleccionar...</option>
                <option value="Cirugía">Cirugía</option>
                <option value="Ortodoncia">Ortodoncia</option>
                <option value="Prótesis">Prótesis</option>
                <option value="Periodoncia">Periodoncia</option>
            </select>
        </div>

        <div class="form-group">
            <label>Detalle:</label>

            <input type="text" name="detalle[]">
        </div>

        <div class="form-group">
            <label>Cantidad:</label>

            <input type="number" name="cantidad[]" min="1" required>
        </div>

        <div class="form-group">
            <label>Fecha vencimiento:</label>

            <input type="date" name="fecha_vencimiento[]" required>
        </div>

        <div style="text-align:center;">
            <button type="button" class="eliminar" onclick="eliminarProducto(this)">
                Eliminar insumo
            </button>
        </div>

    </div>

</div>

<!--<div class="form-group">

<label>Producto:</label>

<select name="producto" required>

<option value="">
Seleccionar producto...
</option>

@foreach($productos as $producto)

<option value="{{ $producto->nombre_producto }}">
{{ $producto->nombre_producto }}
</option>

@endforeach

</select>

</div>



<div class="form-group">

<label>Especialidad:</label>

<select name="especialidad" required>

<option value="">
Seleccionar...
</option>

<option value="Cirugía">
Cirugía
</option>

<option value="Ortodoncia">
Ortodoncia
</option>

<option value="Prótesis">
Prótesis
</option>

<option value="Periodoncia">
Periodoncia
</option>

</select>

</div>



<div class="form-group">

<label>Detalle:</label>

<input type="text" name="detalle">

</div>



<div class="form-group">

<label>Cantidad:</label>

<input type="number" name="cantidad" min="1" required>

</div>



<div class="form-group">

<label>Fecha vencimiento:</label>

<input type="date" name="fecha_vencimiento" required>

</div>



<div class="form-group">

<label>Proveedor:</label>

<input type="text" name="nombre">

</div>



<div class="form-group">

<label>CUIT:</label>

<input type="number" name="cuit">

</div>



<div class="form-group">

<label>Fecha:</label>

<input type="date" name="fecha">

</div>



<div class="form-group">

<label>Observaciones:</label>

<input type="text" name="observaciones">

</div>
-->


<div style="text-align:center; margin-top:20px;">

    <button type="button" onclick="agregarProducto()">
        + Agregar otro insumo
    </button>

</div>
<button type="submit">
Guardar Producto
</button>

</div>


</form>



<a class="btn-volver" href="{{ route('stocks.index') }}">
Volver al Stock
</a>


</body>

</html>