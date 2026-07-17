<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique();   // human-friendly code e.g. STD-2025-0001
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->string('roll')->nullable();
            $table->foreignId('academic_class_id')->constrained('academic_classes')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('dob')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('phone')->nullable();

            // Guardian / parent info
            $table->string('guardian_name');
            $table->string('guardian_name_bn')->nullable();
            $table->string('guardian_relation')->nullable();
            $table->string('guardian_phone');            // primary — receives SMS
            $table->string('guardian_phone_alt')->nullable();

            $table->string('address')->nullable();
            $table->date('admission_date')->nullable();
            $table->decimal('monthly_fee', 10, 2)->nullable(); // override class fee if set
            $table->string('photo')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
