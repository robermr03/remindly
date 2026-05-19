<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reminder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Carbon;

class ReminderController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reminders = auth()->user()->reminders()->latest()->get();
        return view('reminders.index', compact('reminders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reminders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:one-time,daily,weekly',
            'scheduled_at' => 'required_if:type,one-time|nullable|date',
            'day_of_week' => 'required_if:type,weekly|nullable|integer|between:0,6',
            'time' => 'required|date_format:H:i',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['next_run_at'] = $this->calculateNextRun($validated);

        Reminder::create($validated);

        return redirect()->route('reminders.index')->with('status', 'Recordatorio creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reminder $reminder)
    {
        $this->authorize('update', $reminder);
        return view('reminders.edit', compact('reminder'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reminder $reminder)
    {
        $this->authorize('update', $reminder);

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'type'         => 'required|in:one-time,daily,weekly',
            'scheduled_at' => 'required_if:type,one-time|nullable|date',
            'day_of_week'  => 'required_if:type,weekly|nullable|integer|between:0,6',
            'time'         => 'required|date_format:H:i',
        ]);

        $validated['next_run_at'] = $this->calculateNextRun($validated);

        $reminder->update($validated);

        return redirect()->route('reminders.index')->with('status', 'Recordatorio actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reminder $reminder)
    {
        $this->authorize('delete', $reminder);
        $reminder->delete();
        return redirect()->route('reminders.index')->with('status', 'Recordatorio eliminado.');
    }

    public function toggle(Reminder $reminder)
    {
        $this->authorize('update', $reminder);
        $reminder->update(['is_active' => !$reminder->is_active]);
        return back();
    }

    //Lógica de next_run_at

    private function calculateNextRun(array $data): Carbon
    {
        $timezone = auth()->user()->timezone ?? 'Europe/Madrid';
        $time = Carbon::parse($data['time'], $timezone);

        return match ($data['type']) {
            'one-time' => Carbon::parse($data['scheduled_at'], $timezone)->setTimeFrom($time)->utc(),

            'daily' => (function () use ($time, $timezone) {
                $next = Carbon::today($timezone)->setTimeFrom($time);
                return $next->isPast() ? $next->addDay()->utc() : $next->utc();
            })(),

            'weekly' => (function () use ($data, $time, $timezone) {
                $next = Carbon::today($timezone)->setTimeFrom($time);

                while ($next->dayOfWeek !== (int) $data['day_of_week'] || $next->isPast()) {
                    $next->addDay();
                }

                return $next->utc();
            })(),
        };
    }
}
