<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    // Add your fillable, hidden, casts, etc.
    protected $fillable = [
        'name',
        'mobile',
        'email',
        'password',
        'tel',
        'prof_tittle',
        'clinic_name',
        'clinic_address',
        'clinic_contact',
        'whatsapp',
        'clinic_slogan',
        'clinic_logo_path',
        'page_bkg_clr',
        'text_clr',
        'card_bkg_clr',
        'hdr_bkg_clr',
        'hdr_text_clr',
        'footer_bkg_clr',
        'footer_text_clr',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('active', true)
            ->whereDate('end', '>=', now());
    }
    public function patients()
    {
        return $this->hasMany(Patient::class, 'user_id');
    }
     public function formSubmissions()
    {
        return $this->hasMany(FormSubmission::class);
    }

    public function getUnreadNotificationsCountAttribute()
    {
        return $this->unreadNotifications()->count();
    }
     // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    public function scopeIncomplete($query)
    {
        return $query->where('is_completed', false);
    }
}


