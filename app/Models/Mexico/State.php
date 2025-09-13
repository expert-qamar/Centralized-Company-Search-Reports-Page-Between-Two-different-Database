<?php

namespace App\Models\Mexico;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    protected $connection = 'companies_house_mx';
    protected $table = 'states';
    
    public $timestamps = false;
    
    protected $fillable = [
        'name'
    ];
    
    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }
    
    public function reportStates(): HasMany
    {
        return $this->hasMany(ReportState::class);
    }
}
