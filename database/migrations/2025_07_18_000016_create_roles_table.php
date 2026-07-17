<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->json('permissions')->nullable();
            $table->boolean('is_system')->default(false); // protects built-in roles from deletion
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('role')->constrained('roles')->nullOnDelete();
            // Teacher / staff profile fields.
            $table->string('designation')->nullable()->after('is_active');
            $table->string('qualification')->nullable()->after('designation');
            $table->date('joining_date')->nullable()->after('qualification');
            $table->string('address')->nullable()->after('joining_date');
            $table->string('photo')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn(['designation', 'qualification', 'joining_date', 'address', 'photo']);
        });
        Schema::dropIfExists('roles');
    }
};
