<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Servicios por Región</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f2f5;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #2c3e50, #3498db);
            border-radius: 10px;
            color: white;
        }
        
        .header h1 {
            margin: 0;
            font-size: 2em;
        }
        
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        
        .btn-home {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 10px 0;
            transition: background-color 0.3s;
        }
        
        .btn-home:hover {
            background-color: #2980b9;
            text-decoration: none;
            color: white;
        }
        
        .region-section {
            margin-bottom: 30px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .region-header {
            background: #3498db;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .region-title {
            font-size: 1.3em;
            font-weight: bold;
        }
        
        .region-count {
            background: white;
            color: #3498db;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9em;
        }
        
        .services-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .services-table th {
            background-color: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            font-weight: bold;
            color: #2c3e50;
            border-bottom: 2px solid #dee2e6;
        }
        
        .services-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .services-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .service-name {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .service-director {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .service-location {
            color: #7f8c8d;
            font-size: 0.85em;
        }
        
        .medicos-container {
            margin-top: 8px;
        }
        
        .medicos-title {
            font-size: 0.85em;
            color: #3498db;
            font-weight: 600;
            margin-bottom: 3px;
        }
        
        .medico-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        
        .medico-item {
            font-size: 0.8em;
            color: #555;
            padding: 2px 0;
            display: flex;
            align-items: center;
        }
        
        .medico-item:before {
            content: "•";
            color: #2ecc71;
            margin-right: 5px;
        }
        
        .medico-count {
            display: inline-block;
            background-color: #e3f2fd;
            color: #1976d2;
            font-size: 0.75em;
            padding: 1px 6px;
            border-radius: 10px;
            margin-left: 5px;
        }
        
        .btn-stock {
            display: inline-block;
            padding: 6px 15px;
            background-color: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.9em;
            transition: background-color 0.3s;
            margin-right: 5px;
        }
        
        .btn-stock:hover {
            background-color: #27ae60;
            text-decoration: none;
            color: white;
        }
        
        .summary {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 30px;
            text-align: center;
        }
        
        .summary h3 {
            color: #2c3e50;
            margin-top: 0;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            display: inline-block;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
        }
        
        .stat-label {
            font-size: 0.9em;
            color: #7f8c8d;
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 1.5em;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .no-services {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .no-services h3 {
            color: #7f8c8d;
            margin-bottom: 10px;
        }
        
        .no-services p {
            color: #95a5a6;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            color: #7f8c8d;
            font-size: 0.9em;
            border-top: 1px solid #eee;
        }
        
        .toggle-medicos {
            background: none;
            border: none;
            color: #3498db;
            cursor: pointer;
            font-size: 0.85em;
            padding: 2px 8px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }
        
        .toggle-medicos:hover {
            color: #2980b9;
        }
        
        .medicos-detalle {
            display: none;
            background-color: #f9f9f9;
            border-radius: 5px;
            margin-top: 10px;
            padding: 10px;
            border-left: 3px solid #3498db;
        }
        
        .medicos-detalle h5 {
            color: #3498db;
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 0.9em;
        }
        
        .medico-detalle-item {
            font-size: 0.8em;
            padding: 3px 0;
            color: #555;
        }
        
        .medico-detalle-item strong {
            color: #333;
        }
        
        .acciones-cell {
            min-width: 150px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Servicios Odontológicos</h1>
        <p>Listado completo de servicios con sus médicos asignados</p>
        <a href="{{ url('/') }}" class="btn-home">🏠 Volver al Inicio</a>
        <a href="{{ route('servicios.create') }}" class="btn-home" style="background-color: #2ecc71; margin-left: 8px;">+ Registrar servicio o médicos</a>
    </div>

    @if(session('success'))
        <div style="max-width: 900px; margin: 0 auto 20px; padding: 12px 16px; color: #155724; background: #d4edda; border-radius: 6px;">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($serviciosPorRegion))
        <div class="no-services">
            <h3>No hay servicios registrados</h3>
            <p>No se encontraron servicios en el sistema.</p>
        </div>
    @else
        @foreach($serviciosPorRegion as $regionData)
            <div class="region-section">
                <div class="region-header">
                    <div class="region-title">📍 Región {{ $regionData['region']->numero }}</div>
                    <div class="region-count">{{ $regionData['cantidad_servicios'] }} servicio(s)</div>
                </div>
                
                <table class="services-table">
                    <thead>
                        <tr>
                            <th width="35%">Servicio</th>
                            <th width="20%">Información</th>
                            <th width="25%">Médicos Asignados</th>
                            <th width="20%" class="acciones-cell">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($regionData['servicios'] as $servicioData)
                        @php
                            $servicio = $servicioData['servicio'];
                            $medicos = $servicioData['medicos'];
                            $cantidadMedicos = $servicioData['cantidad_medicos'];
                        @endphp
                        <tr>
                            <td>
                                <div class="service-name">{{ $servicio->nombre }}</div>
                                <div class="service-director">
                                    <strong>Director:</strong> {{ $servicio->director ?? 'No especificado' }}
                                </div>
                            </td>
                            <td>
                                <div class="service-location">
                                    <strong>Localidad:</strong> {{ $servicio->localidad ?? 'No especificada' }}
                                </div>
                                <div style="font-size: 0.8em; color: #7f8c8d; margin-top: 5px;">
                                    ID: {{ $servicio->id_servicios }}
                                </div>
                            </td>
                            <td>
                                <div class="medicos-container">
                                    @if($cantidadMedicos > 0)
                                        <div class="medicos-title">
                                            Médicos asignados: 
                                            <span class="medico-count">{{ $cantidadMedicos }}</span>
                                        </div>
                                        <ul class="medico-list">
                                            @foreach($medicos->take(2) as $medico)
                                                <li class="medico-item">
                                                    <a href="{{ route('medicos.show', $medico->id_medico) }}">Dr. {{ $medico->nombre }} {{ $medico->apellido }}</a>
                                                </li>
                                            @endforeach
                                            @if($cantidadMedicos > 2)
                                                <li class="medico-item">
                                                    <em>... y {{ $cantidadMedicos - 2 }} más</em>
                                                </li>
                                            @endif
                                        </ul>
                                        
                                        <!-- Detalles expandibles -->
                                        <div id="medicos-detalle-{{ $servicio->id_servicios }}" class="medicos-detalle">
                                            <h5>👨‍⚕️ Todos los médicos asignados:</h5>
                                            @foreach($medicos as $medico)
                                                <div class="medico-detalle-item">
                                                    <a href="{{ route('medicos.show', $medico->id_medico) }}"><strong>Dr. {{ $medico->nombre }} {{ $medico->apellido }}</strong></a>
                                                    @if($medico->dni)
                                                        <span style="color: #7f8c8d;"> - DNI: {{ $medico->dni }}</span>
                                                    @endif
                                                    @if($medico->especialidad)
                                                        <span style="color: #2ecc71;"> - {{ $medico->especialidad }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div style="color: #95a5a6; font-size: 0.85em; font-style: italic;">
                                            Sin médicos asignados
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 5px;">
                                    <a href="{{ route('servicios.stock', ['id_servicios' => $servicio->id_servicios]) }}" 
                                       class="btn-stock"
                                       title="Ver stock disponible">
                                        📦 Ver Stock
                                    </a>
                                    
                                    @if($cantidadMedicos > 0)
                                        <button class="toggle-medicos" 
                                                data-servicio-id="{{ $servicio->id_servicios }}"
                                                title="Ver/ocultar todos los médicos">
                                            <span>👨‍⚕️ Ver médicos</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
        
        <!-- Resumen general -->
        <div class="summary">
            <h3>📊 Resumen del Sistema</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total de Regiones</div>
                    <div class="stat-value">{{ $totalRegiones }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total de Servicios</div>
                    <div class="stat-value">{{ $totalServicios }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total de Médicos Asignados</div>
                    <div class="stat-value">{{ $totalMedicosAsignados }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Promedio Médicos/Servicio</div>
                    <div class="stat-value">
                        {{ $totalServicios > 0 ? number_format($totalMedicosAsignados / $totalServicios, 1) : 0 }}
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    <div class="footer">
        <p>Sistema de Gestión Odontológica • {{ date('Y') }}</p>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Funcionalidad para mostrar/ocultar detalles de médicos
        document.querySelectorAll('.toggle-medicos').forEach(button => {
            button.addEventListener('click', function() {
                const servicioId = this.getAttribute('data-servicio-id');
                const detalles = document.getElementById(`medicos-detalle-${servicioId}`);
                const span = this.querySelector('span');
                
                if (detalles.style.display === 'block') {
                    detalles.style.display = 'none';
                    if (span) span.textContent = '👨‍⚕️ Ver médicos';
                } else {
                    // Cerrar otros detalles abiertos
                    document.querySelectorAll('.medicos-detalle').forEach(d => {
                        d.style.display = 'none';
                    });
                    // Restaurar textos de otros botones
                    document.querySelectorAll('.toggle-medicos span').forEach(s => {
                        s.textContent = '👨‍⚕️ Ver médicos';
                    });
                    
                    detalles.style.display = 'block';
                    if (span) span.textContent = '👨‍⚕️ Ocultar médicos';
                }
            });
        });
        
        // Cerrar detalles al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.toggle-medicos') && !e.target.closest('.medicos-detalle')) {
                document.querySelectorAll('.medicos-detalle').forEach(detalle => {
                    detalle.style.display = 'none';
                });
                document.querySelectorAll('.toggle-medicos span').forEach(span => {
                    span.textContent = '👨‍⚕️ Ver médicos';
                });
            }
        });
    });
    </script>
</body>
</html>
