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
        Schema::create('assistance_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('foundation_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('details'); // used as description
            $table->decimal('target_amount', 10, 2);
            $table->enum('category', ['medical', 'social', 'education', 'other']);
            $table->enum('urgency', ['Low', 'Medium', 'High']);
            $table->string('location');
            $table->json('file_paths')->nullable(); // medical reports/ID
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistance_requests');
    }
};
