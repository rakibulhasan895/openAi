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
        Schema::create('simulations', function (Blueprint $table) {
            $table->id();
            // $table->string('title');
            // $table->text('executive_summary');
            // $table->json('actors');
            // $table->json('ogwi_global')->nullable();
            // $table->float('probability_sum')->default(0);
            // $table->string('hmac_hash')->nullable();

            $table->longText('query');
            $table->longText('response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulations');
    }
};
