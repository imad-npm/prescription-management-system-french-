<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ordonnance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'consultation_id',
        'date_ordo',
        'notes',
    ];
 
    /**
     * Get the consultation that the ordonnance belongs to.
     */
    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    /**
     * The medicaments that belong to the ordonnance.
     */
    public function medicaments(): BelongsToMany
    {
        return $this->belongsToMany(Medicament::class, 'ordonnance_medicaments')
            ->withPivot('posologie', 'duree', 'instructions', 'quantite')
            ->withTimestamps();
    }
}