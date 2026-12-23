<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('title');
            $table->string('url', 512);
            $table->string('description', 1024)->nullable();
            $table->string('image_url', 256)->nullable();
            $table->foreignId('category_id')->nullable(true)->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->enum('priority', ['LOW', 'MEDIUM', 'HIGH', 'VERY_HIGH'])->default('MEDIUM');
            $table->boolean('read')->default(false);
            $table->boolean('liked')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
