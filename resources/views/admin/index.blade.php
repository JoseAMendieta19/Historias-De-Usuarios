<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('Panel de Administración') }} - {{ config('app.name', 'Laravel') }}</title>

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
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 2rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .page-header h2 {
                color: #1a202c;
                font-size: 1.875rem;
                font-weight: 700;
            }

            /* Messages */
            .message {
                padding: 1rem 1.25rem;
                border-radius: 8px;
                margin-bottom: 1.5rem;
                font-size: 0.9375rem;
                transition: all 0.2s ease;
            }

            .message-success {
                background: #d4edda;
                border: 1px solid #c3e6cb;
                color: #155724;
                transition: all 0.2s ease;
            }

            .message-error {
                background: #f8d7da;
                border: 1px solid #f5c6cb;
                color: #721c24;
            }

            /* Card */
            .card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                overflow: hidden;
            }

            /* Table */
            .table-container {
                overflow-x: auto;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            thead {
                background: #f7fafc;
                border-bottom: 2px solid #e5e7eb;
            }

            th {
                padding: 1rem;
                text-align: left;
                font-size: 0.875rem;
                font-weight: 600;
                color: #4a5568;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            td {
                padding: 1rem;
                border-bottom: 1px solid #e5e7eb;
                color: #1a202c;
            }

            tbody tr:hover {
                background: #f7fafc;
            }

            tbody tr:last-child td {
                border-bottom: none;
            }

            /* Select */
            select {
                padding: 0.5rem 0.75rem;
                border: 2px solid #e2e8f0;
                border-radius: 6px;
                font-size: 0.875rem;
                cursor: pointer;
                transition: all 0.2s ease;
            }

            select:focus {
                outline: none;
                border-color: #48a39fff;
            }

            select:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            .role-usuario {
                background: #e0f2fe;
                color: #0369a1;
            }

            .role-admin {
                background: #fee2e2;
                color: #991b1b;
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

            .btn-danger {
                background: #e53e3e;
                color: white;
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }

            .btn-danger:hover {
                background: #c53030;
            }

            .text-muted {
                color: #a0aec0;
                font-size: 0.875rem;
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

                .page-header {
                    flex-direction: column;
                    align-items: flex-start;
                }

                table {
                    font-size: 0.875rem;
                }

                th, td {
                    padding: 0.75rem 0.5rem;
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
            <div class="page-header">
                <h2>Panel de Administración</h2>
                <a href="{{ route('admin.create') }}" class="btn btn-primary">
                    + Crear Nuevo Usuario
                </a>
            </div>

            <!-- Messages -->
            @if(session('success'))
                <div class="message message-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="message message-error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Users Table -->
            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.users.updateRole', $user) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <select 
                                            name="role" 
                                            onchange="this.form.submit()" 
                                            class="{{ $user->role === 'admin' ? 'role-admin' : 'role-usuario' }}" 
                                            {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                        >
                                            <option value="usuario" {{ $user->role === 'usuario' ? 'selected' : '' }}>Usuario</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-muted">Tú mismo</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>