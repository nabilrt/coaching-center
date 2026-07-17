<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        if (! in_array($locale, ['en', 'bn'])) {
            $locale = 'en';
        }

        session(['locale' => $locale]);

        if ($user = Auth::user()) {
            $user->update(['locale' => $locale]);
        }

        return back();
    }
}
