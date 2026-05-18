<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->longText('description');
            $table->string('category', 50)->index();
            $table->string('venue', 200);
            $table->string('city', 100)->index();
            $table->string('address');
            $table->dateTime('start_date')->index();
            $table->dateTime('end_date');
            $table->string('image')->nullable();
            $table->string('banner')->nullable();
            $table->string('organizer', 200);
            $table->enum('status', ['active', 'paused', 'cancelled'])->default('active');
            $table->decimal('min_price', 12, 2)->default(0);
            $table->decimal('max_price', 12, 2)->default(0);
            $table->integer('total_seats')->default(0);
            $table->integer('available_seats')->default(0);
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
