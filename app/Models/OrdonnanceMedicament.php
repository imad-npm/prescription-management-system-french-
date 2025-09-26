<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdonnanceMedicament extends Pivot
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'ordonnance_medicaments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ordonnance_id',
        'medicament_id',
        'posologie',
        'duree',
        'instructions',
    ];

    /**
     * Get the ordonnance that the entry belongs to.
     */
    public function ordonnance(): BelongsTo
    {
        return $this->belongsTo(Ordonnance::class);
    }

    /**
     * Get the medicament that the entry belongs to.
     */
    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }
}