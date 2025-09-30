<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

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

    /**
     * Scope a query to search ordonnances by patient name, date, or medicament name.
     */
    public function scopeSearch(Builder $query, ?string $search): void
    {
        if ($search) {
            $query->where(function ($q) use ($search) {
                // Search by patient name
                $q->orWhereHas('consultation.patient', function ($patientQuery) use ($search) {
                    $patientQuery->where('nom', 'like', '%' . $search . '%')
                                 ->orWhere('prenom', 'like', '%' . $search . '%');
                });

                // Search by ordonnance date (assuming date format is YYYY-MM-DD)
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('date_ordo', $search);
                }

                // Search by medicament name
                $q->orWhereHas('medicaments', function ($medicamentQuery) use ($search) {
                    $medicamentQuery->where('nom', 'like', '%' . $search . '%');
                });
            });
        }
    }
}