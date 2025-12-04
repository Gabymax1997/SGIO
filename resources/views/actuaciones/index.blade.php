<div class="container-fluid px-4">
    <!-- Header Mejorado -->
    <div class="d-flex justify-content-between align-items-center mt-4">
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
        </div>
    </div>

    <!-- Breadcrumb Mejorado -->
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

    <!-- Filtros -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('prestaciones.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Servicio</label>
                    <select name="servicio" class="form-select">
                        <option value="">Todos los servicios</option>
                        @foreach($servicios = \App\Models\Servicio::all() as $servicio)
                            <option value="{{ $servicio->nombre }}" {{ request('servicio') == $servicio->nombre ? 'selected' : '' }}>
                                {{ $servicio->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Mes</label>
                    <select name="mes" class="form-select">
                        <option value="">Todos los meses</option>
                        @php
                            $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                                     'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                        @endphp
                        @foreach($meses as $mes)
                            <option value="{{ $mes }}" {{ request('mes') == $mes ? 'selected' : '' }}>
                                {{ $mes }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Año</label>
                    <select name="anio" class="form-select">
                        @for($i = 2023; $i <= 2025; $i++)
                            <option value="{{ $i }}" {{ request('anio', date('Y')) == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Cards de Estadísticas -->
    <div class="d-flex flex-wrap gap-3 mb-4">
        <div class="flex-fill">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #3498db !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title text-muted mb-2">Total Prestaciones</h6>
                            <h3 class="mb-0" style="color: #2c3e50;">{{ $prestaciones->total() }}</h3>
                            <small class="text-muted">Registros en el sistema</small>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-teeth fa-lg" style="color: #3498db;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex-fill">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #27ae60 !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title text-muted mb-2">Total Cantidad</h6>
                            <h3 class="mb-0" style="color: #2c3e50;">{{ $totalCantidad ?? 0 }}</h3>
                            <small class="text-muted">Suma total de prestaciones</small>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-calculator fa-lg" style="color: #27ae60;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex-fill">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #e74c3c !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title text-muted mb-2">Servicios Activos</h6>
                            <h3 class="mb-0" style="color: #2c3e50;">{{ $totalServicios ?? 0 }}</h3>
                            <small class="text-muted">Servicios con prestaciones</small>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-opacity-10 p-3 rounded">
                                <i class="fas fa-hospital fa-lg" style="color: #e74c3c;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex-fill">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f39c12 !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title text-muted mb-2">Promedio Mensual</h6>
                            <h3 class="mb-0" style="color: #2c3e50;">{{ $promedioMensual ?? 0 }}</h3>
                            <small class="text-muted">Prestaciones por mes</small>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-chart-line fa-lg" style="color: #f39c12;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Prestaciones -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="color: #2c3e50;">
                    <i class="fas fa-list me-2" style="color: #dc3545;"></i>
                    Lista de Prestaciones
                </h5>
                <div class="text-muted small">
                    Mostrando {{ $prestaciones->count() }} de {{ $prestaciones->total() }} registros
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($prestaciones->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Servicio</th>
                                <th>Mes</th>
                                <th class="text-center">Código</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prestaciones as $prestacion)
                                <tr>
                                    <td class="ps-4 fw-bold">{{ $prestacion->servicio->nombre ?? 'Sin servicio' }}</td>
                                    <td>
                                        <span class="badge bg-warning">{{ $prestacion->mes }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-dark">{{ $prestacion->codigo }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">{{ $prestacion->cantidad }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('prestaciones.show', $prestacion->id) }}" class="btn btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('prestaciones.edit', $prestacion->id) }}" class="btn btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('prestaciones.destroy', $prestacion->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar esta prestación?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-teeth fa-4x text-muted"></i>
                    </div>
                    <h5 class="text-muted">No hay prestaciones registradas</h5>
                    <p class="text-muted">Comienza registrando tu primera prestación</p>
                    <a href="{{ route('prestaciones.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Registrar Primera Prestación
                    </a>
                </div>
            @endif
        </div>
        
        @if($prestaciones->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Mostrando página {{ $prestaciones->currentPage() }} de {{ $prestaciones->lastPage() }}
                </div>
                {{ $prestaciones->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .table th {
        border-top: none;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        color: #6c757d;
    }
    
    .table td {
        vertical-align: middle;
        padding: 12px 8px;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
    
    .btn-group .btn {
        border-radius: 4px;
        margin: 0 2px;
    }
</style>
