<?php

namespace App\Models\Mexico;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $connection = 'companies_house_mx';
    protected $table = 'reports';
    
    protected $fillable = [
        'name',
        'info',
        'order',
        'default',
        'status'
    ];
    
    protected $casts = [
        'default' => 'boolean',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function reportStates(): HasMany
    {
        return $this->hasMany(ReportState::class);
    }
    
    public function getCountryAttribute()
    {
        return 'MX';
    }
    
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
