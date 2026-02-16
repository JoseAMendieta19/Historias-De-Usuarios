<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('Crear Nuevo Usuario') }} - {{ config('app.name', 'Laravel') }}</title>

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

            /* Back Button */
            .back-link {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                color: #4a5568;
                text-decoration: none;
                font-size: 0.9375rem;
                font-weight: 500;
                margin-bottom: 1.5rem;
                padding: 0.5rem 1rem;
                border-radius: 8px;
                transition: all 0.2s ease;
            }

            .back-link:hover {
                background: #f7fafc;
                color: #48a39fff;
            }

            .back-link svg {
                width: 18px;
                height: 18px;
                fill: currentColor;
            }

            .page-header {
                margin-bottom: 2rem;
            }

            .page-header h2 {
                color: #1a202c;
                font-size: 1.875rem;
                font-weight: 700;
            }

            /* Card */
            .card {
                background: white;
                padding: 2rem;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                max-width: 600px;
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

            input[type="text"],
            input[type="email"],
            input[type="password"],
            select {
                width: 100%;
                padding: 0.875rem 1rem;
                border: 2px solid #e2e8f0;
                border-radius: 8px;
                font-size: 0.9375rem;
                transition: all 0.3s ease;
                background: #f7fafc;
            }

            input:focus,
            select:focus {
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

            /* Buttons */
            .button-group {
                display: flex;
                gap: 1rem;
                margin-top: 1.5rem;
            }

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

                .button-group {
                    flex-direction: column;
                }

                .btn {
                    width: 100%;
                    text-align: center;
                }
            }
        </style>
    </head>
    <body>
        <!-- Sidebar -->
        <div class="sidebar">
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Inicio
                </a>

                <a href="{{ route('profile.show') }}" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                    Mi Perfil
                </a>

                <a href="{{ route('admin.index') }}" class="nav-item active">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                    Administración
                </a>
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
            <!-- Back Link -->
            <a href="{{ route('admin.index') }}" class="back-link">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                </svg>
                Volver a Administración
            </a>

            <div class="page-header">
                <h2>Crear Nuevo Usuario</h2>
            </div>

            <!-- Form Card -->
            <div class="card">
                <form method="POST" action="{{ route('admin.store') }}">
                    @csrf

                    <!-- Nombre -->
                    <div class="form-group">
                        <label for="name">Nombre</label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name') }}" 
                            required
                            placeholder="Nombre completo del usuario"
                        />
                        @error('name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            value="{{ old('email') }}" 
                            required
                            placeholder="correo@ejemplo.com"
                        />
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Contraseña -->
                    <div class="form-group">
                        <label for="password">Contraseña</label>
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

                    <!-- Rol -->
                    <div class="form-group">
                        <label for="role">Rol</label>
                        <select name="role" id="role" required>
                            <option value="usuario" {{ old('role') === 'usuario' ? 'selected' : '' }}>Usuario</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                        @error('role')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            Crear Usuario
                        </button>
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>