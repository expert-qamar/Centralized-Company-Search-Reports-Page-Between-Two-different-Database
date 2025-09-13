<?php

namespace App\Models\Mexico;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportState extends Model
{
    protected $connection = 'companies_house_mx';
    protected $table = 'report_state';
    
    protected $fillable = [
        'report_id',
        'state_id',
        'amount'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
    
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }
}
