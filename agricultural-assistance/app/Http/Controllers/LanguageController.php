<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'locale' => ['required', 'in:en,fil'],
        ]);

        if (Auth::check() && Auth::user()->role !== 'farmer') {
            return redirect()->back();
        }

        $request->session()->put('locale', $request->input('locale'));

        return redirect()->back();
    }
}
