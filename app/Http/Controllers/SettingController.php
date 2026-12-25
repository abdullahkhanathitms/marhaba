<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allCached();

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:150'],
            'contact_1_name' => ['nullable', 'string', 'max:100'],
            'contact_1_phone' => ['nullable', 'string', 'max:30'],
            'contact_2_name' => ['nullable', 'string', 'max:100'],
            'contact_2_phone' => ['nullable', 'string', 'max:30'],
            'contact_3_name' => ['nullable', 'string', 'max:100'],
            'contact_3_phone' => ['nullable', 'string', 'max:30'],
            'business_address' => ['required', 'string', 'max:500'],
            'currency_symbol' => ['required', 'string', 'max:10'],
            'currency_code' => ['required', 'string', 'max:10'],
            'invoice_prefix' => ['nullable', 'string', 'max:15'],
            'invoice_next_number' => ['required', 'integer', 'min:1'],
            'quotation_prefix' => ['nullable', 'string', 'max:15'],
            'quotation_next_number' => ['required', 'integer', 'min:1'],
            'receipt_prefix' => ['nullable', 'string', 'max:15'],
            'receipt_next_number' => ['required', 'integer', 'min:1'],
            'signature_left_label' => ['required', 'string', 'max:50'],
            'signature_right_label' => ['required', 'string', 'max:50'],
            'invoice_rows' => ['required', 'integer', 'min:10', 'max:25'],
            'invoice_footer_note' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, (string) ($value ?? ''));
        }

        return redirect()
            ->route('settings.index')
            ->with('success', 'Business settings saved successfully.');
    }
}
