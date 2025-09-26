<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Medicament extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'description',
        'forme',
        'dosage',
    ];

    /**
     * The ordonnances that contain the medicament.
     */
    public function ordonnances(): BelongsToMany
    {
        return $this->belongsToMany(Ordonnance::class, 'ordonnance_medicaments')
            ->withPivot('posologie', 'duree', 'instructions')
            ->withTimestamps();
    }
}