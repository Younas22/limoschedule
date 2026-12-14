<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\DemoRequest;
use App\Support\SpamGuard;
use Illuminate\Http\Request;

class DemoRequestController extends Controller
{
    public function store(Request $request)
    {
        if ($reason = SpamGuard::check($request, ['name', 'company', 'message'])) {
            SpamGuard::log($request, $reason, 'demo');
            // A real person who failed only the CAPTCHA gets a chance to retry; bots get a silent fake success.
            if (str_starts_with($reason, 'captcha')) {
                return back()->withInput()->withErrors(['spam' => 'Please complete the security check and submit again.']);
            }
            return redirect()->route('demo.thankyou');
        }

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'company'         => 'nullable|string|max:255',
            'email'           => 'required|email|max:255',
            'whatsapp'        => 'nullable|string|max:50',
            'country'         => 'required|string|max:100',
            'total_employees' => 'required|string|max:50',
            'budget'          => 'required|string|max:50',
            'message'         => 'nullable|string|max:2000',
        ]);

        DemoRequest::create($validated);

        return redirect()->route('demo.thankyou');
    }
}
