<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('address')->nullable();
            $table->char('invite_code', 6)->unique();
            $table->string('payment_info', 255)->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('house_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('role', ['bendahara', 'anggota'])->default('anggota');
            $table->timestamp('joined_at')->useCurrent();
            $table->unique(['house_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('house_members');
        Schema::dropIfExists('houses');
    }
};
