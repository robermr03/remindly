<?php

namespace App\Console\Commands;

use App\Jobs\SendReminderNotification;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:check';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Busca recordatorios pendientes y lanza los jobs de envío';
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $reminders = Reminder::query()
            ->where('is_active', true)
            ->where('next_run_at', '<=', Carbon::now())
            ->with('user')
            ->get();

        if ($reminders->isEmpty()) {
            $this->info('No hay recordatorios pendientes.');
            return;
        }

        $this->info("Encontrados {$reminders->count()} recordatorios pendientes.");

        foreach ($reminders as $reminder) {
            SendReminderNotification::dispatch($reminder);
            $this->info("Job lanzado para: {$reminder->title} -> {$reminder->next_run_at->setTimezone(config('app.timezone'))}");
        }
    }
}
