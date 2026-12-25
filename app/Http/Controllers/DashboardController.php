<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $totalCustomers = Customer::query()->count();
        $totalEvents = Event::query()->count();
        $upcomingEventsCount = Event::query()
            ->whereDate('event_date', '>=', $today)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->count();
        $completedEventsCount = Event::query()->where('status', 'completed')->count();

        $totalInvoices = Invoice::query()->count();
        $totalQuotations = Quotation::query()->whereIn('status', ['draft', 'sent', 'approved'])->count();
        $totalRevenue = (float) Payment::query()->sum('amount');
        $advancePayments = (float) Payment::query()->where('payment_type', 'advance')->sum('amount');
        $pendingInvoicesCount = Invoice::query()->whereIn('payment_status', ['unpaid', 'partially_paid'])->count();
        $outstandingAmount = (float) Invoice::query()->sum('balance_due');
        $totalBilled = (float) Invoice::query()->sum('subtotal_amount');

        $months = collect(range(5, 0))->map(function (int $offset): Carbon {
            return Carbon::today()->startOfMonth()->subMonths($offset);
        });

        $startRange = $months->first()->toDateString();
        $monthlyPayments = Payment::query()
            ->whereDate('payment_date', '>=', $startRange)
            ->get(['payment_date', 'amount'])
            ->groupBy(fn (Payment $payment): string => $payment->payment_date->format('Y-m'))
            ->map(fn ($group): float => round((float) $group->sum('amount'), 2));

        $monthlyInvoiced = Invoice::query()
            ->whereDate('invoice_date', '>=', $startRange)
            ->get(['invoice_date', 'subtotal_amount'])
            ->groupBy(fn (Invoice $invoice): string => $invoice->invoice_date->format('Y-m'))
            ->map(fn ($group): float => round((float) $group->sum('subtotal_amount'), 2));

        $revenueChart = [
            'labels' => $months->map(fn (Carbon $month): string => $month->format('M Y'))->values()->all(),
            'billed' => $months->map(fn (Carbon $month): float => (float) ($monthlyInvoiced[$month->format('Y-m')] ?? 0))->values()->all(),
            'collected' => $months->map(fn (Carbon $month): float => (float) ($monthlyPayments[$month->format('Y-m')] ?? 0))->values()->all(),
        ];

        $paymentStatusCounts = [
            'paid' => Invoice::query()->where('payment_status', 'paid')->count(),
            'partially_paid' => Invoice::query()->where('payment_status', 'partially_paid')->count(),
            'unpaid' => Invoice::query()->where('payment_status', 'unpaid')->count(),
        ];

        $recentInvoices = Invoice::query()
            ->with('customer')
            ->latest('invoice_date')
            ->latest('id')
            ->limit(6)
            ->get();

        $upcomingEvents = Event::query()
            ->with('customer')
            ->whereDate('event_date', '>=', $today)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->limit(6)
            ->get();

        $recentCustomers = Customer::query()
            ->withCount(['events', 'invoices'])
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'totalCustomers',
            'totalEvents',
            'upcomingEventsCount',
            'completedEventsCount',
            'totalInvoices',
            'totalQuotations',
            'totalRevenue',
            'advancePayments',
            'pendingInvoicesCount',
            'outstandingAmount',
            'totalBilled',
            'revenueChart',
            'paymentStatusCounts',
            'recentInvoices',
            'upcomingEvents',
            'recentCustomers',
        ));
    }
}
