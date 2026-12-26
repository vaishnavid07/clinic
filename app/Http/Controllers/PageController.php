<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public const LANGUAGES = ['en' => 'English', 'hi' => 'हिन्दी', 'mr' => 'मराठी'];

    public function show(Request $request)
    {
        $lang = $request->query('lang');

        return view('pages.'.$request->route()->getName(), [
            'clinic' => config('clinic'),
            'lang' => is_string($lang) && isset(self::LANGUAGES[$lang]) ? $lang : 'en',
            'languages' => self::LANGUAGES,
            // Flat lookup of every published charge, so no page repeats an amount by hand.
            'rateItems' => array_merge(...array_values(array_map(fn ($group) => $group['items'], config('clinic.rates')))),
        ]);
    }
}
