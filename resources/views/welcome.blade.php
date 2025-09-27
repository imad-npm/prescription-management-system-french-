<x-app-layout>
    <x-slot name="title">
        Tableau de Bord
    </x-slot>

    <h1 class="text-3xl font-bold text-neutral-800 mb-8">Vue d'overview du Cabinet Médical</h1>

    <!-- Key Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-lg shadow-lg border border-neutral-200 text-center">
            <h2 class="text-xl font-semibold text-primary-700 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 inline-block mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12v-.008zM12 18h.008v.008H12v-.008z" />
                </svg>
                Consultations Aujourd'hui
            </h2>
            <p class="text-4xl font-bold text-primary-600">{{ $consultationsToday }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-lg border border-neutral-200 text-center">
            <h2 class="text-xl font-semibold text-green-700 mb-2">
           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 inline-block mr-2" fill="currentColor" aria-hidden="true">
  <path d="M12 12a4 4 0 100-8 4 4 0 000 8zm0 2c-4.418 0-8 2.239-8 5v1a1 1 0 001 1h14a1 1 0 001-1v-1c0-2.761-3.582-5-8-5z"/>
</svg>
                Total Patients
            </h2>
            <p class="text-4xl font-bold text-green-600">{{ $totalPatients }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-lg border border-neutral-200 text-center">
            <h2 class="text-xl font-semibold text-indigo-700 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 inline-block mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.509 9.015 12.318 8.25 12 8.25c-.318 0-1.509.765-2.622 1.636-1.171.879-1.171 2.303 0 3.182l.879.659m-3.53-6.022l3.53 6.022M15 6.75h.008v.008H15V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                Revenu Aujourd'hui
            </h2>
            <p class="text-4xl font-bold text-indigo-600">{{ number_format($revenueToday, 2, ',', ' ') }} DA</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-lg border border-neutral-200 text-center">
            <h2 class="text-xl font-semibold text-purple-700 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 inline-block mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5M22.5 4.5M12 18.75c-7.952 0-14.4-.979-14.4-2.188v-2.584m16.8-4.004V7.5m-4.5 1.5H12m2.25 4.5H12m2.25 4.5H12M12 3c-1.356 0-2.572.65-3.375 1.69M12 3c1.356 0 2.572.65 3.375 1.69m0 0C15.728 5.24 16.5 6.248 16.5 7.5c0 1.732-1.145 3.371-4.75 3.371S7.5 9.232 7.5 7.5c0-1.25.772-2.26 1.875-2.91M12 18.75v-7.5m-4.5 7.5v-7.5m9 7.5v-7.5" />
                </svg>
                Revenu Ce Mois
            </h2>
            <p class="text-4xl font-bold text-purple-600">{{ number_format($revenueThisMonth, 2, ',', ' ') }} DA</p>
        </div>
    </div>

    <!-- Key Actions -->
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-neutral-800 mb-4">Actions Rapides</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('consultations.create') }}" class="bg-primary-600 text-white px-6 py-4 rounded-lg shadow-md hover:bg-primary-700 transition flex items-center justify-center text-lg font-semibold">
                <span class="w-5 h-5 mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                Nouvelle Consultation
            </a>
            <a href="{{ route('patients.create') }}" class="bg-green-600 text-white px-6 py-4 rounded-lg shadow-md hover:bg-green-700 transition flex items-center justify-center text-lg font-semibold">
                <span class="w-5 h-5 mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                    </svg>
                </span>
                Nouveau Patient
            </a>
            <a href="{{ route('medicaments.create') }}" class="bg-indigo-600 text-white px-6 py-4 rounded-lg shadow-md hover:bg-indigo-700 transition flex items-center justify-center text-lg font-semibold">
                <span class="w-5 h-5 mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75h3m-3 0v3m-1.5-6a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zM12 18.75a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5zM19.5 7.5a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" />
                    </svg>
                </span>
                Nouveau Médicament
            </a>
        </div>
    </div>

    <!-- Reports / History -->
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-neutral-800 mb-4">Rapports / Historique</h2>

        <!-- Filter Form -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <form action="{{ url('/') }}" method="GET" class="flex flex-col md:flex-row md:items-center md:space-x-4">
                <div class="flex-1">
                    <label for="view_type" class="block text-sm font-medium text-gray-700">Type de vue</label>
                    <select id="view_type" name="view_type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="monthly" @if($viewType == 'monthly') selected @endif>Mensuel</option>
                        <option value="weekly" @if($viewType == 'weekly') selected @endif>Hebdomadaire</option>
                        <option value="yearly" @if($viewType == 'yearly') selected @endif>Annuel</option>
                    </select>
                </div>

                <div class="flex-1">
                    <label for="data_type" class="block text-sm font-medium text-gray-700">Type de données</label>
                    <select id="data_type" name="data_type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="consultations" @if($dataType == 'consultations') selected @endif>Consultations</option>
                        <option value="revenue" @if($dataType == 'revenue') selected @endif>Revenu</option>
                    </select>
                </div>

                <div class="flex-1">
                    <label for="year" class="block text-sm font-medium text-gray-700">Année</label>
                    <select id="year" name="year" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" @if($year == $selectedYear) selected @endif>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1" id="month_selector" style="{{ $viewType == 'yearly' ? 'display:none;' : '' }}">
                    <label for="month" class="block text-sm font-medium text-gray-700">Mois</label>
                    <select id="month" name="month" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @if($m == $selectedMonth) selected @endif>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                        @endfor
                    </select>
                </div>

                <div class="mt-4 md:mt-0">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        Filtrer
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-neutral-700">{{ $chartLabel }}</h3>
                <div class="flex items-center space-x-2">
                    <p class="text-xl font-semibold text-blue-600">Total: <span id="chartTotal"></span></p>
                </div>
            </div>
            <canvas id="consultationsChart"></canvas>
        </div>
    </div>

    @push('scripts')
    <script src="{{ asset('js/chart.umd.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle month selector visibility
            const viewTypeSelector = document.getElementById('view_type');
            const monthSelector = document.getElementById('month_selector');
            const dataTypeSelector = document.getElementById('data_type');

            function toggleMonthSelector() {
                if (viewTypeSelector.value === 'yearly') {
                    monthSelector.style.display = 'none';
                } else {
                    monthSelector.style.display = 'block';
                }
            }

            viewTypeSelector.addEventListener('change', toggleMonthSelector);
            toggleMonthSelector(); // Call on load

            // Chart
            const ctx = document.getElementById('consultationsChart').getContext('2d');
            const chartLabels = @json($chartLabels);
            const chartData = @json($chartData);
            const dataType = @json($dataType);

            const chartConfig = {
                type: 'bar',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: dataType === 'revenue' ? 'Revenu (DA)' : 'Nombre de Consultations',
                        data: chartData,
                        backgroundColor: dataType === 'revenue' ? 'rgba(75, 192, 192, 0.6)' : 'rgba(54, 162, 235, 0.6)',
                        borderColor: dataType === 'revenue' ? 'rgba(75, 192, 192, 1)' : 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: dataType === 'revenue' ? 'Revenu (DA)' : 'Nombre de Consultations'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: '{{ $viewType == "yearly" ? "Mois" : ($viewType == "weekly" ? "Semaine" : "Jour") }}'
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('fr-DZ', { style: 'currency', currency: 'DZD', minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(context.parsed.y).replace('DZD', 'DA');
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            };

            new Chart(ctx, chartConfig);

            // Update total display
            const chartTotalElement = document.getElementById('chartTotal');
            const totalValue = chartData.reduce((sum, value) => sum + value, 0);
            console.log(chartTotalElement);
            
            chartTotalElement.textContent = new Intl.NumberFormat('fr-DZ', { style: 'currency', currency: 'DZD', minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(totalValue).replace('DZD', 'DA');
        });
    </script>
    @endpush
</x-app-layout>