<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([ 'name','surname', 'email','password','role','rank_id','gender','birth_year', 'photo_path'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

     public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function trainingsAsCoach(): HasMany
    {
        return $this->hasMany(Training::class, 'coach_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'student_id');
    }

    public function trainingsAsStudent(): BelongsToMany
    {
        return $this->belongsToMany(
            Training::class,
            'registrations',
            'student_id',
            'training_id'
        )->withTimestamps();
    }

    public function rankHistory(): HasMany
    {
        return $this->hasMany(RankHistory::class)->orderBy('exam_date', 'desc');
    }

    public function isAdmin(): bool   { return $this->role === 'admin'; }
    public function isCoach(): bool   { return $this->role === 'coach'; }
    public function isStudent(): bool { return $this->role === 'student'; }
}
