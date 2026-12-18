<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PositiveBehavior extends Model
{
    protected $fillable = [
        'student_id', 'class_name_snapshot', 'category_id', 'behavior_date',
        'description', 'recorded_by',
    ];

    protected function casts(): array
    {
        return ['behavior_date' => 'date'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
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
