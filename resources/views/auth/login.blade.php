<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('Login') }} - {{ config('app.name', 'Laravel') }}</title>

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
                background: linear-gradient(135deg, #48a39fff 0%, #f7f7f7ff 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .container {
                max-width: 480px;
                width: 100%;
                animation: fadeInUp 0.6s ease-out;
            }

            .back-button {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                color: white;
                text-decoration: none;
                font-size: 0.875rem;
                font-weight: 500;
                margin-bottom: 1.5rem;
                padding: 0.5rem 1rem;
                border-radius: 8px;
                transition: all 0.3s ease;
                background: rgba(76, 147, 153, 0.73);
                backdrop-filter: blur(10px);
            }

            .back-button:hover {
                background: rgba(145, 189, 192, 0.59);
                transform: translateX(-4px);
            }

            .back-button svg {
                width: 16px;
                height: 16px;
                fill: white;
            }

            .form-card {
                background: white;
                border-radius: 20px;
                padding: 2rem;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            }

            .logo-container {
                text-align: center;
                margin-bottom: 1rem;
            }

            h2 {
                color: #303c52ff;
                font-size: 1.875rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            .subtitle {
                color: #718096;
                font-size: 0.875rem;
            }

            /* Session Status */
            .status-message {
                background: #d4edda;
                border: 1px solid #c3e6cb;
                color: #155724;
                padding: 0.75rem 1rem;
                border-radius: 8px;
                margin-bottom: 1.5rem;
                font-size: 0.875rem;
            }

            .form-group {
                margin-bottom: 1.25rem;
            }

            label {
                display: block;
                color: #293d61ff;
                font-size: 0.875rem;
                font-weight: 400;
                margin-bottom: 0.5rem;
            }

            .input-wrapper {
                position: relative;
            }

            input[type="text"],
            input[type="email"],
            input[type="password"] {
                width: 100%;
                padding: 0.875rem 1rem;
                border: 2px solid #e2e8f0;
                border-radius: 10px;
                font-size: 0.9375rem;
                transition: all 0.3s ease;
                background: #f7fafc;
            }

            input:focus {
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

            /* Remember Me Checkbox */
            .checkbox-wrapper {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin-bottom: 1.25rem;
            }

            .checkbox-wrapper input[type="checkbox"] {
                width: 18px;
                height: 18px;
                cursor: pointer;
                accent-color: #48a39fff;
            }

            .checkbox-wrapper label {
                margin: 0;
                font-size: 0.875rem;
                font-weight: 500;
                color: #4a5568;
                cursor: pointer;
            }

            .form-footer {
                margin-top: 1.5rem;
            }

            .footer-links {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1.25rem;
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .forgot-password {
                color: #48a39fff;
                text-decoration: none;
                font-size: 0.875rem;
                font-weight: 500;
                transition: color 0.3s ease;
            }

            .forgot-password:hover {
                color: #3a8a87;
                text-decoration: underline;
            }

            .register-link {
                color: #48a39fff;
                text-decoration: none;
                font-size: 0.875rem;
                font-weight: 500;
                transition: color 0.3s ease;
            }

            .register-link:hover {
                color: #3a8a87;
                text-decoration: underline;
            }

            .btn-submit {
                width: 100%;
                padding: 1rem;
                background: linear-gradient(135deg, #66cbeaff 0%, #bea3d8ff 100%);
                color: white;
                border: none;
                border-radius: 10px;
                font-size: 1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(93, 186, 223, 0.4);
            }

            .btn-submit:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 203, 234, 0.5);
            }

            .btn-submit:active {
                transform: translateY(0);
            }

            .btn-submit:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            .divider {
                display: flex;
                align-items: center;
                text-align: center;
                margin: 1.5rem 0;
                color: #a0aec0;
                font-size: 0.875rem;
            }

            .divider::before,
            .divider::after {
                content: '';
                flex: 1;
                border-bottom: 1px solid #e2e8f0;
            }

            .divider span {
                padding: 0 1rem;
            }

            .register-section {
                text-align: center;
                margin-top: 1.25rem;
                padding-top: 1.25rem;
                border-top: 1px solid #e2e8f0;
            }

            .register-section p {
                color: #718096;
                font-size: 0.875rem;
                margin-bottom: 0.5rem;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (max-width: 640px) {
                .form-card {
                    padding: 2rem 1.5rem;
                }

                h2 {
                    font-size: 1.5rem;
                }

                .footer-links {
                    flex-direction: column;
                    align-items: flex-start;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <!-- Botón para regresar -->
            

            <div class="form-card">
                <a href="{{ url('/') }}" class="back-button">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                </a>
                <!-- Logo y título -->
                <div class="logo-container">
                    <h2>Iniciar Sesión</h2>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="status-message">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Formulario -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email">{{ __('Correo electrónico') }}</label>
                        <div class="input-wrapper">
                            <input 
                                id="email" 
                                type="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autofocus 
                                autocomplete="username"
                                placeholder="tu@ejemplo.com"
                            />
                        </div>
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">{{ __('Contraseña') }}</label>
                        <div class="input-wrapper">
                            <input 
                                id="password" 
                                type="password" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                placeholder="Ingresa tu contraseña"
                            />
                        </div>
                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="checkbox-wrapper">
                        <input 
                            id="remember_me" 
                            type="checkbox" 
                            name="remember"
                        />
                        <label for="remember_me">
                            {{ __('Recordarme') }}
                        </label>
                    </div>

                    <div class="form-footer">
                        <!-- Forgot Password Link -->
                        @if (Route::has('password.request'))
                            <div class="footer-links">
                                <a href="{{ route('password.request') }}" class="forgot-password">
                                    {{ __('¿Olvidaste tu contraseña?') }}
                                </a>
                            </div>
                        @endif

                        <!-- Submit Button -->
                        <button type="submit" class="btn-submit">
                            {{ __('Iniciar Sesión') }}
                        </button>

                        <!-- Register Link -->
                        @if (Route::has('register'))
                            <div class="register-section">
                                <p>{{ __('¿No tienes una cuenta?') }}</p>
                                <a href="{{ route('register') }}" class="register-link">
                                    {{ __('Regístrate aquí') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>