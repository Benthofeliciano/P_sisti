<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
     /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'country',
        'avatar',
        'role',
        'bio',
        'interest',
        'last_login_at',
        'is_active',
    ];

     /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Relation pour les articles/actualités (si vous en avez)
   // public function articles()
   // {
  //      return $this->hasMany(Article::class);
  //  }

    // Vérifier si l'utilisateur est admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Vérifier si l'utilisateur est modérateur
    public function isModerator()
    {
        return $this->role === 'moderator';
    }

    // Récupérer le nom complet
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name) ?: $this->name;
    }

    // Récupérer l'avatar URL
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && file_exists(public_path('storage/avatars/' . $this->avatar))) {
            return asset('storage/avatars/' . $this->avatar);
        }
        return asset('img/default-avatar.jpg');
    }

    public function formations(): HasMany
    {
        return $this->hasMany(Formation::class, 'formateur_id');
    }

    public function mediasUploades(): HasMany
    {
        return $this->hasMany(Media::class, 'uploaded_by');
    }

    public function offresCreees(): HasMany
    {
        return $this->hasMany(OffreEmploi::class, 'created_by');
    }

    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class);
    }
}
