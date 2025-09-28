<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cabinet Médical' }}</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-neutral-100 text-neutral-800 relative">
    <div>
        <!-- Sidebar -->
        <aside class="w-52 bg-primary-800 text-white shadow-lg flex flex-col flex-none fixed h-full top-0 left-0 z-30">
            <div class="p-4 border-b border-primary-700">
                <a href="{{ route('patients.index') }}" class="text-xl font-bold text-white">Cabinet Médical</a>
            </div>
            <nav class="flex-grow p-4">
                <ul>
                    <li class="mb-3">
                        <a href="{{ url('/') }}" class="flex items-center text-primary-100 hover:text-white hover:bg-primary-700 px-3 py-2 rounded transition duration-200 {{ request()->is('/') ? 'bg-primary-700 text-white' : '' }}">
                            <span class="w-5 h-5 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125h9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h-4.125c-.621 0-1.125.504-1.125 1.125M12 18.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" />
                                </svg>
                            </span>
                            Dashboard
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('patients.index') }}" class="flex items-center
                         text-primary-100 hover:text-white hover:bg-primary-700 px-3 py-2 rounded transition duration-200 {{ request()->routeIs('patients.*') ? 'bg-primary-700 text-white' : '' }}">
                            <span class="w-5 h-5 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </span>
                            Patients
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('consultations.index') }}" class="flex items-center text-primary-100 hover:text-white hover:bg-primary-700 px-3 py-2 rounded transition duration-200 {{ request()->routeIs('consultations.*') ? 'bg-primary-700 text-white' : '' }}">
                            <span class="w-5 h-5 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-3.75 5.25h3.75M6 10.5h.008v.008H6v-.008zM6 15.75h.008v.008H6v-.008zM6 20.25h.008v.008H6v-.008z" />
                                </svg>
                            </span>
                            Consultations
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('ordonnances.index') }}" class="flex items-center text-primary-100 hover:text-white hover:bg-primary-700 px-3 py-2 rounded transition duration-200 {{ request()->routeIs('ordonnances.*') ? 'bg-primary-700 text-white' : '' }}">
                            <span class="w-5 h-5 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h.008v.008H8.25v-.008zm0 3.75h.008v.008H8.25v-.008zm0 3.75h.008v.008H8.25v-.008zM6.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </span>
                            Ordonnances
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('medicaments.index') }}" class="flex items-center text-primary-100 hover:text-white hover:bg-primary-700 px-3 py-2 rounded transition duration-200 {{ request()->routeIs('medicaments.*') ? 'bg-primary-700 text-white' : '' }}">
                            <span class="w-5 h-5 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            Médicaments
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('ordonnance-templates.index') }}" class="flex items-center text-primary-100 hover:text-white hover:bg-primary-700 px-3 py-2 rounded transition duration-200 {{ request()->routeIs('ordonnance-templates.*') ? 'bg-primary-700 text-white' : '' }}">
                            <span class="w-5 h-5 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h.008v.008H8.25v-.008zm0 3.75h.008v.008H8.25v-.008zm0 3.75h.008v.008H8.25v-.008zM6.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </span>
                            Modèles d'Ordonnances
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('doctor.edit') }}" class="flex items-center text-primary-100 hover:text-white hover:bg-primary-700 px-3 py-2 rounded transition duration-200 {{ request()->routeIs('doctor.*') ? 'bg-primary-700 text-white' : '' }}">
                            <span class="w-5 h-5 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </span>
                            Informations du Médecin
                        </a>
                    </li>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="ml-52 flex flex-col min-h-screen">
            <header class="bg-white shadow-md">
                <nav class="container mx-auto px-6 py-4">
                    <!-- The main title/logo can remain here or be removed if the sidebar title is sufficient -->
                    <a href="{{ route('patients.index') }}" class="text-2xl font-bold text-primary-600">Dashboard</a>
                </nav>
            </header>

            <main class="flex-grow container mx-auto px-6 py-8">
                <x-success-alert />
                {{ $slot }}
            </main>

            <footer class="bg-white mt-8 mt-auto py-4">
                <div class="container mx-auto px-6 text-center text-neutral-500">
                    &copy; {{ date('Y') }} Cabinet Médical. Tous droits réservés.
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
    @stack('scripts')
</body>
</html>
