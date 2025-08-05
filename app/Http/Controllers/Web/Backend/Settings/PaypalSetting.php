<?php

namespace App\Http\Controllers\Web\Backend\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Throwable;

class PaypalSetting extends Controller
{
    /**
     * Display the Paypal settings page.
     *
     * @return View
     */
    public function index() {
        return view('backend.layouts.settings.paypal_settings');
    }

    /**
     * Update the Paypal settings.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function update(Request $request) {
        if (User::find(auth()->user()->id)) {
            $request->validate([
                'PAYPAL_LIVE_CLIENT_ID' => 'nullable|string',
                'PAYPAL_LIVE_CLIENT_SECRET' => 'nullable|string',
                'PAYPAL_MODE' => 'nullable|string',
            ]);
            try {
                $envContent = File::get(base_path('.env'));
                $lineBreak  = "\n";
                $envContent = preg_replace([
                    '/PAYPAL_LIVE_CLIENT_ID=(.*)\s/',
                    '/PAYPAL_LIVE_CLIENT_SECRET=(.*)\s/',
                    '/PAYPAL_MODE=(.*)\s/',
                ], [
                    'PAYPAL_LIVE_CLIENT_ID=' . $request->PAYPAL_LIVE_CLIENT_ID . $lineBreak,
                    'PAYPAL_LIVE_CLIENT_SECRET=' . $request->PAYPAL_LIVE_CLIENT_SECRET . $lineBreak,
                    'PAYPAL_MODE=' . $request->PAYPAL_MODE . $lineBreak,
                ], $envContent);

                if ($envContent !== null) {
                    File::put(base_path('.env'), $envContent);
                }
                return redirect()->back()->with('t-success', 'Paypal Setting Update successfully.');
            } catch (Throwable) {
                return redirect()->back()->with('t-error', 'Paypal Setting Update Failed');
            }
        }
        return redirect()->back();
    }
}
