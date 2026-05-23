<?php

namespace App\Listeners;

use App\Events\ReservationProcess;
use App\Mail\ReservationConfirmEmail;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class ReservationListener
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
    public function handle(ReservationProcess $event): void
    {
        ActivityLog::create([
            'event' => 'user.reservation',
            'subject_id'    => $event->user->id,
            'subject_type'  => User::class,
            'payload'   => [
                'name'  => $event->user->name,
                'email'  => $event->user->name,
                'reservation'  => 5,
            ]
            ]);
        Mail::to($event->user->email)->send(new ReservationConfirmEmail());
    }
}
