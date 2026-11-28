<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\StoreSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreSettingsController extends Controller
{
    public function edit(): View
    {
        $settings = StoreSettings::current();

        return view('staff.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'is_open' => ['nullable', 'boolean'],
            'opening_time' => ['required', 'string'],
            'closing_time' => ['required', 'string'],
            'store_name' => ['required', 'string', 'max:100'],
            'store_description' => ['nullable', 'string', 'max:255'],
        ]);

        $data['is_open'] = $request->boolean('is_open');

        StoreSettings::current()->update($data);

        return back()->with('success', 'Pengaturan kantin berhasil disimpan.');
    }
}
