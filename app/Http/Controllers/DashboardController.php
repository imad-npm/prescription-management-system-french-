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

        // Filter logic
        $viewType = $request->input('view_type', 'monthly');
        $selectedYear = (int)$request->input('year', Carbon::now()->year);
        $selectedMonth = (int)$request->input('month', Carbon::now()->month);

        $chartLabels = [];
        $chartCounts = [];
        $chartLabel = 'Consultations';

        switch ($viewType) {
            case 'yearly':
                $chartLabel = "Consultations en {$selectedYear}";
                $data = Consultation::select(
                    DB::raw("strftime('%m', date_consultation) as month"),
                    DB::raw('COUNT(*) as count')
                )
                    ->whereYear('date_consultation', $selectedYear)
                    ->groupBy('month')
                    ->pluck('count', 'month')
                    ->toArray();

                $totalConsultationsForPeriod = 0;
                for ($i = 1; $i <= 12; $i++) {
                    $month = str_pad($i, 2, '0', STR_PAD_LEFT);
                    $chartLabels[] = Carbon::create()->month($i)->format('F');
                    $count = $data[$month] ?? 0;
                    $chartCounts[] = $count;
                    $totalConsultationsForPeriod += $count;
                }
                break;

            case 'weekly':
                $chartLabel = "Consultations par semaine pour " . Carbon::create()->month($selectedMonth)->format('F') . " {$selectedYear}";
                $date = Carbon::create($selectedYear, $selectedMonth);
                
                // Fetch consultations for the month
                $consultations = Consultation::whereYear('date_consultation', $selectedYear)
                    ->whereMonth('date_consultation', $selectedMonth)
                    ->get()
                    ->groupBy(function($date) {
                        return Carbon::parse($date->date_consultation)->format('W'); // Group by week number
                    });

                $weeksInMonth = (int)Carbon::create($selectedYear, $selectedMonth)->endOfMonth()->format('W') - (int)Carbon::create($selectedYear, $selectedMonth)->startOfMonth()->format('W') + 1;
                if($selectedMonth==1){
                    $weeksInMonth = (int)Carbon::create($selectedYear, $selectedMonth)->endOfMonth()->format('W') ;

                }


                $startOfWeek = Carbon::create($selectedYear, $selectedMonth)->startOfMonth()->startOfWeek();
                
                $totalConsultationsForPeriod = 0;
                for ($i = 0; $i < $weeksInMonth; $i++) {
                    $weekLabel = 'Semaine ' . ($i + 1);
                    $chartLabels[] = $weekLabel;
                    
                    $weekOfYear = $startOfWeek->weekOfYear;
                    $count = isset($consultations[$weekOfYear]) ? count($consultations[$weekOfYear]) : 0;
                    $chartCounts[] = $count;
                    $totalConsultationsForPeriod += $count;
                    
                    $startOfWeek->addWeek();
                }
                break;

            case 'monthly':
            default:
                $chartLabel = "Consultations en " . Carbon::create()->month($selectedMonth)->format('F') . " {$selectedYear}";
                $date = Carbon::create($selectedYear, $selectedMonth);
                $daysInMonth = $date->daysInMonth;

                $data = Consultation::select(
                    DB::raw("strftime('%d', date_consultation) as day"),
                    DB::raw('COUNT(*) as count')
                )
                    ->whereYear('date_consultation', $selectedYear)
                    ->whereMonth('date_consultation', $selectedMonth)
                    ->groupBy('day')
                    ->pluck('count', 'day')
                    ->toArray();

                $totalConsultationsForPeriod = 0;
                for ($i = 1; $i <= $daysInMonth; $i++) {
                    $day = str_pad($i, 2, '0', STR_PAD_LEFT);
                    $chartLabels[] = $i;
                    $count = $data[$day] ?? 0;
                    $chartCounts[] = $count;
                    $totalConsultationsForPeriod += $count;
                }
                break;
        }

        // Get available years for the filter dropdown
        $availableYears = Consultation::select(DB::raw("strftime('%Y', date_consultation) as year"))
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('welcome', compact(
            'consultationsToday',
            'totalPatients',
            'chartLabels',
            'chartCounts',
            'chartLabel',
            'availableYears',
            'selectedYear',
            'selectedMonth',
            'viewType',
            'totalConsultationsForPeriod' // Add this line
        ));
    }
}
