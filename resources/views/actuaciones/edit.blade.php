
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div>
            <h1 class="h2 mb-0" style="color: #2c3e50; font-weight: 700;">
                <i class="fas fa-edit me-2" style="color: #ffc107;"></i>
                Editar Actuación
            </h1>
            <p class="text-muted mb-0">Modificar actuación existente</p>
        </div>
        <div>
            <a href="{{ route('actuaciones.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-lg mt-4">
        <div class="card-body">
            <form action="{{ route('actuaciones.update', $actuacion->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- Mismo formulario que create pero con values -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="region" class="form-label">Región</label>
                        <select class="form-select" id="region" name="region" required>
                            @for($i = 1; $i <= 20; $i++)
                                <option value="{{ $i }}" {{ $actuacion->region == $i ? 'selected' : '' }}>
                                    Región {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="servicio" class="form-label">Servicio</label>
                        <select class="form-select" id="servicio" name="servicio" required>
                            @foreach($servicios as $servicio)
                                <option value="{{ $servicio }}" {{ $actuacion->servicio == $servicio ? 'selected' : '' }}>
                                    {{ $servicio }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="medico_profesional" class="form-label">Médico/Profesional</label>
                    <input type="text" class="form-control" id="medico_profesional" name="medico_profesional" 
                           value="{{ $actuacion->medico_profesional }}" required>
                </div>

                <div class="mb-3">
                    <label for="novedad" class="form-label">Novedad</label>
                    <textarea class="form-control" id="novedad" name="novedad" rows="3">{{ $actuacion->novedad }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="mes" class="form-label">Mes</label>
                        <select class="form-select" id="mes" name="mes" required>
                            @foreach($meses as $mes)
                                <option value="{{ $mes }}" {{ $actuacion->mes == $mes ? 'selected' : '' }}>
                                    {{ $mes }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="anio" class="form-label">Año</label>
                        <select class="form-select" id="anio" name="anio" required>
                            @for($i = 2023; $i <= 2025; $i++)
                                <option value="{{ $i }}" {{ $actuacion->anio == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cons" class="form-label">Consultas</label>
                        <input type="number" class="form-control" id="cons" name="cons" 
                               value="{{ $actuacion->cons }}" min="0" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="pres" class="form-label">Prestaciones</label>
                        <input type="number" class="form-control" id="pres" name="pres" 
                               value="{{ $actuacion->pres }}" min="0" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('actuaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
