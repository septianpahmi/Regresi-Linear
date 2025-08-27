<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Radius extends Model
{
    use HasFactory;
    protected $fillable = [
        'ground_id',
        'x',
        'y',
        'latitude',
        'longitude',
    ];
    public function ground()
    {
        return $this->belongsTo(DataTanah::class, 'ground_id');
    }
}
