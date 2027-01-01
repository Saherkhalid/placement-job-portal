<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CandidateProfile extends Model
{
    protected $fillable = [
        'user_id', 'headline', 'bio', 'education',
        'experience_years', 'city', 'resume_path', 'is_searchable',
    ];

    protected function casts(): array
    {
        return ['is_searchable' => 'boolean'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function applications(): HasMany { return $this->hasMany(Application::class); }
    public function skills(): BelongsToMany { return $this->belongsToMany(Skill::class, 'candidate_skill'); }
}
