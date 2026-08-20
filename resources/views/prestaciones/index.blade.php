<div class="container-fluid px-3 px-xl-4 prestaciones-page">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">
        <div>
            <h1 class="h2 mb-0" style="color: #2c3e50; font-weight: 700;">
                <i class="fas fa-teeth me-2" style="color: #dc3545;"></i>
                Gestión de Prestaciones
            </h1>
            <p class="text-muted mb-0">Registro y control de prestaciones odontológicas</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('prestaciones.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Nueva Prestación
            </a>
            <div class="btn-group">
                <a href="{{ route('prestaciones.export.reporte', request()->query()) }}" class="btn btn-success">
                    <i class="fas fa-file-excel me-1"></i> Exportar
                </a>
               <!-- <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="visually-hidden">Alternar exportación</span>
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('prestaciones.export.reporte', request()->query()) }}">
                            <i class="fas fa-table me-2"></i> Reporte Consolidado
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('prestaciones.export.excel', request()->query()) }}">
                            <i class="fas fa-list me-2"></i> Listado Completo (Excel)
                        </a>
                    </li>
                </ul> -->
            </div>
        </div>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb" style="background-color: #f8f9fa; border-radius: 8px; padding: 12px 16px;">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}" class="text-decoration-none">
                    <i class="fas fa-home me-1" style="color: #6c757d;"></i>
                    Inicio
                </a>
            </li>
            <li class="breadcrumb-item active" style="color: #dc3545; font-weight: 600;">
                <i class="fas fa-teeth me-1"></i>
                Prestaciones
            </li>
        </ol>
    </nav>

    <!-- Resumen del período -->
    <div class="row g-3 mb-4 prestaciones-stats">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="stat-icon bg-primary-subtle text-primary"><i class="fas fa-list-ol"></i></div>
                    <div><div class="text-muted small">Prestaciones registradas</div><div class="h4 mb-0 fw-bold">{{ number_format($totalCantidad ?? 0) }}</div></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="stat-icon bg-success-subtle text-success"><i class="fas fa-hospital"></i></div>
                    <div><div class="text-muted small">Servicios con actividad</div><div class="h4 mb-0 fw-bold">{{ number_format($totalServicios ?? 0) }}</div></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="stat-icon bg-info-subtle text-info"><i class="fas fa-chart-line"></i></div>
                    <div><div class="text-muted small">Promedio mensual</div><div class="h4 mb-0 fw-bold">{{ number_format($promedioMensual ?? 0, 1) }}</div></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('prestaciones.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small text-muted">Región</label>
                    <select name="region" class="form-select">
                        <option value="">Todas las regiones</option>
                        @for($i = 1; $i <= 20; $i++)
                            <option value="{{ $i }}" {{ request('region') == $i ? 'selected' : '' }}>
                                Región {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <label class="form-label small text-muted">Hospital/Servicio</label>
                    <select name="servicio" class="form-select">
                        <option value="">Todos los servicios</option>
                        @foreach($servicios as $servicio)
                            <option value="{{ $servicio->nombre }}" {{ request('servicio') == $servicio->nombre ? 'selected' : '' }}>
                                {{ $servicio->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small text-muted">Mes</label>
                    <select name="mes" class="form-select">
                        <option value="">Todos los meses</option>
                        @foreach($meses as $mes)
                            <option value="{{ $mes }}" {{ request('mes') == $mes ? 'selected' : '' }}>
                                {{ $mes }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small text-muted">Año</label>
                    <select name="anio" class="form-select">
                        @for($i = 2023; $i <= 2035; $i++)
                            <option value="{{ $i }}" {{ request('anio', date('Y')) == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-12 col-lg-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-filter me-1"></i> Filtrar
                        </button>
                        <a href="{{ route('prestaciones.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-refresh"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Tabla Tipo Excel con Categorías -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0" style="color: #2c3e50;">
                    <i class="fas fa-table me-2" style="color: #dc3545;"></i>
                    Reporte de Prestaciones - Año {{ $anioFiltro ?? date('Y') }}
                </h5>
                <div class="text-muted small">
                    Vista consolidada por región, servicio y médico
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if(!empty($datosAgrupados))
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th rowspan="3" class="text-center align-middle">Región</th>
                                <th rowspan="3" class="text-center align-middle">Servicio</th>
                                <th rowspan="3" class="text-center align-middle">Médico/Profesional</th>
                                @foreach($meses as $mes)
                                    <th colspan="{{ count($categorias) }}" class="text-center">{{ $mes }}</th>
                                @endforeach
                                <th rowspan="3" class="text-center align-middle">Acciones</th>
                            </tr>
                            <tr>
                                @foreach($meses as $mes)
                                    @foreach($categorias as $categoria)
                                        <th class="text-center small bg-{{ $categoria['color'] }} text-white">
                                            {{ $categoria['nombre'] }}
                                        </th>
                                    @endforeach
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($meses as $mes)
                                    @foreach($categorias as $categoria)
                                        <th class="text-center small bg-{{ $categoria['color'] }} bg-opacity-25">Total</th>
                                    @endforeach
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                // Variables para acumular totales por región
                                $totalesPorRegion = [];
                                $totalesPorMesCategoriaRegion = [];
                                $totalGeneralAcumulado = 0;
                            @endphp
                            
                            @foreach($datosAgrupados as $region => $servicios)
                                @php
                                    $rowspan = array_sum(array_map('count', $servicios));
                                    // Inicializar arrays para esta región
                                    $totalesPorRegion[$region] = 0;
                                    $totalesPorMesCategoriaRegion[$region] = [];
                                @endphp
                                
                                @foreach($servicios as $servicioNombre => $medicos)
                                    @php $servicioRowspan = count($medicos); @endphp
                                    @foreach($medicos as $medicoNombre => $datosMedico)
                                        <tr>
                                            @if($loop->first && $loop->parent->first)
                                                <td rowspan="{{ $rowspan }}" class="text-center align-middle fw-bold bg-light">
                                                    Región {{ $region }}
                                                </td>
                                            @endif
                                            
                                            @if($loop->first)
                                                <td rowspan="{{ $servicioRowspan }}" class="align-middle fw-semibold bg-light">
                                                    {{ $servicioNombre }}
                                                </td>
                                            @endif
                                            
                                            <td class="align-middle">
                                                <i class="fas fa-user-md me-2 text-primary"></i>
                                                {{ $medicoNombre }}
                                            </td>
                                            
                                            @foreach($meses as $mes)
                                                @php
                                                    $mesData = $datosMedico['meses'][$mes] ?? [];
                                                @endphp
                                                @foreach($categorias as $catKey => $categoria)
                                                    @php
                                                        $catData = $mesData[$catKey] ?? ['total' => 0];
                                                        
                                                        // Inicializar arrays si no existen para esta región
                                                        if (!isset($totalesPorMesCategoriaRegion[$region][$mes])) {
                                                            $totalesPorMesCategoriaRegion[$region][$mes] = [];
                                                        }
                                                        if (!isset($totalesPorMesCategoriaRegion[$region][$mes][$catKey])) {
                                                            $totalesPorMesCategoriaRegion[$region][$mes][$catKey] = 0;
                                                        }
                                                        
                                                        // Acumular totales por región
                                                        $totalesPorRegion[$region] += $catData['total'];
                                                        $totalesPorMesCategoriaRegion[$region][$mes][$catKey] += $catData['total'];
                                                        $totalGeneralAcumulado += $catData['total'];
                                                    @endphp
                                                    <td class="text-center small fw-bold">
                                                        @if($catData['total'] > 0)
                                                            <span class="badge bg-{{ $categoria['color'] }} p-2">
                                                                {{ $catData['total'] }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">0</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            @endforeach
                                            
                                            <td class="text-center align-middle">
                                                <a href="{{ route('prestaciones.detalles', [
                                                    'region' => $region,
                                                    'servicio' => urlencode($servicioNombre),
                                                    'medico' => $datosMedico['medico_id'],
                                                    'anio' => $anioFiltro
                                                ]) }}" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Ver detalles completos">
                                                    <i class="fas fa-search me-1"></i> Detalles
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                
                                <!-- FILA DE TOTAL POR REGIÓN -->
                                <tr class="table-info fw-bold">
                                    <td colspan="2" class="text-center align-middle">
                                        <i class="fas fa-map-marker-alt me-2"></i>TOTAL REGIÓN {{ $region }}
                                    </td>
                                    <td class="text-center align-middle">
                                        {{ array_sum(array_map('count', $servicios)) }} Médicos
                                    </td>
                                    
                                    @foreach($meses as $mes)
                                        @foreach($categorias as $catKey => $categoria)
                                            @php
                                                $totalMesCategoriaRegion = $totalesPorMesCategoriaRegion[$region][$mes][$catKey] ?? 0;
                                            @endphp
                                            <td class="text-center">
                                                @if($totalMesCategoriaRegion > 0)
                                                    <span class="badge bg-{{ $categoria['color'] }} p-2 fs-6">
                                                        {{ $totalMesCategoriaRegion }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">0</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    @endforeach
                                    
                                    <td class="text-center align-middle">
                                        <span class="badge bg-info p-2 fs-6">{{ $totalesPorRegion[$region] }}</span>
                                    </td>
                                </tr>
                                
                                <!-- Separador entre regiones -->
                                <tr>
                                    <td colspan="{{ 3 + (count($meses) * count($categorias)) + 1 }}" class="p-1 bg-secondary"></td>
                                </tr>
                            @endforeach
                            
                            <!-- FILA DE TOTAL GENERAL DE TODAS LAS REGIONES -->
                            <tr class="table-success fw-bold">
                                <td colspan="3" class="text-center align-middle">
                                    <i class="fas fa-globe-americas me-2"></i>TOTAL GENERAL TODAS LAS REGIONES
                                </td>
                                
                                @foreach($meses as $mes)
                                    @foreach($categorias as $catKey => $categoria)
                                        @php
                                            $totalMesCategoriaGeneral = 0;
                                            foreach($datosAgrupados as $region => $servicios) {
                                                $totalMesCategoriaGeneral += $totalesPorMesCategoriaRegion[$region][$mes][$catKey] ?? 0;
                                            }
                                        @endphp
                                        <td class="text-center">
                                            @if($totalMesCategoriaGeneral > 0)
                                                <span class="badge bg-{{ $categoria['color'] }} p-2 fs-6">
                                                    {{ $totalMesCategoriaGeneral }}
                                                </span>
                                            @else
                                                <span class="text-muted">0</span>
                                            @endif
                                        </td>
                                    @endforeach
                                @endforeach
                                
                                <td class="text-center align-middle">
                                    <span class="badge bg-success p-2 fs-6">{{ $totalGeneralAcumulado }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-teeth fa-4x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted mb-3">No hay prestaciones registradas</h5>
                    <p class="text-muted mb-4">Comienza registrando tu primera prestación en el sistema</p>
                    <a href="{{ route('prestaciones.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i> Registrar Primera Prestación
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .prestaciones-page {
        width: 100%;
        max-width: none;
    }

    .prestaciones-stats .card {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .prestaciones-stats .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .12) !important;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 1.2rem;
    }

    .table-responsive {
        max-height: calc(100vh - 310px);
        min-height: 420px;
    }

    .table th {
        font-weight: 600;
        font-size: 0.7rem;
        background-color: #2c3e50;
        color: white;
        white-space: nowrap;
    }
    
    .table td {
        vertical-align: middle;
        padding: 8px 4px;
        font-size: 0.8rem;
    }

    .table {
        min-width: 2100px;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.25em 0.5em;
        min-width: 35px;
    }
    
    .table-bordered {
        border: 2px solid #dee2e6;
    }
    
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .stats-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    }
    
    /* Colores para categorías */
    .bg-success { background-color: #28a745 !important; }
    .bg-primary { background-color: #3498db !important; }
    .bg-info { background-color: #17a2b8 !important; }
    .bg-warning { background-color: #f39c12 !important; }
    
    /* Estilos para las filas de totales */
    .table-info {
        background-color: #d1ecf1 !important;
    }
    
    .table-info td {
        background-color: #d1ecf1 !important;
        font-weight: bold;
        border-top: 2px solid #17a2b8 !important;
    }
    
    .table-success {
        background-color: #d1e7dd !important;
    }
    
    .table-success td {
        background-color: #d1e7dd !important;
        font-weight: bold;
        border-top: 3px solid #28a745 !important;
    }
    
    .bg-secondary {
        background-color: #6c757d !important;
        height: 3px !important;
        padding: 0 !important;
    }
    
    .fs-6 {
        font-size: 0.9rem !important;
        padding: 0.4em 0.8em !important;
    }
    
    /* Mejor contraste para badges */
    .bg-success, .bg-primary, .bg-info, .bg-warning {
        color: white !important;
    }
    
    /* Iconos en totales */
    .fa-map-marker-alt {
        color: #17a2b8;
    }
    
    .fa-globe-americas {
        color: #28a745;
    }
</style>
