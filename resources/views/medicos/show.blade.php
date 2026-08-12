<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha del médico</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 24px; background: #f0f2f5; color: #333; }
        .container { max-width: 850px; margin: auto; }.header,.card { background:white;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.1); }.header { padding:22px;margin-bottom:20px;background:linear-gradient(135deg,#2c3e50,#3498db);color:white; }.header h1 { margin:0 0 6px; }.card { padding:24px;margin-bottom:18px; }.grid { display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px; }.label { color:#718096;font-size:.85rem;margin-bottom:3px; }.value { font-size:1.05rem;font-weight:600; }.observaciones { white-space:pre-line; padding:14px;background:#f8f9fa;border-radius:6px;min-height:48px; }.badge { display:inline-block;padding:5px 10px;border-radius:15px;font-size:.85rem;font-weight:600; }.activo { color:#155724;background:#d4edda; }.inactivo { color:#721c24;background:#f8d7da; }.button { border:0;border-radius:5px;padding:10px 16px;font:inherit;cursor:pointer;text-decoration:none;display:inline-block; }.primary { background:#3498db;color:white; }.warning { background:#e67e22;color:white; }.success { background:#27ae60;color:white; }.alert { margin-bottom:18px;padding:12px 16px;color:#155724;background:#d4edda;border-radius:6px; }.servicio { padding:12px;border-bottom:1px solid #edf0f2; }.servicio:last-child { border-bottom:0; } @media(max-width:620px){.grid{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<main class="container">
    <section class="header"><h1>Ficha del médico</h1><p>{{ $medico->nombre }} {{ $medico->apellido }}</p></section>
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <section class="card">
        <div class="grid">
            <div><div class="label">Nombre y apellido</div><div class="value">{{ $medico->nombre }} {{ $medico->apellido }}</div></div>
            <div><div class="label">DNI</div><div class="value">{{ $medico->dni ?: 'No informado' }}</div></div>
            <div><div class="label">Región</div><div class="value">{{ $medico->region ? 'Región ' . $medico->region->numero : 'No informada' }}</div></div>
            <div><div class="label">Situación de revista</div><div class="value">{{ $medico->situacion_revista ?: 'No informada' }}</div></div>
            <div><div class="label">Estado</div><div class="value"><span class="badge {{ $medico->estado ? 'activo' : 'inactivo' }}">{{ $medico->estado ? 'Activo' : 'Inactivo' }}</span></div></div>
        </div>
        <div style="margin-top:20px;"><div class="label">Observaciones</div><div class="observaciones">{{ $medico->observaciones ?: 'Sin observaciones.' }}</div></div>
        <div style="margin-top:20px;"><form method="POST" action="{{ route('medicos.toggle-estado', $medico->id_medico) }}">@csrf @method('PATCH')<button class="button {{ $medico->estado ? 'warning' : 'success' }}" type="submit">{{ $medico->estado ? 'Marcar como inactivo' : 'Marcar como activo' }}</button></form></div>
    </section>
    <section class="card"><h2 style="margin-top:0;font-size:1.2rem;">Servicios asignados</h2>@forelse($medico->servicios as $servicio)<div class="servicio"><strong>{{ $servicio->nombre }}</strong><br><span style="color:#718096;">{{ $servicio->region ? 'Región ' . $servicio->region->numero : '' }}{{ $servicio->localidad ? ' · ' . $servicio->localidad : '' }}</span></div>@empty<p>Este médico no tiene servicios asignados.</p>@endforelse</section>
    <a class="button primary" href="{{ route('servicios.index') }}">Volver a servicios</a>
</main>
</body>
</html>
