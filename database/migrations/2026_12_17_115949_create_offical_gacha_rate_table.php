<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('offical_gacha_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gamegacha_id')->constrained('gamegachas')->cascadeOnDelete();

            $table->string('offical_name');
            $table->decimal('offical_rarity_R', 5, 2)->default(0);
            $table->decimal('offical_rarity_SR', 5, 2)->default(0);
            $table->decimal('offical_rarity_SSR', 5, 2)->default(0);
            $table->decimal('offical_rarity_LR', 5, 2)->default(0);
            $table->decimal('offical_rarity_UR', 5, 2)->default(0);
            $table->decimal('offical_rarity_character', 5, 2)->default(0);
            $table->string('offical_gacha_rates')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offical_gacha_rates');
    }
};