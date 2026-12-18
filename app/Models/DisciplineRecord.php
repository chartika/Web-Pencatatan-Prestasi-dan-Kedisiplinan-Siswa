<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisciplineRecord extends Model
{
    protected $fillable = [
        'student_id', 'class_name_snapshot', 'incident_date', 'category_id',
        'severity', 'description', 'recorded_by', 'counseling_notes',
        'follow_up_action', 'status', 'handled_by',
    ];

    protected function casts(): array
    {
        return ['incident_date' => 'datetime'];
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

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
