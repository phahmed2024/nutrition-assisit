<?php

namespace App\Notifications;

use App\Models\FormSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPatientSubmission extends Notification
{
    use Queueable;

    protected $submission;

    public function __construct(FormSubmission $submission)
    {
        $this->submission = $submission;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $patient = $this->submission->patient;
        
        return (new MailMessage)
            ->subject('New Patient Form Submitted')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line($patient->name . ' has submitted their health assessment form.')
            ->line('Please complete the clinical assessment.')
            ->action('Complete Visit', url('/visits/' . $this->submission->visit_id . '/edit'))
            ->line('Thank you for your prompt attention.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'submission_id' => $this->submission->id,
            'visit_id' => $this->submission->visit_id,
            'patient_id' => $this->submission->patient_id,
            'patient_name' => $this->submission->patient->name,
            'message' => $this->submission->patient->name . ' submitted their health form.',
            'type' => 'new_patient_submission'
        ];
    }
}