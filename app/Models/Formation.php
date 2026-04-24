<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Formation extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'categorie',
        'niveau',
        'duree',
        'prix_type',
        'prix',
        'formateur_id',
        'formateur_nom',
        'statut',
        'date_debut',
        'date_suspension',
        'date_fin',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'date_debut' => 'datetime',
        'date_suspension' => 'datetime',
        'date_fin' => 'datetime',
    ];

    public function medias(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function formateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'formateur_id');
    }
}
