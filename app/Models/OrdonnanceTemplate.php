<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdonnanceTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function medicaments()
    {
        return $this->belongsToMany(Medicament::class, 'ordonnance_template_medicament')
            ->withPivot('posologie', 'duree', 'instructions', 'quantite');
    }
}
