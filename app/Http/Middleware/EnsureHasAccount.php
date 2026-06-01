<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureHasAccount
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->user()->account) {
            session()->flash('info', 'We require you set up your bank details to proceed');
            return redirect('/account/setup');
        }

        $hasBankDetails = auth()->user()->coins()
            ->whereNotNull('bank_name')
            ->whereNotNull('account_name')
            ->whereNotNull('account_number')
            ->where('bank_name', '!=', '')
            ->where('account_name', '!=', '')
            ->where('account_number', '!=', '')
            ->exists();

        if (!$hasBankDetails) {
            session()->flash('info', 'Please bind your bank details to proceed');
            return redirect('/account/setup');
        }

        return $next($request);
    }
}
