<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function updateTimezone(Request $request)
    {
        $request->validate([
            'timezone' => 'required|timezone'
        ]);

        auth()->user()->update([
            'timezone' => $request->timezone,
        ]);

        return back()->with('status', 'Zona horaria actualizada correctamente');
    }
}
