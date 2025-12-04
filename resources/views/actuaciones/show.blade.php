
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div>
            <h1 class="h2 mb-0">Detalles de Actuación</h1>
        </div>
        <div>
            <a href="{{ route('actuaciones.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-lg mt-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Región:</strong> {{ $actuacion->region }}</p>
                    <p><strong>Servicio:</strong> {{ $actuacion->servicio }}</p>
                    <p><strong>Profesional:</strong> {{ $actuacion->medico_profesional }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Mes:</strong> {{ $actuacion->mes }} {{ $actuacion->anio }}</p>
                    <p><strong>Consultas:</strong> {{ $actuacion->cons }}</p>
                    <p><strong>Prestaciones:</strong> {{ $actuacion->pres }}</p>
                    <p><strong>Total:</strong> <span class="badge bg-primary">{{ $actuacion->total }}</span></p>
                </div>
            </div>
            @if($actuacion->novedad)
            <div class="mt-3">
                <strong>Novedad:</strong>
                <p class="text-muted">{{ $actuacion->novedad }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
