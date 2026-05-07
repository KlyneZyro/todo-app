<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // $fillable lists which columns can be mass assigned (used in create/update)
    protected $fillable = ['name', 'color'];

    // Relationship: One category HAS MANY tasks
    // This lets us do $category->tasks to get all tasks in this category
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
