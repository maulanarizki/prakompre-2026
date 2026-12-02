<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function studyProfile(): HasOne
    {
        return $this->hasOne(StudyProfile::class);
    }

    public function adminChecklists(): HasMany
    {
        return $this->hasMany(AdminChecklist::class)->orderBy('sort_order');
    }

    public function examMilestones(): HasMany
    {
        return $this->hasMany(ExamMilestone::class)->orderBy('sort_order');
    }

    public function studyNotes(): HasMany
    {
        return $this->hasMany(StudyNote::class)->latest();
    }

    public function questionAttempts(): HasMany
    {
        return $this->hasMany(QuestionAttempt::class)->latest();
    }

    public function studySessions(): HasMany
    {
        return $this->hasMany(StudySession::class)->latest('studied_on');
    }
}
