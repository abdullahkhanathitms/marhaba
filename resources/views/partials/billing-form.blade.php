@php
    $isInvoice = $mode === 'invoice';
    $currency = trim($settings['currency_symbol'] ?? 'Rs.');
    $existingItems = [];
    if (old('items')) {
        foreach (old('items') as $oldItem) {
            if (is_array($oldItem) && isset($oldItem['row_number'])) {
                $existingItems[(int) $oldItem['row_number']] = $oldItem;
            }
        }
    } elseif (isset($doc)) {
        foreach ($doc->items as $item) {
            $existingItems[(int) $item->row_number] = [
                'menu_item_id' => $item->menu_item_id,
                'description' => $item->description,
                'unit_price' => $item->unit_price,
                'quantity' => $item->quantity,
                'weight' => $item->weight,
                'addition_amount' => $item->addition_amount,
            ];
        }
    }
    $dateField = $isInvoice ? 'invoice_date' : 'quotation_date';
    $dateValue = old($dateField, isset($doc) ? $doc->{$dateField}?->format('Y-m-d') : now()->format('Y-m-d'));
    $eventDateValue = old('event_date', isset($doc) ? $doc->event_date?->format('Y-m-d') : ($selectedEvent?->event_date?->format('Y-m-d') ?? ''));
    $selectedCust = old('customer_id', isset($doc) ? $doc->customer_id : ($selectedEvent?->customer_id ?? ($selectedCustomerId ?? '')));
    $selectedEv = old('event_id', isset($doc) ? $doc->event_id : ($selectedEvent?->id ?? ''));
    $menuCatalogJson = $menuItems->map(fn ($item): array => [
        'id' => $item->id,
        'name' => $item->name,
        'unit' => $item->unit,
        'price' => (float) $item->default_price,
        'category' => $item->category?->name ?? 'General',
    ])->values()->all();
    $customersJson = $customers->keyBy('id')->map(fn ($c): array => [
        'phone' => $c->phone,
        'address' => $c->address,
    ])->all();
@endphp

