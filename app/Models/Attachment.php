<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
protected $guarded = [];

      public function visit()
    {
        return $this->belongsTo(Visit::class, 'attachment_id');
    }
}
