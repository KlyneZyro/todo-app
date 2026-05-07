<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The up() method runs when we migrate — it CREATES the table
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                           // Auto-increment primary key
            $table->string('name');                 // Category name (e.g. "Work", "School")
            $table->string('color')->default('#6366f1'); // Color for the badge (hex color)
            $table->timestamps();                   // created_at and updated_at columns
        });
    }

    // The down() method runs when we rollback — it DROPS the table
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
