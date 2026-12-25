<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $status = trim((string) $request->string('status'));
        $dateFrom = trim((string) $request->string('date_from'));
        $dateTo = trim((string) $request->string('date_to'));
        $viewMode = $request->string('view')->toString() === 'calendar' ? 'calendar' : 'table';
        $monthParam = $request->string('month')->toString();

        $query = Event::query()
            ->with('customer')
            ->withCount('invoices')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('event_type', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status === 'upcoming', function ($q): void {
                $q->whereDate('event_date', '>=', Carbon::today())
                    ->whereNotIn('status', ['completed', 'cancelled']);
            })
            ->when(array_key_exists($status, Event::STATUSES), function ($q) use ($status): void {
                $q->where('status', $status);
            })
            ->when($dateFrom !== '', fn ($q) => $q->whereDate('event_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($q) => $q->whereDate('event_date', '<=', $dateTo));

        $events = (clone $query)
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->paginate(15)
            ->withQueryString();

        $calendarMonth = $monthParam && preg_match('/^\d{4}-\d{2}$/', $monthParam)
            ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
            : Carbon::today()->startOfMonth();

        $calendarEvents = Event::query()
            ->with('customer')
            ->whereBetween('event_date', [
                $calendarMonth->copy()->startOfMonth()->toDateString(),
                $calendarMonth->copy()->endOfMonth()->toDateString(),
            ])
            ->when(array_key_exists($status, Event::STATUSES), fn ($q) => $q->where('status', $status))
            ->orderBy('event_time')
            ->get()
            ->groupBy(fn (Event $event): string => $event->event_date->format('Y-m-d'));

        return view('events.index', compact(
            'events',
            'search',
            'status',
            'dateFrom',
            'dateTo',
            'viewMode',
            'calendarMonth',
            'calendarEvents',
        ));
    }

    public function create(Request $request): View
    {
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone', 'address']);
        $selectedCustomerId = $request->integer('customer_id') ?: null;

        return view('events.create', compact('customers', 'selectedCustomerId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'event_type' => ['required', 'string', 'max:150'],
            'event_date' => ['required', 'date'],
            'event_time' => ['nullable', 'string', 'max:20'],
            'guests' => ['required', 'integer', 'min:0', 'max:100000'],
            'address' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'special_instructions' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:'.implode(',', array_keys(Event::STATUSES))],
        ]);

        $validated['created_by'] = $request->user()->id;

        $event = Event::query()->create($validated);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Catering event created successfully.');
    }

    public function show(Event $event): View
    {
        $event->load([
            'customer',
            'quotations' => fn ($query) => $query->latest('quotation_date'),
            'invoices' => fn ($query) => $query->latest('invoice_date'),
        ]);

        return view('events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        $customers = Customer::query()->orderBy('name')->get(['id', 'name', 'phone', 'address']);

        return view('events.edit', compact('event', 'customers'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'event_type' => ['required', 'string', 'max:150'],
            'event_date' => ['required', 'date'],
            'event_time' => ['nullable', 'string', 'max:20'],
            'guests' => ['required', 'integer', 'min:0', 'max:100000'],
            'address' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'special_instructions' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:'.implode(',', array_keys(Event::STATUSES))],
        ]);

        $event->update($validated);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Catering event updated successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->invoices()->exists()) {
            return back()->with('error', 'Cannot delete this event because it has linked invoices.');
        }

        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Catering event deleted successfully.');
    }

    public function detailsJson(Event $event): JsonResponse
    {
        $event->load('customer');

        return response()->json([
            'id' => $event->id,
            'customer_id' => $event->customer_id,
            'customer_name' => $event->customer?->name,
            'customer_phone' => $event->customer?->phone,
            'event_type' => $event->event_type,
            'event_date' => $event->event_date?->format('Y-m-d'),
            'event_day' => $event->event_day,
            'event_time' => $event->event_time,
            'guests' => $event->guests,
            'address' => $event->address,
        ]);
    }
}
