<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pets extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'age',
        'species_id', 
        'breed_id', 
        'gender', 
        'description', 
        'image',
        'status'
    ];

    /**
     * Relasi ke model Species
     */
    public function species()
    {
        return $this->belongsTo(Species::class, 'species_id');
    }

    /**
     * Relasi ke model Breed
     */
    public function breed()
    {
        return $this->belongsTo(Breed::class, 'breed_id');
    }
}