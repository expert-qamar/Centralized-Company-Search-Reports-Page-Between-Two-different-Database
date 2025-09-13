<?php

namespace App\Models\Singapore;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $connection = 'companies_house_sg';
    protected $table = 'reports';
    
    protected $fillable = [
        'name',
        'amount',
        'info',
        'is_active',
        'default',
        'order'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'is_active' => 'boolean',
        'default' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function getCountryAttribute()
    {
        return 'SG';
    }
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
