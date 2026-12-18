<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('positive_behaviors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('class_name_snapshot', 30)->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->date('behavior_date');
            $table->text('description');
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['student_id', 'behavior_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positive_behaviors');
    }
};
