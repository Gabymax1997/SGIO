<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div>
            <h1 class="h2 mb-0" style="color: #2c3e50;">
                <i class="fas fa-search me-2" style="color: #3498db;"></i>
                Detalles de Prestaciones
            </h1>
            <p class="text-muted mb-0">
                {{ $medico->nombre }} {{ $medico->apellido }} - {{ $servicio }} - Región {{ $region }} - Año {{ $anio }}
            </p>
        </div>
        <div>
            <a href="{{ route('prestaciones.index', ['anio' => $anio]) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver al Reporte
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-lg mt-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-table me-2"></i>
                Detalle Completo de Prestaciones
            </h5>
        </div>
        <div class="card-body p-0">
            @if($prestaciones->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">Mes</th>
                                <th class="text-center">Código</th>
                                <th class="text-center">Categoría</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalGeneral = 0;
                                $prestacionesOrdenadas = $prestaciones->sortBy('mes');
                            @endphp
                            
                            @foreach($prestacionesOrdenadas as $prestacion)
                                @php
                                    $categoria = 'Otros';
                                    $colorCategoria = 'secondary';
                                    foreach($categorias as $catKey => $catData) {
                                        if (in_array((string)$prestacion->codigo, $catData['codigos'])) {
                                            $categoria = $catData['nombre'];
                                            $colorCategoria = $catData['color'];
                                            break;
                                        }
                                    }
                                    $totalGeneral += $prestacion->cantidad;
                                @endphp
                                <tr>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-primary">{{ $prestacion->mes }}</span>
                                    </td>
                                    <td class="text-center align-middle fw-bold">
                                        {{ $prestacion->codigo }}
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-{{ $colorCategoria }}">
                                            {{ $categoria }}
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-success fs-6">{{ $prestacion->cantidad }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('prestaciones.show', $prestacion->id_prestaciones) }}" 
                                               class="btn btn-outline-info btn-action" 
                                               title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('prestaciones.edit', $prestacion->id_prestaciones) }}" 
                                               class="btn btn-outline-primary btn-action" 
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('prestaciones.destroy', $prestacion->id_prestaciones) }}" 
                                                  method="POST" 
                                                  class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger btn-action" 
                                                        title="Eliminar"
                                                        onclick="return confirm('¿Estás seguro de eliminar esta prestación?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total General:</td>
                                <td class="text-center fw-bold">
                                    <span class="badge bg-success fs-6">{{ $totalGeneral }}</span>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Resumen por Categorías -->
                <div class="mt-4">
                    <h6 class="border-bottom pb-2">Resumen por Categorías</h6>
                    <div class="row">
                        @php
                            $totalesPorCategoria = [];
                            foreach($categorias as $catKey => $categoria) {
                                $totalesPorCategoria[$catKey] = [
                                    'nombre' => $categoria['nombre'],
                                    'color' => $categoria['color'],
                                    'total' => 0
                                ];
                            }
                            $totalesPorCategoria['otros'] = ['nombre' => 'Otros', 'color' => 'secondary', 'total' => 0];
                            
                            foreach($prestaciones as $prestacion) {
                                $encontrado = false;
                                foreach($categorias as $catKey => $categoria) {
                                    if (in_array((string)$prestacion->codigo, $categoria['codigos'])) {
                                        $totalesPorCategoria[$catKey]['total'] += $prestacion->cantidad;
                                        $encontrado = true;
                                        break;
                                    }
                                }
                                if (!$encontrado) {
                                    $totalesPorCategoria['otros']['total'] += $prestacion->cantidad;
                                }
                            }
                        @endphp
                        
                        @foreach($totalesPorCategoria as $catKey => $categoria)
                            @if($categoria['total'] > 0)
                                <div class="col-md-3 col-sm-6 mb-2">
                                    <div class="card border-{{ $categoria['color'] }}">
                                        <div class="card-body py-2">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-medium">{{ $categoria['nombre'] }}</span>
                                                <span class="badge bg-{{ $categoria['color'] }} fs-6">
                                                    {{ $categoria['total'] }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-teeth fa-4x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted mb-3">No hay prestaciones registradas</h5>
                    <p class="text-muted mb-4">No se encontraron prestaciones para {{ $medico->nombre }} {{ $medico->apellido }} en el año {{ $anio }}</p>
                    <a href="{{ route('prestaciones.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Registrar Nueva Prestación
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        background-color: #2c3e50;
        color: white;
        text-transform: uppercase;
    }
    
    .table td {
        vertical-align: middle;
        padding: 10px 8px;
        font-size: 0.9rem;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.4em 0.6em;
    }
    
    .table-bordered {
        border: 2px solid #dee2e6;
    }
    
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }
    
    .btn-action {
        border-radius: 4px;
        margin: 0 1px;
        transition: all 0.2s ease;
    }
    
    .btn-action:hover {
        transform: translateY(-1px);
    }
    
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    /* Colores para categorías */
    .bg-primary { background-color: #3498db !important; }
    .bg-info { background-color: #17a2b8 !important; }
    .bg-warning { background-color: #f39c12 !important; }
    .bg-secondary { background-color: #6c757d !important; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Efecto hover en botones de acción
        const botonesAccion = document.querySelectorAll('.btn-action');
        botonesAccion.forEach(boton => {
            boton.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-1px)';
            });
            boton.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>