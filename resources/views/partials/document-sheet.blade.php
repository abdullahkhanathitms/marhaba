@php
    $isInvoice = $docType === 'INVOICE';
    $docNumber = $isInvoice ? $doc->invoice_number : $doc->quotation_number;
    $docDate = $isInvoice ? $doc->invoice_date : $doc->quotation_date;
    $rowsCount = max(25, (int) ($settings['invoice_rows'] ?? 25));
    $itemsByRow = $doc->items->keyBy('row_number');
    $currency = trim($settings['currency_symbol'] ?? 'Rs.');
    $fmt = fn ($val): string => number_format((float) $val, 2);
@endphp

<div style="font-family: Arial, Helvetica, sans-serif; color: #111; font-size: 11px;">
    {{-- Header Banner matching Marhaba PDF --}}
    <div style="background: #4472C4; color: #000; text-align: center; padding: 8px 10px; border: 1px solid #2f5597;">
        <div style="font-family: 'Times New Roman', Georgia, serif; font-size: 24px; font-weight: bold; letter-spacing: 1px; color: #000;">
            {{ $settings['business_name'] ?? 'MARHABA FOODS & CATERING' }}
        </div>
        <div style="font-size: 11px; font-weight: bold; margin-top: 2px; color: #000;">
            {{ $contactsLine }}
        </div>
    </div>

    <div style="text-align: center; font-size: 11px; font-weight: bold; letter-spacing: 2px; padding: 4px 0 6px; color: #2f5597; text-transform: uppercase;">
        {{ $isInvoice ? 'CATERING INVOICE' : 'CATERING QUOTATION' }}
        @if(!$isInvoice && $doc->valid_until)
            <span style="font-weight: normal; letter-spacing: 0; font-size: 10px; color: #475569;">
                (Valid Until: {{ $doc->valid_until->format('d/M/Y') }})
            </span>
        @endif
    </div>

    {{-- Metadata Block matching PDF layout --}}
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 8px; font-size: 11px;">
        <tr>
            <td style="width: 11%; font-weight: bold; padding: 2px 3px;">Date</td>
            <td style="width: 24%; border-bottom: 1px solid #000; padding: 2px 4px; font-weight: bold;">
                {{ $doc->event_date ? $doc->event_date->format('d/m/Y') : '' }}
            </td>
            <td style="width: 3%;"></td>
            <td style="width: 9%; font-weight: bold; padding: 2px 3px;">NAME</td>
            <td colspan="3" style="border-bottom: 1px solid #000; padding: 2px 4px; font-weight: bold;">
                {{ $doc->customer?->name }}
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold; padding: 2px 3px;">Day</td>
            <td style="border-bottom: 1px solid #000; padding: 2px 4px;">
                {{ $doc->event_day }}
            </td>
            <td></td>
            <td style="font-weight: bold; padding: 2px 3px;">Contact</td>
            <td style="width: 23%; border-bottom: 1px solid #000; padding: 2px 4px;">
                {{ $doc->customer?->phone }}
            </td>
            <td style="width: 10%; font-weight: bold; text-align: right; padding: 2px 4px;">
                {{ $isInvoice ? 'Bill No:' : 'Quote No:' }}
            </td>
            <td style="width: 20%; border-bottom: 1px solid #000; padding: 2px 4px; font-weight: bold; text-align: center;">
                {{ $docNumber }}
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold; padding: 2px 3px;">Time</td>
            <td style="border-bottom: 1px solid #000; padding: 2px 4px;">
                {{ $doc->event_time }}
            </td>
            <td></td>
            <td></td>
            <td></td>
            <td style="font-weight: bold; text-align: right; padding: 2px 4px;">Date</td>
            <td style="border-bottom: 1px solid #000; padding: 2px 4px; font-weight: bold; text-align: center;">
                {{ $docDate ? $docDate->format('d/M/Y') : '' }}
            </td>
        </tr>
        <tr>
            <td style="font-weight: bold; padding: 2px 3px;">Event</td>
            <td style="border-bottom: 1px solid #000; padding: 2px 4px;">
                {{ $doc->event_name }}
            </td>
            <td></td>
            @if($isInvoice)
                <td colspan="4" style="text-align: right; font-size: 10px; padding: 2px 4px;">
                    <strong>Status:</strong> {{ $doc->payment_status_label }}
                    @if($doc->quotation)
                        &nbsp;|&nbsp;<strong>Ref:</strong> {{ $doc->quotation->quotation_number }}
                    @endif
                </td>
            @else
                <td colspan="4" style="text-align: right; font-size: 10px; padding: 2px 4px;">
                    <strong>Status:</strong> {{ $doc->status_label }}
                </td>
            @endif
        </tr>
        <tr>
            <td style="font-weight: bold; padding: 2px 3px;">Guests#</td>
            <td style="border-bottom: 1px solid #000; padding: 2px 4px;">
                {{ $doc->guests > 0 ? number_format($doc->guests) : '' }}
            </td>
            <td colspan="5"></td>
        </tr>
        <tr>
            <td style="font-weight: bold; padding: 2px 3px;">Address</td>
            <td colspan="6" style="border-bottom: 1px solid #000; padding: 2px 4px;">
                {{ $doc->event_address ?: $doc->customer?->address }}
            </td>
        </tr>
    </table>

    {{-- 25-row Menu Table matching PDF --}}
    <table style="width: 100%; border-collapse: collapse; font-size: 10.5px;">
        <thead>
            <tr style="background: #9BC2E6;">
                <th style="border: 1.5px solid #000; width: 6%; padding: 5px 2px; text-align: center;">S No</th>
                <th style="border: 1.5px solid #000; width: 35%; padding: 5px 4px; text-align: center;">Menu Description</th>
                <th style="border: 1.5px solid #000; width: 11%; padding: 5px 3px; text-align: center;">Unit<br>Price</th>
                <th style="border: 1.5px solid #000; width: 9%; padding: 5px 3px; text-align: center;">Qty</th>
                <th style="border: 1.5px solid #000; width: 11%; padding: 5px 3px; text-align: center;">Weight</th>
                <th style="border: 1.5px solid #000; width: 15%; padding: 5px 3px; text-align: center;">Amount</th>
                <th style="border: 1.5px solid #000; width: 13%; padding: 5px 3px; text-align: center;">Addition</th>
            </tr>
        </thead>
        <tbody>
            @for($i = 1; $i <= $rowsCount; $i++)
                @php $row = $itemsByRow->get($i); @endphp
                <tr>
                    <td style="border: 1px solid #000; text-align: center; padding: 2.5px 2px; height: 18px; font-weight: bold;">{{ $i }}</td>
                    <td style="border: 1px solid #000; padding: 2.5px 5px;">{{ $row?->description ?? '' }}</td>
                    <td style="border: 1px solid #000; text-align: right; padding: 2.5px 4px;">{{ $row && $row->unit_price > 0 ? $fmt($row->unit_price) : '' }}</td>
                    <td style="border: 1px solid #000; text-align: center; padding: 2.5px 3px;">{{ $row && $row->quantity !== null && $row->quantity > 0 ? rtrim(rtrim(number_format((float)$row->quantity, 2), '0'), '.') : '' }}</td>
                    <td style="border: 1px solid #000; text-align: center; padding: 2.5px 3px;">{{ $row?->weight ?? '' }}</td>
                    <td style="border: 1px solid #000; text-align: right; padding: 2.5px 4px; font-weight: bold;">{{ $row ? $fmt($row->line_amount) : '0' }}</td>
                    <td style="border: 1px solid #000; text-align: right; padding: 2.5px 4px;">{{ $row && $row->addition_amount > 0 ? $fmt($row->addition_amount) : '' }}</td>
                </tr>
            @endfor
        </tbody>
    </table>

    {{-- Bottom Signature & Totals Block --}}
    <table style="width: 100%; border-collapse: collapse; margin-top: 0;">
        <tr>
            <td style="width: 56%; vertical-align: bottom; padding: 14px 12px 6px 8px;">
                @if($doc->notes)
                    <div style="font-size: 9.5px; color: #334155; margin-bottom: 18px; border-left: 2px solid #9BC2E6; padding-left: 6px;">
                        <strong>Notes:</strong> {{ $doc->notes }}
                    </div>
                @endif
                <div style="margin-top: 22px; font-size: 11px; font-weight: bold;">
                    {{ $settings['signature_left_label'] ?? 'CEO' }}: <span style="display: inline-block; width: 150px; border-bottom: 1px solid #000;">&nbsp;</span>
                </div>
                <div style="margin-top: 20px; font-size: 11px; font-weight: bold;">
                    {{ $settings['signature_right_label'] ?? 'HIZBULLAH' }}: <span style="display: inline-block; width: 130px; border-bottom: 1px solid #000;">&nbsp;</span>
                </div>
            </td>
            <td style="width: 44%; vertical-align: top; padding: 0;">
                <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
                    <tr>
                        <td style="border: 1.5px solid #000; border-top: 0; padding: 4px 6px; font-weight: bold; text-align: right; width: 52%;">Total</td>
                        <td style="border: 1.5px solid #000; border-top: 0; padding: 4px 6px; text-align: right; font-weight: bold; width: 48%;">{{ $currency }} {{ $fmt($doc->total_amount) }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1.5px solid #000; padding: 4px 6px; font-weight: bold; text-align: right;">Discount</td>
                        <td style="border: 1.5px solid #000; padding: 4px 6px; text-align: right;">{{ $doc->discount_amount > 0 ? $currency.' '.$fmt($doc->discount_amount) : '-' }}</td>
                    </tr>
                    <tr style="background: #eef4fb;">
                        <td style="border: 1.5px solid #000; padding: 4px 6px; font-weight: bold; text-align: right;">Sub Total</td>
                        <td style="border: 1.5px solid #000; padding: 4px 6px; text-align: right; font-weight: bold;">{{ $currency }} {{ $fmt($doc->subtotal_amount) }}</td>
                    </tr>
                    @if($isInvoice)
                        <tr>
                            <td style="border: 1.5px solid #000; padding: 4px 6px; font-weight: bold; text-align: right;">Advance / Paid</td>
                            <td style="border: 1.5px solid #000; padding: 4px 6px; text-align: right;">{{ $currency }} {{ $fmt($doc->paid_amount) }}</td>
                        </tr>
                        <tr style="background: #d9e6f5;">
                            <td style="border: 1.5px solid #000; padding: 5px 6px; font-weight: bold; text-align: right;">Remaining Balance</td>
                            <td style="border: 1.5px solid #000; padding: 5px 6px; text-align: right; font-weight: bold; font-size: 12px;">{{ $currency }} {{ $fmt($doc->balance_due) }}</td>
                        </tr>
                    @else
                        <tr>
                            <td style="border: 1.5px solid #000; padding: 4px 6px; font-weight: bold; text-align: right;">Expected Advance</td>
                            <td style="border: 1.5px solid #000; padding: 4px 6px; text-align: right;">{{ $currency }} {{ $fmt($doc->expected_advance) }}</td>
                        </tr>
                        <tr style="background: #d9e6f5;">
                            <td style="border: 1.5px solid #000; padding: 5px 6px; font-weight: bold; text-align: right;">Est. Balance</td>
                            <td style="border: 1.5px solid #000; padding: 5px 6px; text-align: right; font-weight: bold; font-size: 12px;">{{ $currency }} {{ $fmt(max(0, (float)$doc->subtotal_amount - (float)$doc->expected_advance)) }}</td>
                        </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    {{-- Bottom Blue Address Bar matching PDF --}}
    <div style="background: #9BC2E6; border: 1px solid #5b9bd5; text-align: center; padding: 5px 8px; margin-top: 14px; font-weight: bold; font-size: 11px; color: #000;">
        Address: {{ $settings['business_address'] ?? 'Marhaba Foods Unit # 05, Latifabad, Hyderabad' }}
    </div>
</div>
