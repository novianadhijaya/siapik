<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicSettingRequest;
use App\Models\PublicSetting;
use App\Services\AuditLogger;

class PublicSettingController extends Controller
{
    public function edit()
    {
        $setting = PublicSetting::firstOrCreate(['id' => 1]);

        return view('admin.settings.public', compact('setting'));
    }

    public function update(PublicSettingRequest $request)
    {
        $setting = PublicSetting::firstOrCreate(['id' => 1]);
        $old = $setting->getOriginal();

        $setting->update([
            'public_enabled' => $request->boolean('public_enabled'),
            'show_balance_per_cash' => $request->boolean('show_balance_per_cash'),
            'show_transaction_list' => $request->boolean('show_transaction_list'),
            'show_income_categories' => $request->boolean('show_income_categories'),
            'show_expense_categories' => $request->boolean('show_expense_categories'),
            'period_default' => $request->input('period_default', 'monthly'),
        ]);

        AuditLogger::log('public_setting_updated', $setting, $old, $setting->toArray());

        return redirect()
            ->route('admin.settings.public.edit')
            ->with('status', 'Pengaturan transparansi diperbarui.');
    }
}
