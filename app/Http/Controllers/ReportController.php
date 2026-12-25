<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reportType = $request->string('type')->toString() ?: 'daily';
        $dateFrom = $request->string('date_from')->toString() ?: Carbon::today()->startOfMonth()->toDateString();
        $dateTo = $request->string('date_to')->toString() ?: Carbon::today()->toDateString();

        $allowedTypes = ['daily', 'monthly', 'yearly', 'events', 'customers', 'invoices', 'pending', 'completed', 'outstanding'];
        if (! in_array($reportType, $allowedTypes, true)) {
            $reportType = 'daily';
        }

        $overview = [
            'revenue_in_range' => (float) Payment::query()->whereBetween('payment_date', [$dateFrom, $dateTo])->sum('amount'),
            'billed_in_range' => (float) Invoice::query()->whereBetween('invoice_date', [$dateFrom, $dateTo])->sum('subtotal_amount'),
            'events_in_range' => Event::query()->whereBetween('event_date', [$dateFrom, $dateTo])->count(),
            'invoices_in_range' => Invoice::query()->whereBetween('invoice_date', [$dateFrom, $dateTo])->count(),
            'total_outstanding' => (float) Invoice::query()->sum('balance_due'),
            'advance_in_range' => (float) Payment::query()->whereBetween('payment_date', [$dateFrom, $dateTo])->where('payment_type', 'advance')->sum('amount'),
        ];

        $data = [];

        if ($reportType === 'daily') {
            $data = Payment::query()
                ->whereBetween('payment_date', [$dateFrom, $dateTo])
                ->selectRaw('payment_date as period, COUNT(*) as payment_count, SUM(amount) as total_amount')
                ->groupBy('payment_date')
                ->orderByDesc('payment_date')
                ->get();
        } elseif ($reportType === 'monthly') {
            $data = Payment::query()
                ->whereBetween('payment_date', [$dateFrom, $dateTo])
                ->get(['payment_date', 'amount'])
                ->groupBy(fn (Payment $payment): string => $payment->payment_date->format('Y-m'))
                ->sortKeysDesc()
                ->map(fn ($group, string $month): object => (object) [
                    'period' => Carbon::createFromFormat('Y-m', $month)->format('F Y'),
                    'payment_count' => $group->count(),
                    'total_amount' => round((float) $group->sum('amount'), 2),
                ])
                ->values();
        } elseif ($reportType === 'yearly') {
            $data = Payment::query()
                ->whereBetween('payment_date', [$dateFrom, $dateTo])
                ->get(['payment_date', 'amount'])
                ->groupBy(fn (Payment $payment): string => $payment->payment_date->format('Y'))
                ->sortKeysDesc()
                ->map(fn ($group, string $year): object => (object) [
                    'period' => $year,
                    'payment_count' => $group->count(),
                    'total_amount' => round((float) $group->sum('amount'), 2),
                ])
                ->values();
        } elseif ($reportType === 'events') {
            $data = Event::query()
                ->with('customer')
                ->whereBetween('event_date', [$dateFrom, $dateTo])
                ->orderBy('event_date')
                ->get();
        } elseif ($reportType === 'customers') {
            $data = Customer::query()
                ->withCount(['events', 'invoices'])
                ->withSum('invoices as billed_sum', 'subtotal_amount')
                ->withSum('payments as paid_sum', 'amount')
                ->withSum('invoices as balance_sum', 'balance_due')
                ->orderByDesc('billed_sum')
                ->get();
        } elseif ($reportType === 'invoices') {
            $data = Invoice::query()
                ->with('customer')
                ->whereBetween('invoice_date', [$dateFrom, $dateTo])
                ->orderByDesc('invoice_date')
                ->orderByDesc('id')
                ->get();
        } elseif ($reportType === 'pending' || $reportType === 'outstanding') {
            $data = Invoice::query()
                ->with('customer')
                ->where('balance_due', '>', 0)
                ->orderByDesc('balance_due')
                ->get();
        } elseif ($reportType === 'completed') {
            $data = Payment::query()
                ->with(['invoice', 'customer', 'receiver'])
                ->whereBetween('payment_date', [$dateFrom, $dateTo])
                ->orderByDesc('payment_date')
                ->orderByDesc('id')
                ->get();
        }

        $settings = Setting::allCached();
        $contactsLine = Setting::contactsLine();

        return view('reports.index', compact(
            'reportType',
            'dateFrom',
            'dateTo',
            'overview',
            'data',
            'settings',
            'contactsLine',
        ));
    }
}
