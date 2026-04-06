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
        Schema::create('foundations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['medical', 'social', 'educational', 'other']);
            $table->string('phone');
            $table->string('location');
            $table->boolean('is_verified')->default(false);
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // foundation admin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foundations');
    }
};
