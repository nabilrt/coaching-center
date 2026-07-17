<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = now();

        $stats = [
            'students' => Student::where('status', 'active')->count(),
            'classes' => AcademicClass::where('is_active', true)->count(),
            'month_collection' => (float) Payment::whereMonth('paid_on', $now->month)
                ->whereYear('paid_on', $now->year)->sum('amount'),
            'total_collection' => (float) Payment::sum('amount'),
            'total_due' => (float) Invoice::whereIn('status', ['unpaid', 'partial'])
                ->selectRaw('COALESCE(SUM(net_amount - paid_amount),0) as d')->value('d'),
        ];

        $recentPayments = Payment::with('student')->latest()->limit(8)->get();
        $recentAdmissions = Student::with('academicClass')->latest()->limit(8)->get();

        // Fee defaulters: active students with outstanding balances.
        $defaulters = Student::with('academicClass')
            ->where('status', 'active')
            ->whereHas('invoices', fn ($q) => $q->whereIn('status', ['unpaid', 'partial']))
            ->limit(8)
            ->get();

        // Collection trend for the last 6 months (for the chart).
        $trend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = $now->copy()->subMonths($i);
            $trend[] = [
                'label' => $m->format('M Y'),
                'total' => (float) Payment::whereMonth('paid_on', $m->month)
                    ->whereYear('paid_on', $m->year)->sum('amount'),
            ];
        }

        return view('dashboard', compact('stats', 'recentPayments', 'recentAdmissions', 'defaulters', 'trend'));
    }
}
