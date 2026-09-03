<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear producto</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; }
        h1 { color: #2c3e50; }
        form { max-width: 560px; padding: 24px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label, input { display: block; width: 100%; box-sizing: border-box; }
        label { margin-bottom: 8px; font-weight: bold; }
        input { padding: 10px 12px; margin-bottom: 16px; border: 1px solid #ced4da; border-radius: 4px; }
        button, a { display: inline-block; padding: 10px 20px; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; }
        button { background-color: #007bff; color: white; }
        a { background-color: #6c757d; color: white; }
        .error { color: #dc3545; margin-bottom: 12px; }
    </style>
</head>
<body>
    <a href="{{ route('stocks.index') }}">Volver a stocks</a>
    <h1>Crear nuevo producto</h1>

    @if ($errors->any())
        <div class="error">{{ $errors->first('nombre_producto') }}</div>
    @endif

    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        <label for="nombre_producto">Nombre del producto</label>
        <input type="text" id="nombre_producto" name="nombre_producto" value="{{ old('nombre_producto') }}" maxlength="255" required autofocus>
        <button type="submit">Crear producto</button>
    </form>
</body>
</html>