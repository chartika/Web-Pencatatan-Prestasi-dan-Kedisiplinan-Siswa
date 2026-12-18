<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('discipline_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('class_name_snapshot', 30)->nullable();
            $table->dateTime('incident_date');
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('severity', 20)->default('Ringan');
            $table->text('description');
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->text('counseling_notes')->nullable();
            $table->text('follow_up_action')->nullable();
            $table->string('status', 40)->default('Belum Ditindaklanjuti');
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['student_id', 'incident_date']);
            $table->index(['recorded_by', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discipline_records');
    }
};
