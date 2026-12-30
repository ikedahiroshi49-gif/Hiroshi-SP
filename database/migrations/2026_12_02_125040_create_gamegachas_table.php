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
        Schema::create('gamegachas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('socialgame_id')->constrained()->cascadeOnDelete();
            $table->string('name')->comment('ガチャ名');
            $table->unsignedTinyInteger('gacha_type')
                ->comment('ガチャ種類(1:有償クリスタル, 2:無償クリスタル, 3:無償ガチャ, 4:広告ガチャ, 5:チケットガチャ)');
            $table->integer('rarity_R')->default(0)->comment('Rの排出数');
            $table->integer('rarity_SR')->default(0)->comment('SRの排出数');
            $table->integer('rarity_SSR')->default(0)->comment('SSRの排出数');
            $table->integer('rarity_character')->default(0)->comment('キャラクターの排出数');
            $table->integer('rarity_LR')->default(0)->comment('LRの排出数');
            $table->integer('rarity_UR')->default(0)->comment('URの排出数');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gamegachas');
    }
};
