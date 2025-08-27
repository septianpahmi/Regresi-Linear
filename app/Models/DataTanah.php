<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataTanah extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'image',
        'location_name',
        'year',
        'price_per_m2',
        'description'
    ];

    public function coordinates()
    {
        return $this->hasMany(Radius::class, 'ground_id');
    }
}
