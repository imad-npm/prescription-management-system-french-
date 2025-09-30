<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getDashboardData(array $filters = []): array
    {
        $consultationsToday = Consultation::whereDate('date_consultation', Carbon::today())->count();
        $totalPatients = Patient::count();

        // Revenue statistics
        $totalRevenue = Consultation::sum('prix');
        $revenueToday = Consultation::whereDate('date_consultation', Carbon::today())->sum('prix');
        $revenueThisWeek = Consultation::whereBetween('date_consultation', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('prix');
        $revenueThisMonth = Consultation::whereMonth('date_consultation', Carbon::now()->month)->sum('prix');

        // Chart data
        $viewType = $filters['view_type'] ?? 'monthly';
        $dataType = $filters['data_type'] ?? 'consultations';
        $selectedYear = (int)($filters['year'] ?? Carbon::now()->year);
        $selectedMonth = (int)($filters['month'] ?? Carbon::now()->month);

        $chartData = $this->getChartData($viewType, $dataType, $selectedYear, $selectedMonth);
        $chartLabels = $chartData['labels'];
        $chartValues = $chartData['values'];
        $chartLabel = $chartData['label'];

        $availableYears = Consultation::select(DB::raw("strftime('%Y', date_consultation) as year"))
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return compact(
            'consultationsToday',
            'totalPatients',
            'totalRevenue',
            'revenueToday',
            'revenueThisWeek',
            'revenueThisMonth',
            'chartLabels',
            'chartValues',
            'chartLabel',
            'availableYears',
            'selectedYear',
            'selectedMonth',
            'viewType',
            'dataType',
        );
    }

    protected function getChartData(string $viewType, string $dataType, int $selectedYear, int $selectedMonth): array
    {
        $query = Consultation::whereYear('date_consultation', $selectedYear);

        if ($viewType === 'monthly') {
            $query->whereMonth('date_consultation', $selectedMonth);
        }

        $data = [];
        if ($dataType === 'revenue') {
            $data = $query->select(DB::raw("CAST(strftime('%d', date_consultation) AS INT) as day"), DB::raw('SUM(prix) as value'))->groupBy('day')->pluck('value', 'day')->toArray();
        } else {
            $data = $query->select(DB::raw("CAST(strftime('%d', date_consultation) AS INT) as day"), DB::raw('COUNT(*) as value'))->groupBy('day')->pluck('value', 'day')->toArray();
        }

        $chartLabels = [];
        $chartValues = [];
        $chartTitle = '';

        if ($viewType === 'yearly') {
            if ($dataType === 'revenue') {
                $data = Consultation::whereYear('date_consultation', $selectedYear)
                    ->select(DB::raw("CAST(strftime('%m', date_consultation) AS INT) as month"), DB::raw('SUM(prix) as value'))
                    ->groupBy('month')
                    ->pluck('value', 'month')
                    ->toArray();
            } else {
                $data = Consultation::whereYear('date_consultation', $selectedYear)
                    ->select(DB::raw("CAST(strftime('%m', date_consultation) AS INT) as month"), DB::raw('COUNT(*) as value'))
                    ->groupBy('month')
                    ->pluck('value', 'month')
                    ->toArray();
            }

            $chartTitle = ($dataType === 'revenue' ? 'Revenu en ' : 'Consultations en ') . $selectedYear;
            for ($i = 1; $i <= 12; $i++) {
                $value = $data[$i] ?? 0;
                $chartLabels[] = Carbon::create()->month($i)->format('F');
                $chartValues[] = $value;
            }
        } else { // monthly
            $chartTitle = ($dataType === 'revenue' ? 'Revenu en ' : 'Consultations en ') . Carbon::create()->month($selectedMonth)->format('F') . " {$selectedYear}";
            $daysInMonth = Carbon::create($selectedYear, $selectedMonth)->daysInMonth;
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $value = $data[$i] ?? 0;
                $chartLabels[] = $i;
                $chartValues[] = $value;
            }
        }

        return [
            'labels' => $chartLabels,
            'values' => $chartValues,
            'label' => $chartTitle,
        ];
    }
}
