
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div>
            <h1 class="h2 mb-0" style="color: #2c3e50; font-weight: 700;">
                <i class="fas fa-plus-circle me-2" style="color: #28a745;"></i>
                Nueva Actuación
            </h1>
            <p class="text-muted mb-0">Registrar nueva actuación odontológica</p>
        </div>
        <div>
            <a href="{{ route('actuaciones.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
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
            <li class="breadcrumb-item">
                <a href="{{ route('actuaciones.index') }}" class="text-decoration-none">
                    <i class="fas fa-clipboard-list me-1"></i>
                    Actuaciones
                </a>
            </li>
            <li class="breadcrumb-item active" style="color: #28a745; font-weight: 600;">
                <i class="fas fa-plus-circle me-1"></i>
                Nueva
            </li>
        </ol>
    </nav>

    <!-- Formulario -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0" style="color: #2c3e50;">
                <i class="fas fa-edit me-2"></i>
                Información de la Actuación
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('actuaciones.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <!-- Región -->
                    <div class="col-md-6 mb-3">
                        <label for="region" class="form-label">
                            <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                            Región <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('region') is-invalid @enderror" id="region" name="region" required>
                            <option value="">Seleccionar región...</option>
                            @for($i = 1; $i <= 20; $i++)
                                <option value="{{ $i }}" {{ old('region') == $i ? 'selected' : '' }}>
                                    Región {{ $i }}
                                </option>
                            @endfor
                        </select>
                        @error('region')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Servicio -->
                    <div class="col-md-6 mb-3">
                        <label for="servicio" class="form-label">
                            <i class="fas fa-hospital me-1 text-primary"></i>
                            Servicio <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('servicio') is-invalid @enderror" id="servicio" name="servicio" required>
                            <option value="">Seleccionar servicio...</option>
                            @foreach($servicios as $servicio)
                                <option value="{{ $servicio }}" {{ old('servicio') == $servicio ? 'selected' : '' }}>
                                    {{ $servicio }}
                                </option>
                            @endforeach
                        </select>
                        @error('servicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Médico/Profesional -->
                <div class="mb-3">
                    <label for="medico_profesional" class="form-label">
                        <i class="fas fa-user-md me-1 text-primary"></i>
                        Médico/Profesional <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control @error('medico_profesional') is-invalid @enderror" 
                           id="medico_profesional" name="medico_profesional" 
                           value="{{ old('medico_profesional') }}" 
                           placeholder="Ej: Dr. Juan Pérez" required>
                    @error('medico_profesional')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Novedad -->
                <div class="mb-3">
                    <label for="novedad" class="form-label">
                        <i class="fas fa-sticky-note me-1 text-primary"></i>
                        Novedad u Observaciones
                    </label>
                    <textarea class="form-control @error('novedad') is-invalid @enderror" 
                              id="novedad" name="novedad" rows="3" 
                              placeholder="Especificaciones o detalles de la actuación...">{{ old('novedad') }}</textarea>
                    @error('novedad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <!-- Mes -->
                    <div class="col-md-4 mb-3">
                        <label for="mes" class="form-label">
                            <i class="fas fa-calendar me-1 text-primary"></i>
                            Mes <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('mes') is-invalid @enderror" id="mes" name="mes" required>
                            <option value="">Seleccionar mes...</option>
                            @foreach($meses as $mes)
                                <option value="{{ $mes }}" {{ old('mes') == $mes ? 'selected' : '' }}>
                                    {{ $mes }}
                                </option>
                            @endforeach
                        </select>
                        @error('mes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Año -->
                    <div class="col-md-4 mb-3">
                        <label for="anio" class="form-label">
                            <i class="fas fa-calendar-alt me-1 text-primary"></i>
                            Año <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('anio') is-invalid @enderror" id="anio" name="anio" required>
                            <option value="">Seleccionar año...</option>
                            @for($i = 2023; $i <= 2025; $i++)
                                <option value="{{ $i }}" {{ old('anio', date('Y')) == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                        @error('anio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Consultas -->
                    <div class="col-md-6 mb-3">
                        <label for="cons" class="form-label">
                            <i class="fas fa-stethoscope me-1 text-success"></i>
                            N° de Consultas <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control @error('cons') is-invalid @enderror" 
                               id="cons" name="cons" value="{{ old('cons', 0) }}" 
                               min="0" required>
                        @error('cons')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Cantidad de consultas realizadas</small>
                    </div>

                    <!-- Prestaciones -->
                    <div class="col-md-6 mb-3">
                        <label for="pres" class="form-label">
                            <i class="fas fa-teeth me-1 text-danger"></i>
                            N° de Prestaciones <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control @error('pres') is-invalid @enderror" 
                               id="pres" name="pres" value="{{ old('pres', 0) }}" 
                               min="0" required>
                        @error('pres')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Cantidad de prestaciones realizadas</small>
                    </div>
                </div>

                <!-- Total Calculado -->
                <div class="mb-4 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Consultas:</strong> 
                            <span id="total-cons" class="badge bg-success fs-6">0</span>
                        </div>
                        <div class="col-md-4">
                            <strong>Prestaciones:</strong> 
                            <span id="total-pres" class="badge bg-danger fs-6">0</span>
                        </div>
                        <div class="col-md-4">
                            <strong>Total General:</strong> 
                            <span id="total-general" class="badge bg-primary fs-6">0</span>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('actuaciones.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Guardar Actuación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script para calcular totales en tiempo real -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const consInput = document.getElementById('cons');
    const presInput = document.getElementById('pres');
    const totalCons = document.getElementById('total-cons');
    const totalPres = document.getElementById('total-pres');
    const totalGeneral = document.getElementById('total-general');

    function calcularTotales() {
        const cons = parseInt(consInput.value) || 0;
        const pres = parseInt(presInput.value) || 0;
        const total = cons + pres;

        totalCons.textContent = cons;
        totalPres.textContent = pres;
        totalGeneral.textContent = total;
    }

    consInput.addEventListener('input', calcularTotales);
    presInput.addEventListener('input', calcularTotales);
    
    // Calcular al cargar la página
    calcularTotales();
});
</script>

<style>
.form-label {
    font-weight: 600;
    color: #495057;
}

.form-control, .form-select {
    border-radius: 6px;
    border: 1px solid #dee2e6;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus, .form-select:focus {
    border-color: #17a2b8;
    box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
}

.btn {
    border-radius: 6px;
    font-weight: 500;
    padding: 10px 20px;
}

.badge {
    font-size: 1rem;
    padding: 0.5em 0.75em;
}
</style>
