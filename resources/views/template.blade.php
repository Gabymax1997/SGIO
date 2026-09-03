<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>SGIO</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="{{ asset('css/template.css')}}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h1.mt-4 {
            color: #343a40;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .breadcrumb {
            background-color: #e9ecef;
            border-radius: 0.25rem;
            padding: 0.75rem 1rem;
        }

        /* Estilo para las cards para que tengan sombra y efecto hover */
        .card {
            border-radius: 0.75rem;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        /* Estilo para el footer fijo del logo */
        #logo-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            padding: 15px 0;
            background-color: #ffffffcc; /* blanco semitransparente */
            box-shadow: 0 -2px 6px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        #logo-footer img {
            width: 150px;
            height: auto;
        }

        /* Para que el contenido no quede tapado por el footer */
        #layoutSidenav_content {
            padding-bottom: 80px; /* espacio suficiente para el footer */
        }

        /* Estilo para el menú superior de login/logout */
        .top-menu {
            text-align: right;
            padding: 10px;
            font-weight: bold;
            background-color: #343a40;
            color: white;
            font-size: 14px;
        }
        .top-menu a,
        .top-menu form button {
            color: #ffc107;
            font-weight: 600;
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            font: inherit;
        }
        .top-menu a:hover,
        .top-menu form button:hover {
            text-decoration: underline;
            color: #fff3cd;
        }
    </style>
</head>
<body>

    <div class="top-menu">
        @auth
            Bienvenido, {{ Auth::user()->name }} ({{ Auth::user()->isAdmin() ? 'Administrador' : 'Usuario común' }}) |
            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.users.index') }}">Administrar usuarios</a> |
            @endif
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        @else
            <a href="{{ route('login') }}">Iniciar sesión</a>
        @endauth
    </div>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Sistema Gestión Insumos Odontológicos</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">SGIO</li>
                </ol>
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-primary text-white mb-4">
                            <div class="card-body">Stocks</div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="{{ route('stocks.index') }}">Ver Stock</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-warning text-white mb-4">
                            <div class="card-body">Envios</div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="{{ route('envios.index') }}">Ver Envíos</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success text-white mb-4">
                            <div class="card-body">Servicios</div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="{{ route('servicios.index') }}">Ver Servicios</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-danger text-white mb-4">
                            <div class="card-body">Prestaciones</div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="{{ route('prestaciones.index') }}">Ver Prestaciones</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- CORREGIDO: Actuaciones con la ruta correcta -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-info text-white mb-4">
                            <div class="card-body">Actuaciones</div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="{{ route('actuaciones.index') }}">Ver Actuaciones</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-chart-bar me-1"></i>
                                Envíos vs prestaciones por insumo
                            </div>
                            <div class="card-body pb-0">
                                <form method="GET" action="{{ route('dashboard') }}" class="row align-items-end g-3">
                                    <div class="col-md-6 col-lg-4">
                                        <label for="producto_id" class="form-label">Insumo a comparar</label>
                                        <select id="producto_id" name="producto_id" class="form-select" onchange="this.form.submit()">
                                            <option value="">Todos los insumos</option>
                                            @foreach($productos as $producto)
                                                <option value="{{ $producto->id_producto }}" @selected($productoId === $producto->id_producto)>
                                                    {{ $producto->nombre_producto }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 col-lg-2">
                                        <label for="anio" class="form-label">Año</label>
                                        <input type="number" id="anio" name="anio" class="form-control" min="2000" max="2100" value="{{ $anio }}">
                                    </div>
                                    <div class="col-md-6 col-lg-2">
                                        <label for="mes_desde" class="form-label">Desde mes</label>
                                        <select id="mes_desde" name="mes_desde" class="form-select">
                                            <option value="">Todos</option>
                                            @foreach(['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'] as $numero => $mes)
                                                <option value="{{ $numero + 1 }}" @selected($mesDesde === $numero + 1)>{{ $mes }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 col-lg-2">
                                        <label for="mes_hasta" class="form-label">Hasta mes</label>
                                        <select id="mes_hasta" name="mes_hasta" class="form-select">
                                            <option value="">Todos</option>
                                            @foreach(['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'] as $numero => $mes)
                                                <option value="{{ $numero + 1 }}" @selected($mesHasta === $numero + 1)>{{ $mes }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 col-lg-2">
                                        <label for="region_id" class="form-label">Región</label>
                                        <select id="region_id" name="region_id" class="form-select">
                                            <option value="">Todas</option>
                                            @foreach($regiones as $region)
                                                <option value="{{ $region->id_regiones }}" @selected($regionId === $region->id_regiones)>Región {{ $region->numero }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <label for="servicio_id" class="form-label">Hospital</label>
                                        <select id="servicio_id" name="servicio_id" class="form-select">
                                            <option value="">Todos</option>
                                            @foreach($servicios as $servicio)
                                                <option value="{{ $servicio->id_servicios }}" @selected($servicioId === $servicio->id_servicios)>{{ $servicio->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 col-lg-2">
                                        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                                    </div>
                                </form>
                            </div>
                            <div class="card-body" style="height: 420px;">
                                <canvas id="serviciosChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('serviciosChart');
            if (!canvas) return;

            const labels = @json($comparacionPorServicio->pluck('servicio'));
            const enviado = @json($comparacionPorServicio->pluck('total_enviado')->map(fn ($total) => (int) $total));
            const consumido = @json($comparacionPorServicio->pluck('total_consumido')->map(fn ($total) => (int) $total));

            if (!labels.length) {
                const ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.font = '16px Segoe UI';
                ctx.textAlign = 'center';
                ctx.fillStyle = '#6c757d';
                ctx.fillText('No hay datos de envíos ni prestaciones para mostrar', canvas.width / 2, canvas.height / 2);
                return;
            }

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Enviado',
                            data: enviado,
                            backgroundColor: '#0d6efd',
                            borderRadius: 6
                        },
                        {
                            label: 'Consumido',
                            data: consumido,
                            backgroundColor: '#198754',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
