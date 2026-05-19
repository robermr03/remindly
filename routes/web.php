<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\SettingsController;
use App\Models\ReminderLog;

Route::get('/', function () {
    return redirect('/dashboard');
});


Route::get('/settings', function () {
    return view('settings');
})->middleware('auth')->name('settings');


Route::middleware('auth')->group(function (){
    Route::get('/dashboard', function(){
        $user = auth()->user();

        $total = $user->reminders()->count();
        $activos = $user->reminders()->where('is_active', true)->count();
        $hoy = $user->reminders()->whereDate('next_run_at', today())->count();
        $enviados = ReminderLog::whereHas('reminder', fn($q) => $q->where('user_id', $user->id))
                        ->where('status', 'sent')
                        ->count();
        $reminders = $user->reminders()->latest()->take(5)->get();

        return view('dashboard', compact('total', 'activos', 'hoy', 'enviados', 'reminders'));
    });

    Route::get('/settings', fn() => view('settings'))->name('settings');

    Route::resource('reminders', ReminderController::class)->except('show');
    Route::patch('reminders/{reminder}/toggle', [ReminderController::class, 'toggle'])->name('reminders.toggle');
    Route::put('/settings/timezone', [SettingsController::class, 'updateTimezone'])->name('settings.timezone');
});
