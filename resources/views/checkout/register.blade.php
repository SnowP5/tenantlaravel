<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - ContaSoft</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    <link rel="shortcut icon" href="{{ asset('frontend/assets/images/favicon.png') }}" type="image/x-icon" />

</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <!-- Header -->
    <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 py-4">
        <div class="container mx-auto px-4 flex items-center justify-between">
            <img src="{{ asset('frontend/assets/images/logo/logo.svg') }}" alt="ContaSoft" class="h-10 dark:hidden">
            <img src="{{ asset('frontend/assets/images/logo/logo-white.svg') }}" alt="ContaSoft" class="h-10 hidden dark:block">

            <!-- Dark Mode Toggle -->
            <label for="themeSwitcher" class="inline-flex items-center cursor-pointer" aria-label="themeSwitcher">
                <input type="checkbox" name="themeSwitcher" id="themeSwitcher" class="sr-only" />
                <span class="block text-gray-800 dark:hidden">
                    <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.3125 1.50001C12.675 1.31251 12.0375 1.16251 11.3625 1.05001C10.875 0.975006 10.35 1.23751 10.1625 1.68751C9.93751 2.13751 10.05 2.70001 10.425 3.00001C13.0875 5.47501 14.0625 9.11251 12.975 12.525C11.775 16.3125 8.25001 18.975 4.16251 19.0875C3.63751 19.0875 3.22501 19.425 3.07501 19.9125C2.92501 20.4 3.15001 20.925 3.56251 21.1875C4.50001 21.75 5.43751 22.2 6.37501 22.5C7.46251 22.8375 8.58751 22.9875 9.71251 22.9875C11.625 22.9875 13.5 22.5 15.1875 21.5625C17.85 20.1 19.725 17.7375 20.55 14.8875C22.1625 9.26251 18.975 3.37501 13.3125 1.50001ZM18.9375 14.4C18.2625 16.8375 16.6125 18.825 14.4 20.0625C12.075 21.3375 9.41251 21.6 6.90001 20.85C6.63751 20.775 6.33751 20.6625 6.07501 20.55C10.05 19.7625 13.35 16.9125 14.5875 13.0125C15.675 9.56251 15 5.92501 12.7875 3.07501C17.5875 4.68751 20.2875 9.67501 18.9375 14.4Z" />
                    </svg>
                </span>
                <span class="hidden text-white dark:block">
                    <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_2172_3070)">
                            <path d="M12 6.89999C9.18752 6.89999 6.90002 9.18749 6.90002 12C6.90002 14.8125 9.18752 17.1 12 17.1C14.8125 17.1 17.1 14.8125 17.1 12C17.1 9.18749 14.8125 6.89999 12 6.89999ZM12 15.4125C10.125 15.4125 8.58752 13.875 8.58752 12C8.58752 10.125 10.125 8.58749 12 8.58749C13.875 8.58749 15.4125 10.125 15.4125 12C15.4125 13.875 13.875 15.4125 12 15.4125Z" />
                            <path d="M12 4.2375C12.45 4.2375 12.8625 3.8625 12.8625 3.375V1.5C12.8625 1.05 12.4875 0.637497 12 0.637497C11.55 0.637497 11.1375 1.0125 11.1375 1.5V3.4125C11.1375 3.8625 11.55 4.2375 12 4.2375Z" />
                            <path d="M12 19.7625C11.55 19.7625 11.1375 20.1375 11.1375 20.625V22.5C11.1375 22.95 11.5125 23.3625 12 23.3625C12.45 23.3625 12.8625 22.9875 12.8625 22.5V20.5875C12.8625 20.1375 12.45 19.7625 12 19.7625Z" />
                            <path d="M18.1125 6.74999C18.3375 6.74999 18.5625 6.67499 18.7125 6.48749L19.9125 5.28749C20.25 4.94999 20.25 4.42499 19.9125 4.08749C19.575 3.74999 19.05 3.74999 18.7125 4.08749L17.5125 5.28749C17.175 5.62499 17.175 6.14999 17.5125 6.48749C17.6625 6.67499 17.8875 6.74999 18.1125 6.74999Z" />
                            <path d="M5.32501 17.5125L4.12501 18.675C3.78751 19.0125 3.78751 19.5375 4.12501 19.875C4.27501 20.025 4.50001 20.1375 4.72501 20.1375C4.95001 20.1375 5.17501 20.0625 5.32501 19.875L6.52501 18.675C6.86251 18.3375 6.86251 17.8125 6.52501 17.475C6.18751 17.175 5.62501 17.175 5.32501 17.5125Z" />
                            <path d="M22.5 11.175H20.5875C20.1375 11.175 19.725 11.55 19.725 12.0375C19.725 12.4875 20.1 12.9 20.5875 12.9H22.5C22.95 12.9 23.3625 12.525 23.3625 12.0375C23.3625 11.55 22.95 11.175 22.5 11.175Z" />
                            <path d="M4.23751 12C4.23751 11.55 3.86251 11.1375 3.37501 11.1375H1.50001C1.05001 11.1375 0.637512 11.5125 0.637512 12C0.637512 12.45 1.01251 12.8625 1.50001 12.8625H3.41251C3.86251 12.8625 4.23751 12.45 4.23751 12Z" />
                            <path d="M18.675 17.5125C18.3375 17.175 17.8125 17.175 17.475 17.5125C17.1375 17.85 17.1375 18.375 17.475 18.7125L18.675 19.9125C18.825 20.0625 19.05 20.175 19.275 20.175C19.5 20.175 19.725 20.1 19.875 19.9125C20.2125 19.575 20.2125 19.05 19.875 18.7125L18.675 17.5125Z" />
                            <path d="M5.32501 4.125C4.98751 3.7875 4.46251 3.7875 4.12501 4.125C3.78751 4.4625 3.78751 4.9875 4.12501 5.325L5.32501 6.525C5.47501 6.675 5.70001 6.7875 5.92501 6.7875C6.15001 6.7875 6.37501 6.7125 6.52501 6.525C6.86251 6.1875 6.86251 5.6625 6.52501 5.325L5.32501 4.125Z" />
                        </g>
                    </svg>
                </span>
            </label>
        </div>
    </header>

    <!-- Progress Bar -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="container mx-auto px-4 py-6">
            <div class="flex items-center justify-between max-w-4xl mx-auto">
                <!-- Step 1 -->
                <div class="flex items-center flex-1">
                    <div class="flex items-center justify-center w-8 h-8 bg-green-500 text-white rounded-full">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Elige un plan</span>
                    <div class="flex-1 h-0.5 bg-gray-300 dark:bg-gray-600 mx-4"></div>
                </div>

                <!-- Step 2 -->
                <div class="flex items-center flex-1">
                    <div class="flex items-center justify-center w-8 h-8 bg-green-500 text-white rounded-full font-semibold">
                        2
                    </div>
                    <span class="ml-2 text-sm font-semibold text-gray-900 dark:text-white">Crea tu cuenta y Finaliza tu compra</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <a href="{{ route('landing') }}" class="flex items-center text-blue-500 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300 mb-6">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Regresar
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-8xl mx-auto">
            <!-- Form Section -->
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-lg shadow-sm p-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2 text-center">Crea tu cuenta</h1>
                <p class="text-gray-600 dark:text-gray-300 text-center mb-8">
                    Es rápido y sencillo, ingresa los siguientes datos y explora todas las herramientas y características que tenemos para ti.
                </p>

                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- Tipo Documento -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                Tipo Documento <span class="text-red-500">*</span>
                            </label>
                            <select name="tipo_documento" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Seleccionar</option>
                                <option value="CC">Cédula de Ciudadanía</option>
                                <option value="CE">Cédula de Extranjería</option>
                                <option value="NIT">NIT</option>
                            </select>

                            @error('tipo_documento')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Número de documento -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                Número de documento <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="numero_documento" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('numero_documento')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Nombres y apellidos -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                Nombres y apellidos <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nombreCompleto" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('nombreCompleto')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- Celular -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                Celular <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="telefono" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('telefono')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- E-mail -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                E-mail <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('email')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Confirmar e-mail -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                Confirmar e-mail <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email_confirmation" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <!-- Contraseña -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                Contraseña <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('password')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Confirmar contraseña -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                Confirmar contraseña <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Subdominio -->
                        <div>
                            <label class="block text-sm text-gray-700 dark:text-gray-300 mb-2">
                                Subdominio <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-stretch">
                                <input type="text" name="domain" required id="domainInput"
                                    class="flex-1 min-w-0 px-4 py-2 border border-r-0 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-l-md focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="miempresa">
                                <span class="inline-flex items-center px-3 border border-l-0 border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-600 text-gray-500 dark:text-gray-300 text-xs whitespace-nowrap rounded-r-md">
                                    .{{ str_replace(['http://', 'https://'], '', config('app.url')) }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Solo letras minúsculas (a-z), números (0-9) y guiones (-). Ejemplo: mi-empresa, contabilidad2025
                            </p>
                            @error('domain')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                            <div id="domainAvailability" class="mt-1 text-sm hidden"></div>
                        </div>

                    </div>

                    <!-- Terms -->
                    <p class="text-xs text-gray-600 text-center mb-4">
                        Al hacer clic, autorizo a que contasoft trate mis datos conforme a lo descrito en la
                        <a href="#" class="text-blue-500 hover:underline">Política de Privacidad</a>,
                        cree una cuenta con mis datos en www.contasoft.com y me ofrezca servicios propios y/o de terceros.
                    </p>

                    <!-- reCAPTCHA -->
                    <div class="flex items-center justify-center mb-6 text-xs text-gray-500 dark:text-gray-400">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        protected by reCAPTCHA -
                        <a href="#" class="text-blue-500 dark:text-blue-400 hover:underline ml-1">Privacy</a>
                        <span class="mx-1">-</span>
                        <a href="#" class="text-blue-500 dark:text-blue-400 hover:underline">Terms</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700 text-white py-3 rounded-md font-semibold transition-colors">
                        Crea tu cuenta e ir a pagar
                    </button>
                </form>
            </div>

            <!-- Summary Section -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Resumen de compra</h2>

                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Producto</h3>
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-900 dark:text-white">{{ $plan->name }}</p>
                                {{-- <button class="text-xs text-blue-500 hover:underline">Ver detalle</button> --}}
                            </div>
                            <p class="text-gray-900 dark:text-white font-semibold">${{ number_format($plan->price) }}</p>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mb-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                            <span class="text-gray-900 dark:text-white">${{ number_format($plan->price) }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-4">
                            <span class="text-gray-600 dark:text-gray-400">Impuestos</span>
                            <span class="text-gray-900 dark:text-white">$0</span>
                        </div>
                    </div>

                    {{-- <div class="mb-4">
                        <div class="flex gap-2">
                            <input
                                type="text"
                                placeholder="Código de descuento"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            <button class="px-4 py-2 bg-blue-500 text-white rounded-md text-sm font-semibold hover:bg-blue-600">
                                Validar
                            </button>
                        </div>
                    </div> --}}

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-900 dark:text-white">Total a pagar</span>
                            <span class="text-xl font-bold text-gray-900 dark:text-white">${{ number_format($plan->price) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const domainInput = document.getElementById('domainInput');
        const domainAvailability = document.getElementById('domainAvailability');
        let timeout = null;

        domainInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const domain = this.value.trim();

            if (domain.length < 3) {
                domainAvailability.classList.add('hidden');
                return;
            }

            domainAvailability.innerHTML = '<span class="text-gray-500">⏳ Verificando...</span>';
            domainAvailability.classList.remove('hidden');

            timeout = setTimeout(() => {
                fetch(`/api/check-domain?domain=${encodeURIComponent(domain)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.available) {
                            domainAvailability.innerHTML = '<span class="text-green-600">✓ Subdominio disponible</span>';
                        } else {
                            domainAvailability.innerHTML = '<span class="text-red-600">✗ Este subdominio ya está en uso</span>';
                        }
                    })
                    .catch(() => {
                        domainAvailability.innerHTML = '<span class="text-gray-500">Error al verificar</span>';
                    });
            }, 500);
        });

        // Dark Mode Script
        const themeSwitcher = document.getElementById('themeSwitcher');
        const userTheme = localStorage.getItem('theme');
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches;

        // Initial Theme Check
        const themeCheck = () => {
            if (userTheme === 'dark' || (!userTheme && systemTheme)) {
                document.documentElement.classList.add('dark');
                return;
            }
        };

        // Manual Theme Switch
        const themeSwitch = () => {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                return;
            }
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        };

        // Call theme switch on clicking button
        themeSwitcher.addEventListener('click', () => {
            themeSwitch();
        });

        // Invoke theme check on initial load
        themeCheck();
    </script>
</body>
</html>
