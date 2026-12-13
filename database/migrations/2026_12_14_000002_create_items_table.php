<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('category', 50);
            $table->unsignedInteger('quantity')->default(1);
            $table->string('location', 100)->nullable();
            $table->string('status', 20)->default('available');
            $table->text('description')->nullable();
            $table->string('attachment_path')->nullable();   // random name on private disk
            $table->string('attachment_name', 100)->nullable(); // original name (display only, escaped)
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
