<?php

namespace App\Listeners;

use App\Events\UserCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserCreated $event): void
    {
        //
        $user = $event->user;
        Mail::raw("Welcome {$user->name}, your registration is successful!", function ($message) use ($user) {
            $message->to($user->email)->subject('Welcome!');
        });
        // \Log::info('Welcome email triggered for ' . $event->user->email);
    }
}
