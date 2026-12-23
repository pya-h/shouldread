<?php

use App\Enums\Priority;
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
            $table->string('title', 256);
            $table->string('url');
            $table->string('description', 1024)->nullable();
            $table->string('image_url')->nullable();
            $table->foreignId('category_id')->nullable(true)->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->enum('priority', [Priority::LOW, Priority::MEDIUM, Priority::HIGH, Priority::MAX])->default(Priority::MEDIUM);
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
