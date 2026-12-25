<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormSubmission extends Model
{
    protected $fillable = [
        'user_id', 'patient_id', 'unique_token', 'form_type',
        'sent_at', 'expires_at', 'filled_at', 'form_data', 
        'visit_id', 'status'
    ];

    protected $casts = [
        'form_data' => 'array',
        'sent_at' => 'datetime',
        'expires_at' => 'datetime',
        'filled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    public function isOverdue()
    {
        return $this->status === 'pending' && $this->expires_at < now();
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFilled($query)
    {
        return $query->where('status', 'filled');
    }
}