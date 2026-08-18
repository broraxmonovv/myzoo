<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('animal_type_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->longText('description');
            $table->decimal('price', 15, 2);
            $table->foreignId('province_id')->constrained('locations');
            $table->foreignId('city_id')->constrained('locations');
            $table->foreignId('district_id')->constrained('locations');
            $table->string('street_address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('status', ['pending', 'active', 'closed', 'rejected'])->default('pending');
            $table->boolean('is_paid')->default(false);
            $table->integer('views_count')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'status']);
            $table->index(['category_id', 'status']);
            $table->fullText(['title', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