<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-file-earmark-text text-primary me-2"></i>{{ $isInvoice ? 'Invoice & Event Details' : 'Quotation & Event Details' }}</span>
        <span class="badge badge-soft-secondary">25-Row Marhaba Format</span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">{{ $isInvoice ? 'Invoice Date' : 'Quotation Date' }} <span class="text-danger">*</span></label>
                <input type="date" name="{{ $dateField }}" value="{{ $dateValue }}" class="form-control" required>
            </div>

            @if(!$isInvoice)
                <div class="col-md-3">
                    <label class="form-label">Valid Until</label>
                    <input type="date" name="valid_until" value="{{ old('valid_until', isset($doc) ? $doc->valid_until?->format('Y-m-d') : now()->addDays(14)->format('Y-m-d')) }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Quotation Status</label>
                    <select name="status" class="form-select">
                        @foreach(['draft' => 'Draft', 'sent' => 'Sent', 'approved' => 'Approved', 'cancelled' => 'Cancelled'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('status', $doc->status ?? 'draft') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-md-{{ $isInvoice ? '5' : '3' }}">
                <label class="form-label">Customer <span class="text-danger">*</span></label>
                <select name="customer_id" id="docCustomerSelect" class="form-select" required>
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" @selected((string)$selectedCust === (string)$customer->id)>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Link Catering Event (Optional)</label>
                <select name="event_id" id="docEventSelect" class="form-select">
                    <option value="">-- Manual Event Details --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" @selected((string)$selectedEv === (string)$event->id)>
                            {{ $event->event_type }} — {{ $event->event_date?->format('d M Y') }} ({{ $event->customer?->name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Contact Number</label>
                <input type="text" id="docCustomerPhone" class="form-control bg-light" readonly placeholder="Auto-filled">
            </div>
            <div class="col-md-3">
                <label class="form-label">Event Name / Type</label>
                <input type="text" name="event_name" id="docEventName" value="{{ old('event_name', $doc->event_name ?? ($selectedEvent?->event_type ?? '')) }}" class="form-control" placeholder="e.g. Walima, Mehndi, Dinner">
            </div>
            <div class="col-md-2">
                <label class="form-label">Event Date</label>
                <input type="date" name="event_date" id="docEventDate" value="{{ $eventDateValue }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">Day</label>
                <input type="text" id="docEventDay" class="form-control bg-light" readonly placeholder="Auto">
            </div>
            <div class="col-md-2">
                <label class="form-label">Time</label>
                <input type="text" name="event_time" id="docEventTime" value="{{ old('event_time', $doc->event_time ?? ($selectedEvent?->event_time ?? '')) }}" class="form-control" placeholder="e.g. 08:00 PM">
            </div>

            <div class="col-md-2">
                <label class="form-label">Guests#</label>
                <input type="number" name="guests" id="docGuests" min="0" value="{{ old('guests', $doc->guests ?? ($selectedEvent?->guests ?? 0)) }}" class="form-control">
            </div>
            <div class="col-md-10">
                <label class="form-label">Event Address</label>
                <input type="text" name="event_address" id="docEventAddress" value="{{ old('event_address', $doc->event_address ?? ($selectedEvent?->address ?? '')) }}" class="form-control" placeholder="Event venue / hall address">
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <i class="bi bi-table text-primary me-2"></i>Menu Items Table
            <span class="text-muted small fw-normal ms-1">(Formula: Amount = Unit Price × Qty, or × numeric Weight when Qty is empty, + Addition)</span>
        </div>
        <button type="button" class="btn btn-sm btn-soft-primary" id="toggleAllRowsBtn">
            <i class="bi bi-arrows-expand"></i>Show All 25 Rows
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="billingRowsTable">
            <thead>
                <tr>
                    <th style="width: 48px;" class="text-center">S.No</th>
                    <th style="min-width: 210px;">Pick Menu Item</th>
                    <th style="min-width: 230px;">Menu Description</th>
                    <th style="width: 115px;">Unit Price</th>
                    <th style="width: 90px;">Qty</th>
                    <th style="width: 110px;">Weight</th>
                    <th style="width: 120px;" class="text-end">Amount</th>
                    <th style="width: 110px;">Addition</th>
                    <th style="width: 44px;"></th>
                </tr>
            </thead>
            <tbody>
                @for($i = 1; $i <= 25; $i++)
                    @php
                        $row = $existingItems[$i] ?? [];
                        $hasData = !empty($row['description']) || !empty($row['unit_price']) || !empty($row['quantity']) || !empty($row['weight']) || !empty($row['addition_amount']);
                        $isHiddenInitially = $i > 10 && !$hasData;
                    @endphp
                    <tr class="billing-row {{ $isHiddenInitially ? 'extra-row d-none' : '' }}" data-row="{{ $i }}">
                        <td class="text-center fw-semibold text-muted">{{ $i }}
                            <input type="hidden" name="items[{{ $i }}][row_number]" value="{{ $i }}">
                        </td>
                        <td>
                            <select name="items[{{ $i }}][menu_item_id]" class="form-select form-select-sm menu-picker">
                                <option value="">Custom item...</option>
                                @foreach($menuItems as $item)
                                    <option value="{{ $item->id }}" @selected((string)($row['menu_item_id'] ?? '') === (string)$item->id)>
                                        {{ $item->name }} ({{ $currency }} {{ number_format((float)$item->default_price, 0) }} / {{ $item->unit }})
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="text" name="items[{{ $i }}][description]" value="{{ $row['description'] ?? '' }}" class="form-control form-control-sm item-desc" placeholder="Menu description">
                        </td>
                        <td>
                            <input type="number" step="0.01" min="0" name="items[{{ $i }}][unit_price]" value="{{ isset($row['unit_price']) && $row['unit_price'] !== '' ? $row['unit_price'] : '' }}" class="form-control form-control-sm text-end item-price tabular-nums" placeholder="0.00">
                        </td>
                        <td>
                            <input type="number" step="0.01" min="0" name="items[{{ $i }}][quantity]" value="{{ isset($row['quantity']) && $row['quantity'] !== '' ? $row['quantity'] : '' }}" class="form-control form-control-sm text-center item-qty tabular-nums" placeholder="0">
                        </td>
                        <td>
                            <input type="text" name="items[{{ $i }}][weight]" value="{{ $row['weight'] ?? '' }}" class="form-control form-control-sm text-center item-weight" placeholder="e.g. 10 kg">
                        </td>
                        <td class="text-end fw-bold tabular-nums item-amount">0.00</td>
                        <td>
                            <input type="number" step="0.01" min="0" name="items[{{ $i }}][addition_amount]" value="{{ isset($row['addition_amount']) && $row['addition_amount'] !== '' ? $row['addition_amount'] : '' }}" class="form-control form-control-sm text-end item-addition tabular-nums" placeholder="0.00">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn-icon btn-icon-delete clear-row-btn" style="width:27px;height:27px;font-size:0.78rem;" title="Clear row">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-sticky text-primary me-2"></i>Notes &amp; Remarks</div>
            <div class="card-body">
                <textarea name="notes" rows="4" class="form-control" placeholder="Special instructions, delivery timing, serving notes...">{{ old('notes', $doc->notes ?? '') }}</textarea>
                @if($isInvoice && !isset($doc))
                    <hr>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label class="form-label">Advance Payment Method</label>
                            <select name="advance_payment_method" class="form-select">
                                @foreach(\App\Models\Payment::METHODS as $val => $label)
                                    <option value="{{ $val }}" @selected(old('advance_payment_method', 'cash') === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label">Advance Reference / Receipt Note (Optional)</label>
                            <input type="text" name="advance_reference_no" value="{{ old('advance_reference_no') }}" class="form-control" placeholder="Bank transfer ref / slip no">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-calculator text-primary me-2"></i>Totals Summary</div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted fw-medium">Total</span>
                    <span class="fw-bold fs-6 tabular-nums" id="summaryTotal">{{ $currency }} 0.00</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label for="discountInput" class="text-muted fw-medium mb-0">Discount</label>
                    <div class="input-group input-group-sm" style="width: 155px;">
                        <span class="input-group-text">{{ $currency }}</span>
                        <input type="number" step="0.01" min="0" name="discount_amount" id="discountInput" value="{{ old('discount_amount', $doc->discount_amount ?? 0) }}" class="form-control text-end tabular-nums">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center py-2 border-top border-bottom mb-2 bg-light px-2 rounded">
                    <span class="fw-semibold">Sub Total</span>
                    <span class="fw-bold fs-6 text-primary tabular-nums" id="summarySubtotal">{{ $currency }} 0.00</span>
                </div>

                @if($isInvoice)
                    @if(!isset($doc))
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="advanceInput" class="text-muted fw-medium mb-0">Initial Advance</label>
                            <div class="input-group input-group-sm" style="width: 155px;">
                                <span class="input-group-text">{{ $currency }}</span>
                                <input type="number" step="0.01" min="0" name="advance_amount" id="advanceInput" value="{{ old('advance_amount', 0) }}" class="form-control text-end tabular-nums">
                            </div>
                        </div>
                    @else
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted fw-medium">Recorded Payments</span>
                            <span class="fw-semibold text-success tabular-nums" id="existingPaidText" data-paid="{{ (float)$doc->paid_amount }}">{{ $currency }} {{ number_format((float)$doc->paid_amount, 2) }}</span>
                        </div>
                    @endif
                @else
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label for="advanceInput" class="text-muted fw-medium mb-0">Expected Advance</label>
                        <div class="input-group input-group-sm" style="width: 155px;">
                            <span class="input-group-text">{{ $currency }}</span>
                            <input type="number" step="0.01" min="0" name="expected_advance" id="advanceInput" value="{{ old('expected_advance', $doc->expected_advance ?? 0) }}" class="form-control text-end tabular-nums">
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <span class="fw-bold">{{ $isInvoice ? 'Remaining Balance' : 'Estimated Balance' }}</span>
                    <span class="fw-bold fs-5 text-danger tabular-nums" id="summaryBalance">{{ $currency }} 0.00</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const currency = @json($currency);
    const menuCatalog = @json($menuCatalogJson);
    const customersMap = @json($customersJson);
    const menuById = Object.fromEntries(menuCatalog.map(m => [String(m.id), m]));
    const eventApiTemplate = @json(route('events.json', ['event' => '__ID__']));

    const fmt = (num) => Number(num || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function parseWeightMultiplier(val) {
        if (!val) return 0;
        const m = String(val).trim().match(/^\d+(?:\.\d+)?/);
        return m ? parseFloat(m[0]) : 0;
    }

    function recalcAll() {
        let total = 0;
        document.querySelectorAll('.billing-row').forEach(tr => {
            const price = Math.max(0, parseFloat(tr.querySelector('.item-price').value) || 0);
            const qtyRaw = tr.querySelector('.item-qty').value;
            const qty = qtyRaw !== '' ? Math.max(0, parseFloat(qtyRaw) || 0) : 0;
            const weightVal = parseWeightMultiplier(tr.querySelector('.item-weight').value);
            const addition = Math.max(0, parseFloat(tr.querySelector('.item-addition').value) || 0);
            const multiplier = qty > 0 ? qty : (weightVal > 0 ? weightVal : 0);
            const amount = Math.round(((price * multiplier) + addition) * 100) / 100;
            tr.querySelector('.item-amount').textContent = fmt(amount);
            total += amount;
        });

        const discountEl = document.getElementById('discountInput');
        let discount = Math.max(0, parseFloat(discountEl.value) || 0);
        if (discount > total) discount = total;
        const subtotal = Math.max(0, Math.round((total - discount) * 100) / 100);

        const advanceEl = document.getElementById('advanceInput');
        const existingPaidEl = document.getElementById('existingPaidText');
        const paid = advanceEl ? Math.max(0, parseFloat(advanceEl.value) || 0) : (existingPaidEl ? parseFloat(existingPaidEl.dataset.paid) || 0 : 0);
        const balance = Math.max(0, Math.round((subtotal - paid) * 100) / 100);

        document.getElementById('summaryTotal').textContent = `${currency} ${fmt(total)}`;
        document.getElementById('summarySubtotal').textContent = `${currency} ${fmt(subtotal)}`;
        document.getElementById('summaryBalance').textContent = `${currency} ${fmt(balance)}`;
    }

    function updateDay() {
        const dateStr = document.getElementById('docEventDate').value;
        const dayEl = document.getElementById('docEventDay');
        if (!dateStr) { dayEl.value = ''; return; }
        const parts = dateStr.split('-').map(Number);
        const dt = new Date(parts[0], parts[1] - 1, parts[2]);
        dayEl.value = isNaN(dt.getTime()) ? '' : dt.toLocaleDateString('en-US', { weekday: 'long' });
    }

    function updateCustomerInfo() {
        const id = document.getElementById('docCustomerSelect').value;
        const c = customersMap[String(id)];
        document.getElementById('docCustomerPhone').value = c ? (c.phone || '') : '';
        const addrEl = document.getElementById('docEventAddress');
        if (c && !addrEl.value.trim()) {
            addrEl.value = c.address || '';
        }
    }

    document.getElementById('docCustomerSelect').addEventListener('change', updateCustomerInfo);
    document.getElementById('docEventDate').addEventListener('change', updateDay);

    document.getElementById('docEventSelect').addEventListener('change', function () {
        if (!this.value) return;
        const url = eventApiTemplate.replace('__ID__', encodeURIComponent(this.value));
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(r => r.ok ? r.json() : null)
            .then(data => {
                if (!data) return;
                document.getElementById('docCustomerSelect').value = String(data.customer_id);
                document.getElementById('docCustomerPhone').value = data.customer_phone || '';
                document.getElementById('docEventName').value = data.event_type || '';
                document.getElementById('docEventDate').value = data.event_date || '';
                document.getElementById('docEventTime').value = data.event_time || '';
                document.getElementById('docGuests').value = data.guests ?? 0;
                document.getElementById('docEventAddress').value = data.address || '';
                updateDay();
            });
    });

    document.querySelectorAll('.billing-row').forEach(tr => {
        const picker = tr.querySelector('.menu-picker');
        picker.addEventListener('change', function () {
            const item = menuById[String(this.value)];
            if (!item) return;
            tr.querySelector('.item-desc').value = item.name;
            tr.querySelector('.item-price').value = item.price.toFixed(2);
            const qtyEl = tr.querySelector('.item-qty');
            const weightEl = tr.querySelector('.item-weight');
            if (item.unit.toLowerCase().includes('kg')) {
                if (!weightEl.value.trim() && !qtyEl.value.trim()) {
                    weightEl.value = '1 kg';
                }
            } else if (!qtyEl.value.trim()) {
                qtyEl.value = '1';
            }
            recalcAll();
        });

        tr.querySelector('.clear-row-btn').addEventListener('click', () => {
            picker.value = '';
            tr.querySelector('.item-desc').value = '';
            tr.querySelector('.item-price').value = '';
            tr.querySelector('.item-qty').value = '';
            tr.querySelector('.item-weight').value = '';
            tr.querySelector('.item-addition').value = '';
            recalcAll();
        });

        tr.querySelectorAll('input').forEach(inp => inp.addEventListener('input', recalcAll));
    });

    document.getElementById('discountInput').addEventListener('input', recalcAll);
    const advEl = document.getElementById('advanceInput');
    if (advEl) advEl.addEventListener('input', recalcAll);

    const toggleBtn = document.getElementById('toggleAllRowsBtn');
    let showingAll = false;
    toggleBtn.addEventListener('click', () => {
        showingAll = !showingAll;
        document.querySelectorAll('.extra-row').forEach(tr => tr.classList.toggle('d-none', !showingAll));
        toggleBtn.innerHTML = showingAll
            ? '<i class="bi bi-arrows-collapse"></i>Hide Empty Rows (11-25)'
            : '<i class="bi bi-arrows-expand"></i>Show All 25 Rows';
    });

    updateDay();
    updateCustomerInfo();
    recalcAll();
})();
</script>
@endpush
