<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('Mi Perfil') }} - {{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                background: #f5f5f5;
                display: flex;
                min-height: 100vh;
            }

            /* Sidebar */
            .sidebar {
                width: 260px;
                background: white;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
                display: flex;
                flex-direction: column;
            }

            .sidebar-header {
                padding: 2rem 1.5rem;
                border-bottom: 1px solid #e5e7eb;
            }

            .sidebar-header h1 {
                color: #1a202c;
                font-size: 1.5rem;
                font-weight: 700;
            }

            .sidebar-nav {
                flex: 1;
                padding: 1.5rem 0;
            }

            .nav-item {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 0.875rem 1.5rem;
                color: #4a5568;
                text-decoration: none;
                transition: all 0.2s ease;
                border-left: 3px solid transparent;
            }

            .nav-item:hover,
            .nav-item.active {
                background: #f7fafc;
                color: #48a39fff;
                border-left-color: #48a39fff;
            }

            .nav-item svg {
                width: 20px;
                height: 20px;
                fill: currentColor;
            }

            .sidebar-footer {
                padding: 1.5rem;
                border-top: 1px solid #e5e7eb;
            }

            .btn-logout {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                padding: 0.75rem;
                background: #fee;
                color: #e53e3e;
                border: none;
                border-radius: 8px;
                font-size: 0.9375rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
            }

            .btn-logout:hover {
                background: #e53e3e;
                color: white;
            }

            .btn-logout svg {
                width: 18px;
                height: 18px;
                fill: currentColor;
            }

            /* Main Content */
            .main-content {
                flex: 1;
                padding: 2rem;
                overflow-y: auto;
            }

            .page-header {
                margin-bottom: 2rem;
            }

            .page-header h2 {
                color: #1a202c;
                font-size: 1.875rem;
                font-weight: 700;
            }

            /* Cards */
            .card {
                background: white;
                padding: 2rem;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                margin-bottom: 1.5rem;
            }

            .card h3 {
                color: #1a202c;
                font-size: 1.25rem;
                font-weight: 700;
                margin-bottom: 1.5rem;
            }

            /* Info Items */
            .info-item {
                margin-bottom: 1.25rem;
            }

            .info-label {
                color: #718096;
                font-size: 0.875rem;
                margin-bottom: 0.25rem;
            }

            .info-value {
                color: #1a202c;
                font-size: 1.125rem;
                font-weight: 600;
            }

            /* Form */
            .form-group {
                margin-bottom: 1.25rem;
            }

            label {
                display: block;
                color: #2d3748;
                font-size: 0.875rem;
                font-weight: 600;
                margin-bottom: 0.5rem;
            }

            input[type="password"] {
                width: 100%;
                padding: 0.875rem 1rem;
                border: 2px solid #e2e8f0;
                border-radius: 8px;
                font-size: 0.9375rem;
                transition: all 0.3s ease;
                background: #f7fafc;
            }

            input[type="password"]:focus {
                outline: none;
                border-color: #48a39fff;
                background: white;
                box-shadow: 0 0 0 3px rgba(72, 163, 159, 0.1);
            }

            .error-message {
                color: #e53e3e;
                font-size: 0.8125rem;
                margin-top: 0.5rem;
                display: block;
            }

            .success-message {
                background: #d4edda;
                border: 1px solid #c3e6cb;
                color: #155724;
                padding: 0.875rem 1rem;
                border-radius: 8px;
                margin-bottom: 1.5rem;
                font-size: 0.9375rem;
            }

            /* Buttons */
            .btn {
                padding: 0.75rem 1.5rem;
                border-radius: 8px;
                font-size: 0.9375rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
                border: none;
                text-decoration: none;
                display: inline-block;
            }

            .btn-primary {
                background: linear-gradient(135deg, #66cbeaff 0%, #bea3d8ff 100%);
                color: white;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(102, 203, 234, 0.4);
            }

            .btn-secondary {
                background: #e5e7eb;
                color: #4a5568;
            }

            .btn-secondary:hover {
                background: #d1d5db;
            }

            /* Mobile */
            @media (max-width: 768px) {
                body {
                    flex-direction: column;
                }

                .sidebar {
                    width: 100%;
                }

                .main-content {
                    padding: 1rem;
                }

                .card {
                    padding: 1.5rem;
                }
            }
        </style>
    </head>
    <body>
        <!-- Sidebar -->
        <div class="sidebar">
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Inicio
                </a>

                <a href="{{ route('profile.show') }}" class="nav-item {{ request()->routeIs('profile.show') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                    Mi Perfil
                </a>

                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.index') }}" class="nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                    Administración
                </a>
                @endif
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                        </svg>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <h2>Mi Perfil</h2>
            </div>

            <!-- Información Personal -->
            <div class="card">
                <h3>Información Personal</h3>
                
                <div class="info-item">
                    <p class="info-label">Nombre</p>
                    <p class="info-value">{{ auth()->user()->name }}</p>
                </div>

                <div class="info-item">
                    <p class="info-label">Email</p>
                    <p class="info-value">{{ auth()->user()->email }}</p>
                </div>

                <div class="info-item">
                    <p class="info-label">Rol</p>
                    <p class="info-value">{{ auth()->user()->role }}</p>
                </div>
            </div>

            <!-- Cambiar Contraseña -->
            <div class="card">
                <h3>Cambiar Contraseña</h3>

                @if(session('success'))
                    <div class="success-message">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PUT')

                    <!-- Contraseña actual -->
                    <div class="form-group">
                        <label for="current_password">Contraseña Actual</label>
                        <input 
                            type="password" 
                            name="current_password" 
                            id="current_password" 
                            required
                            placeholder="Ingresa tu contraseña actual"
                        />
                        @error('current_password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Nueva contraseña -->
                    <div class="form-group">
                        <label for="password">Nueva Contraseña</label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            required
                            placeholder="Mínimo 8 caracteres"
                        />
                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirmar contraseña -->
                    <div class="form-group">
                        <label for="password_confirmation">Confirmar Nueva Contraseña</label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            id="password_confirmation" 
                            required
                            placeholder="Repite tu nueva contraseña"
                        />
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Actualizar Contraseña
                    </button>
                </form>
            </div>
        </div>
    </body>
</html>