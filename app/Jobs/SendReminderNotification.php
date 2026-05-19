<?php

namespace App\Jobs;

use App\Models\Reminder;
use App\Models\ReminderLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Message;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendReminderNotification implements ShouldQueue
{
    use Queueable,Dispatchable,InteractsWithQueue,SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Reminder $reminder)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $reminder = $this->reminder;
        $user = $reminder->user;

        try {
            Mail::raw(
                "Hola {$user->name},\n\nTe recordamos: {$reminder->title}\n\n{$reminder->description}",
                fn(Message $m) => $m
                    ->to($user->email)
                    ->subject("🔔 Recordatorio: {$reminder->title}")
            );

            ReminderLog::create([
                'reminder_id' => $reminder->id,
                'status' => 'sent',
                'sent_at' => now(),
                'error_message' => null,
            ]);

            match ($reminder->type) {
                'one-time' => $reminder->update(['is_active' => false]),
                'daily' => $reminder->update(['next_run_at' => $reminder->next_run_at->addDay()]),
                'weeekly' => $reminder->update(['next_run_at' => $reminder->next_run_at->addWeek()]),
            };
        } catch (\Throwable $th) {
            ReminderLog::create([
                'reminder_id' => $reminder->id,
                'status' => 'failed',
                'sent_at' => now(),
                'error_message' => $th->getMessage(),
            ]);

            Log::error("Error al enviar recordatorio {$reminder->title}: {$th->getMessage()}");
            throw $th;
        }


    }
}
