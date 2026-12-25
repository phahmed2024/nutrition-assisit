<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhoGrowthAssessment extends Model
{
    protected $fillable = [
        'visit_id',
        'age_days',
        'completed_months',
        'reference_standard',
        'bmi',
        'who_bmi',

        'hfa_zscore',
        'wfa_zscore',
        'bfa_zscore',
        'wfl_zscore',
        'wfh_zscore',

        'hfa_flag',
        'wfa_flag',
        'bfa_flag',
        'wfl_flag',
        'wfh_flag',
    ];

    protected function casts(): array
    {
        return [
            'hfa_zscore' => 'decimal:4',
            'wfa_zscore' => 'decimal:4',
            'bfa_zscore' => 'decimal:4',
            'wfl_zscore' => 'decimal:4',
            'wfh_zscore' => 'decimal:4',

            'hfa_flag' => 'boolean',
            'wfa_flag' => 'boolean',
            'bfa_flag' => 'boolean',
            'wfl_flag' => 'boolean',
            'wfh_flag' => 'boolean',
        ];
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }
}
