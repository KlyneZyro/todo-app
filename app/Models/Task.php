<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Import the SoftDeletes trait

class Task extends Model
{
    use SoftDeletes; // This activates soft delete — uses deleted_at column

    // Columns that can be mass assigned
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'category_id',
    ];

    // Tell Laravel which columns to treat as dates
    protected $casts = [
        'due_date' => 'date',
    ];

    // Relationship: One task BELONGS TO one category
    // This lets us do $task->category to get its category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Helper method: Check if task is overdue
    // We can call $task->isOverdue() in our Blade templates
    public function isOverdue()
    {
        return $this->due_date &&
               $this->due_date->isPast() &&
               !in_array($this->status, ['completed', 'submitted']);
    }
}
