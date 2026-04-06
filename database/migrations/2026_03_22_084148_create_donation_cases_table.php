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
        Schema::create('donation_cases', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->decimal('target_amount', 15, 2);
            $table->decimal('donated_amount', 15, 2)->default(0);
            $table->decimal('remaining_amount', 15, 2);
            $table->enum('status', ['Pending', 'Active', 'Completed'])->default('Pending');
            $table->string('image_path')->nullable();
            $table->enum('category', ['medical', 'social', 'education', 'other'])->default('other');
            $table->enum('urgency', ['Low', 'Medium', 'High'])->default('Medium');
            $table->string('location')->nullable();
            $table->foreignId('foundation_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_cases');
    }
};
