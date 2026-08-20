<div class="container-fluid px-4">
    <!-- Header Mejorado -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div>
            <h1 class="h2 mb-0" style="color: #2c3e50; font-weight: 700;">
                <i class="fas fa-plus-circle me-2" style="color: #28a745;"></i>
                Nueva Prestación
            </h1>
            <p class="text-muted mb-0">Registrar prestaciones odontológicas</p>
        </div>
        <div>
            <a href="{{ route('prestaciones.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver al Listado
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
            <li class="breadcrumb-item">
                <a href="{{ route('prestaciones.index') }}" class="text-decoration-none">
                    <i class="fas fa-teeth me-1"></i>
                    Prestaciones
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
                Registro de Prestaciones
            </h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('prestaciones.store') }}" id="prestacionForm">
                @csrf

                <!-- Paso 1: Información Fija -->
                <div class="card mb-4 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Información Base (Común para todas las prestaciones)
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Región -->
                            <div class="col-md-4 mb-3">
                                <label for="region" class="form-label">
                                    <i class="fas fa-map-marker-alt me-1 text-primary"></i>
                                    Región <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('region') is-invalid @enderror" name="region" id="region" required>
                                    <option value="">Seleccionar región...</option>
                                    @foreach($regiones as $region)
                                        <option value="{{ $region->id_regiones }}" 
                                                {{ old('region') == $region->id_regiones ? 'selected' : '' }}>
                                            Región {{ $region->numero }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('region')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Servicio - FILTRADO POR REGIÓN -->
                            <div class="col-md-4 mb-3">
                                <label for="servicio_id" class="form-label">
                                    <i class="fas fa-hospital me-1 text-primary"></i>
                                    Centro de Salud / Servicio <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('servicio_id') is-invalid @enderror" name="servicio_id" id="servicio_id" required disabled>
                                    <option value="">Primero seleccione una región</option>
                                    @foreach($servicios as $servicio)
                                        <option value="{{ $servicio->id_servicios }}" 
                                                data-region="{{ $servicio->id_regiones }}"
                                                {{ old('servicio_id') == $servicio->id_servicios ? 'selected' : '' }}>
                                            {{ $servicio->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('servicio_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="text-info small mt-1" id="servicios-info">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Seleccione una región para ver los servicios disponibles
                                </div>
                            </div>

                            <!-- Médico - FILTRADO POR SERVICIO -->
                            <div class="col-md-4 mb-3">
                                <label for="id_medico" class="form-label">
                                    <i class="fas fa-user-md me-1 text-primary"></i>
                                    Médico/Profesional <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('id_medico') is-invalid @enderror" name="id_medico" id="id_medico" required disabled>
                                    <option value="">Primero seleccione un servicio</option>
                                    @foreach($medicos as $medico)
                                        <option value="{{ $medico->id_medico }}" 
                                                data-servicios="{{ $medico->servicios->pluck('id_servicios')->implode(',') }}"
                                                {{ old('id_medico') == $medico->id_medico ? 'selected' : '' }}>
                                            {{ $medico->nombre }} {{ $medico->apellido }} - DNI: {{ $medico->dni }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_medico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="text-info small mt-1" id="medicos-info">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Seleccione un servicio para ver los médicos disponibles
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paso 2: Prestaciones Múltiples -->
                <div class="card mb-4 border-success">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-list-alt me-2"></i>
                            Prestaciones a Registrar
                        </h6>
                        <button type="button" class="btn btn-light btn-sm" id="agregarPrestacion">
                            <i class="fas fa-plus me-1"></i> Agregar Prestación
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="prestaciones-container">
                            <!-- Primera prestación -->
                            <div class="prestacion-item border rounded p-3 mb-3">
                                <div class="row">
                                    <!-- Mes -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-calendar me-1 text-primary"></i>
                                            Mes <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('prestaciones.0.mes') is-invalid @enderror" name="prestaciones[0][mes]" required>
                                            <option value="">Seleccionar mes...</option>
                                            @php
                                                $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                                                         'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                                            @endphp
                                            @foreach($meses as $mes)
                                                <option value="{{ $mes }}" {{ old('prestaciones.0.mes') == $mes ? 'selected' : '' }}>
                                                    {{ $mes }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('prestaciones.0.mes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Año -->
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-calendar-alt me-1 text-primary"></i>
                                            Año <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('prestaciones.0.anio') is-invalid @enderror" name="prestaciones[0][anio]" required>
                                            <option value="">Seleccionar año...</option>
                                            @for($i = 2023; $i <= 2035; $i++)
                                                <option value="{{ $i }}" {{ old('prestaciones.0.anio', date('Y')) == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                        @error('prestaciones.0.anio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Código -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-barcode me-1 text-primary"></i>
                                            Código <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" step="0.1" class="form-control @error('prestaciones.0.codigo') is-invalid @enderror" 
                                               name="prestaciones[0][codigo]" required 
                                               value="{{ old('prestaciones.0.codigo') }}"
                                               placeholder="Ej: 1234.5">
                                        @error('prestaciones.0.codigo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Cantidad -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-calculator me-1 text-primary"></i>
                                            Cantidad <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" class="form-control @error('prestaciones.0.cantidad') is-invalid @enderror" 
                                               name="prestaciones[0][cantidad]" min="1" required 
                                               value="{{ old('prestaciones.0.cantidad') }}"
                                               placeholder="Ej: 10">
                                        @error('prestaciones.0.cantidad')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Botón Quitar -->
                                    <div class="col-md-1 mb-3 d-flex align-items-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm quitar-prestacion" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Puede agregar múltiples prestaciones para diferentes meses y años
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Información Resumen -->
                <div class="alert alert-info">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-lightbulb fa-2x text-info"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="alert-heading">¿Cómo funciona?</h6>
                            <p class="mb-0">
                                <strong>Paso 1:</strong> Seleccione Región, Centro de Salud y Médico (común para todas las prestaciones).<br>
                                <strong>Paso 2:</strong> Agregue las prestaciones realizadas (puede ser diferentes meses y años con diferentes códigos).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('prestaciones.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Registrar Todas las Prestaciones
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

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
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .btn {
        border-radius: 6px;
        font-weight: 500;
        padding: 10px 20px;
    }

    .alert {
        border-radius: 8px;
        border: none;
    }

    .prestacion-item {
        background-color: #f8f9fa;
        border-left: 4px solid #28a745 !important;
        transition: all 0.3s ease;
    }

    .prestacion-item:hover {
        background-color: #e9ecef;
        transform: translateX(5px);
    }

    .quitar-prestacion {
        transition: all 0.3s ease;
    }

    .quitar-prestacion:not(:disabled):hover {
        background-color: #dc3545;
        color: white;
        transform: scale(1.1);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables para el filtro de servicios y médicos
    const regionSelect = document.getElementById('region');
    const servicioSelect = document.getElementById('servicio_id');
    const medicoSelect = document.getElementById('id_medico');
    const serviciosInfo = document.getElementById('servicios-info');
    const medicosInfo = document.getElementById('medicos-info');
    
    // Precargar todas las opciones
    const serviciosOptions = servicioSelect.querySelectorAll('option[data-region]');
    const medicosOptions = medicoSelect.querySelectorAll('option[data-servicios]');
    
    // Variables para prestaciones múltiples
    let prestacionCount = 1;
    const container = document.getElementById('prestaciones-container');
    const agregarBtn = document.getElementById('agregarPrestacion');

    // ========== FILTRO DE SERVICIOS POR REGIÓN ==========
    regionSelect.addEventListener('change', function() {
        const selectedRegion = this.value;
        
        // Resetear selects
        servicioSelect.innerHTML = '<option value="">Seleccionar servicio...</option>';
        servicioSelect.disabled = true;
        medicoSelect.innerHTML = '<option value="">Seleccionar médico...</option>';
        medicoSelect.disabled = true;
        
        if (!selectedRegion) {
            serviciosInfo.innerHTML = '<i class="fas fa-info-circle me-1"></i> Seleccione una región para ver los servicios disponibles';
            serviciosInfo.className = 'text-info small mt-1';
            medicosInfo.innerHTML = '<i class="fas fa-info-circle me-1"></i> Seleccione una región primero';
            medicosInfo.className = 'text-info small mt-1';
            return;
        }
        
        // Filtrar servicios por región
        let serviciosFiltrados = [];
        serviciosOptions.forEach(option => {
            const regionOption = option.getAttribute('data-region');
            if (regionOption && regionOption === selectedRegion) {
                serviciosFiltrados.push(option.cloneNode(true));
            }
        });
        
        // Actualizar servicios
        if (serviciosFiltrados.length > 0) {
            serviciosFiltrados.forEach(option => {
                servicioSelect.appendChild(option);
            });
            servicioSelect.disabled = false;
            serviciosInfo.innerHTML = `<i class="fas fa-check-circle me-1"></i> ${serviciosFiltrados.length} servicio(s) disponibles`;
            serviciosInfo.className = 'text-success small mt-1';
            
            // Si hay un valor old, seleccionarlo
            const oldServicioValue = "{{ old('servicio_id') }}";
            if (oldServicioValue) {
                servicioSelect.value = oldServicioValue;
                // Disparar cambio en servicio para cargar médicos
                setTimeout(() => servicioSelect.dispatchEvent(new Event('change')), 100);
            }
        } else {
            servicioSelect.innerHTML = '<option value="">No hay servicios para esta región</option>';
            serviciosInfo.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> No hay servicios para esta región';
            serviciosInfo.className = 'text-danger small mt-1';
        }
    });
    
    // ========== FILTRO DE MÉDICOS POR SERVICIO ==========
    servicioSelect.addEventListener('change', function() {
        const selectedServicio = this.value;
        
        // Resetear select de médicos
        medicoSelect.innerHTML = '<option value="">Seleccionar médico...</option>';
        medicoSelect.disabled = true;
        
        if (!selectedServicio) {
            medicosInfo.innerHTML = '<i class="fas fa-info-circle me-1"></i> Seleccione un servicio para ver los médicos disponibles';
            medicosInfo.className = 'text-info small mt-1';
            return;
        }
        
        // Filtrar médicos por servicio (médicos que tengan este servicio en su lista)
        let medicosFiltrados = [];
        medicosOptions.forEach(option => {
            const serviciosArray = option.getAttribute('data-servicios');
            if (serviciosArray && serviciosArray.includes(selectedServicio)) {
                medicosFiltrados.push(option.cloneNode(true));
            }
        });
        
        // Actualizar médicos
        if (medicosFiltrados.length > 0) {
            medicosFiltrados.forEach(option => {
                medicoSelect.appendChild(option);
            });
            medicoSelect.disabled = false;
            medicosInfo.innerHTML = `<i class="fas fa-check-circle me-1"></i> ${medicosFiltrados.length} médico(s) disponibles`;
            medicosInfo.className = 'text-success small mt-1';
            
            // Si hay un valor old, seleccionarlo
            const oldMedicoValue = "{{ old('id_medico') }}";
            if (oldMedicoValue) {
                medicoSelect.value = oldMedicoValue;
            }
        } else {
            medicoSelect.innerHTML = '<option value="">No hay médicos para este servicio</option>';
            medicosInfo.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> No hay médicos asignados a este servicio';
            medicosInfo.className = 'text-danger small mt-1';
        }
    });
    
    // Trigger change si ya hay datos old
        // Función para cargar datos old después de validación
    function cargarDatosOld() {
        const oldRegion = "{{ old('region', '') }}";
        const oldServicioId = "{{ old('servicio_id', '') }}";
        const oldMedicoId = "{{ old('id_medico', '') }}";
        
        if (!oldRegion) return;
        
        console.log('Cargando datos old:', {oldRegion, oldServicioId, oldMedicoId});
        
        // Establecer región
        regionSelect.value = oldRegion;
        
        // Forzar cambio en región para cargar servicios
        const regionChangeEvent = new Event('change');
        regionSelect.dispatchEvent(regionChangeEvent);
        
        // Esperar a que se carguen los servicios (500ms debería ser suficiente)
        setTimeout(() => {
            if (oldServicioId) {
                // Verificar si el servicio existe en las opciones
                const servicioOption = Array.from(servicioSelect.options).find(
                    option => option.value === oldServicioId
                );
                
                if (servicioOption) {
                    servicioSelect.value = oldServicioId;
                    
                    // Forzar cambio en servicio para cargar médicos
                    const servicioChangeEvent = new Event('change');
                    servicioSelect.dispatchEvent(servicioChangeEvent);
                    
                    // Esperar a que se carguen los médicos
                    setTimeout(() => {
                        if (oldMedicoId) {
                            // Verificar si el médico existe en las opciones
                            const medicoOption = Array.from(medicoSelect.options).find(
                                option => option.value === oldMedicoId
                            );
                            
                            if (medicoOption) {
                                medicoSelect.value = oldMedicoId;
                            }
                        }
                    }, 300);
                }
            }
        }, 500);
    }
    
    // Ejecutar después de que todo esté cargado
    document.addEventListener('DOMContentLoaded', cargarDatosOld);
    // ========== PRESTACIONES MÚLTIPLES ==========
    // Agregar nueva prestación
    agregarBtn.addEventListener('click', function() {
        const newPrestacion = document.createElement('div');
        newPrestacion.className = 'prestacion-item border rounded p-3 mb-3';
        newPrestacion.innerHTML = `
            <div class="row">
                <!-- Mes -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">
                        <i class="fas fa-calendar me-1 text-primary"></i>
                        Mes <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" name="prestaciones[${prestacionCount}][mes]" required>
                        <option value="">Seleccionar mes...</option>
                        @php
                            $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                                     'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                        @endphp
                        @foreach($meses as $mes)
                            <option value="{{ $mes }}">{{ $mes }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Año -->
                <div class="col-md-2 mb-3">
                    <label class="form-label">
                        <i class="fas fa-calendar-alt me-1 text-primary"></i>
                        Año <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" name="prestaciones[${prestacionCount}][anio]" required>
                        <option value="">Seleccionar año...</option>
                        @for($i = 2023; $i <= 2035; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Código -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">
                        <i class="fas fa-barcode me-1 text-primary"></i>
                        Código <span class="text-danger">*</span>
                    </label>
                    <input type="number" step="0.1" class="form-control" 
                           name="prestaciones[${prestacionCount}][codigo]" required 
                           placeholder="Ej: 1234.5">
                </div>

                <!-- Cantidad -->
                <div class="col-md-3 mb-3">
                    <label class="form-label">
                        <i class="fas fa-calculator me-1 text-primary"></i>
                        Cantidad <span class="text-danger">*</span>
                    </label>
                    <input type="number" class="form-control" 
                           name="prestaciones[${prestacionCount}][cantidad]" min="1" required 
                           placeholder="Ej: 10">
                </div>

                <!-- Botón Quitar -->
                <div class="col-md-1 mb-3 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-danger btn-sm quitar-prestacion">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;

        container.appendChild(newPrestacion);
        prestacionCount++;

        // Habilitar botones de quitar en todos los items excepto el primero
        actualizarBotonesQuitar();
    });

    // Quitar prestación
    container.addEventListener('click', function(e) {
        if (e.target.closest('.quitar-prestacion')) {
            const item = e.target.closest('.prestacion-item');
            if (item && container.children.length > 1) {
                item.remove();
                reindexarPrestaciones();
                actualizarBotonesQuitar();
            }
        }
    });

    // Reindexar prestaciones después de eliminar
    function reindexarPrestaciones() {
        const items = container.querySelectorAll('.prestacion-item');
        items.forEach((item, index) => {
            const inputs = item.querySelectorAll('input, select');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace(/prestaciones\[\d+\]/, `prestaciones[${index}]`));
                }
            });
        });
        prestacionCount = items.length;
    }

    // Actualizar estado de botones quitar
    function actualizarBotonesQuitar() {
        const botones = container.querySelectorAll('.quitar-prestacion');
        botones.forEach((boton, index) => {
            boton.disabled = index === 0 && botones.length === 1;
        });
    }

    // Validación antes de enviar
    document.getElementById('prestacionForm').addEventListener('submit', function(e) {
        // Validar que se haya seleccionado una región
        if (!regionSelect.value) {
            e.preventDefault();
            alert('Por favor, seleccione una región');
            regionSelect.focus();
            return false;
        }
        
        // Validar que se haya seleccionado un servicio
        if (!servicioSelect.value || servicioSelect.disabled) {
            e.preventDefault();
            alert('Por favor, seleccione un servicio');
            servicioSelect.focus();
            return false;
        }
        
        // Validar que se haya seleccionado un médico
        if (!medicoSelect.value || medicoSelect.disabled) {
            e.preventDefault();
            alert('Por favor, seleccione un médico');
            medicoSelect.focus();
            return false;
        }

        const prestaciones = container.querySelectorAll('.prestacion-item');
        if (prestaciones.length === 0) {
            e.preventDefault();
            alert('Debe agregar al menos una prestación');
            return false;
        }

        // Validar que todos los campos estén llenos
        let todosLlenos = true;
        prestaciones.forEach((prestacion, index) => {
            const mes = prestacion.querySelector(`select[name="prestaciones[${index}][mes]"]`);
            const anio = prestacion.querySelector(`select[name="prestaciones[${index}][anio]"]`);
            const codigo = prestacion.querySelector(`input[name="prestaciones[${index}][codigo]"]`);
            const cantidad = prestacion.querySelector(`input[name="prestaciones[${index}][cantidad]"]`);

            if (!mes.value || !anio.value || !codigo.value || !cantidad.value) {
                todosLlenos = false;
                // Resaltar campos vacíos
                if (!mes.value) mes.classList.add('is-invalid');
                if (!anio.value) anio.classList.add('is-invalid');
                if (!codigo.value) codigo.classList.add('is-invalid');
                if (!cantidad.value) cantidad.classList.add('is-invalid');
            }
        });

        if (!todosLlenos) {
            e.preventDefault();
            alert('Por favor, complete todos los campos de las prestaciones');
            return false;
        }
    });

    // Remover clases de error cuando el usuario complete los campos
    container.addEventListener('input', function(e) {
        if (e.target.classList.contains('is-invalid')) {
            e.target.classList.remove('is-invalid');
        }
    });

    container.addEventListener('change', function(e) {
        if (e.target.classList.contains('is-invalid')) {
            e.target.classList.remove('is-invalid');
        }
    });
});
</script>