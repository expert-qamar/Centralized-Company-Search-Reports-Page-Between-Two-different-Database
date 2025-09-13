<?php

namespace App\Models\Mexico;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Company extends Model
{
    protected $connection = 'companies_house_mx';
    protected $table = 'companies';
    
    protected $fillable = [
        'state_id',
        'slug',
        'name',
        'brand_name',
        'address'
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }
    
    public function getCountryAttribute()
    {
        return 'MX';
    }
    
    public function getAvailableReports()
    {
        return ReportState::where('state_id', $this->state_id)
            ->with('report')
            ->get()
            ->map(function ($reportState) {
                $report = $reportState->report;
                $report->amount = $reportState->amount;
                return $report;
            });
    }
}
