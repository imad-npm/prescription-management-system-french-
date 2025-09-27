<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $consultationsToday = Consultation::whereDate('date_consultation', Carbon::today())->count();
        $totalPatients = Patient::count();

        // Revenue statistics
        $totalRevenue = Consultation::sum('prix');
        $revenueToday = Consultation::whereDate('date_consultation', Carbon::today())->sum('prix');
        $revenueThisWeek = Consultation::whereBetween('date_consultation', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('prix');
        $revenueThisMonth = Consultation::whereMonth('date_consultation', Carbon::now()->month)->sum('prix');

        // Filter logic
        $viewType = $request->input('view_type', 'monthly');
        $dataType = $request->input('data_type', 'consultations'); // New filter for data type
        $selectedYear = (int)$request->input('year', Carbon::now()->year);
        $selectedMonth = (int)$request->input('month', Carbon::now()->month);

        $chartLabels = [];
        $chartData = [];
        $chartLabel = '';

        $query = Consultation::whereYear('date_consultation', $selectedYear);

        if ($viewType === 'monthly') {
            $query->whereMonth('date_consultation', $selectedMonth);
        }

        $data = $dataType === 'revenue'
            ? $query->select(DB::raw("strftime('%d', date_consultation) as day"), DB::raw('SUM(prix) as value'))->groupBy('day')->pluck('value', 'day')->toArray()
            : $query->select(DB::raw("strftime('%d', date_consultation) as day"), DB::raw('COUNT(*) as value'))->groupBy('day')->pluck('value', 'day')->toArray();

        if ($viewType === 'yearly') {
            $data = $dataType === 'revenue'
                ? $query->select(DB::raw("strftime('%m', date_consultation) as month"), DB::raw('SUM(prix) as value'))->groupBy('month')->pluck('value', 'month')->toArray()
                : $query->select(DB::raw("strftime('%m', date_consultation) as month"), DB::raw('COUNT(*) as value'))->groupBy('month')->pluck('value', 'month')->toArray();
        }

        switch ($viewType) {
            case 'yearly':
                $chartLabel = ($dataType === 'revenue' ? 'Revenu en ' : 'Consultations en ') . $selectedYear;
                for ($i = 1; $i <= 12; $i++) {
                    $month = str_pad($i, 2, '0', STR_PAD_LEFT);
                    $chartLabels[] = Carbon::create()->month($i)->format('F');
                    $chartData[] = $data[$month] ?? 0;
                }
                break;
            case 'monthly':
            default:
                $chartLabel = ($dataType === 'revenue' ? 'Revenu en ' : 'Consultations en ') . Carbon::create()->month($selectedMonth)->format('F') . " {$selectedYear}";
                $daysInMonth = Carbon::create($selectedYear, $selectedMonth)->daysInMonth;
                for ($i = 1; $i <= $daysInMonth; $i++) {
                    $day = str_pad($i, 2, '0', STR_PAD_LEFT);
                    $chartLabels[] = $i;
                    $chartData[] = $data[$day] ?? 0;
                }
                break;
        }

        $availableYears = Consultation::select(DB::raw("strftime('%Y', date_consultation) as year"))
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('welcome', compact(
            'consultationsToday',
            'totalPatients',
            'totalRevenue',
            'revenueToday',
            'revenueThisWeek',
            'revenueThisMonth',
            'chartLabels',
            'chartData',
            'chartLabel',
            'availableYears',
            'selectedYear',
            'selectedMonth',
            'viewType',
            'dataType'
        ));
    }
}