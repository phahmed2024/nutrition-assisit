<?php

namespace App\Notifications;

use App\Models\Visit;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VisitNeedsCompletion extends Notification
{
    use Queueable;

    protected $visit;

    public function __construct(Visit $visit)
    {
        $this->visit = $visit;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Patient Form Needs Review')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('A new patient form needs your review and completion.')
            ->line('Patient: ' . $this->visit->patient->name)
            ->action('Complete Visit', url('/visits/' . $this->visit->id . '/edit'))
            ->line('Please complete the clinical assessment.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'visit_id' => $this->visit->id,
            'patient_id' => $this->visit->patient_id,
            'patient_name' => $this->visit->patient->name,
            'message' => 'Visit for ' . $this->visit->patient->name . ' needs completion.',
            'type' => 'visit_needs_completion'
        ];
    }
}