<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Achievement extends Model
{
    protected $fillable = [
        'field', 'category_id', 'competition_name', 'level', 'award',
        'achievement_date', 'organizer', 'description', 'proof_path',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return ['achievement_date' => 'date'];
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'achievement_student')->withTimestamps();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
