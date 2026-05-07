<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();                           // Primary key

            $table->string('title');                // Task title

            $table->text('description')->nullable(); // Task details (nullable = optional)

            // enum = only these specific values are allowed
            $table->enum('status', ['todo', 'in_progress', 'completed', 'submitted'])
                  ->default('todo');               // Default status is 'todo'

            // Priority level: low, medium, or high
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');

            $table->date('due_date')->nullable();   // Optional due date

            // Foreign key linking to categories table (nullable = task can have no category)
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained()                  // References categories.id
                  ->nullOnDelete();                // If category deleted, set this to NULL

            $table->timestamps();                  // created_at, updated_at

            // Soft deletes: instead of permanently deleting, sets deleted_at timestamp
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
