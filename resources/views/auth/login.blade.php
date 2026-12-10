<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar — Roma IT</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="login-page row g-0">
        <div class="col-lg-6 d-none d-lg-flex login-visual">
            <div class="login-visual-pattern"></div>

            <div>
                <span class="brand-mark d-inline-flex mb-4">RI</span>
                <h1 class="h2 fw-bold mb-2">Roma IT Asset Manager</h1>
                <p class="text-white-50 mb-5">Control centralizado de equipos tecnológicos para Roma Shopping.</p>
            </div>

            <div>
                <div class="login-feature">
                    <span class="login-feature-icon"><i class="bi bi-laptop"></i></span>
                    <span>Un registro individual por cada equipo, con código interno único.</span>
                </div>
                <div class="login-feature">
                    <span class="login-feature-icon"><i class="bi bi-arrow-left-right"></i></span>
                    <span>Asignaciones y devoluciones trazables, con comprobante imprimible.</span>
                </div>
                <div class="login-feature">
                    <span class="login-feature-icon"><i class="bi bi-bar-chart-line"></i></span>
                    <span>Informes en tiempo real, exportables a CSV y XLSX.</span>
                </div>
            </div>

            <p class="text-white-50 small mb-0">© {{ date('Y') }} Roma Shopping</p>
        </div>

        <div class="col-lg-6 login-form-side">
            <div class="login-card">
                <div class="text-center mb-4 d-lg-none">
                    <span class="brand-mark d-inline-flex mb-3" style="background: linear-gradient(135deg, var(--accent), var(--accent-dark)); color: #06201c;">RI</span>
                </div>
                <h2 class="h4 mb-1">Bienvenido de nuevo</h2>
                <p class="text-muted mb-4">Ingresá con tu cuenta para continuar.</p>

                @if ($errors->any())
                    <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-exclamation-circle"></i>
                        <span>{{ $errors->first('email') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control" autocomplete="username" required autofocus>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" id="password" name="password"
                                   class="form-control" autocomplete="current-password" required>
                        </div>
                    </div>
                    <div class="form-check mb-4">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Ingresar
                    </button>
                </form>

                <p class="text-center text-muted small mt-4 mb-0">
                    <i class="bi bi-shield-check me-1"></i>
                    ¿No podés ingresar? Contactá al administrador del sistema.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
