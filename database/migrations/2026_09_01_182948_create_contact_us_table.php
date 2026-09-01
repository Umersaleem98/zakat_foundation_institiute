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
        Schema::create('contact_us', function (Blueprint $table) {
            $table->id();

            $table->string('full_name', 150);

            $table->string('email', 255);

            $table->string('phone', 50)->nullable();

            $table->string('inquiry_type', 50);

            $table->string('subject', 255);

            $table->text('message');

            $table->boolean('consent')->default(false);

            $table->timestamps();

            // Helpful indexes
            $table->index('email');
            $table->index('inquiry_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_us');
    }
};