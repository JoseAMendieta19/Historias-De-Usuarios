<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <!-- Styles -->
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
                text-align: center;
                max-width: 500px;
                width: 100%;
            }

            .logo-container {
                margin-bottom: 3rem;
                animation: fadeInDown 0.8s ease-out;
            }

            .logo {
                width: 120px;
                height: 120px;
                background: white;
                border-radius: 24px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                margin-bottom: 1.5rem;
            }


            h1 {
                color: white;
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            }


            .button-container {
                display: flex;
                flex-direction: column;
                gap: 1rem;
                animation: fadeInUp 0.8s ease-out 0.2s both;
            }

            .btn {
                padding: 1rem 2.5rem;
                font-size: 1.125rem;
                font-weight: 600;
                text-decoration: none;
                border-radius: 12px;
                transition: all 0.3s ease;
                display: inline-block;
                border: 2px solid transparent;
                cursor: pointer;
                position: relative;
                overflow: hidden;
            }

            .btn::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
                transform: translate(-50%, -50%);
                transition: width 0.6s, height 0.6s;
            }

            .btn:hover::before {
                width: 300px;
                height: 300px;
            }

            .btn span {
                position: relative;
                z-index: 1;
            }

            .btn-primary {
                background: white;
                color: #667eea;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            }

            .btn-primary:active {
                transform: translateY(0);
            }

            .btn-secondary {
                background: transparent;
                color: white;
                border: 2px solid white;
            }

            .btn-secondary:hover {
                background: white;
                color: #667eea;
                transform: translateY(-2px);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            }

            .btn-secondary:active {
                transform: translateY(0);
            }

            .features {
                margin-top: 3rem;
                display: flex;
                justify-content: center;
                gap: 2rem;
                flex-wrap: wrap;
                animation: fadeIn 1s ease-out 0.4s both;
            }

            .feature {
                color: rgba(255, 255, 255, 0.9);
                font-size: 0.875rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .feature svg {
                width: 20px;
                height: 20px;
                fill: white;
            }

            @keyframes fadeInDown {
                from {
                    opacity: 0;
                    transform: translateY(-30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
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

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }

            @media (max-width: 640px) {
                h1 {
                    font-size: 2rem;
                }

                .subtitle {
                    font-size: 1rem;
                }

                .btn {
                    padding: 0.875rem 2rem;
                    font-size: 1rem;
                }

                .features {
                    gap: 1rem;
                }
            }

            /* Variante oscura opcional */
            @media (prefers-color-scheme: dark) {
                body {
                    background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
                }
            }
        </style>
    </head>
    <body>
        <div class="container">

            @if (Route::has('login'))
                <div class="button-container">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                            <span>Ir al Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <span>Iniciar Sesión</span>
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-secondary">
                                <span>Registrarse</span>
                            </a>
                        @endif
                    @endauth
                </div>
            @endif

        </div>
    </body>
</html>