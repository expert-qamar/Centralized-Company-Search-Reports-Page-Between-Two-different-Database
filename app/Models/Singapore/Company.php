<?php

namespace App\Models\Singapore;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $connection = 'companies_house_sg';
    protected $table = 'companies';
    
    protected $fillable = [
        'slug',
        'name',
        'former_names',
        'registration_number',
        'address'
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public function getCountryAttribute()
    {
        return 'SG';
    }
}
