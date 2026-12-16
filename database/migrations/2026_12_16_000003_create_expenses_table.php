<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('paid_by')->constrained('users');
            $table->foreignId('created_by')->constrained('users');
            $table->string('title', 100);
            $table->unsignedBigInteger('amount');
            $table->date('expense_date');
            $table->enum('split_type', ['equal', 'exact']);
            $table->string('receipt_path')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['house_id', 'expense_date']);
        });

        Schema::create('expense_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->unsignedBigInteger('amount');
            $table->unique(['expense_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_shares');
        Schema::dropIfExists('expenses');
    }
};
