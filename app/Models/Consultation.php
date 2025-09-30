<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Consultation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'patient_id',
        'date_consultation',
        'motif',
        'diagnostic',
        'notes',
        'prix',
    ];

    /**
     * Get the patient that owns the consultation.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the ordonnances for the consultation.
     */
    public function ordonnances(): HasMany
    {
        return $this->hasMany(Ordonnance::class);
    }

    /**
     * Scope a query to filter consultations by a date range.
     */
    public function scopeDateRange(Builder $query, ?string $startDate, ?string $endDate): void
    {
        if ($startDate && $endDate) {
            $query->whereBetween('date_consultation', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('date_consultation', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('date_consultation', '<=', $endDate);
        }
    }

    /**
     * Scope a query to search consultations by motif or patient name.
     */
    public function scopeSearch(Builder $query, ?string $search): void
    {
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('motif', 'like', '%' . $search . '%');
                $q->orWhereHas('patient', function ($patientQuery) use ($search) {
                    $patientQuery->where('nom', 'like', '%' . $search . '%')
                                 ->orWhere('prenom', 'like', '%' . $search . '%');
                });
            });
        }
    }
}

