<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeListItemDose extends Model
{
    protected $fillable = [
        'exchange_list_item_id',
        'dose_form_id',
        'amount'
    ];
    public function exchangeListItem()
    {
        return $this->belongsTo(ExchangeListItem::class);
    }
    public function doseForm()
    {
        return $this->belongsTo(DoseForm::class);
    }
    
    public $timestamps = false;
}
