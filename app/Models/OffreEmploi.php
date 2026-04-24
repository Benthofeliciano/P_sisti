<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OffreEmploi extends Model
{
    use HasFactory;

    protected $table = 'offres_emploi';

    protected $fillable = [
        'titre',
        'description',
        'lieu',
        'type_contrat',
        'salaire',
        'date_limite',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'date_limite' => 'date',
        'is_active' => 'boolean',
    ];

    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class, 'offre_emploi_id');
    }
}
